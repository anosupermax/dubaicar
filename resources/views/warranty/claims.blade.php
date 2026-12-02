@extends('layouts.app')
@section('title','Warranty Claims')
@section('content')
<h1 class="text-xl font-black mb-4">Warranty Claims</h1>
<div class="card !p-0 overflow-x-auto"><table class="tbl w-full min-w-[720px]">
<tr><th>Warranty</th><th>Customer</th><th>Complaint</th><th>Cause</th><th>Status</th><th>Date</th></tr>
@forelse($claims as $c)<tr><td class="text-xs font-bold">{{ $c->warranty_number }}</td><td>{{ $c->customer->full_name ?? '' }}</td><td>{{ \Str::limit($c->complaint,60) }}</td><td>{{ $c->cause ?? '—' }}</td><td>{{ $c->status }}</td><td class="text-xs">{{ $c->created_at->format('d M Y') }}</td></tr>
@empty<tr><td colspan="6" class="text-center text-slate-500 py-6">No claims.</td></tr>@endforelse
</table></div><div class="mt-4">{{ $claims->links() }}</div>
@endsection
