@extends('layouts.app')
@section('title','Disputes')
@section('content')
<div class="flex items-center mb-4"><h1 class="text-xl font-black">⚖️ Disputes</h1><a href="{{ route('disputes.create') }}" class="btn bg-slate-900 text-white ml-auto">+ Open Dispute</a></div>
<div class="card !p-0 overflow-x-auto"><table class="tbl w-full min-w-[680px]">
<tr><th>Dispute No</th><th>Customer</th><th>Status</th><th>Opened</th><th></th></tr>
@forelse($disputes as $d)<tr><td class="font-bold text-xs">{{ $d->dispute_number }}</td><td>{{ $d->customer->full_name ?? '—' }}</td><td>{{ $d->status }}</td><td class="text-xs">{{ $d->created_at->format('d M Y') }}</td><td><a href="{{ route('disputes.show',$d) }}" class="text-blue-700 font-semibold">Review →</a></td></tr>
@empty<tr><td colspan="5" class="text-center text-slate-500 py-6">No disputes.</td></tr>@endforelse
</table></div><div class="mt-4">{{ $disputes->links() }}</div>
@endsection
