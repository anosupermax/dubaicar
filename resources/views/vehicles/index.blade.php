@extends('layouts.app')
@section('title','Vehicles')
@section('content')
<div class="flex items-center gap-3 mb-4"><h1 class="text-xl font-black">🚙 Vehicles</h1><a href="{{ route('vehicles.create') }}" class="btn bg-blue-600 text-white ml-auto">+ Add Vehicle</a></div>
<form method="GET" class="card mb-4 flex gap-2"><input name="search" value="{{ request('search') }}" class="input" placeholder="Plate, VIN, make, model…"><button class="btn bg-black text-white">Search</button></form>
<div class="card !p-0 overflow-x-auto"><table class="tbl w-full min-w-[760px]">
<tr><th>Plate</th><th>Vehicle</th><th>VIN</th><th>Customer</th><th>60/40</th><th>Actions</th></tr>
@forelse($vehicles as $v)<tr><td class="font-bold">{{ $v->plate_number }}</td><td>{{ $v->make }} {{ $v->model }} ({{ $v->year }})</td><td class="text-xs">{{ $v->vin ?? '—' }}</td><td>{{ $v->customer->full_name ?? '' }}</td><td>@if($v->isEligibleFor6040())<span class="badge bg-green-100 text-green-700">Eligible</span>@else<span class="badge bg-slate-100 text-slate-500">—</span>@endif</td><td class="whitespace-nowrap"><div class="flex items-center gap-3"><a href="{{ route('vehicles.show',$v) }}" class="text-blue-700 font-semibold">View</a><a href="{{ route('vehicles.edit',$v) }}" class="text-amber-700 font-semibold">Edit</a><form method="POST" action="{{ route('vehicles.destroy',$v) }}">@csrf @method('DELETE')<button type="submit" class="text-red-700 font-semibold">Delete</button></form></div></td></tr>
@empty<tr><td colspan="6" class="text-center text-slate-500 py-6">No vehicles yet.</td></tr>@endforelse
</table></div><div class="mt-4">{{ $vehicles->links() }}</div>
@endsection
