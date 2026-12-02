<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\JobCard;
use App\Models\ReturnJob;
use App\Models\ReturnJobEvidence;
use App\Services\Money;
use App\Services\ReturnJobService;
use Illuminate\Http\Request;

class ReturnJobController extends Controller
{
    public function index()
    {
        $returns = ReturnJob::with(['originalJob', 'customer', 'vehicle'])->latest()->paginate(15);
        return view('returns.index', compact('returns'));
    }

    public function create(Request $request)
    {
        $jobs = JobCard::with(['customer', 'vehicle'])->latest()->limit(200)->get();
        return view('returns.form', ['jobs' => $jobs, 'preselected' => $request->get('job_card_id'), 'return' => new ReturnJob()]);
    }

    public function store(Request $request, ReturnJobService $service)
    {
        $data = $request->validate([
            'original_job_card_id' => 'required|exists:job_cards,id',
            'return_date' => 'required|date',
            'new_mileage' => 'nullable|string|max:50',
            'fuel_level' => 'nullable|string|max:50',
            'new_damage' => 'nullable|string',
            'customer_complaint' => 'required|string',
            'new_diagnosis' => 'nullable|string',
            'evidence.*' => 'nullable|file|mimes:jpg,jpeg,png,pdf,webp|max:5120',
        ]);
        $original = JobCard::findOrFail($data['original_job_card_id']);
        $within = $service->isWithinWindow($original, $data['return_date']);
        $window = $service->windowDays($original);
        if (! $within) {
            return back()->withErrors(['original_job_card_id' => "This return is outside the allowed window ({$window} days from delivery). A new Job Card with fresh quotation is required instead."])->withInput();
        }
        $return = $service->createFromOriginal($original, $data);
        if ($request->hasFile('evidence')) {
            foreach ($request->file('evidence') as $file) {
                ReturnJobEvidence::create(['return_job_id' => $return->id, 'type' => 'photo', 'file_path' => $file->store('returns', 'private')]);
            }
        }
        AuditLog::record(auth()->user(), 'Return Job Created', 'ReturnJob', $return->id, null, $return->toArray());
        return redirect()->route('returns.show', $return)->with('success', 'Return job ' . $return->return_number . ' created. Original job preserved.');
    }

    public function show(ReturnJob $return)
    {
        $return->load(['originalJob', 'newJob', 'customer', 'vehicle', 'evidence']);
        return view('returns.show', compact('return'));
    }

    public function classify(Request $request, ReturnJob $return, ReturnJobService $service)
    {
        $data = $request->validate([
            'cause' => 'required|in:Workshop Fault,Customer Fault,New Fault,Parts Failure',
            'cause_explanation' => 'required|string|min:10',
            'manager_explanation' => 'nullable|string',
            'technician_explanation' => 'nullable|string',
            'cost' => 'nullable|numeric|min:0',
        ]);
        $old = $return->toArray();
        $return->update([
            'cause' => $data['cause'],
            'cause_explanation' => $data['cause_explanation'],
            'manager_explanation' => $data['manager_explanation'] ?? null,
            'technician_explanation' => $data['technician_explanation'] ?? null,
            'cost_kobo' => Money::toKobo($data['cost'] ?? 0),
            'who_pays' => $service->whoPays($data['cause']),
            'status' => 'Classified',
        ]);
        AuditLog::record(auth()->user(), 'Return Job Classified: ' . $data['cause'], 'ReturnJob', $return->id, $old, $return->fresh()->toArray());
        return back()->with('success', 'Cause recorded: ' . $data['cause'] . ' — ' . $service->whoPays($data['cause']) . '.');
    }

    public function resolve(Request $request, ReturnJob $return)
    {
        $data = $request->validate(['decision' => 'required|string|min:5']);
        $old = $return->toArray();
        $return->update(['decision' => $data['decision'], 'decision_by' => auth()->id(), 'decision_at' => now(), 'status' => 'Resolved']);
        AuditLog::record(auth()->user(), 'Return Job Resolved', 'ReturnJob', $return->id, $old, $return->fresh()->toArray());
        return back()->with('success', 'Return job resolved and decision logged.');
    }
}
