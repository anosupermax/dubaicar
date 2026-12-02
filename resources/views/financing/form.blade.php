@extends('layouts.app')
@section('title','New 60/40 Application')
@section('content')
<h1 class="text-xl font-black mb-1">New 60/40 Application</h1>
<p class="text-sm text-slate-500 mb-4">Eligible: <b>Mercedes-Benz & Toyota, 2014–2026 only</b>. Eligibility is enforced server-side. 60% upfront, 40% over 12 months.</p>
<form method="POST" action="{{ route('financing.store') }}" class="card grid md:grid-cols-2 gap-4">
@csrf
<div><label class="lbl">Customer *</label><select name="customer_id" class="input" required>@foreach($customers as $c)<option value="{{ $c->id }}">{{ $c->full_name }} — {{ $c->phone }}</option>@endforeach</select></div>
<div><label class="lbl">Vehicle *</label><select name="vehicle_id" class="input" required>@foreach($vehicles as $v)<option value="{{ $v->id }}">{{ $v->plate_number }} — {{ $v->make }} {{ $v->model }} ({{ $v->year }})</option>@endforeach</select></div>
<div><label class="lbl">Job Card (optional)</label><select name="job_card_id" class="input"><option value="">—</option>@foreach($jobs as $j)<option value="{{ $j->id }}">{{ $j->job_card_number }} — {{ $j->plate_number }}</option>@endforeach</select></div>
<div><label class="lbl">Total Service Cost (₦) *</label><input type="number" step="0.01" min="1000" name="total_cost" class="input" required placeholder="e.g. 1000000"></div>
<div><label class="lbl">Start Date *</label><input type="date" name="start_date" value="{{ date('Y-m-d') }}" class="input" required></div>
<div><label class="lbl">Guarantor Name</label><input name="guarantor_name" class="input"></div>
<div><label class="lbl">Guarantor Phone</label><input name="guarantor_phone" class="input"></div>
<div class="md:col-span-2"><label class="lbl">Guarantor Address</label><input name="guarantor_address" class="input"></div>
<div class="md:col-span-2"><label class="lbl">Notes</label><textarea name="notes" class="input" rows="2"></textarea></div>
<div class="md:col-span-2"><button class="btn bg-blue-600 text-white">Submit Application (auto-calculates 60/40 + 12 schedule)</button></div>
</form>
@endsection
