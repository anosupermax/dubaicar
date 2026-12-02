@extends('layouts.app')
@section('title','Warranty')
@section('content')
<div class="flex items-center mb-4"><h1 class="text-xl font-black">🛡️ Warranty</h1><a href="{{ route('warranty.create') }}" class="btn bg-green-600 text-white ml-auto">+ Activate Warranty</a><a href="{{ route('warranty.claims') }}" class="btn bg-slate-900 text-white">Claims</a></div>
<form method="GET" class="card mb-4 flex gap-2"><input name="search" value="{{ request('search') }}" class="input" placeholder="Warranty number…"><select name="status" class="input"><option value="">All</option>@foreach(['Active','Expired','Voided','Claimed'] as $st)<option {{ request('status')==$st?'selected':'' }}>{{ $st }}</option>@endforeach</select><button class="btn bg-black text-white">Filter</button></form>
<div class="card !p-0 overflow-x-auto"><table class="tbl w-full min-w-[760px]">
<tr><th>Warranty No</th><th>Customer</th><th>Vehicle</th><th>Component</th><th>Expiry</th><th>Status</th><th>Actions</th></tr>
@forelse($warranties as $w)<tr><td class="font-bold text-xs">{{ $w->warranty_number }}</td><td>{{ $w->customer->full_name ?? '' }}</td><td>{{ $w->vehicle->plate_number ?? '' }}</td><td>{{ $w->covered_component }}</td><td>{{ $w->expiry_date }}</td><td><span class="badge {{ $w->status=='Active'?'bg-green-100 text-green-700':'bg-slate-200 text-slate-600' }}">{{ $w->status }}</span></td><td><div class="flex flex-col gap-2"><a href="{{ route('warranty.show',$w) }}" class="text-blue-700 font-semibold">Open</a>@if($w->status === 'Active' && auth()->user()->role === 'owner')<form method="POST" action="{{ route('warranty.void',$w) }}" class="flex gap-1">@csrf<input name="reason" class="input !py-1 !text-xs" required minlength="5" placeholder="Reason to void"><button class="text-red-700 font-semibold">Void</button></form>@endif</div></td></tr>
@empty<tr><td colspan="7" class="text-center text-slate-500 py-6">No warranties yet.</td></tr>@endforelse
</table></div><div class="mt-4">{{ $warranties->links() }}</div>
@endsection
