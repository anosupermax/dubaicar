@extends('layouts.app')
@section('title','Tools')
@section('content')
<div class="flex items-center mb-4"><h1 class="text-xl font-black">🛠️ Tool Register</h1><span class="ml-3 text-xs text-slate-500">Checked today: <b>{{ $todayChecked }}</b> (daily check required)</span></div>
<div class="grid md:grid-cols-2 gap-4">
<div class="card"><p class="font-bold mb-2">Register Tool</p>
<form method="POST" action="{{ route('tools.store') }}" class="grid grid-cols-2 gap-2">@csrf<input name="tool_id" class="input" placeholder="Tool ID *" required><input name="name" class="input" placeholder="Name *" required><input name="condition" class="input" placeholder="Condition"><input name="assigned_to" class="input" placeholder="Assigned to"><input name="location" class="input" placeholder="Location"><select name="status" class="input"><option>Available</option><option>In Use</option><option>Damaged</option><option>Missing</option><option>Under Repair</option></select><button class="btn bg-blue-600 text-white col-span-2">Register</button></form></div>
<div class="card !p-0 overflow-x-auto"><table class="tbl w-full"><tr><th>ID</th><th>Tool</th><th>Status</th><th>Check</th><th>Actions</th></tr>
@forelse($tools as $t)<tr><td class="text-xs font-bold">{{ $t->tool_id }}</td><td>{{ $t->name }}<br><span class="text-xs text-slate-400">{{ $t->assigned_to }} • {{ $t->location }}</span></td><td><span class="badge {{ $t->status=='Available'?'bg-green-100 text-green-700':($t->status=='Missing'?'bg-red-100 text-red-700':'bg-amber-100 text-amber-800') }}">{{ $t->status }}</span></td>
<td><form method="POST" action="{{ route('tools.check',$t) }}" class="flex gap-1">@csrf<select name="status" class="input !py-1 !text-xs"><option>Available</option><option>In Use</option><option>Damaged</option><option>Missing</option><option>Under Repair</option></select><button class="btn bg-slate-900 text-white !py-1 !text-xs">✓</button></form></td>
<td class="whitespace-nowrap"><div class="flex items-center gap-2"><a href="{{ route('tools.edit',$t) }}" class="text-amber-700 font-semibold">Edit</a>@if($t->checks_count === 0)<form method="POST" action="{{ route('tools.destroy',$t) }}">@csrf @method('DELETE')<button class="text-red-700 font-semibold">Delete</button></form>@endif</div></td></tr>
@empty<tr><td colspan="5" class="text-center text-slate-500 py-4">No tools. Register scanners, gas machine, jacks…</td></tr>@endforelse
</table></div>
</div>
@endsection
