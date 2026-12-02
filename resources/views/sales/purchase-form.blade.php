@extends('layouts.app')
@section('title', 'Edit Purchase Offer')
@section('content')
<h1 class="text-xl font-black mb-4">Edit Purchase Offer</h1>
<form method="POST" action="{{ route('sales.purchase-update', $purchase) }}" class="card grid md:grid-cols-2 gap-4">
  @csrf
  @method('PUT')
  <div><label class="lbl">Seller *</label><input name="seller_name" value="{{ old('seller_name', $purchase->seller_name) }}" class="input" required></div>
  <div><label class="lbl">Seller Phone</label><input name="seller_phone" value="{{ old('seller_phone', $purchase->seller_phone) }}" class="input"></div>
  <div><label class="lbl">Make *</label><input name="make" value="{{ old('make', $purchase->make) }}" class="input" required></div>
  <div><label class="lbl">Model *</label><input name="model" value="{{ old('model', $purchase->model) }}" class="input" required></div>
  <div><label class="lbl">Year</label><input name="year" type="number" value="{{ old('year', $purchase->year) }}" class="input"></div>
  <div><label class="lbl">VIN</label><input name="vin" value="{{ old('vin', $purchase->vin) }}" class="input"></div>
  <div><label class="lbl">Plate</label><input name="plate_number" value="{{ old('plate_number', $purchase->plate_number) }}" class="input"></div>
  <div><label class="lbl">Mileage</label><input name="mileage" value="{{ old('mileage', $purchase->mileage) }}" class="input"></div>
  <div><label class="lbl">Offer Price (₦) *</label><input name="offer_price" type="number" step="0.01" value="{{ old('offer_price', $purchase->offer_price_kobo / 100) }}" class="input" required></div>
  <div><label class="lbl">Agreed Price (₦)</label><input name="agreed_price" type="number" step="0.01" value="{{ old('agreed_price', $purchase->agreed_price_kobo / 100) }}" class="input"></div>
  <div class="md:col-span-2"><label class="lbl">Inspection Notes</label><textarea name="inspection_notes" class="input" rows="3">{{ old('inspection_notes', $purchase->inspection_notes) }}</textarea></div>
  <div class="md:col-span-2 flex gap-2"><button class="btn bg-blue-600 text-white">Save Changes</button><a href="{{ route('sales.purchases') }}" class="btn bg-slate-100">Cancel</a></div>
</form>
@endsection
