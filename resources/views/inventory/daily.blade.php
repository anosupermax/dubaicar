@extends('layouts.app')
@section('title','Daily Inventory Report')
@section('content')
<div class="flex items-center mb-4"><h1 class="text-xl font-black">📋 Daily Inventory Report</h1><form method="GET" class="ml-auto flex gap-2"><input type="date" name="date" value="{{ $date }}" class="input"><button class="btn bg-black text-white">View</button></form></div>
<div class="card mb-3 text-sm">DATE: <b>{{ $date }}</b> • MANAGER ON DUTY: <b>________________</b></div>
<div class="card !p-0 overflow-x-auto"><table class="tbl w-full min-w-[820px]">
<tr><th>Item Name</th><th>Opening</th><th>Bought Today</th><th>Used Today</th><th>Job Card No</th><th>Closing</th><th>Need To Order</th></tr>
@foreach($rows as $r)<tr><td class="font-semibold">{{ $r['name'] }}</td><td>{{ $r['opening'] }}</td><td class="text-green-700">{{ $r['bought'] }}</td><td class="text-red-600">{{ $r['used'] }}</td><td class="text-xs">{{ $r['jobs'] ?: '—' }}</td><td class="font-black">{{ $r['closing'] }}</td><td>{{ $r['reorder'] }}</td></tr>@endforeach
</table></div>
<p class="text-xs text-slate-500 mt-2">Closing = Opening + Bought − Used ± Adjustments (computed from movement ledger).</p>
@endsection
