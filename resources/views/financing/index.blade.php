@extends('layouts.app')
@section('title','60/40 Financing')
@section('content')
<div class="flex items-center mb-4"><h1 class="text-xl font-black">📑 60/40 Service Now, Pay Later</h1><a href="{{ route('financing.create') }}" class="btn bg-blue-600 text-white ml-auto">+ New Application</a></div>
<form method="GET" class="card mb-4 flex gap-2"><input name="search" value="{{ request('search') }}" class="input" placeholder="Agreement number…"><select name="status" class="input"><option value="">All</option>@foreach(['Pending Approval','Approved','Active','Deposit Paid','Completed','Rejected','Defaulted'] as $st)<option {{ request('status')==$st?'selected':'' }}>{{ $st }}</option>@endforeach</select><button class="btn bg-black text-white">Filter</button></form>
<div class="card !p-0 overflow-x-auto"><table class="tbl w-full min-w-[820px]">
<tr><th>Agreement</th><th>Customer</th><th>Vehicle</th><th>Total</th><th>60% Deposit</th><th>40% Balance</th><th>Status</th><th></th></tr>
@forelse($agreements as $a)<tr><td class="font-bold text-xs">{{ $a->agreement_number }}</td><td>{{ $a->customer->full_name ?? '' }}</td><td>{{ $a->vehicle->plate_number ?? '' }}</td><td>₦{{ number_format($a->total_cost_kobo/100,2) }}</td><td class="text-green-700 font-semibold">₦{{ number_format($a->deposit_kobo/100,2) }}</td><td class="text-amber-600 font-semibold">₦{{ number_format($a->balance_kobo/100,2) }}</td><td><span class="badge bg-blue-100 text-blue-700">{{ $a->status }}</span></td><td><a href="{{ route('financing.show',$a) }}" class="text-blue-700 font-semibold">Open →</a></td></tr>
@empty<tr><td colspan="8" class="text-center text-slate-500 py-6">No financing agreements yet.</td></tr>@endforelse
</table></div><div class="mt-4">{{ $agreements->links() }}</div>
@endsection
