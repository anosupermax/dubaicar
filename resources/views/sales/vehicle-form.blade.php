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
<div><label class="lbl">Price (₦) *</label><input type="number" step="0.01" name="price" value="{{ old('price',$v->exists ? $v->price_kobo / 100 : '') }}" class="input" required></div>
<div class="md:col-span-3">
  <p class="lbl">Vehicle Photos (up to 20 images, 5MB each)</p>
  <input id="vehicle-photos" type="file" name="photos[]" accept="image/jpeg,image/png,image/webp" multiple class="sr-only" data-vehicle-photo-input>
  <div data-photo-dropzone role="button" tabindex="0" aria-label="Add vehicle photos" class="rounded-xl border-2 border-dashed border-slate-300 p-6 text-center cursor-pointer hover:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500">
    <p class="font-semibold">Drag and drop photos here</p>
    <p class="text-sm text-slate-500 mt-1">or click to choose multiple images. You can add more photos before saving.</p>
  </div>
  <p data-photo-feedback aria-live="polite" class="mt-2 text-sm text-slate-500">Each image must be JPG, PNG, or WebP. Remove any photo using its Remove button.</p>
  <div data-photo-previews class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3 mt-4">
    @foreach($v->stored_image_paths as $index => $path)
      <div data-existing-photo class="relative rounded-lg border border-slate-200 p-2">
        <img src="{{ $v->display_images[$index] }}" alt="Current vehicle photo {{ $index + 1 }}" class="w-full h-28 rounded object-cover">
        <input type="hidden" name="existing_images[]" value="{{ $path }}">
        <button type="button" data-remove-existing-photo class="mt-2 w-full rounded bg-red-100 px-2 py-1 text-sm font-semibold text-red-700">Remove</button>
      </div>
    @endforeach
  </div>
</div>
<div class="md:col-span-3 border-t border-slate-200 pt-4"><h2 class="font-bold">Car Owner Details (optional)</h2></div>
<div><label class="lbl">Owner Full Name</label><input name="owner_full_name" value="{{ old('owner_full_name',$v->owner_full_name) }}" class="input" autocomplete="name"></div>
<div><label class="lbl">Owner Phone Number</label><input name="owner_phone" type="tel" value="{{ old('owner_phone',$v->owner_phone) }}" class="input" autocomplete="tel"></div>
<div><label class="lbl">Owner Address</label><textarea name="owner_address" class="input" rows="2" autocomplete="street-address">{{ old('owner_address',$v->owner_address) }}</textarea></div>
<div class="md:col-span-3"><label class="lbl">Description</label><textarea name="description" class="input" rows="3">{{ old('description',$v->description) }}</textarea></div>
<div class="md:col-span-3 flex gap-2"><button class="btn bg-blue-600 text-white">{{ $v->exists ? 'Save Changes' : 'List Vehicle' }}</button>@if($v->exists)<a href="{{ route('sales.vehicle-show',$v) }}" class="btn bg-slate-100">Cancel</a>@endif</div>
</form>
@endsection
@push('scripts')
<script>
(() => {
  const input = document.querySelector('[data-vehicle-photo-input]');
  const dropzone = document.querySelector('[data-photo-dropzone]');
  const previews = document.querySelector('[data-photo-previews]');
  const feedback = document.querySelector('[data-photo-feedback]');
  if (!input || !dropzone || !previews || !feedback) return;

  const selectedFiles = [];
  const existingCount = () => previews.querySelectorAll('[data-existing-photo]').length;

  const renderSelectedFiles = () => {
    previews.querySelectorAll('[data-new-photo]').forEach((preview) => {
      URL.revokeObjectURL(preview.querySelector('img').src);
      preview.remove();
    });

    selectedFiles.forEach((file, index) => {
      const preview = document.createElement('div');
      preview.dataset.newPhoto = '';
      preview.className = 'relative rounded-lg border border-slate-200 p-2';

      const image = document.createElement('img');
      image.src = URL.createObjectURL(file);
      image.alt = `New vehicle photo ${index + 1}`;
      image.className = 'w-full h-28 rounded object-cover';

      const removeButton = document.createElement('button');
      removeButton.type = 'button';
      removeButton.textContent = 'Remove';
      removeButton.className = 'mt-2 w-full rounded bg-red-100 px-2 py-1 text-sm font-semibold text-red-700';
      removeButton.addEventListener('click', () => {
        URL.revokeObjectURL(image.src);
        selectedFiles.splice(index, 1);
        syncFiles();
      });

      preview.append(image, removeButton);
      previews.append(preview);
    });
  };

  const syncFiles = () => {
    const transfer = new DataTransfer();
    selectedFiles.forEach((file) => transfer.items.add(file));
    input.files = transfer.files;
    renderSelectedFiles();
    feedback.textContent = `${existingCount() + selectedFiles.length} of 20 images selected.`;
  };

  const addFiles = (files) => {
    let rejected = false;
    Array.from(files).forEach((file) => {
      const duplicate = selectedFiles.some((selected) => selected.name === file.name
        && selected.size === file.size
        && selected.lastModified === file.lastModified);
      if (duplicate) return;
      if (!file.type.startsWith('image/') || existingCount() + selectedFiles.length >= 20) {
        rejected = true;
        return;
      }
      selectedFiles.push(file);
    });

    syncFiles();
    if (rejected) feedback.textContent = 'Only image files are accepted, with a maximum of 20 images per listing.';
  };

  dropzone.addEventListener('click', () => input.click());
  dropzone.addEventListener('keydown', (event) => {
    if (event.key === 'Enter' || event.key === ' ') {
      event.preventDefault();
      input.click();
    }
  });
  input.addEventListener('change', () => addFiles(input.files));

  ['dragenter', 'dragover'].forEach((eventName) => {
    dropzone.addEventListener(eventName, (event) => {
      event.preventDefault();
      dropzone.classList.add('border-blue-500', 'bg-blue-50');
    });
  });
  ['dragleave', 'drop'].forEach((eventName) => {
    dropzone.addEventListener(eventName, (event) => {
      event.preventDefault();
      dropzone.classList.remove('border-blue-500', 'bg-blue-50');
    });
  });
  dropzone.addEventListener('drop', (event) => addFiles(event.dataTransfer.files));

  previews.addEventListener('click', (event) => {
    const button = event.target.closest('[data-remove-existing-photo]');
    if (!button) return;
    button.closest('[data-existing-photo]').remove();
    feedback.textContent = `${existingCount() + selectedFiles.length} of 20 images selected.`;
  });
})();
</script>
@endpush
