@extends('layouts.app')
@section('title','Parts Inventory')
@section('content')
<div class="flex items-center gap-2 mb-4 flex-wrap"><h1 class="text-xl font-black">⚙️ Parts</h1>
<form method="GET" class="flex gap-2 ml-auto"><input name="search" value="{{ request('search') }}" class="input !w-44" placeholder="Search parts…"><label class="text-xs flex items-center gap-1"><input type="checkbox" name="low" value="1" {{ request('low')?'checked':'' }}> Low only</label><button class="btn bg-black text-white">Go</button></form>
<a href="{{ route('inventory.part-create') }}" class="btn bg-blue-600 text-white">+ Add Part</a></div>
<div class="card !p-0 overflow-x-auto"><table class="tbl w-full min-w-[860px]">
<tr><th>Part</th><th>Number</th><th>Qty</th><th>Reorder</th><th>Status</th><th>Cost</th><th>Sell</th><th></th></tr>
@forelse($parts as $p)<tr><td class="font-semibold">{{ $p->name }} @if($p->is_high_risk)<span class="badge bg-red-100 text-red-700">HIGH-RISK</span>@endif<br><span class="text-xs text-slate-400">{{ $p->vehicle_make }} {{ $p->vehicle_model }} • {{ $p->location }}</span></td>
<td class="text-xs">{{ $p->part_number ?? '—' }}</td><td class="font-black">{{ $p->quantity }}</td><td>{{ $p->reorder_level }}</td>
<td><span class="badge {{ $p->stock_status=='In Stock'?'bg-green-100 text-green-700':($p->stock_status=='Low Stock'?'bg-amber-100 text-amber-800':'bg-red-100 text-red-700') }}">{{ $p->stock_status }}</span></td>
<td>₦{{ number_format($p->cost_price_kobo/100,2) }}</td><td>₦{{ number_format($p->selling_price_kobo/100,2) }}</td>
<td class="whitespace-nowrap"><div class="flex items-center gap-3"><a href="{{ route('inventory.part-edit',$p) }}" class="text-blue-700 font-semibold">Edit</a><form method="POST" action="{{ route('inventory.part-destroy',$p) }}">@csrf @method('DELETE')<button type="submit" class="text-red-700 font-semibold">Delete</button></form></div>
<form method="POST" action="{{ route('inventory.move',$p) }}" class="flex gap-1 mt-1">@csrf<select name="type" class="input !w-32 !py-1 !text-xs"><option>Purchase</option><option>Usage</option><option>Return</option><option>Damage</option><option>Adjustment-In</option><option>Adjustment-Out</option></select><input name="quantity" type="number" min="1" value="1" class="input !w-16 !py-1"><input name="reason" class="input !w-28 !py-1 !text-xs" placeholder="Reason*"><button class="btn bg-slate-900 text-white !py-1 !text-xs">Go</button></form></td></tr>
@empty<tr><td colspan="8" class="text-center text-slate-500 py-6">No parts yet.</td></tr>@endforelse
</table></div><div class="mt-4">{{ $parts->links() }}</div>
@endsection
