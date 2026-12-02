@extends('layouts.app')
@section('title','Record Payment')
@section('content')
<h1 class="text-xl font-black mb-4">Record Payment</h1>
<p class="text-sm text-slate-500 mb-3">Every payment requires a <b>unique reference</b>. A receipt is generated automatically. 60% status can never be toggled manually — only via a payment transaction.</p>
<form method="POST" action="{{ route('payments.store') }}" class="card grid md:grid-cols-2 gap-4">
@csrf
<div><label class="lbl">Payment Reference * (unique)</label><input name="payment_reference" value="{{ old('payment_reference') }}" class="input" required placeholder="e.g. TRF-2026-000123"></div>
<div><label class="lbl">Payment Type *</label><select name="payment_type" class="input" required>@foreach(['60% Deposit','40% Balance','Full Service Payment','Car Sale','Car Deposit','Other'] as $t)<option {{ ($preselected['payment_type'] ?? old('payment_type'))==$t?'selected':'' }}>{{ $t }}</option>@endforeach</select></div>
<div><label class="lbl">Customer</label><select name="customer_id" class="input"><option value="">—</option>@foreach($customers as $c)<option value="{{ $c->id }}" {{ ($preselected['customer_id'] ?? '')==$c->id?'selected':'' }}>{{ $c->full_name }}</option>@endforeach</select></div>
<div><label class="lbl">Job Card</label><select name="job_card_id" class="input"><option value="">—</option>@foreach($jobs as $j)<option value="{{ $j->id }}" {{ ($preselected['job_card_id'] ?? '')==$j->id?'selected':'' }}>{{ $j->job_card_number }}</option>@endforeach</select></div>
<div><label class="lbl">Repayment Installment</label><select name="payment_schedule_id" class="input"><option value="">— (deposit/full/sale)</option>@foreach($schedules as $s)<option value="{{ $s->id }}" {{ ($preselected['payment_schedule_id'] ?? '')==$s->id?'selected':'' }}>{{ $s->agreement->agreement_number ?? '' }} #{{ $s->installment_number }} — due {{ $s->due_date->format('d M Y') }}</option>@endforeach</select></div>
<div><label class="lbl">Car Sale</label><select name="vehicle_sale_id" class="input"><option value="">—</option>@foreach($sales as $sale)<option value="{{ $sale->id }}">{{ $sale->stock_number }} — {{ $sale->make }} {{ $sale->model }}</option>@endforeach</select></div>
<div><label class="lbl">Amount (₦) *</label><input type="number" step="0.01" min="1" name="amount" value="{{ old('amount') }}" class="input" required></div>
<div><label class="lbl">Method *</label><select name="payment_method" class="input" required>@foreach(['Cash','Transfer','POS','Online'] as $m)<option>{{ $m }}</option>@endforeach</select></div>
<div><label class="lbl">Date *</label><input type="date" name="payment_date" value="{{ old('payment_date', date('Y-m-d')) }}" class="input" required></div>
<div><label class="lbl">Notes</label><input name="notes" value="{{ old('notes') }}" class="input"></div>
<div class="md:col-span-2"><button class="btn bg-green-600 text-white">Confirm Payment & Generate Receipt</button></div>
</form>
@endsection
