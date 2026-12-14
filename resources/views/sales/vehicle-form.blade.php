@extends('layouts.app')
@section('title', $v->exists ? 'Edit Car Listing' : 'Add Car')
@section('content')
<h1 class="text-xl font-black mb-4">{{ $v->exists ? 'Edit Car Listing' : 'Add Car for Sale' }}</h1>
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
  @php($currentCover = $v->stored_image_paths[0] ?? null)
  <p data-photo-feedback aria-live="polite" class="mt-2 text-sm text-slate-500">Each image must be JPG, PNG, or WebP. Remove any photo using its Remove button. Select Cover beside a photo to save it as the default immediately; the page will refresh when it is done.</p>
  <div data-photo-previews class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3 mt-4">
    @foreach($v->stored_image_paths as $index => $path)
      <div data-existing-photo data-cover-path="{{ $path }}" class="relative rounded-lg border border-slate-200 p-2">
        <span data-cover-badge class="absolute left-2 top-2 {{ $path === $currentCover ? '' : 'hidden' }} rounded-full bg-blue-600 px-2 py-0.5 text-xs font-bold text-white">Cover</span>
        <img src="{{ $v->display_images[$index] }}" alt="Current vehicle photo {{ $index + 1 }}" class="w-full h-28 rounded object-cover">
        <input type="hidden" name="existing_images[]" value="{{ $path }}">
        <label class="mt-2 flex w-full cursor-pointer items-center justify-center gap-2 rounded bg-blue-100 px-2 py-1 text-sm font-semibold text-blue-700">
          <input type="radio" name="cover_image" value="existing:{{ $path }}" class="h-4 w-4 accent-blue-600" @checked($path === $currentCover)>
          Cover
        </label>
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
<div class="md:col-span-3 flex gap-2"><button class="btn bg-blue-600 text-white">{{ $v->exists ? 'Save Changes' : 'Add Car' }}</button>@if($v->exists)<a href="{{ route('sales.vehicle-show',$v) }}" class="btn bg-slate-100">Cancel</a>@endif</div>
@if($v->exists)<button type="submit" name="auto_cover_update" value="1" data-auto-cover-submit class="sr-only" tabindex="-1" aria-hidden="true">Save selected cover</button>@endif
</form>
@if(session('cover_image_updated'))
<div data-cover-success-modal class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4" role="dialog" aria-modal="true" aria-labelledby="cover-success-title">
  <div class="w-full max-w-md rounded-2xl bg-white p-6 text-center shadow-xl">
    <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-full bg-green-100 text-2xl text-green-700" aria-hidden="true">✓</div>
    <h2 id="cover-success-title" class="text-lg font-black">Cover image updated</h2>
    <p class="mt-2 text-sm text-slate-600">This photo is now the default cover image. This page will refresh shortly.</p>
    <button type="button" data-cover-success-refresh class="btn mt-5 bg-blue-600 text-white">Refresh now</button>
  </div>
</div>
@endif
@endsection
@push('scripts')
<script>
(() => {
  const input = document.querySelector('[data-vehicle-photo-input]');
  const dropzone = document.querySelector('[data-photo-dropzone]');
  const previews = document.querySelector('[data-photo-previews]');
  const feedback = document.querySelector('[data-photo-feedback]');
  const form = input?.closest('form');
  const autoCoverSubmit = form?.querySelector('[data-auto-cover-submit]');
  if (!input || !dropzone || !previews || !feedback || !form) return;

  const selectedFiles = [];
  let coverExistingPath = null;
  let coverNewFile = null;

  const existingCards = () => Array.from(previews.querySelectorAll('[data-existing-photo]'));
  const existingCount = () => existingCards().length;
  const checkedRadio = previews.querySelector('input[name="cover_image"]:checked');
  if (checkedRadio && checkedRadio.value.startsWith('existing:')) {
    coverExistingPath = checkedRadio.value.slice('existing:'.length);
  }

  const renderCoverState = () => {
    const cards = existingCards();
    const existingPaths = cards.map((card) => card.dataset.coverPath);

    if (coverExistingPath && !existingPaths.includes(coverExistingPath)) coverExistingPath = null;
    if (coverNewFile && !selectedFiles.includes(coverNewFile)) coverNewFile = null;

    let coverId = '';
    if (coverNewFile) coverId = `new:${selectedFiles.indexOf(coverNewFile)}`;
    else if (coverExistingPath) coverId = `existing:${coverExistingPath}`;
    else if (existingPaths.length) coverId = `existing:${existingPaths[0]}`;
    else if (selectedFiles.length) coverId = 'new:0';

    const markCard = (card, isCover) => {
      card.querySelector('[data-cover-badge]').classList.toggle('hidden', !isCover);
      card.classList.toggle('ring-2', isCover);
      card.classList.toggle('ring-blue-500', isCover);
    };

    cards.forEach((card) => markCard(card, coverId === `existing:${card.dataset.coverPath}`));
    previews.querySelectorAll('[data-new-photo]').forEach((card) => markCard(card, coverId === `new:${card.dataset.newIndex}`));
    previews.querySelectorAll('input[name="cover_image"]').forEach((radio) => {
      radio.checked = radio.value === coverId;
    });
  };

  const renderSelectedFiles = () => {
    previews.querySelectorAll('[data-new-photo]').forEach((preview) => {
      URL.revokeObjectURL(preview.querySelector('img').src);
      preview.remove();
    });

    selectedFiles.forEach((file, index) => {
      const preview = document.createElement('div');
      preview.dataset.newPhoto = '';
      preview.dataset.newIndex = index;
      preview.className = 'relative rounded-lg border border-slate-200 p-2';

      const badge = document.createElement('span');
      badge.dataset.coverBadge = '';
      badge.textContent = 'Cover';
      badge.className = 'absolute left-2 top-2 hidden rounded-full bg-blue-600 px-2 py-0.5 text-xs font-bold text-white';

      const image = document.createElement('img');
      image.src = URL.createObjectURL(file);
      image.alt = `New vehicle photo ${index + 1}`;
      image.className = 'w-full h-28 rounded object-cover';

      const coverLabel = document.createElement('label');
      coverLabel.className = 'mt-2 flex w-full cursor-pointer items-center justify-center gap-2 rounded bg-blue-100 px-2 py-1 text-sm font-semibold text-blue-700';

      const coverRadio = document.createElement('input');
      coverRadio.type = 'radio';
      coverRadio.name = 'cover_image';
      coverRadio.value = `new:${index}`;
      coverRadio.className = 'h-4 w-4 accent-blue-600';

      const coverText = document.createElement('span');
      coverText.textContent = 'Cover';

      coverLabel.append(coverRadio, coverText);

      const removeButton = document.createElement('button');
      removeButton.type = 'button';
      removeButton.textContent = 'Remove';
      removeButton.className = 'mt-2 w-full rounded bg-red-100 px-2 py-1 text-sm font-semibold text-red-700';
      removeButton.addEventListener('click', () => {
        if (coverNewFile === selectedFiles[index]) coverNewFile = null;
        URL.revokeObjectURL(image.src);
        selectedFiles.splice(index, 1);
        syncFiles();
      });

      preview.append(badge, image, coverLabel, removeButton);
      previews.append(preview);
    });

    renderCoverState();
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

  previews.addEventListener('change', (event) => {
    const radio = event.target.closest('input[name="cover_image"]');
    if (!radio) return;
    if (radio.value.startsWith('existing:')) {
      coverExistingPath = radio.value.slice('existing:'.length);
      coverNewFile = null;
    } else if (radio.value.startsWith('new:')) {
      coverNewFile = selectedFiles[Number(radio.value.slice(4))] ?? null;
      coverExistingPath = null;
    }
    renderCoverState();
    if (autoCoverSubmit) {
      if (typeof form.requestSubmit === 'function') form.requestSubmit(autoCoverSubmit);
      else autoCoverSubmit.click();
    }
  });

  previews.addEventListener('click', (event) => {
    const button = event.target.closest('[data-remove-existing-photo]');
    if (!button) return;
    const card = button.closest('[data-existing-photo]');
    if (card.dataset.coverPath === coverExistingPath) coverExistingPath = null;
    card.remove();
    feedback.textContent = `${existingCount() + selectedFiles.length} of 20 images selected.`;
    renderCoverState();
  });

  renderCoverState();
})();
</script>
@if(session('cover_image_updated'))
<script>
(() => {
  const modal = document.querySelector('[data-cover-success-modal]');
  if (!modal) return;
  const refresh = () => window.location.reload();
  modal.querySelector('[data-cover-success-refresh]').addEventListener('click', refresh);
  window.setTimeout(refresh, 2500);
})();
</script>
@endif
@endpush
