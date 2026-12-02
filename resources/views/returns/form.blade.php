@extends('layouts.app')
@section('title','Log Return')
@section('content')
<h1 class="text-xl font-black mb-1">Log Customer Return</h1>
<p class="text-sm text-slate-500 mb-4">General service: same complaint within <b>7 days</b>. AC warranty: within <b>1 year</b>. A new Return Job Card is created; the original is never overwritten.</p>
<form method="POST" action="{{ route('returns.store') }}" enctype="multipart/form-data" class="card grid md:grid-cols-2 gap-4">
@csrf
<div><label class="lbl">Original Job Card *</label><select name="original_job_card_id" class="input" required>@foreach($jobs as $j)<option value="{{ $j->id }}" {{ ($preselected ?? '')==$j->id?'selected':'' }}>{{ $j->job_card_number }} — {{ $j->plate_number }} ({{ $j->status }})</option>@endforeach</select></div>
<div><label class="lbl">Return Date *</label><input type="date" name="return_date" value="{{ date('Y-m-d') }}" class="input" required></div>
<div><label class="lbl">New Mileage</label><input name="new_mileage" class="input"></div>
<div><label class="lbl">Fuel Level</label><input name="fuel_level" class="input"></div>
<div class="md:col-span-2"><label class="lbl">New Damage (compare vs original condition)</label><textarea name="new_damage" class="input" rows="2"></textarea></div>
<div class="md:col-span-2"><label class="lbl">Customer Complaint *</label><textarea name="customer_complaint" class="input" rows="2" required></textarea></div>
<div class="md:col-span-2"><label class="lbl">New Diagnosis</label><textarea name="new_diagnosis" class="input" rows="2"></textarea></div>
<div class="md:col-span-2"><label class="lbl">New Photos</label><input type="file" name="evidence[]" multiple accept="image/*" class="input"></div>
<div class="md:col-span-2"><button class="btn bg-amber-500 text-white">Create Return Job</button></div>
</form>
@endsection
