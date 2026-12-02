@extends('layouts.app')
@section('title','Global Search')
@section('content')
<h1 class="text-xl font-black mb-4">🔎 Global Search</h1>
<form action="{{ route('search') }}" method="GET" class="card mb-4 flex gap-2">
  <input name="q" value="{{ $s }}" class="input" placeholder="Customer name, phone, plate, VIN, job card, warranty, receipt…" autofocus>
  <button class="btn bg-blue-600 text-white">Search</button>
</form>
@if($s)
<div class="grid md:grid-cols-2 gap-4">
  <div class="card"><p class="font-bold mb-2">Customers ({{ count($results['customers']) }})</p>@forelse($results['customers'] as $c)<p class="text-sm py-1 border-t"><a class="text-blue-700 font-semibold" href="{{ route('customers.show',$c) }}">{{ $c->full_name }}</a> <span class="text-slate-500">{{ $c->phone }}</span></p>@empty<p class="text-sm text-slate-500">No matches.</p>@endforelse</div>
  <div class="card"><p class="font-bold mb-2">Vehicles</p>@forelse($results['vehicles'] as $v)<p class="text-sm py-1 border-t"><a class="text-blue-700 font-semibold" href="{{ route('vehicles.show',$v) }}">{{ $v->plate_number }}</a> {{ $v->make }} {{ $v->model }} <span class="text-slate-500">{{ $v->vin }}</span></p>@empty<p class="text-sm text-slate-500">No matches.</p>@endforelse</div>
  <div class="card"><p class="font-bold mb-2">Job Cards</p>@forelse($results['jobs'] as $j)<p class="text-sm py-1 border-t"><a class="text-blue-700 font-semibold" href="{{ route('jobs.show',$j) }}">{{ $j->job_card_number }}</a> {{ $j->plate_number }} <span class="badge bg-blue-100 text-blue-700">{{ $j->status }}</span></p>@empty<p class="text-sm text-slate-500">No matches.</p>@endforelse</div>
  <div class="card"><p class="font-bold mb-2">Payments</p>@forelse($results['payments'] as $p)<p class="text-sm py-1 border-t"><a class="text-blue-700 font-semibold" href="{{ route('payments.show',$p) }}">{{ $p->payment_reference }}</a> {{ $p->receipt_number }} ₦{{ number_format($p->amount_kobo/100,2) }}</p>@empty<p class="text-sm text-slate-500">No matches.</p>@endforelse</div>
  <div class="card"><p class="font-bold mb-2">Warranties</p>@forelse($results['warranties'] as $w)<p class="text-sm py-1 border-t"><a class="text-blue-700 font-semibold" href="{{ route('warranty.show',$w) }}">{{ $w->warranty_number }}</a> <span class="badge bg-green-100 text-green-700">{{ $w->status }}</span></p>@empty<p class="text-sm text-slate-500">No matches.</p>@endforelse</div>
  <div class="card"><p class="font-bold mb-2">Parts</p>@forelse($results['parts'] as $p)<p class="text-sm py-1 border-t">{{ $p->name }} <span class="text-slate-500">{{ $p->part_number }} • Qty {{ $p->quantity }}</span></p>@empty<p class="text-sm text-slate-500">No matches.</p>@endforelse</div>
</div>
@endif
@endsection
