<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Dispute;
use App\Models\DisputeEvidence;
use Illuminate\Http\Request;

class DisputeController extends Controller
{
    public function index()
    {
        $disputes = Dispute::with('customer')->latest()->paginate(15);
        return view('disputes.index', compact('disputes'));
    }

    public function create()
    {
        return view('disputes.form', [
            'customers' => \App\Models\Customer::orderBy('full_name')->get(),
            'returns' => \App\Models\ReturnJob::latest()->limit(100)->get(),
            'jobs' => \App\Models\JobCard::latest()->limit(100)->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_id' => 'nullable|exists:customers,id',
            'return_job_id' => 'nullable|exists:return_jobs,id',
            'job_card_id' => 'nullable|exists:job_cards,id',
            'parties' => 'nullable|string|max:500',
            'description' => 'required|string|min:10',
        ]);
        $parties = $data['parties'] ? array_map('trim', explode(',', $data['parties'])) : null;
        $dispute = Dispute::create([...collect($data)->except('parties')->toArray(), 'parties' => $parties, 'dispute_number' => Dispute::nextNumber(), 'status' => 'Open']);
        AuditLog::record(auth()->user(), 'Dispute Opened', 'Dispute', $dispute->id, null, $dispute->toArray());
        return redirect()->route('disputes.show', $dispute)->with('success', 'Dispute ' . $dispute->dispute_number . ' opened.');
    }

    public function show(Dispute $dispute)
    {
        $dispute->load(['customer', 'evidence']);
        return view('disputes.show', compact('dispute'));
    }

    public function evidence(Request $request, Dispute $dispute)
    {
        $data = $request->validate(['type' => 'required|string|max:100', 'file' => 'required|file|mimes:jpg,jpeg,png,pdf,webp|max:10240', 'notes' => 'nullable|string']);
        DisputeEvidence::create(['dispute_id' => $dispute->id, 'type' => $data['type'], 'file_path' => $request->file('file')->store('disputes', 'private'), 'notes' => $data['notes'] ?? null]);
        return back()->with('success', 'Evidence attached.');
    }

    public function resolve(Request $request, Dispute $dispute)
    {
        $data = $request->validate(['resolution' => 'required|string|min:5', 'status' => 'required|string']);
        $old = $dispute->toArray();
        $dispute->update(['resolution' => $data['resolution'], 'status' => $data['status'], 'resolved_by' => auth()->id(), 'resolved_at' => now()]);
        AuditLog::record(auth()->user(), 'Dispute Resolved: ' . $data['status'], 'Dispute', $dispute->id, $old, $dispute->fresh()->toArray());
        return back()->with('success', 'Dispute decision recorded in audit log.');
    }
}
