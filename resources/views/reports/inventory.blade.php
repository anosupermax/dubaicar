@extends('layouts.app')
@section('title','Inventory Report')
@section('content')
@php $fmt = fn($k) => '₦'.number_format($k/100,2); @endphp
<div class="flex items-center mb-4"><h1 class="text-xl font-black">📊 Inventory Report</h1><a href="{{ route('reports.inventory',['export'=>'csv']) }}" class="btn bg-green-600 text-white ml-auto">Export CSV</a></div>
<div class="grid grid-cols-3 gap-3 mb-4"><div class="card"><p class="text-xs text-slate-500">Stock Valuation</p><p class="font-black">{{ $fmt($data['valuation']) }}</p></div><div class="card"><p class="text-xs text-slate-500">Low Stock</p><p class="font-black text-amber-600">{{ $data['low']->count() }}</p></div><div class="card"><p class="text-xs text-slate-500">Out of Stock</p><p class="font-black text-red-600">{{ $data['out']->count() }}</p></div></div>
<div class="grid md:grid-cols-2 gap-4">
<div class="card"><p class="font-bold mb-2">Low / Out of Stock</p>@forelse($data['low']->concat($data['out']) as $p)<p class="text-sm py-1 border-t">{{ $p->name }} — <b>{{ $p->quantity }}</b> (reorder {{ $p->reorder_level }})</p>@empty<p class="text-sm text-slate-500">All stocked. 🎉</p>@endforelse</div>
<div class="card"><p class="font-bold mb-2">Recent Movements</p>@foreach($data['movements'] as $m)<p class="text-sm py-1 border-t">{{ $m->part->name ?? '' }} — {{ $m->type }} {{ $m->quantity_change }}</p>@endforeach</div>
</div>
@endsection
