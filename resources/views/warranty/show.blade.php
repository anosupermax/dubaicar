@extends('layouts.app')
@section('title', $warranty->warranty_number)
@section('content')
<div class="flex items-center gap-2 mb-4"><h1 class="text-xl font-black">{{ $warranty->warranty_number }}</h1><span class="badge {{ $warranty->status=='Active'?'bg-green-100 text-green-700':'bg-slate-200 text-slate-600' }}">{{ $warranty->status }}</span>
<span class="ml-auto flex gap-2"><a href="{{ route('warranty.card',$warranty) }}" class="btn bg-blue-600 text-white">🖨 Warranty Card</a></span></div>
<div class="card mb-4 text-sm space-y-1"><p>Customer: <b>{{ $warranty->customer->full_name ?? '' }}</b> • Vehicle: <b>{{ $warranty->vehicle->plate_number ?? '' }}</b> • Job: {{ $warranty->jobCard->job_card_number ?? '' }}</p><p>Repair: {{ $warranty->repair_description }} • Component: <b>{{ $warranty->covered_component }}</b></p><p>Valid: <b>{{ $warranty->start_date }}</b> → <b>{{ $warranty->expiry_date }}</b> @if($warranty->isValid())<span class="badge bg-green-100 text-green-700">Valid now</span>@else<span class="badge bg-red-100 text-red-700">Not valid</span>@endif</p><p>Terms: {{ $warranty->terms }}</p></div>
<div class="card"><p class="font-bold mb-2">File a Claim</p>
<form method="POST" action="{{ route('warranty.claim-store') }}" class="grid md:grid-cols-2 gap-2">@csrf<input type="hidden" name="warranty_id" value="{{ $warranty->id }}">
<textarea name="complaint" class="input md:col-span-2" rows="2" placeholder="Complaint *" required></textarea><input name="diagnosis" class="input" placeholder="Diagnosis"><select name="technician_id" class="input"><option value="">Technician</option>@foreach(\App\Models\Technician::all() as $t)<option value="{{ $t->id }}">{{ $t->name }}</option>@endforeach</select>
<button class="btn bg-amber-500 text-white md:col-span-2">Submit Claim (validity auto-checked)</button></form>
@forelse($warranty->claims as $c)<p class="text-sm py-1 border-t mt-2">{{ $c->complaint }} — <b>{{ $c->status }}</b></p>@endforelse</div>
@if(auth()->user()->role==='owner' && $warranty->status==='Active')
<form method="POST" action="{{ route('warranty.void',$warranty) }}" class="card mt-4" onsubmit="return confirm('Void this warranty? Reason will be logged.')">@csrf<div class="flex gap-2"><input name="reason" class="input" required placeholder="Reason for voiding *"><button class="btn bg-red-600 text-white">Void Warranty</button></div></form>
@endif
@endsection
