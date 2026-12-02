<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\JobCard;
use App\Models\Warranty;
use App\Models\WarrantyClaim;
use App\Services\WarrantyService;
use Illuminate\Http\Request;

class WarrantyController extends Controller
{
    public function index(Request $request)
    {
        $q = Warranty::with(['customer', 'vehicle']);
        if ($s = $request->get('search')) $q->where('warranty_number', 'like', "%{$s}%");
        if ($st = $request->get('status')) $q->where('status', $st);
        $warranties = $q->latest()->paginate(15)->withQueryString();
        return view('warranty.index', compact('warranties'));
    }

    public function create(Request $request)
    {
        $jobs = JobCard::with(['customer', 'vehicle'])->latest()->limit(200)->get();
        return view('warranty.form', ['jobs' => $jobs, 'preselected' => $request->get('job_card_id')]);
    }

    public function store(Request $request, WarrantyService $service)
    {
        $data = $request->validate([
            'job_card_id' => 'required|exists:job_cards,id',
            'repair_description' => 'required|string',
            'covered_component' => 'required|string|max:255',
        ]);
        $job = JobCard::findOrFail($data['job_card_id']);
        try {
            $warranty = $service->activate($job, $data['repair_description'], $data['covered_component'], auth()->user());
        } catch (\DomainException $e) {
            return back()->withErrors(['job_card_id' => $e->getMessage()])->withInput();
        }
        AuditLog::record(auth()->user(), 'Warranty Activated', 'Warranty', $warranty->id, null, $warranty->toArray());
        return redirect()->route('warranty.show', $warranty)->with('success', 'Warranty card ' . $warranty->warranty_number . ' activated.');
    }

    public function show(Warranty $warranty)
    {
        $warranty->load(['customer', 'vehicle', 'jobCard', 'claims']);
        return view('warranty.show', compact('warranty'));
    }

    public function card(Warranty $warranty)
    {
        $warranty->load(['customer', 'vehicle', 'jobCard']);
        return view('warranty.card', compact('warranty'));
    }

    public function void(Request $request, Warranty $warranty)
    {
        $request->validate(['reason' => 'required|string|min:5']);
        $old = $warranty->toArray();
        $warranty->update(['status' => 'Voided']);
        AuditLog::record(auth()->user(), 'Warranty Voided', 'Warranty', $warranty->id, $old, $warranty->fresh()->toArray(), $request->reason);
        return back()->with('success', 'Warranty voided with reason logged.');
    }

    public function claims()
    {
        $claims = WarrantyClaim::with(['warranty', 'customer'])->latest()->paginate(15);
        return view('warranty.claims', compact('claims'));
    }

    public function claimStore(Request $request)
    {
        $data = $request->validate([
            'warranty_id' => 'required|exists:warranties,id',
            'complaint' => 'required|string',
            'diagnosis' => 'nullable|string',
            'technician_id' => 'nullable|exists:technicians,id',
            'cause' => 'nullable|string',
        ]);
        $warranty = Warranty::findOrFail($data['warranty_id']);
        if (! $warranty->isValid()) {
            return back()->withErrors(['warranty_id' => 'This warranty is no longer valid. Status: ' . $warranty->status . ', expired: ' . $warranty->expiry_date->toDateString() . '.']);
        }
        $claim = WarrantyClaim::create([
            ...$data,
            'warranty_number' => $warranty->warranty_number,
            'customer_id' => $warranty->customer_id,
            'vehicle_id' => $warranty->vehicle_id,
            'original_job_card_id' => $warranty->job_card_id,
            'status' => 'Open',
        ]);
        AuditLog::record(auth()->user(), 'Warranty Claim Created', 'WarrantyClaim', $claim->id, null, $claim->toArray());
        return back()->with('success', 'Warranty claim recorded against ' . $warranty->warranty_number . '.');
    }

    public function verify(string $number)
    {
        $warranty = Warranty::where('warranty_number', $number)->with(['customer', 'vehicle'])->firstOrFail();
        return view('warranty.verify', compact('warranty'));
    }
}
