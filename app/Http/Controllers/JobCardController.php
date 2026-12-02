<?php

namespace App\Http\Controllers;

use App\Http\Requests\JobCardRequest;
use App\Models\AuditLog;
use App\Models\Customer;
use App\Models\Dispute;
use App\Models\FinancingAgreement;
use App\Models\InventoryMovement;
use App\Models\JobCard;
use App\Models\JobCardItem;
use App\Models\Part;
use App\Models\ReturnJob;
use App\Models\Technician;
use App\Models\Vehicle;
use App\Models\VehicleInspection;
use App\Models\Warranty;
use App\Services\InventoryService;
use App\Services\Money;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class JobCardController extends Controller
{
    public function index(Request $request)
    {
        $q = JobCard::with(['customer', 'vehicle', 'technician']);
        if ($s = $request->get('search')) {
            $q->where(fn ($w) => $w->where('job_card_number', 'like', "%{$s}%")->orWhere('plate_number', 'like', "%{$s}%"));
        }
        if ($st = $request->get('status')) $q->where('status', $st);
        $jobs = $q->latest()->paginate(15)->withQueryString();
        return view('jobs.index', compact('jobs'));
    }

    public function create()
    {
        return view('jobs.form', [
            'job' => new JobCard(['date_in' => now()->toDateString(), 'status' => 'Received']),
            'customers' => Customer::orderBy('full_name')->get(),
            'vehicles' => Vehicle::with('customer')->latest()->limit(200)->get(),
            'technicians' => Technician::where('status', 'Active')->get(),
            'defaultServiceAdviserName' => auth()->user()->name,
        ]);
    }

    public function store(JobCardRequest $request)
    {
        $v = $request->validated();
        $submittedItems = collect($v['items'] ?? [])
            ->filter(fn (array $item) => trim((string) ($item['description'] ?? '')) !== '')
            ->values();
        unset($v['items']);
        $vehicle = Vehicle::findOrFail($v['vehicle_id']);
        $itemTotalKobo = $submittedItems->sum(
            fn (array $item) => Money::toKobo($item['unit_price']) * (int) $item['quantity']
        );
        $manualEstimatedCost = Money::toKobo($v['estimated_cost'] ?? 0);
        $manualFinalCost = Money::toKobo($v['final_cost'] ?? $v['estimated_cost'] ?? 0);
        unset($v['estimated_cost'], $v['final_cost']);
        $job = JobCard::create([
            ...$v,
            'job_card_number' => JobCard::nextNumber(),
            'plate_number' => $vehicle->plate_number,
            'estimated_cost_kobo' => $submittedItems->isNotEmpty() ? $itemTotalKobo : $manualEstimatedCost,
            'final_cost_kobo' => $submittedItems->isNotEmpty() ? $itemTotalKobo : $manualFinalCost,
            'service_adviser_id' => auth()->id(),
            'service_adviser_name' => $v['service_adviser_name'] ?? auth()->user()->name,
            'created_by' => auth()->id(),
        ]);
        foreach ($submittedItems as $item) {
            $unitPriceKobo = Money::toKobo($item['unit_price']);
            $job->items()->create([
                'description' => trim($item['description']),
                'quantity' => (int) $item['quantity'],
                'unit_price_kobo' => $unitPriceKobo,
                'total_kobo' => $unitPriceKobo * (int) $item['quantity'],
                'type' => 'service',
            ]);
        }
        AuditLog::record(auth()->user(), 'Job Card Created', 'JobCard', $job->id, null, $job->toArray());
        return redirect()->route('jobs.show', $job)->with('success', 'Job Card ' . $job->job_card_number . ' created.');
    }

    public function show(JobCard $job)
    {
        $job->load(['customer', 'vehicle', 'technician', 'serviceAdviser', 'items.part', 'payments', 'financing.schedules', 'warranty']);
        return view('jobs.show', compact('job'));
    }

    public function edit(JobCard $job)
    {
        return view('jobs.form', [
            'job' => $job,
            'customers' => Customer::orderBy('full_name')->get(),
            'vehicles' => Vehicle::latest()->limit(200)->get(),
            'technicians' => Technician::where('status', 'Active')->get(),
            'defaultServiceAdviserName' => $job->service_adviser_name ?? auth()->user()->name,
        ]);
    }

    public function update(JobCardRequest $request, JobCard $job)
    {
        $old = $job->toArray();
        $v = $request->validated();
        unset($v['items']);
        $update = $v;
        if (array_key_exists('estimated_cost', $v)) {
            $update['estimated_cost_kobo'] = Money::toKobo($v['estimated_cost'] ?? 0);
            unset($update['estimated_cost']);
        }
        if (array_key_exists('final_cost', $v)) {
            $update['final_cost_kobo'] = Money::toKobo($v['final_cost'] ?? 0);
            unset($update['final_cost']);
        }
        $job->update([
            ...$update,
        ]);
        AuditLog::record(auth()->user(), 'Job Card Edited', 'JobCard', $job->id, $old, $job->fresh()->toArray());
        return redirect()->route('jobs.show', $job)->with('success', 'Job Card updated.');
    }

    public function destroy(JobCard $job)
    {
        $hasHistory = $job->status !== 'Received'
            || $job->items()->exists()
            || $job->payments()->exists()
            || FinancingAgreement::where('job_card_id', $job->id)->exists()
            || Warranty::where('job_card_id', $job->id)->exists()
            || ReturnJob::where('original_job_card_id', $job->id)->exists()
            || $job->photos()->exists()
            || InventoryMovement::where('job_card_id', $job->id)->exists()
            || VehicleInspection::where('job_card_id', $job->id)->exists()
            || Dispute::where('job_card_id', $job->id)->exists()
            || JobCard::where('parent_job_card_id', $job->id)->exists();

        if ($hasHistory) {
            return back()->withErrors(['job' => 'Only an unstarted Received job card with no items, payments, stock movements, or related records can be deleted.']);
        }

        $old = $job->toArray();
        DB::transaction(function () use ($job, $old): void {
            AuditLog::record(auth()->user(), 'Job Card Deleted', 'JobCard', $job->id, $old, null);
            $job->delete();
        });

        return redirect()->route('jobs.index')->with('success', 'Job card deleted.');
    }

    public function updateStatus(Request $request, JobCard $job)
    {
        $data = $request->validate([
            'status' => 'required|string',
            'technician_id' => 'nullable|exists:technicians,id',
            'diagnosis' => 'nullable|string',
            'approved_work' => 'nullable|string',
            'ac_temp_before' => 'nullable|string|max:20',
            'ac_temp_after' => 'nullable|string|max:20',
            'ac_test_method' => 'nullable|string|max:255',
            'test_drive_notes' => 'nullable|string',
        ]);
        // Payment gate: work cannot move past Approved unless 60% deposit (or full cost for non-financed) verified
        if (in_array($data['status'], ['In Progress']) && $job->status !== 'In Progress') {
            $required = $job->financing ? (int) $job->financing->deposit_kobo : (int) $job->final_cost_kobo;
            if ($job->totalPaidKobo() < $required && $required > 0) {
                return back()->withErrors(['status' => 'Work cannot start because the required payment has not been verified. Required: ' . Money::format($required) . ', received: ' . Money::format($job->totalPaidKobo()) . '. Record a payment first.']);
            }
        }
        $old = $job->toArray();
        $job->update($data);
        if ($data['status'] === 'Delivered') {
            $job->update(['delivered_at' => now(), 'actual_delivery' => now()->toDateString()]);
        }
        AuditLog::record(auth()->user(), 'Job Card Status: ' . $data['status'], 'JobCard', $job->id, $old, $job->fresh()->toArray());
        return back()->with('success', 'Job status updated to ' . $data['status'] . '.');
    }

    public function addItem(Request $request, JobCard $job, InventoryService $inventory)
    {
        $data = $request->validate([
            'part_id' => 'nullable|exists:parts,id',
            'description' => 'required|string|max:255',
            'quantity' => 'required|integer|min:1',
            'unit_price' => 'required|numeric|min:0',
            'type' => 'required|in:part,labour,service',
        ]);
        $unitKobo = Money::toKobo($data['unit_price']);
        JobCardItem::create([
            'job_card_id' => $job->id, 'part_id' => $data['part_id'] ?? null,
            'description' => $data['description'], 'quantity' => $data['quantity'],
            'unit_price_kobo' => $unitKobo, 'total_kobo' => $unitKobo * $data['quantity'], 'type' => $data['type'],
        ]);
        if (! empty($data['part_id']) && $data['type'] === 'part') {
            $part = Part::find($data['part_id']);
            $inventory->move($part, 'Usage', (int) $data['quantity'], ['job_card_id' => $job->id, 'reference' => $job->job_card_number], auth()->user());
        }
        $job->update(['final_cost_kobo' => (int) $job->items()->sum('total_kobo')]);
        return back()->with('success', 'Item added and stock updated.');
    }

    public function qualityCheck(Request $request, JobCard $job)
    {
        $data = $request->validate([
            'qc_notes' => 'nullable|string',
            'ac_temp_before' => 'nullable|string|max:20',
            'ac_temp_after' => 'nullable|string|max:20',
            'ac_test_method' => 'nullable|string|max:255',
            'test_drive_done' => 'nullable|boolean',
            'test_drive_notes' => 'nullable|string',
            'scanner_result' => 'nullable|string',
        ]);
        $job->update([
            ...$data, 'test_drive_done' => (bool) ($data['test_drive_done'] ?? false),
            'qc_completed_at' => now(), 'qc_by' => auth()->id(), 'status' => 'Quality Check',
        ]);
        AuditLog::record(auth()->user(), 'Quality Check Completed', 'JobCard', $job->id, null, $job->fresh()->toArray());
        return back()->with('success', 'Quality control recorded with manager approval.');
    }

    public function deliver(Request $request, JobCard $job)
    {
        $data = $request->validate(['checklist' => 'nullable|array', 'notes' => 'nullable|string']);
        if (! $job->qc_completed_at) {
            return back()->withErrors(['qc' => 'Delivery blocked: Quality Check has not been completed by the Workshop Manager.']);
        }
        if ($job->balanceKobo() > 0 && ! $job->financing) {
            return back()->withErrors(['payment' => 'Delivery blocked: payment requirement not satisfied. Outstanding balance: ' . Money::format($job->balanceKobo()) . '.']);
        }
        $job->update(['status' => 'Delivered', 'delivered_at' => now(), 'actual_delivery' => now()->toDateString(), 'delivery_checklist' => $data['checklist'] ?? []]);
        AuditLog::record(auth()->user(), 'Vehicle Delivered', 'JobCard', $job->id, null, $job->fresh()->toArray());
        return back()->with('success', 'Vehicle delivered and signed off.');
    }

    public function inWorkshop(Request $request)
    {
        $jobs = JobCard::with(['customer', 'vehicle', 'technician'])->whereNotIn('status', ['Delivered', 'Cancelled'])->latest()->paginate(20);
        return view('jobs.workshop', compact('jobs'));
    }
}
