@extends('layouts.app')
@section('title', $vehicle->plate_number)
@section('content')
<div class="flex items-center gap-3 mb-4 flex-wrap"><h1 class="text-xl font-black">{{ $vehicle->plate_number }} — {{ $vehicle->make }} {{ $vehicle->model }}</h1>
@if($vehicle->isEligibleFor6040())<span class="badge bg-green-100 text-green-700">60/40 Eligible</span>@else<span class="badge bg-slate-200 text-slate-600">Not 60/40 eligible</span>@endif
<span class="ml-auto flex gap-2"><a href="{{ route('vehicles.edit',$vehicle) }}" class="btn bg-slate-900 text-white">Edit</a><a href="{{ route('vehicles.intake',$vehicle) }}" class="btn bg-blue-600 text-white">+ Intake Inspection</a><a href="{{ route('jobs.create') }}" class="btn bg-green-600 text-white">+ Job Card</a></span></div>
<div class="grid md:grid-cols-2 gap-4">
<div class="card"><p class="font-bold mb-2">Vehicle Details</p>
<p class="text-sm space-y-1">Customer: <a class="text-blue-700 font-semibold" href="{{ route('customers.show',$vehicle->customer) }}">{{ $vehicle->customer->full_name ?? '' }}</a><br>VIN: {{ $vehicle->vin ?? '—' }} • Year: {{ $vehicle->year }} • Color: {{ $vehicle->color ?? '—' }}<br>Mileage: {{ $vehicle->mileage ?? '—' }} • Fuel: {{ $vehicle->fuel_level ?? '—' }} • {{ $vehicle->transmission ?? '' }}<br>Engine: {{ $vehicle->engine ?? '—' }}<br>Condition: {{ $vehicle->condition ?? '—' }}<br>Accident history: {{ $vehicle->accident_history ?? 'None recorded' }}<br>Previous repairs: {{ $vehicle->previous_repairs ?? '—' }}</p></div>
<div class="card"><p class="font-bold mb-2">Service History (preserved)</p>
@forelse($vehicle->jobCards as $j)<p class="text-sm py-1 border-t"><a class="text-blue-700 font-semibold" href="{{ route('jobs.show',$j) }}">{{ $j->job_card_number }}</a> — {{ $j->status }} <span class="text-slate-400">{{ $j->date_in }}</span></p>@empty<p class="text-sm text-slate-500">No service history yet.</p>@endforelse</div>
</div>
<div class="card mt-4"><p class="font-bold mb-2">Inspections</p>
@forelse($vehicle->inspections as $i)<div class="text-sm py-2 border-t"><b>{{ $i->created_at->format('d M Y') }}</b> — {{ $i->customer_complaint }} <span class="text-slate-500">[Spare: {{ $i->spare_tyre ?? '—' }}, Jack: {{ $i->jack ?? '—' }}, Body: {{ $i->body_condition ?? '—' }}]</span></div>@empty<p class="text-sm text-slate-500">No inspections yet.</p>@endforelse</div>
@endsection
