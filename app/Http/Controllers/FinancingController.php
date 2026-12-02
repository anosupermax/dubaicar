<?php

namespace App\Http\Controllers;

use App\Http\Requests\FinancingRequest;
use App\Models\AuditLog;
use App\Models\Customer;
use App\Models\FinancingAgreement;
use App\Models\JobCard;
use App\Models\Vehicle;
use App\Services\FinancingService;
use App\Services\Money;
use Illuminate\Http\Request;

class FinancingController extends Controller
{
    public function index(Request $request)
    {
        $q = FinancingAgreement::with(['customer', 'vehicle', 'jobCard']);
        if ($s = $request->get('search')) {
            $q->where('agreement_number', 'like', "%{$s}%");
        }
        if ($st = $request->get('status')) $q->where('status', $st);
        $agreements = $q->latest()->paginate(15)->withQueryString();
        return view('financing.index', compact('agreements'));
    }

    public function create()
    {
        return view('financing.form', [
            'customers' => Customer::orderBy('full_name')->get(),
            'vehicles' => Vehicle::with('customer')->latest()->limit(200)->get(),
            'jobs' => JobCard::latest()->limit(200)->get(),
        ]);
    }

    public function store(FinancingRequest $request, FinancingService $service)
    {
        $v = $request->validated();
        try {
            $agreement = $service->createAgreement([
                'customer_id' => $v['customer_id'], 'vehicle_id' => $v['vehicle_id'],
                'job_card_id' => $v['job_card_id'] ?? null,
                'total_cost_kobo' => Money::toKobo($v['total_cost']),
                'start_date' => $v['start_date'],
                'guarantor_name' => $v['guarantor_name'] ?? null,
                'guarantor_phone' => $v['guarantor_phone'] ?? null,
                'guarantor_address' => $v['guarantor_address'] ?? null,
                'notes' => $v['notes'] ?? null,
            ]);
        } catch (\DomainException $e) {
            return back()->withErrors(['vehicle_id' => $e->getMessage()])->withInput();
        }
        AuditLog::record(auth()->user(), 'Financing Created', 'FinancingAgreement', $agreement->id, null, $agreement->toArray());
        return redirect()->route('financing.show', $agreement)->with('success', 'Financing agreement created with 12-month schedule.');
    }

    public function show(FinancingAgreement $financing)
    {
        $financing->load(['customer', 'vehicle', 'jobCard', 'schedules.payments']);
        return view('financing.show', compact('financing'));
    }

    public function approve(Request $request, FinancingAgreement $financing)
    {
        $data = $request->validate(['decision' => 'required|in:Approved,Rejected', 'reason' => 'nullable|string']);
        $old = $financing->toArray();
        $financing->update([
            'status' => $data['decision'] === 'Approved' ? 'Approved' : 'Rejected',
            'approved_by' => auth()->id(), 'approved_at' => now(),
        ]);
        AuditLog::record(auth()->user(), 'Financing ' . $data['decision'], 'FinancingAgreement', $financing->id, $old, $financing->fresh()->toArray(), $data['reason'] ?? null);
        return back()->with('success', 'Financing ' . strtolower($data['decision']) . '. Decision logged.');
    }

    public function outstanding(Request $request)
    {
        $schedules = \App\Models\PaymentSchedule::with(['agreement.customer', 'agreement.vehicle'])
            ->whereNotIn('status', ['Paid', 'Waived', 'Cancelled'])
            ->orderBy('due_date')->paginate(20);
        return view('financing.outstanding', compact('schedules'));
    }
}
