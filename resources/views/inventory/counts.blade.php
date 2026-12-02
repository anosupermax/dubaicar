@extends('layouts.app')
@section('title','Physical Counts')
@section('content')
<div class="flex items-center mb-4"><h1 class="text-xl font-black">🧮 Physical Counts (Saturdays)</h1><a href="{{ route('inventory.count-create') }}" class="btn bg-blue-600 text-white ml-auto">+ New Count</a></div>
<div class="card !p-0 overflow-x-auto"><table class="tbl w-full min-w-[640px]">
<tr><th>Date</th><th>Manager</th><th>Status</th><th>Accountant</th><th>Owner</th><th></th></tr>
@forelse($counts as $c)<tr><td>{{ $c->count_date }}</td><td>{{ $c->manager_on_duty }}</td><td>{{ $c->status }}</td><td class="text-xs">{{ $c->accountant_verification ? '✅' : '—' }}</td><td class="text-xs">{{ $c->owner_review ? '✅' : '—' }}</td><td><a href="{{ route('inventory.count-show',$c) }}" class="text-blue-700 font-semibold">Open →</a></td></tr>
@empty<tr><td colspan="6" class="text-center text-slate-500 py-6">No counts yet.</td></tr>@endforelse
</table></div><div class="mt-4">{{ $counts->links() }}</div>
@endsection
