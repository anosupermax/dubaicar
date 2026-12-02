@extends('layouts.app')
@section('title','Stock Movement')
@section('content')
<h1 class="text-xl font-black mb-4">📦 Stock Movement Ledger</h1>
<div class="card !p-0 overflow-x-auto"><table class="tbl w-full min-w-[720px]">
<tr><th>Date</th><th>Part</th><th>Type</th><th>Change</th><th>Before → After</th><th>Ref</th></tr>
@forelse($movements as $m)<tr><td class="text-xs">{{ $m->created_at->format('d M Y H:i') }}</td><td>{{ $m->part->name ?? '' }}</td><td><span class="badge bg-slate-100">{{ $m->type }}</span></td><td class="font-bold {{ $m->quantity_change>=0?'text-green-700':'text-red-600' }}">{{ $m->quantity_change>0?'+':'' }}{{ $m->quantity_change }}</td><td>{{ $m->quantity_before }} → {{ $m->quantity_after }}</td><td class="text-xs">{{ $m->reference ?? '—' }}</td></tr>
@empty<tr><td colspan="6" class="text-center text-slate-500 py-6">No movements yet. Stock is never edited directly — every change creates a movement row.</td></tr>@endforelse
</table></div><div class="mt-4">{{ $movements->links() }}</div>
@endsection
