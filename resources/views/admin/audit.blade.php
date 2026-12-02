@extends('layouts.app')
@section('title','Audit Logs')
@section('content')
<h1 class="text-xl font-black mb-4">📜 Audit Logs</h1>
<form method="GET" class="card mb-4 flex gap-2"><input name="search" value="{{ request('search') }}" class="input" placeholder="Search action / record type…"><button class="btn bg-black text-white">Search</button></form>
<div class="card !p-0 overflow-x-auto"><table class="tbl w-full min-w-[820px]">
<tr><th>Time</th><th>User</th><th>Action</th><th>Record</th><th>Reason</th><th>IP</th></tr>
@forelse($logs as $l)<tr><td class="text-xs">{{ $l->created_at->format('d M Y H:i') }}</td><td>{{ $l->user->name ?? 'System' }}</td><td class="font-semibold text-xs">{{ $l->action }}</td><td class="text-xs">{{ $l->record_type }} #{{ $l->record_id }}</td><td class="text-xs">{{ \Str::limit($l->reason ?? '—',60) }}</td><td class="text-xs">{{ $l->ip_address }}</td></tr>
@empty<tr><td colspan="6" class="text-center text-slate-500 py-6">No audit entries.</td></tr>@endforelse
</table></div><div class="mt-4">{{ $logs->links() }}</div>
@endsection
