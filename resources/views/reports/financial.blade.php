@extends('layouts.app')
@section('title','Financial Report')
@section('content')
@php $fmt = fn($k) => '₦'.number_format($k/100,2); @endphp
<h1 class="text-xl font-black mb-4">💰 Financial Report ({{ $data['from'] }} → {{ $data['to'] }})</h1>
<form method="GET" class="card mb-4 flex flex-wrap gap-2">
<select name="preset" class="input !w-40">@foreach(['today'=>'Today','yesterday'=>'Yesterday','this_week'=>'This Week','this_month'=>'This Month','last_month'=>'Last Month'] as $k=>$v)<option value="{{ $k }}" {{ request('preset','today')==$k?'selected':'' }}>{{ $v }}</option>@endforeach</select>
<button class="btn bg-black text-white">Apply</button><button name="export" value="csv" class="btn bg-green-600 text-white">Export CSV</button></form>
<div class="grid grid-cols-2 md:grid-cols-4 gap-3">
<div class="card"><p class="text-xs text-slate-500">Total Revenue ({{ $data['count'] }} txns)</p><p class="font-black text-green-700">{{ $fmt($data['total']) }}</p></div>
<div class="card"><p class="text-xs text-slate-500">60% Deposits</p><p class="font-black">{{ $fmt($data['deposit60']) }}</p></div>
<div class="card"><p class="text-xs text-slate-500">40% Collected</p><p class="font-black">{{ $fmt($data['balance40']) }}</p></div>
<div class="card"><p class="text-xs text-slate-500">Full Service</p><p class="font-black">{{ $fmt($data['full']) }}</p></div>
<div class="card"><p class="text-xs text-slate-500">Car Sales</p><p class="font-black">{{ $fmt($data['carSales']) }}</p></div>
<div class="card"><p class="text-xs text-slate-500">Cash / Transfer / POS</p><p class="font-bold text-sm">{{ $fmt($data['cash']) }} / {{ $fmt($data['transfer']) }} / {{ $fmt($data['pos']) }}</p></div>
<div class="card"><p class="text-xs text-slate-500">Expenses</p><p class="font-black text-red-600">{{ $fmt($data['expenses']) }}</p></div>
<div class="card"><p class="text-xs text-slate-500">Profit / Loss</p><p class="font-black {{ $data['profit']>=0?'text-green-700':'text-red-600' }}">{{ $fmt($data['profit']) }}</p></div>
</div>
@endsection
