@extends('layouts.app')
@section('title', $v->exists ? 'Edit Vehicle Listing' : 'List Vehicle')
@section('content')
<h1 class="text-xl font-black mb-4">{{ $v->exists ? 'Edit Vehicle Listing' : 'List Vehicle for Sale' }}</h1>
<form method="POST" action="{{ $v->exists ? route('sales.vehicle-update',$v) : route('sales.vehicle-store') }}" enctype="multipart/form-data" class="card grid md:grid-cols-3 gap-4">
@csrf @if($v->exists) @method('PUT') @endif
<div><label class="lbl">Make *</label><input name="make" value="{{ old('make',$v->make) }}" class="input" required></div>
<div><label class="lbl">Model *</label><input name="model" value="{{ old('model',$v->model) }}" class="input" required></div>
<div><label class="lbl">Year</label><input type="number" name="year" value="{{ old('year',$v->year) }}" class="input"></div>
<div><label class="lbl">VIN</label><input name="vin" value="{{ old('vin',$v->vin) }}" class="input"></div>
<div><label class="lbl">Plate</label><input name="plate_number" value="{{ old('plate_number',$v->plate_number) }}" class="input"></div>
<div><label class="lbl">Color</label><input name="color" value="{{ old('color',$v->color) }}" class="input"></div>
<div><label class="lbl">Mileage</label><input name="mileage" value="{{ old('mileage',$v->mileage) }}" class="input"></div>
<div><label class="lbl">Listing Photo (jpg/png/webp, max 5MB)</label><input type="file" name="photo" accept="image/*" class="input"></div>
<div><label class="lbl">Price (₦) *</label><input type="number" step="0.01" name="price" value="{{ old('price',$v->exists ? $v->price_kobo / 100 : '') }}" class="input" required></div>
<div class="md:col-span-3 border-t border-slate-200 pt-4"><h2 class="font-bold">Car Owner Details (optional)</h2></div>
<div><label class="lbl">Owner Full Name</label><input name="owner_full_name" value="{{ old('owner_full_name',$v->owner_full_name) }}" class="input" autocomplete="name"></div>
<div><label class="lbl">Owner Phone Number</label><input name="owner_phone" type="tel" value="{{ old('owner_phone',$v->owner_phone) }}" class="input" autocomplete="tel"></div>
<div><label class="lbl">Owner Address</label><textarea name="owner_address" class="input" rows="2" autocomplete="street-address">{{ old('owner_address',$v->owner_address) }}</textarea></div>
<div class="md:col-span-3"><label class="lbl">Description</label><textarea name="description" class="input" rows="3">{{ old('description',$v->description) }}</textarea></div>
<div class="md:col-span-3 flex gap-2"><button class="btn bg-blue-600 text-white">{{ $v->exists ? 'Save Changes' : 'List Vehicle' }}</button>@if($v->exists)<a href="{{ route('sales.vehicle-show',$v) }}" class="btn bg-slate-100">Cancel</a>@endif</div>
</form>
@endsection
