@extends('layouts.app')
@section('title', $return->return_number)
@section('content')
<div class="flex items-center gap-2 mb-4"><h1 class="text-xl font-black">{{ $return->return_number }}</h1><span class="badge bg-amber-100 text-amber-800">{{ $return->status }}</span>@if($return->cause)<span class="badge bg-slate-900 text-white">{{ $return->cause }}</span>@endif</div>
<div class="grid md:grid-cols-2 gap-4">
<div class="card text-sm space-y-1"><p class="font-bold">Intake Comparison</p>
<p>Original: <a class="text-blue-700 font-semibold" href="{{ route('jobs.show',$return->originalJob) }}">{{ $return->originalJob->job_card_number ?? '' }}</a> — {{ $return->original_complaint }}</p>
<p>Return job card: @if($return->newJob)<a class="text-blue-700 font-semibold" href="{{ route('jobs.show',$return->newJob) }}">{{ $return->newJob->job_card_number }}</a>@else — @endif</p>
<p>New mileage: {{ $return->new_mileage ?? '—' }} • Fuel: {{ $return->fuel_level ?? '—' }}</p>
<p>New damage: {{ $return->new_damage ?? 'None recorded' }}</p>
<p>Customer complaint: {{ $return->customer_complaint }}</p>
<p>New diagnosis: {{ $return->new_diagnosis ?? '—' }}</p></div>
<div class="card"><p class="font-bold mb-2">Cause Classification (required)</p>
<form method="POST" action="{{ route('returns.classify',$return) }}" class="space-y-2">@csrf
<select name="cause" class="input" required><option value="">Select cause…</option>@foreach(['Workshop Fault','Customer Fault','New Fault','Parts Failure'] as $c)<option {{ $return->cause==$c?'selected':'' }}>{{ $c }}</option>@endforeach</select>
<textarea name="cause_explanation" class="input" rows="2" placeholder="Written explanation * (min 10 chars)" required>{{ $return->cause_explanation }}</textarea>
<input name="manager_explanation" class="input" placeholder="Workshop Manager explanation" value="{{ $return->manager_explanation }}">
<input name="technician_explanation" class="input" placeholder="Technician explanation" value="{{ $return->technician_explanation }}">
<input name="cost" type="number" step="0.01" class="input" placeholder="Cost ₦ (if any)">
<button class="btn bg-slate-900 text-white">Save Classification</button></form>
@if($return->who_pays)<p class="text-sm mt-2">💰 <b>{{ $return->who_pays }}</b></p>@endif</div>
</div>
<div class="card mt-4"><p class="font-bold mb-2">Owner Resolution</p>
@if($return->decision)<p class="text-sm">✅ {{ $return->decision }} <span class="text-slate-400">({{ $return->decision_at }})</span></p>
@else<form method="POST" action="{{ route('returns.resolve',$return) }}" class="flex gap-2">@csrf<input name="decision" class="input" placeholder="Resolution decision…" required><button class="btn bg-green-600 text-white">Resolve</button></form>@endif</div>
@endsection
