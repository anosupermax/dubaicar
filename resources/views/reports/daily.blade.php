@extends('layouts.app')
@section('title','Daily Financial Report')
@section('content')
@php $fmt = fn($k) => '₦'.number_format($k/100,2); @endphp
<div class="flex items-center mb-4"><h1 class="text-xl font-black">Daily Financial Report</h1><form method="GET" class="ml-auto flex gap-2"><input type="date" name="date" value="{{ $data['date'] }}" class="input"><button class="btn bg-black text-white">View</button></form></div>
<div class="card max-w-2xl">
<div class="text-center"><img src="{{ asset('images/dcc-logo.png') }}" alt="Dubai Car Clinic logo" class="w-20 h-14 object-contain mx-auto"><p class="font-black">DUBAI CAR CLINIC LTD<br><span class="text-sm font-normal">DAILY FINANCIAL REPORT</span></p></div>
<p class="text-sm mt-2">Date: <b>{{ $data['date'] }}</b></p><hr class="my-2">
<p class="text-sm">Total Jobs: <b>{{ $data['jobs'] }}</b></p>
<p class="text-sm">60% Collected: <b class="text-green-700">{{ $fmt($data['deposit60']) }}</b></p>
<p class="text-sm">40% Collected: <b>{{ $fmt($data['balance40']) }}</b></p>
<p class="text-sm">Full Service Payments: <b>{{ $fmt($data['full']) }}</b></p>
<p class="text-sm">Car Sales: <b>{{ $fmt($data['carSales']) }}</b></p>
<p class="text-sm">Cash: <b>{{ $fmt($data['cash']) }}</b> • Transfer: <b>{{ $fmt($data['transfer']) }}</b> • POS: <b>{{ $fmt($data['pos']) }}</b></p>
<p class="text-sm">Expenses: <b class="text-red-600">{{ $fmt($data['expenses']) }}</b></p>
<p class="text-sm">Total Revenue: <b>{{ $fmt($data['total']) }}</b></p>
<p class="text-sm">Outstanding: <b class="text-amber-600">{{ $fmt($data['outstanding']) }}</b></p>
<hr class="my-2"><p class="text-xs text-slate-500">Accountant signature: ____________ &nbsp;&nbsp; Owner review: ____________</p>
</div>
@endsection
