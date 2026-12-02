@extends('layouts.app')
@section('title', isset($inspectionReport) ? 'Edit Inspection Report' : 'New Inspection Report')
@section('content')
<div class="mb-4">
  <a href="{{ isset($inspectionReport) ? route('admin.inspection-reports.show',$inspectionReport) : route('admin.inspection-reports.index') }}" class="text-sm text-blue-700">← Inspection Reports</a>
  <h1 class="text-xl font-black mt-2">{{ isset($inspectionReport) ? 'Edit Pre-Purchase Inspection Report' : 'New Pre-Purchase Inspection Report' }}</h1>
  <p class="text-sm text-slate-500">Enter the vehicle history, examination results, issues, fluid and accessory checks, and inspector details.</p>
</div>
<form method="POST" action="{{ isset($inspectionReport) ? route('admin.inspection-reports.update',$inspectionReport) : route('admin.inspection-reports.store') }}" enctype="multipart/form-data" class="space-y-5">
@csrf
@if(isset($inspectionReport)) @method('PUT') @endif
<section class="card">
  <h2 class="font-bold text-lg mb-4">Inspection and vehicle details</h2>
  <div class="grid md:grid-cols-3 gap-4">
    <div><label class="lbl">Inspection date and time *</label><input name="inspection_date" type="datetime-local" value="{{ old('inspection_date',$inspectionReport?->inspection_date?->format('Y-m-d\TH:i') ?? now()->format('Y-m-d\TH:i')) }}" class="input" required></div>
    <div class="md:col-span-2"><label class="lbl">Link existing vehicle (optional)</label>
      <select name="vehicle_id" id="vehicle_id" class="input">
        <option value="">Enter vehicle details manually</option>
        @foreach($vehicles as $vehicle)
        <option value="{{ $vehicle->id }}" data-make="{{ $vehicle->make }}" data-model="{{ $vehicle->model }}" data-year="{{ $vehicle->year }}" data-vin="{{ $vehicle->vin }}" data-plate="{{ $vehicle->plate_number }}" data-mileage="{{ $vehicle->mileage }}" data-transmission="{{ $vehicle->transmission }}" data-condition="{{ $vehicle->condition }}" data-customer-name="{{ $vehicle->customer->full_name ?? '' }}" data-customer-phone="{{ $vehicle->customer->phone ?? '' }}" {{ old('vehicle_id',$inspectionReport?->vehicle_id) == $vehicle->id ? 'selected' : '' }}>{{ $vehicle->plate_number }} — {{ $vehicle->make }} {{ $vehicle->model }} ({{ $vehicle->customer->full_name ?? 'No customer' }})</option>
        @endforeach
      </select>
    </div>
    <div class="md:col-span-3">
      <label class="lbl">Main vehicle photo {{ isset($inspectionReport) ? '' : '*' }} <span class="font-normal text-slate-500">(shown on page 1)</span></label>
      @if(isset($inspectionReport) && $inspectionReport->cover_photo_path)
      <div class="mb-3 flex items-center gap-3 rounded-lg border border-slate-200 p-3">
        <img src="{{ route('admin.inspection-reports.cover-photo',$inspectionReport) }}" alt="Current main vehicle photo" class="w-40 h-28 object-cover rounded border border-slate-200">
        <p class="text-sm text-slate-600">Current saved cover photo; it will be kept unless replaced.</p>
      </div>
      @endif
      <input id="cover-photo-input" name="cover_photo" type="file" accept="image/jpeg,image/png,image/webp" class="input" {{ isset($inspectionReport) ? '' : 'required' }}>
      <div id="cover-photo-preview" class="hidden mt-3 flex items-center gap-3 rounded-lg border border-slate-200 p-3">
        <img id="cover-photo-image" alt="Main vehicle photo preview" class="w-40 h-28 object-cover rounded border border-slate-200">
        <div class="min-w-0"><p id="cover-photo-name" class="text-sm font-semibold truncate"></p><button id="remove-cover-photo" type="button" class="text-sm text-red-700 font-semibold mt-2 hover:underline">Remove main photo</button></div>
      </div>
      <p id="cover-photo-status" role="status" aria-live="polite" class="text-xs text-slate-500 mt-1">{{ isset($inspectionReport) ? 'Choose a replacement cover photo only if you want to change the current one (maximum 5 MB).' : 'Upload the primary vehicle image for the cover page (maximum 5 MB).' }}</p>
    </div>
    <div><label class="lbl">Customer name *</label><input name="customer_name" value="{{ old('customer_name',$inspectionReport?->customer_name ?? '') }}" class="input" required></div>
    <div><label class="lbl">Customer phone</label><input name="customer_phone" value="{{ old('customer_phone',$inspectionReport?->customer_phone ?? '') }}" class="input"></div>
    <div><label class="lbl">Make *</label><input name="vehicle_make" value="{{ old('vehicle_make',$inspectionReport?->vehicle_make ?? '') }}" class="input" required></div>
    <div><label class="lbl">Model *</label><input name="vehicle_model" value="{{ old('vehicle_model',$inspectionReport?->vehicle_model ?? '') }}" class="input" required></div>
    <div><label class="lbl">Trim</label><input name="vehicle_trim" value="{{ old('vehicle_trim',$inspectionReport?->vehicle_trim ?? '') }}" class="input"></div>
    <div><label class="lbl">Year</label><input name="vehicle_year" value="{{ old('vehicle_year',$inspectionReport?->vehicle_year ?? '') }}" class="input"></div>
    <div><label class="lbl">VIN</label><input name="vin" value="{{ old('vin',$inspectionReport?->vin ?? '') }}" class="input"></div>
    <div><label class="lbl">Registration / plate number</label><input name="plate_number" value="{{ old('plate_number',$inspectionReport?->plate_number ?? '') }}" class="input"></div>
    <div><label class="lbl">Mileage</label><input name="mileage" value="{{ old('mileage',$inspectionReport?->mileage ?? '') }}" class="input"></div>
    <div><label class="lbl">Transmission</label><input name="transmission" value="{{ old('transmission',$inspectionReport?->transmission ?? '') }}" class="input"></div>
    <div><label class="lbl">Vehicle condition</label><input name="vehicle_condition" value="{{ old('vehicle_condition',$inspectionReport?->vehicle_condition ?? '') }}" class="input"></div>
    <div><label class="lbl">Powertrain</label><input name="powertrain" value="{{ old('powertrain',$inspectionReport?->powertrain ?? '') }}" class="input"></div>
    <div><label class="lbl">Quality rating (0–5) *</label><input name="quality_rating" type="number" step="0.1" min="0" max="5" value="{{ old('quality_rating',$inspectionReport?->quality_rating ?? '') }}" class="input" required></div>
    <div><label class="lbl">Quality assessment *</label><select name="quality_label" class="input" required><option value="">Choose…</option>@foreach(['Excellent','Good','Conditional','Poor'] as $label)<option value="{{ $label }}" {{ old('quality_label',$inspectionReport?->quality_label) === $label ? 'selected' : '' }}>{{ $label }}</option>@endforeach</select></div>
    <div class="md:col-span-3"><label class="lbl">Final recommendation *</label><select name="recommendation" class="input" required><option value="">Choose…</option>@foreach(['Pass','Pass - Repairs Recommended','Do Not Purchase','Further Inspection Required'] as $recommendation)<option value="{{ $recommendation }}" {{ old('recommendation',$inspectionReport?->recommendation) === $recommendation ? 'selected' : '' }}>{{ $recommendation }}</option>@endforeach</select></div>
  </div>
</section>

<section class="card">
  <h2 class="font-bold text-lg mb-1">Vehicle history</h2>
  <p class="text-sm text-slate-500 mb-4">Record the reported or observed history for each item.</p>
  <div class="grid sm:grid-cols-2 gap-4">
    @foreach(\App\Models\InspectionReport::HISTORY_ITEMS as $key => $label)
    <div><label class="lbl">{{ $label }}</label><select name="vehicle_history[{{ $key }}]" class="input" required>@foreach(['unknown' => 'Unknown / not verified','yes' => 'Yes','no' => 'No'] as $value => $text)<option value="{{ $value }}" {{ old("vehicle_history.$key",$inspectionReport->vehicle_history[$key] ?? 'unknown') === $value ? 'selected' : '' }}>{{ $text }}</option>@endforeach</select></div>
    @endforeach
  </div>
</section>

<section class="card">
  <h2 class="font-bold text-lg mb-1">Inspection checklist</h2>
  <p class="text-sm text-slate-500 mb-4">Choose a result for each check. Add a short note where it helps explain a finding.</p>
  <div class="grid xl:grid-cols-2 gap-5">
    @foreach(\App\Models\InspectionReport::CHECKLIST_SECTIONS as $section => $definition)
    <div class="border border-slate-200 rounded-xl overflow-hidden">
      <h3 class="font-bold uppercase tracking-wide text-xs bg-slate-100 px-4 py-3">{{ $definition['label'] }}</h3>
      <div class="divide-y divide-slate-100">
        @foreach($definition['items'] as $key => $label)
        <div class="p-3 grid sm:grid-cols-[1fr_10rem] gap-2 items-center">
          <label class="text-sm font-medium">{{ $label }}</label>
          <select name="checklist[{{ $section }}][{{ $key }}][status]" class="input !py-2" required>@foreach(\App\Models\InspectionReport::CHECKLIST_STATUSES as $value => $text)<option value="{{ $value }}" {{ old("checklist.$section.$key.status",$inspectionReport->checklist[$section][$key]['status'] ?? 'not_checked') === $value ? 'selected' : '' }}>{{ $text }}</option>@endforeach</select>
          <input name="checklist[{{ $section }}][{{ $key }}][notes]" value="{{ old("checklist.$section.$key.notes",$inspectionReport->checklist[$section][$key]['notes'] ?? '') }}" class="input !py-2 sm:col-span-2" placeholder="Finding / notes (optional)">
        </div>
        @endforeach
      </div>
    </div>
    @endforeach
  </div>
</section>

<section class="card">
  <h2 class="font-bold text-lg mb-4">Diagnostics and findings</h2>
  <div class="grid md:grid-cols-2 gap-4">
    <div class="md:col-span-2"><label class="lbl">OBD scan report URL</label><input name="obd_report_url" type="url" value="{{ old('obd_report_url',$inspectionReport?->obd_report_url ?? '') }}" class="input" placeholder="https://…"></div>
    <div class="md:col-span-2"><label class="lbl">Key issues identified</label><textarea name="key_issues" rows="5" class="input" placeholder="Describe each issue, its location, and any recommended follow-up.">{{ old('key_issues',$inspectionReport?->key_issues ?? '') }}</textarea></div>
    <div class="md:col-span-2">
      <label class="lbl">Key issue photos (up to 15, 5 MB each)</label>
      @if(isset($inspectionReport) && $inspectionReport->key_issue_photos)
      <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3 mb-3">
        @foreach($inspectionReport->key_issue_photos as $index => $photo)
        @php($photoCaption = is_array($photo) ? ($photo['caption'] ?? '') : '')
        <div class="rounded-lg border border-slate-200 p-2">
          <img src="{{ route('admin.inspection-reports.key-issue-photo',[$inspectionReport,$index]) }}" alt="Existing key issue photo {{ $index + 1 }}" class="w-full h-28 object-cover rounded">
          <input name="existing_key_issue_photo_captions[{{ $index }}]" value="{{ old("existing_key_issue_photo_captions.$index",$photoCaption) }}" class="input !py-1 !text-xs mt-2" aria-label="Existing issue photo write-up">
          <label class="flex items-center gap-2 text-xs text-red-700 mt-2"><input type="checkbox" name="remove_key_issue_photos[]" value="{{ $index }}" {{ in_array($index, old('remove_key_issue_photos', [])) ? 'checked' : '' }}> Remove photo</label>
        </div>
        @endforeach
      </div>
      @endif
      <input id="key-issue-photo-input" name="key_issue_photos[]" type="file" accept="image/jpeg,image/png,image/webp" multiple class="sr-only">
      <div id="key-issue-photo-dropzone" role="button" tabindex="0" aria-label="Add key issue photos by dropping files here or browsing" class="rounded-xl border-2 border-dashed border-slate-300 bg-slate-50 p-6 text-center cursor-pointer transition hover:border-blue-400 hover:bg-blue-50">
        <p class="font-semibold text-slate-700">Drop issue photos here, or <span class="text-blue-700 underline">browse files</span></p>
        <p class="text-xs text-slate-500 mt-1">Add a caption describing the issue shown in each image.</p>
      </div>
      <p id="key-issue-photo-status" role="status" aria-live="polite" class="text-sm text-slate-600 mt-2">No key issue photos selected.</p>
      <div id="key-issue-photo-previews" class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3 mt-3"></div>
    </div>
    <div><label class="lbl">Accessories inspection</label><div class="space-y-3">
      @foreach(\App\Models\InspectionReport::ACCESSORY_ITEMS as $key => $label)
      <div class="grid grid-cols-[1fr_10rem] gap-2 items-center"><span class="text-sm">{{ $label }}</span><select name="accessories[{{ $key }}]" class="input !py-2" required>@foreach(['not_checked' => 'Not checked','present' => 'Present','absent' => 'Absent','damaged' => 'Damaged'] as $value => $text)<option value="{{ $value }}" {{ old("accessories.$key",$inspectionReport->accessories[$key] ?? 'not_checked') === $value ? 'selected' : '' }}>{{ $text }}</option>@endforeach</select></div>
      @endforeach
    </div></div>
    <div><label class="lbl">Fluid levels</label><div class="space-y-3">
      @foreach(\App\Models\InspectionReport::FLUID_ITEMS as $key => $label)
      <div class="grid grid-cols-[1fr_10rem] gap-2 items-center"><span class="text-sm">{{ $label }}</span><select name="fluid_levels[{{ $key }}]" class="input !py-2" required>@foreach(['not_checked' => 'Not checked','okay' => 'Okay','low' => 'Low','pass' => 'Pass','fail' => 'Fail','unavailable' => 'Unavailable'] as $value => $text)<option value="{{ $value }}" {{ old("fluid_levels.$key",$inspectionReport->fluid_levels[$key] ?? 'not_checked') === $value ? 'selected' : '' }}>{{ $text }}</option>@endforeach</select></div>
      @endforeach
    </div></div>
    <div class="md:col-span-2">
      <label class="lbl">General vehicle photos (up to 15, 5 MB each)</label>
      @if(isset($inspectionReport) && $inspectionReport->photos)
      <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3 mb-3">
        @foreach($inspectionReport->photos as $index => $photo)
        @php($photoCaption = is_array($photo) ? ($photo['caption'] ?? '') : '')
        <div class="rounded-lg border border-slate-200 p-2">
          <img src="{{ route('admin.inspection-reports.photo',[$inspectionReport,$index]) }}" alt="Existing inspection photo {{ $index + 1 }}" class="w-full h-28 object-cover rounded">
          <input name="existing_photo_captions[{{ $index }}]" value="{{ old("existing_photo_captions.$index",$photoCaption) }}" class="input !py-1 !text-xs mt-2" aria-label="Existing vehicle photo caption">
          <label class="flex items-center gap-2 text-xs text-red-700 mt-2"><input type="checkbox" name="remove_photos[]" value="{{ $index }}" {{ in_array($index, old('remove_photos', [])) ? 'checked' : '' }}> Remove photo</label>
        </div>
        @endforeach
      </div>
      @endif
      <input id="inspection-photo-input" name="photos[]" type="file" accept="image/jpeg,image/png,image/webp" multiple class="sr-only">
      <div id="inspection-photo-dropzone" role="button" tabindex="0" aria-label="Add inspection photos by dropping files here or browsing" class="rounded-xl border-2 border-dashed border-slate-300 bg-slate-50 p-6 text-center cursor-pointer transition hover:border-blue-400 hover:bg-blue-50">
        <p class="font-semibold text-slate-700">Drag and drop photos here, or <span class="text-blue-700 underline">browse files</span></p>
        <p class="text-xs text-slate-500 mt-1">JPG, PNG, or WebP · up to 15 photos · 5 MB per photo. Add a matching caption to each general vehicle photo below.</p>
      </div>
      <p id="inspection-photo-status" role="status" aria-live="polite" class="text-sm text-slate-600 mt-2">No photos selected.</p>
      <div id="inspection-photo-previews" class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3 mt-3"></div>
    </div>
  </div>
</section>

<section class="card">
  <h2 class="font-bold text-lg mb-4">Inspector and acknowledgement</h2>
  <div class="grid md:grid-cols-2 gap-4">
    <div><label class="lbl">Inspector name *</label><input name="inspector_name" value="{{ old('inspector_name',$inspectionReport?->inspector_name ?? auth()->user()->name) }}" class="input" required></div>
    <div><label class="lbl">Inspector signature (typed name / reference)</label><input name="inspector_signature" value="{{ old('inspector_signature',$inspectionReport?->inspector_signature ?? '') }}" class="input"></div>
    <div><label class="lbl">Customer acceptance name</label><input name="customer_acceptance_name" value="{{ old('customer_acceptance_name',$inspectionReport?->customer_acceptance_name ?? '') }}" class="input"></div>
    <div><label class="lbl">Customer signature / thumbprint (typed name or reference)</label><input name="customer_signature" value="{{ old('customer_signature',$inspectionReport?->customer_signature ?? '') }}" class="input"></div>
    <label class="flex gap-2 items-start text-sm mt-2"><input type="checkbox" name="customer_accepted" value="1" {{ old('customer_accepted',$inspectionReport?->customer_accepted ?? false) ? 'checked' : '' }}><span>Customer confirms they have read, understood, and accepted the declaration and disclaimer.</span></label>
    <label class="md:col-span-2 flex gap-2 items-start text-sm"><input type="checkbox" name="inspector_declaration" value="1" required {{ old('inspector_declaration',$inspectionReport?->inspector_declaration ?? false) ? 'checked' : '' }}><span>I confirm that this report records the inspection performed and its observed findings.</span></label>
    <label class="md:col-span-2 flex gap-2 items-start text-sm"><input type="checkbox" name="independence_confirmed" value="1" required {{ old('independence_confirmed',$inspectionReport?->independence_confirmed ?? false) ? 'checked' : '' }}><span>I confirm that I have no financial interest in this vehicle transaction and no known conflict of interest.</span></label>
    <label class="md:col-span-2 flex gap-2 items-start text-sm"><input type="checkbox" name="accuracy_confirmed" value="1" required {{ old('accuracy_confirmed',$inspectionReport?->accuracy_confirmed ?? false) ? 'checked' : '' }}><span>I have reviewed the entries and confirm they are accurate to the best of my knowledge.</span></label>
  </div>
</section>
<div class="flex gap-2 justify-end"><a href="{{ isset($inspectionReport) ? route('admin.inspection-reports.show',$inspectionReport) : route('admin.inspection-reports.index') }}" class="btn bg-slate-200 text-slate-800">Cancel</a><button class="btn bg-blue-600 text-white">{{ isset($inspectionReport) ? 'Update Inspection Report' : 'Save Inspection Report' }}</button></div>
</form>
@endsection
@push('scripts')
<script>
document.getElementById('vehicle_id').addEventListener('change', function () {
  const option = this.options[this.selectedIndex];
  if (!option.value) return;
  const fields = {
    'vehicle_make': 'make', 'vehicle_model': 'model', 'vehicle_year': 'year',
    'vin': 'vin', 'plate_number': 'plate', 'mileage': 'mileage',
    'transmission': 'transmission', 'vehicle_condition': 'condition',
    'customer_name': 'customerName', 'customer_phone': 'customerPhone'
  };
  Object.entries(fields).forEach(([name, attribute]) => {
    const field = document.querySelector(`[name="${name}"]`);
    const value = option.dataset[attribute];
    if (field && value) field.value = value;
  });
});

const coverPhotoInput = document.getElementById('cover-photo-input');
const coverPhotoPreview = document.getElementById('cover-photo-preview');
const coverPhotoImage = document.getElementById('cover-photo-image');
const coverPhotoName = document.getElementById('cover-photo-name');
const coverPhotoStatus = document.getElementById('cover-photo-status');
let coverPhotoUrl = null;

coverPhotoInput.addEventListener('change', () => {
  const file = coverPhotoInput.files[0];
  if (!file) return;
  if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type) || file.size > 5 * 1024 * 1024) {
    coverPhotoInput.value = '';
    coverPhotoStatus.textContent = 'Choose a JPG, PNG, or WebP image no larger than 5 MB.';
    coverPhotoPreview.classList.add('hidden');
    return;
  }
  if (coverPhotoUrl) URL.revokeObjectURL(coverPhotoUrl);
  coverPhotoUrl = URL.createObjectURL(file);
  coverPhotoImage.src = coverPhotoUrl;
  coverPhotoName.textContent = file.name;
  coverPhotoStatus.textContent = '';
  coverPhotoPreview.classList.remove('hidden');
});

document.getElementById('remove-cover-photo').addEventListener('click', () => {
  coverPhotoInput.value = '';
  coverPhotoImage.removeAttribute('src');
  coverPhotoPreview.classList.add('hidden');
  coverPhotoStatus.textContent = 'Main photo removed. Select a cover photo before saving.';
  if (coverPhotoUrl) URL.revokeObjectURL(coverPhotoUrl);
  coverPhotoUrl = null;
});

function setupPhotoUploader({ inputId, dropzoneId, previewId, statusId, captionField, captionPlaceholder, emptyMessage }) {
  const input = document.getElementById(inputId);
  const dropzone = document.getElementById(dropzoneId);
  const previewGrid = document.getElementById(previewId);
  const status = document.getElementById(statusId);
  let selectedPhotos = [];
  let previewUrls = [];

  function syncInput() {
    const transfer = new DataTransfer();
    selectedPhotos.forEach((photo) => transfer.items.add(photo.file));
    input.files = transfer.files;
  }

  function renderPreviews() {
    previewUrls.forEach((url) => URL.revokeObjectURL(url));
    previewUrls = [];
    previewGrid.replaceChildren();

    selectedPhotos.forEach((photo, index) => {
      const file = photo.file;
      const url = URL.createObjectURL(file);
      previewUrls.push(url);

      const card = document.createElement('div');
      card.className = 'relative overflow-hidden rounded-lg border border-slate-200 bg-white';

      const image = document.createElement('img');
      image.src = url;
      image.alt = `Preview of ${file.name}`;
      image.className = 'w-full h-28 object-cover';

      const details = document.createElement('div');
      details.className = 'p-2';

      const name = document.createElement('p');
      name.className = 'text-xs text-slate-600 truncate';
      name.textContent = file.name;

      const caption = document.createElement('input');
      caption.type = 'text';
      caption.name = `${captionField}[${index}]`;
      caption.value = photo.caption;
      caption.maxLength = 500;
      caption.placeholder = captionPlaceholder;
      caption.setAttribute('aria-label', `${captionPlaceholder} for ${file.name}`);
      caption.className = 'input !py-1 !text-xs mt-2';
      caption.addEventListener('input', () => {
        photo.caption = caption.value;
      });

      const remove = document.createElement('button');
      remove.type = 'button';
      remove.className = 'text-xs font-semibold text-red-700 mt-1 hover:underline';
      remove.textContent = 'Remove photo';
      remove.setAttribute('aria-label', `Remove ${file.name}`);
      remove.addEventListener('click', () => {
        selectedPhotos.splice(index, 1);
        syncInput();
        renderPreviews();
      });

      details.append(name, caption, remove);
      card.append(image, details);
      previewGrid.append(card);
    });

    status.textContent = selectedPhotos.length
      ? `${selectedPhotos.length} of 15 photos selected.`
      : emptyMessage;
  }

  function addPhotos(files) {
    const messages = [];
    Array.from(files).forEach((file) => {
      if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) {
        messages.push(`${file.name}: unsupported file type.`);
        return;
      }
      if (file.size > 5 * 1024 * 1024) {
        messages.push(`${file.name}: larger than 5 MB.`);
        return;
      }
      if (selectedPhotos.length >= 15) {
        messages.push(`${file.name}: the 15-photo limit has been reached.`);
        return;
      }
      selectedPhotos.push({ file, caption: '' });
    });

    syncInput();
    renderPreviews();
    if (messages.length) status.textContent += ` ${messages.join(' ')}`;
  }

  dropzone.addEventListener('click', () => input.click());
  dropzone.addEventListener('keydown', (event) => {
    if (event.key === 'Enter' || event.key === ' ') {
      event.preventDefault();
      input.click();
    }
  });
  input.addEventListener('change', (event) => addPhotos(event.target.files));
  dropzone.addEventListener('dragover', (event) => {
    event.preventDefault();
    dropzone.classList.add('border-blue-500', 'bg-blue-50');
  });
  dropzone.addEventListener('dragleave', (event) => {
    event.preventDefault();
    dropzone.classList.remove('border-blue-500', 'bg-blue-50');
  });
  dropzone.addEventListener('drop', (event) => {
    event.preventDefault();
    dropzone.classList.remove('border-blue-500', 'bg-blue-50');
    addPhotos(event.dataTransfer.files);
  });
}

setupPhotoUploader({
  inputId: 'inspection-photo-input',
  dropzoneId: 'inspection-photo-dropzone',
  previewId: 'inspection-photo-previews',
  statusId: 'inspection-photo-status',
  captionField: 'photo_captions',
  captionPlaceholder: 'Vehicle photo caption',
  emptyMessage: 'No general vehicle photos selected.',
});
setupPhotoUploader({
  inputId: 'key-issue-photo-input',
  dropzoneId: 'key-issue-photo-dropzone',
  previewId: 'key-issue-photo-previews',
  statusId: 'key-issue-photo-status',
  captionField: 'key_issue_photo_captions',
  captionPlaceholder: 'Issue photo write-up',
  emptyMessage: 'No key issue photos selected.',
});
</script>
@endpush
