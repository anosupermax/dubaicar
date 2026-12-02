@extends('layouts.app')
@section('title', 'Send '.$inspectionLetter->reference)

@section('content')
<div class="flex items-center gap-3 mb-4 flex-wrap">
  <a href="{{ route('admin.inspection-letters.show',$inspectionLetter) }}" class="text-sm text-blue-700">← {{ $inspectionLetter->reference }}</a>
  <h1 class="text-xl font-black">Send inspection letter</h1>
</div>

<form method="POST" action="{{ route('admin.inspection-letters.send',$inspectionLetter) }}" class="card max-w-3xl space-y-5">
  @csrf
  <div>
    <p class="font-bold">{{ $inspectionLetter->customer_name }} · {{ $inspectionLetter->car_name }}</p>
    <p class="text-sm text-slate-500">{{ $inspectionLetter->reference }} · {{ $inspectionLetter->created_at->format('d M Y') }}</p>
    <p class="text-sm mt-2">A PDF copy of the inspection letter will be attached. Recipient addresses are hidden from one another; a copy will also be sent to your admin email.</p>
  </div>

  <div>
    <div class="flex items-center justify-between gap-3 mb-2">
      <label class="lbl !mb-0">Recipient email addresses</label>
      <button id="add-letter-email" type="button" class="btn bg-slate-100">+ Add email</button>
    </div>
    <div id="letter-email-list" class="space-y-2">
      @foreach(old('emails', [$inspectionLetter->customer_email ?: '']) as $index => $email)
        <div class="letter-email-row flex items-center gap-2">
          <input type="email" name="emails[]" value="{{ $email }}" class="input" maxlength="254" placeholder="name@example.com" required>
          <button type="button" class="remove-letter-email text-sm font-semibold text-red-700 {{ $loop->first ? 'invisible' : '' }}" aria-label="Remove email">Remove</button>
        </div>
      @endforeach
    </div>
    <p class="text-xs text-slate-500 mt-2">Add up to 100 email addresses for one send.</p>
  </div>

  <div class="flex gap-2">
    <button class="btn bg-blue-600 text-white">Send PDF letter</button>
    <a href="{{ route('admin.inspection-letters.show',$inspectionLetter) }}" class="btn bg-slate-200">Cancel</a>
  </div>
</form>

<template id="letter-email-template">
  <div class="letter-email-row flex items-center gap-2">
    <input type="email" name="emails[]" class="input" maxlength="254" placeholder="name@example.com" required>
    <button type="button" class="remove-letter-email text-sm font-semibold text-red-700" aria-label="Remove email">Remove</button>
  </div>
</template>

@push('scripts')
<script>
(() => {
  const list = document.getElementById('letter-email-list');
  const template = document.getElementById('letter-email-template');
  const addButton = document.getElementById('add-letter-email');
  const updateControls = () => {
    const rows = list.querySelectorAll('.letter-email-row');
    addButton.disabled = rows.length >= 100;
    addButton.classList.toggle('opacity-50', addButton.disabled);
    addButton.classList.toggle('cursor-not-allowed', addButton.disabled);
    rows.forEach((row) => row.querySelector('.remove-letter-email').classList.toggle('invisible', rows.length === 1));
  };
  addButton.addEventListener('click', () => {
    if (list.querySelectorAll('.letter-email-row').length >= 100) return;
    list.appendChild(template.content.firstElementChild.cloneNode(true));
    updateControls();
  });
  list.addEventListener('click', (event) => {
    const button = event.target.closest('.remove-letter-email');
    if (button && list.querySelectorAll('.letter-email-row').length > 1) {
      button.closest('.letter-email-row').remove();
      updateControls();
    }
  });
  updateControls();
})();
</script>
@endpush
@endsection
