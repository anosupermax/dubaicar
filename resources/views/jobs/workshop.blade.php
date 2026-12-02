@extends('layouts.app')
@section('title','Cars in Workshop')
@section('content')
<h1 class="text-xl font-black mb-4">🚗 Cars Currently in Workshop ({{ $jobs->total() }})</h1>
<div class="card !p-0 overflow-x-auto"><table class="tbl w-full min-w-[760px]">
<tr><th>Job No</th><th>Plate</th><th>Customer</th><th>Technician</th><th>Status</th><th>Date In</th><th></th></tr>
@forelse($jobs as $j)<tr><td class="font-bold text-xs">{{ $j->job_card_number }}</td><td class="font-bold">{{ $j->plate_number }}</td><td>{{ $j->customer->full_name ?? '' }}</td><td>{{ $j->technician->name ?? '—' }}</td><td><span class="badge bg-blue-100 text-blue-700">{{ $j->status }}</span></td><td>{{ $j->date_in }}</td><td><a href="{{ route('jobs.show',$j) }}" class="text-blue-700 font-semibold">Open →</a></td></tr>
@empty<tr><td colspan="7" class="text-center text-slate-500 py-6">Workshop is empty. 🎉</td></tr>@endforelse
</table></div><div class="mt-4">{{ $jobs->links() }}</div>
@endsection
