@extends('layouts.app')
@section('title', isset($inspectionLetter) ? 'Edit Inspection Letter' : 'New Inspection Letter')
@section('content')
<div class="mb-4">
  <a href="{{ isset($inspectionLetter) ? route('admin.inspection-letters.show',$inspectionLetter) : route('admin.inspection-letters.index') }}" class="text-sm text-blue-700">← Inspection Letters</a>
  <h1 class="text-xl font-black mt-2">{{ isset($inspectionLetter) ? 'Edit Car Inspection Letter' : 'New Car Inspection Letter' }}</h1>
  <p class="text-sm text-slate-500">Enter the vehicle and customer details, then save and print the letter.</p>
</div>
<form method="POST" action="{{ isset($inspectionLetter) ? route('admin.inspection-letters.update',$inspectionLetter) : route('admin.inspection-letters.store') }}" enctype="multipart/form-data" class="space-y-5">
  @csrf
  @if(isset($inspectionLetter)) @method('PUT') @endif
  <section class="card">
    <h2 class="font-bold text-lg mb-4">Vehicle and customer details</h2>
    <div class="grid md:grid-cols-2 gap-4">
      <div><label class="lbl">Car name *</label><input name="car_name" value="{{ old('car_name',$inspectionLetter->car_name ?? '') }}" class="input" required maxlength="255"></div>
      <div><label class="lbl">VIN</label><input name="vin" value="{{ old('vin',$inspectionLetter->vin ?? '') }}" class="input" maxlength="100"></div>
      <div><label class="lbl">Rating *</label><input name="rating" value="{{ old('rating',$inspectionLetter->rating ?? '') }}" class="input" placeholder="e.g. 4.5 / 5" required maxlength="100"></div>
      <div><label class="lbl">Car price (₦) *</label><input name="car_price" type="number" min="0" step="0.01" value="{{ old('car_price',$inspectionLetter->car_price ?? '') }}" class="input" required></div>
      <div><label class="lbl">Customer name *</label><input name="customer_name" value="{{ old('customer_name',$inspectionLetter->customer_name ?? '') }}" class="input" required maxlength="255"></div>
      <div><label class="lbl">Phone *</label><input name="customer_phone" type="tel" value="{{ old('customer_phone',$inspectionLetter->customer_phone ?? '') }}" class="input" required maxlength="30"></div>
      <div class="md:col-span-2"><label class="lbl">Email</label><input name="customer_email" type="email" value="{{ old('customer_email',$inspectionLetter->customer_email ?? '') }}" class="input" maxlength="255"></div>
    </div>
  </section>
  <section class="card">
    <h2 class="font-bold text-lg mb-1">Picture of the car {{ isset($inspectionLetter) ? '' : '*' }}</h2>
    <p class="text-sm text-slate-500 mb-3">{{ isset($inspectionLetter) ? 'The current photo will be kept unless you choose a replacement.' : 'The image appears at the top of the printed letter.' }} JPG, PNG, or WebP up to 5 MB.</p>
    @if(isset($inspectionLetter))
    <div class="mb-3 flex items-center gap-3 rounded-lg border border-slate-200 p-3">
      <img src="{{ route('admin.inspection-letters.photo',$inspectionLetter) }}" alt="Current car photo" class="w-40 h-28 object-cover rounded border border-slate-200">
      <p class="text-sm text-slate-600">Current saved photo</p>
    </div>
    @endif
    <input id="car-photo-input" name="car_photo" type="file" accept="image/jpeg,image/png,image/webp" class="sr-only" {{ isset($inspectionLetter) ? '' : 'required' }}>
    <div id="car-photo-dropzone" role="button" tabindex="0" aria-label="Add the car picture by dropping a file here or browsing" class="rounded-xl border-2 border-dashed border-slate-300 bg-slate-50 p-6 text-center cursor-pointer transition hover:border-blue-400 hover:bg-blue-50">
      <p class="font-semibold text-slate-700">Drop the car picture here, or <span class="text-blue-700 underline">browse files</span></p>
    </div>
    <p id="car-photo-status" role="status" aria-live="polite" class="text-sm text-slate-600 mt-2">{{ isset($inspectionLetter) ? 'No replacement selected; the current photo will be kept.' : 'No car picture selected.' }}</p>
    <div id="car-photo-preview" class="hidden mt-3 flex items-center gap-3 rounded-lg border border-slate-200 p-3">
      <img id="car-photo-image" alt="Car photo preview" class="w-40 h-28 object-cover rounded border border-slate-200">
      <div class="min-w-0"><p id="car-photo-name" class="text-sm font-semibold truncate"></p><button id="remove-car-photo" type="button" class="text-sm text-red-700 font-semibold mt-2 hover:underline">Remove photo</button></div>
    </div>
  </section>
  <div class="flex gap-2 justify-end"><a href="{{ isset($inspectionLetter) ? route('admin.inspection-letters.show',$inspectionLetter) : route('admin.inspection-letters.index') }}" class="btn bg-slate-200 text-slate-800">Cancel</a><button class="btn bg-blue-600 text-white">{{ isset($inspectionLetter) ? 'Update Inspection Letter' : 'Save Inspection Letter' }}</button></div>
</form>
@endsection
@push('scripts')
<script>
const carPhotoInput = document.getElementById('car-photo-input');
const carPhotoDropzone = document.getElementById('car-photo-dropzone');
const carPhotoPreview = document.getElementById('car-photo-preview');
const carPhotoImage = document.getElementById('car-photo-image');
const carPhotoName = document.getElementById('car-photo-name');
const carPhotoStatus = document.getElementById('car-photo-status');
let carPhotoUrl = null;

function clearCarPhoto(message) {
  carPhotoInput.value = '';
  carPhotoImage.removeAttribute('src');
  carPhotoPreview.classList.add('hidden');
  carPhotoStatus.textContent = message;
  if (carPhotoUrl) URL.revokeObjectURL(carPhotoUrl);
  carPhotoUrl = null;
}

carPhotoDropzone.addEventListener('click', () => carPhotoInput.click());
carPhotoDropzone.addEventListener('keydown', (event) => {
  if (event.key === 'Enter' || event.key === ' ') {
    event.preventDefault();
    carPhotoInput.click();
  }
});
carPhotoDropzone.addEventListener('dragover', (event) => {
  event.preventDefault();
  carPhotoDropzone.classList.add('border-blue-500', 'bg-blue-50');
});
carPhotoDropzone.addEventListener('dragleave', () => carPhotoDropzone.classList.remove('border-blue-500', 'bg-blue-50'));
carPhotoDropzone.addEventListener('drop', (event) => {
  event.preventDefault();
  carPhotoDropzone.classList.remove('border-blue-500', 'bg-blue-50');
  if (event.dataTransfer.files.length) {
    carPhotoInput.files = event.dataTransfer.files;
    carPhotoInput.dispatchEvent(new Event('change'));
  }
});
carPhotoInput.addEventListener('change', () => {
  const file = carPhotoInput.files[0];
  if (!file) return;
  if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type) || file.size > 5 * 1024 * 1024) {
    clearCarPhoto('Choose a JPG, PNG, or WebP image no larger than 5 MB.');
    return;
  }
  if (carPhotoUrl) URL.revokeObjectURL(carPhotoUrl);
  carPhotoUrl = URL.createObjectURL(file);
  carPhotoImage.src = carPhotoUrl;
  carPhotoName.textContent = file.name;
  carPhotoStatus.textContent = 'Photo selected.';
  carPhotoPreview.classList.remove('hidden');
});
document.getElementById('remove-car-photo').addEventListener('click', () => clearCarPhoto('Replacement removed. The saved photo will be kept.'));
</script>
@endpush
