@extends('layouts.app')
@section('title','Workshop Daily Report')
@section('content')
<div class="flex items-center mb-4"><h1 class="text-xl font-black">📝 Workshop Daily Report</h1><form method="GET" class="ml-auto flex gap-2"><input type="date" name="date" value="{{ $data['date'] }}" class="input"><button class="btn bg-black text-white">View</button></form></div>
<div class="card max-w-2xl text-sm space-y-1">
<div class="text-center"><img src="{{ asset('images/dcc-logo.png') }}" alt="Dubai Car Clinic logo" class="w-20 h-14 object-contain mx-auto"><p class="font-black">DUBAI CAR CLINIC LTD<br><span class="font-normal">DAILY WORKSHOP REPORT</span></p></div>
<p>Date: <b>{{ $data['date'] }}</b> • Workshop Manager: <b>____________</b></p><hr>
<p>Cars Received: <b>{{ $data['received'] }}</b> • Cars In Workshop: <b>{{ $data['inWorkshop'] }}</b></p>
<p>Cars Completed: <b>{{ $data['completed'] }}</b> • Cars Delivered: <b>{{ $data['delivered'] }}</b></p>
<p>Cars Awaiting Parts: <b>{{ $data['awaitingParts'] }}</b> • Return Jobs: <b>{{ $data['returns'] }}</b> • Warranty Jobs: <b>{{ $data['warranty'] }}</b></p>
<p>Parts Used (units): <b>{{ abs($data['partsUsed']) }}</b></p>
<p>60% Payments: <b>₦{{ number_format($data['dep60']/100,2) }}</b> • 40% Payments: <b>₦{{ number_format($data['bal40']/100,2) }}</b></p>
<hr><p>Manager Notes: _______________________________</p><p class="text-xs text-slate-500">Workshop Manager Signature: ____________ &nbsp;&nbsp; Owner Review: ____________</p>
</div>
@endsection
