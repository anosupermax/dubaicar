@extends('layouts.app')
@section('title','Activate Warranty')
@section('content')
<h1 class="text-xl font-black mb-1">Activate 1-Year AC Warranty</h1>
<p class="text-sm text-slate-500 mb-4">Activates only after the <b>60% deposit is verified</b> and the qualifying repair is completed / quality-checked.</p>
<form method="POST" action="{{ route('warranty.store') }}" class="card grid md:grid-cols-2 gap-4">
@csrf
<div><label class="lbl">Job Card *</label><select name="job_card_id" class="input" required>@foreach($jobs as $j)<option value="{{ $j->id }}" {{ ($preselected ?? '')==$j->id?'selected':'' }}>{{ $j->job_card_number }} — {{ $j->plate_number }} ({{ $j->status }})</option>@endforeach</select></div>
<div><label class="lbl">Covered Component *</label><input name="covered_component" class="input" required placeholder="e.g. AC Compressor"></div>
<div class="md:col-span-2"><label class="lbl">Repair Description *</label><textarea name="repair_description" class="input" rows="3" required></textarea></div>
<div class="md:col-span-2"><button class="btn bg-green-600 text-white">Activate Warranty</button></div>
</form>
@endsection
