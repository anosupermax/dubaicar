@extends('layouts.app')
@section('title','Car Swap')
@section('content')
<h1 class="text-xl font-black mb-4">🔁 Car Swap Valuations</h1>
<div class="card mb-4"><p class="font-bold mb-2">New Swap</p>
<form method="POST" action="{{ route('sales.swap-store') }}" class="grid md:grid-cols-2 gap-2">@csrf
<select name="customer_id" class="input" required><option value="">Customer *</option>@foreach($customers as $c)<option value="{{ $c->id }}">{{ $c->full_name }}</option>@endforeach</select>
<input name="customer_vehicle_desc" class="input" placeholder="Customer vehicle *" required><input name="customer_vehicle_value" type="number" step="0.01" class="input" placeholder="Customer value ₦ *" required>
<input name="dcc_vehicle_desc" class="input" placeholder="DCC vehicle *" required><input name="dcc_vehicle_value" type="number" step="0.01" class="input" placeholder="DCC value ₦ *" required>
<button class="btn bg-blue-600 text-white md:col-span-2">Compute Difference</button></form></div>
<div class="card !p-0 overflow-x-auto"><table class="tbl w-full"><tr><th>Customer</th><th>Customer Car</th><th>DCC Car</th><th>Difference</th><th>Paid By</th><th>Status</th><th>Actions</th></tr>
@forelse($swaps as $s)<tr><td>{{ $s->customer->full_name ?? '' }}</td><td>{{ $s->customer_vehicle_desc }}</td><td>{{ $s->dcc_vehicle_desc }}</td><td class="font-bold">₦{{ number_format(abs($s->difference_kobo)/100,2) }}</td><td>{{ $s->difference_paid_by }}</td><td>{{ $s->status }}</td><td>@if($s->status === 'Under Review' && $s->payment_status === 'Pending')<div class="flex gap-3"><a href="{{ route('sales.swap-edit',$s) }}" class="text-amber-700 font-semibold">Edit</a><form method="POST" action="{{ route('sales.swap-destroy',$s) }}">@csrf @method('DELETE')<button class="text-red-700 font-semibold">Delete</button></form></div>@else<span class="text-xs text-slate-500">Locked</span>@endif</td></tr>
@empty<tr><td colspan="7" class="text-center text-slate-500 py-4">No swaps.</td></tr>@endforelse
</table></div><div class="mt-4">{{ $swaps->links() }}</div>
@endsection
