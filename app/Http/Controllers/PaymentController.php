<?php

namespace App\Http\Controllers;

use App\Http\Requests\PaymentRequest;
use App\Models\AuditLog;
use App\Models\Customer;
use App\Models\JobCard;
use App\Models\Payment;
use App\Models\PaymentSchedule;
use App\Services\Money;
use App\Services\PaymentService;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $q = Payment::with(['customer', 'jobCard']);
        if ($s = $request->get('search')) {
            $q->where(fn ($w) => $w->where('payment_reference', 'like', "%{$s}%")->orWhere('receipt_number', 'like', "%{$s}%"));
        }
        if ($m = $request->get('method')) $q->where('payment_method', $m);
        if ($t = $request->get('type')) $q->where('payment_type', $t);
        $payments = $q->latest()->paginate(15)->withQueryString();
        return view('payments.index', compact('payments'));
    }

    public function create(Request $request)
    {
        return view('payments.form', [
            'payment' => new Payment(['payment_date' => now()->toDateString()]),
            'customers' => Customer::orderBy('full_name')->get(),
            'jobs' => JobCard::latest()->limit(200)->get(),
            'schedules' => \App\Models\PaymentSchedule::with('agreement.customer')->whereNotIn('status', ['Paid', 'Waived', 'Cancelled'])->orderBy('due_date')->limit(200)->get(),
            'sales' => \App\Models\VehicleSale::orderByDesc('id')->limit(100)->get(),
            'preselected' => $request->only(['customer_id', 'job_card_id', 'financing_agreement_id', 'payment_schedule_id', 'payment_type']),
        ]);
    }

    public function store(PaymentRequest $request, PaymentService $service)
    {
        $v = $request->validated();
        try {
            $payment = $service->record([
                ...$v,
                'amount_kobo' => Money::toKobo($v['amount']),
            ], auth()->user());
        } catch (\DomainException $e) {
            return back()->withErrors(['payment_reference' => $e->getMessage()])->withInput();
        }
        return redirect()->route('payments.receipt', $payment)->with('success', 'Payment recorded. Receipt ' . $payment->receipt_number . ' generated.');
    }

    public function show(Payment $payment)
    {
        $payment->load(['customer', 'jobCard', 'schedule']);
        return view('payments.show', compact('payment'));
    }

    public function receipt(Payment $payment)
    {
        $payment->load(['customer', 'jobCard.vehicle']);
        return view('payments.receipt', compact('payment'));
    }

    public function edit(Payment $payment)
    {
        return view('payments.edit', compact('payment'));
    }

    public function update(Request $request, Payment $payment, PaymentService $service)
    {
        $data = $request->validate([
            'payment_method' => 'required|string',
            'notes' => 'nullable|string',
            'reason' => 'required|string|min:5',
        ]);
        try {
            $service->updateWithAudit($payment, collect($data)->except('reason')->toArray(), auth()->user(), $data['reason']);
        } catch (\DomainException $e) {
            return back()->withErrors(['reason' => $e->getMessage()]);
        }
        return redirect()->route('payments.show', $payment)->with('success', 'Payment updated. Previous value preserved in audit log.');
    }

    public function destroy(Request $request, Payment $payment)
    {
        $request->validate(['reason' => 'required|string|min:5']);
        $old = $payment->toArray();
        if ($payment->payment_schedule_id) {
            $sched = PaymentSchedule::find($payment->payment_schedule_id);
            if ($sched) {
                $sched->amount_paid_kobo = max(0, $sched->amount_paid_kobo - $payment->amount_kobo);
                $sched->refreshStatus();
            }
        }
        $payment->update(['status' => 'Voided']);
        AuditLog::record(auth()->user(), 'Payment Voided', 'Payment', $old['id'], $old, $payment->fresh()->toArray(), $request->reason);
        return redirect()->route('payments.index')->with('success', 'Payment voided. Reason and history recorded in audit log.');
    }
}
