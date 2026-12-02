@extends('layouts.app')
@section('title', $car->exists ? 'Edit Loan Car' : 'Add Loan Car')
@section('content')
<h1 class="text-xl font-black mb-4">{{ $car->exists ? 'Edit Loan Car Listing' : 'Add Car for Loan' }}</h1>

<form method="POST" action="{{ $car->exists ? route('admin.car-loans.update', $car) : route('admin.car-loans.store') }}" enctype="multipart/form-data" class="card grid md:grid-cols-3 gap-4">
  @csrf
  @if($car->exists) @method('PUT') @endif
  <div><label class="lbl" for="make">Make *</label><input id="make" name="make" value="{{ old('make', $car->make) }}" class="input" required></div>
  <div><label class="lbl" for="model">Model *</label><input id="model" name="model" value="{{ old('model', $car->model) }}" class="input" required></div>
  <div><label class="lbl" for="year">Year</label><input id="year" type="number" name="year" min="1950" max="{{ now()->year + 1 }}" value="{{ old('year', $car->year) }}" class="input"></div>
  <div><label class="lbl" for="color">Color</label><input id="color" name="color" value="{{ old('color', $car->color) }}" class="input"></div>
  <div><label class="lbl" for="mileage">Mileage</label><input id="mileage" name="mileage" value="{{ old('mileage', $car->mileage) }}" class="input"></div>
  <div><label class="lbl" for="price">Price (₦) *</label><input id="price" type="number" min="1" step="0.01" name="price" value="{{ old('price', $car->exists ? $car->price_kobo / 100 : '') }}" class="input" required></div>
  <div class="md:col-span-3">
    <label class="lbl" for="photo">Car photo {{ $car->exists ? '' : '*' }} (jpg, png or webp, max 5MB)</label>
    <input id="photo" type="file" name="photo" accept="image/jpeg,image/png,image/webp" class="input" {{ $car->exists ? '' : 'required' }}>
    @if($car->exists)
    <img src="{{ $car->display_image }}" alt="Current {{ $car->make }} {{ $car->model }} photo" class="mt-3 h-32 w-48 rounded-xl object-cover">
    @endif
  </div>
  <div class="md:col-span-3"><label class="lbl" for="description">Description</label><textarea id="description" name="description" class="input" rows="4">{{ old('description', $car->description) }}</textarea></div>
  <div class="md:col-span-3">
    <input type="hidden" name="is_active" value="0">
    <label class="inline-flex items-center gap-2 text-sm font-semibold">
      <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $car->exists ? $car->is_active : true))>
      Show this car on the public car-loan page
    </label>
  </div>
  <div class="md:col-span-3 flex gap-2">
    <button class="btn bg-blue-600 text-white">{{ $car->exists ? 'Save Changes' : 'Add Car' }}</button>
    <a href="{{ route('admin.car-loans.index') }}" class="btn bg-slate-100">Cancel</a>
  </div>
</form>
@endsection
