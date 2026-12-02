@extends('layouts.app')
@section('title','Workshop Report')
@section('content')
<h1 class="text-xl font-black mb-4">🏭 Workshop Report ({{ $data['from'] }} → {{ $data['to'] }})</h1>
<form method="GET" class="card mb-4 flex gap-2"><select name="preset" class="input !w-40">@foreach(['today'=>'Today','yesterday'=>'Yesterday','this_week'=>'This Week','this_month'=>'This Month','last_month'=>'Last Month'] as $k=>$v)<option value="{{ $k }}" {{ request('preset','today')==$k?'selected':'' }}>{{ $v }}</option>@endforeach</select><button class="btn bg-black text-white">Apply</button></form>
<div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-4">
<div class="card"><p class="text-xs text-slate-500">Received</p><p class="text-xl font-black">{{ $data['received'] }}</p></div>
<div class="card"><p class="text-xs text-slate-500">Completed</p><p class="text-xl font-black text-green-700">{{ $data['completed'] }}</p></div>
<div class="card"><p class="text-xs text-slate-500">Pending</p><p class="text-xl font-black text-amber-600">{{ $data['pending'] }}</p></div>
<div class="card"><p class="text-xs text-slate-500">Returns</p><p class="text-xl font-black text-red-600">{{ $data['returns'] }}</p></div>
<div class="card"><p class="text-xs text-slate-500">Warranty Claims</p><p class="text-xl font-black">{{ $data['warranty'] }}</p></div>
</div>
<div class="card"><p class="font-bold mb-2">By Status / Technician</p>
@foreach($data['byStatus'] as $st=>$c)<p class="text-sm">{{ $st }}: <b>{{ $c }}</b></p>@endforeach</div>
@endsection
