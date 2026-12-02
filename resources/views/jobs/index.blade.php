@extends('layouts.app')
@section('title','Job Cards')
@section('content')
<div class="flex items-center gap-3 mb-4 flex-wrap"><h1 class="text-xl font-black">🧾 Job Cards</h1>
<form method="GET" class="flex gap-2 ml-auto"><input name="search" value="{{ request('search') }}" class="input !w-52" placeholder="Number / plate…"><select name="status" class="input !w-44"><option value="">All statuses</option>@foreach(\App\Models\JobCard::STATUSES as $st)<option {{ request('status')==$st?'selected':'' }}>{{ $st }}</option>@endforeach</select><button class="btn bg-black text-white">Filter</button></form>
<a href="{{ route('jobs.create') }}" class="btn bg-blue-600 text-white">+ New Job Card</a></div>
<div class="card !p-0 overflow-x-auto"><table class="tbl w-full min-w-[820px]">
<tr><th>Job No</th><th>Customer</th><th>Vehicle</th><th>Technician</th><th>Status</th><th>Balance</th><th>Actions</th></tr>
@forelse($jobs as $j)<tr><td class="font-bold text-xs">{{ $j->job_card_number }}</td><td>{{ $j->customer->full_name ?? '' }}</td><td>{{ $j->plate_number }}</td><td>{{ $j->technician->name ?? '—' }}</td>
<td><span class="badge {{ str_contains($j->status,'Progress')?'bg-blue-100 text-blue-700':(in_array($j->status,['Delivered'])?'bg-green-100 text-green-700':(in_array($j->status,['Cancelled'])?'bg-slate-200 text-slate-600':(str_contains($j->status,'Await')?'bg-yellow-100 text-yellow-800':'bg-slate-100 text-slate-600'))) }}">{{ $j->status }}</span></td>
<td>₦{{ number_format($j->balanceKobo()/100,2) }}</td><td class="whitespace-nowrap"><div class="flex items-center gap-3"><a href="{{ route('jobs.show',$j) }}" class="text-blue-700 font-semibold">Open</a><a href="{{ route('jobs.edit',$j) }}" class="text-amber-700 font-semibold">Edit</a><form method="POST" action="{{ route('jobs.destroy',$j) }}">@csrf @method('DELETE')<button type="submit" class="text-red-700 font-semibold">Delete</button></form></div></td></tr>
@empty<tr><td colspan="7" class="text-center text-slate-500 py-6">No job cards yet.</td></tr>@endforelse
</table></div><div class="mt-4">{{ $jobs->links() }}</div>
@endsection
