@extends('layouts.app')
@section('title', $vehicle->stock_number)
@section('content')
<h1 class="text-xl font-black mb-1">{{ $vehicle->make }} {{ $vehicle->model }} — ₦{{ number_format($vehicle->price_kobo/100,2) }}</h1>
<p class="text-sm text-slate-500 mb-4">{{ $vehicle->stock_number }} • Status: <b>{{ $vehicle->sale_status }}</b> • Payment: {{ $vehicle->payment_status }}</p>
<img src="{{ $vehicle->display_image }}" alt="{{ $vehicle->make }} {{ $vehicle->model }}" class="rounded-2xl w-full h-72 object-cover mb-4 border">
@if($vehicle->owner_full_name || $vehicle->owner_phone || $vehicle->owner_address)
<div class="card mb-4"><h2 class="font-bold mb-2">Car Owner Details</h2>
<p><b>Full name:</b> {{ $vehicle->owner_full_name ?: '—' }}</p>
<p><b>Phone:</b> {{ $vehicle->owner_phone ?: '—' }}</p>
<p><b>Address:</b> {{ $vehicle->owner_address ?: '—' }}</p></div>
@endif
@if($vehicle->sale_status !== 'Sold')
<div class="card"><p class="font-bold mb-2">Record Sale</p>
<form method="POST" action="{{ route('sales.sell',$vehicle) }}" class="grid md:grid-cols-2 gap-2">@csrf
<select name="buyer_customer_id" class="input"><option value="">Walk-in buyer</option>@foreach(\App\Models\Customer::orderBy('full_name')->get() as $c)<option value="{{ $c->id }}">{{ $c->full_name }}</option>@endforeach</select>
<input name="buyer_name" class="input" placeholder="Buyer name *" required><input name="buyer_phone" class="input" placeholder="Buyer phone *" required><input name="sale_price" type="number" step="0.01" class="input" placeholder="Sale price ₦ *" required>
<button class="btn bg-green-600 text-white md:col-span-2">Confirm Sale</button></form></div>
@else
<div class="card"><p class="text-sm">Buyer: <b>{{ $vehicle->buyer_name }}</b> ({{ $vehicle->buyer_phone }}) • Sold: {{ $vehicle->sale_date }} • Price: <b>₦{{ number_format($vehicle->sale_price_kobo/100,2) }}</b></p>
<a href="{{ route('payments.create',['vehicle_sale_id'=>$vehicle->id,'payment_type'=>'Car Sale']) }}" class="btn bg-green-600 text-white mt-2">+ Record Car Payment</a></div>
@endif
@endsection
