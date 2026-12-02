@extends('layouts.app')
@section('title','Return Jobs')
@section('content')
<div class="flex items-center mb-4"><h1 class="text-xl font-black">↩️ Return Jobs</h1><a href="{{ route('returns.create') }}" class="btn bg-amber-500 text-white ml-auto">+ Log Return</a></div>
<div class="card !p-0 overflow-x-auto"><table class="tbl w-full min-w-[780px]">
<tr><th>Return No</th><th>Original Job</th><th>Customer</th><th>Cause</th><th>Who Pays</th><th>Status</th><th></th></tr>
@forelse($returns as $r)<tr><td class="font-bold text-xs">{{ $r->return_number }}</td><td class="text-xs">{{ $r->originalJob->job_card_number ?? '' }}</td><td>{{ $r->customer->full_name ?? '' }}</td><td>{{ $r->cause ?? '—' }}</td><td>{{ $r->who_pays ?? '—' }}</td><td>{{ $r->status }}</td><td><a href="{{ route('returns.show',$r) }}" class="text-blue-700 font-semibold">Open →</a></td></tr>
@empty<tr><td colspan="7" class="text-center text-slate-500 py-6">No return jobs.</td></tr>@endforelse
</table></div><div class="mt-4">{{ $returns->links() }}</div>
@endsection
