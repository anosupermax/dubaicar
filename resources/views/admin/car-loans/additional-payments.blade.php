@extends('layouts.app')
@section('title', 'Additional Payments — ' . $car->make . ' ' . $car->model)
@section('content')
<div class="flex items-center justify-between flex-wrap gap-3 mb-4">
  <div>
    <a href="{{ route('admin.car-loans.index') }}" class="text-sm text-blue-600 font-bold">← All loan cars</a>
    <h1 class="text-xl font-black mt-1">Additional Payments</h1>
    <p class="text-sm text-slate-500">{{ $car->make }} {{ $car->model }} {{ $car->year }}</p>
  </div>
</div>

<div class="card mb-4 border border-amber-200 bg-amber-50 text-sm text-amber-900">
  These fees are for internal planning only. The subtotal includes fees only, excludes the car price and equity, and is not shown to applicants.
</div>

<form method="POST" action="{{ route('admin.car-loans.additional-payments.update', $car) }}" class="space-y-4">
  @csrf
  @method('PUT')

  <section class="card">
    <h2 class="font-bold mb-4">Standard payment items</h2>
    <div class="grid md:grid-cols-2 gap-4">
      @foreach($categories as $key => $label)
      <div>
        <label class="lbl" for="payment-{{ $key }}">{{ $label }}</label>
        <div class="flex items-center gap-2">
          <span class="text-sm text-slate-500">₦</span>
          <input id="payment-{{ $key }}" class="input payment-amount" type="number" min="0" step="0.01" name="categories[{{ $key }}]" value="{{ old('categories.' . $key, $standardPaymentAmounts[$key]) }}" required>
        </div>
      </div>
      @endforeach
    </div>
  </section>

  <section class="card">
    <div class="flex items-center justify-between gap-3 mb-4">
      <div>
        <h2 class="font-bold">Custom payments</h2>
        <p class="text-xs text-slate-500 mt-1">Add any extra fee specific to this car.</p>
      </div>
      <button id="add-payment-row" type="button" class="btn bg-slate-100">+ Add payment</button>
    </div>
    <div id="custom-payment-rows" class="space-y-3">
      @foreach(old('custom_payments', $customPayments) as $index => $payment)
      <div class="custom-payment-row grid md:grid-cols-[1fr_220px_auto] gap-3 items-end">
        <div>
          <label class="lbl">Payment name</label>
          <input name="custom_payments[{{ $index }}][name]" value="{{ $payment['name'] ?? '' }}" class="input" placeholder="e.g. Delivery fee" required>
        </div>
        <div>
          <label class="lbl">Amount (₦)</label>
          <input name="custom_payments[{{ $index }}][amount]" type="number" min="0" step="0.01" value="{{ $payment['amount'] ?? '' }}" class="input payment-amount" required>
        </div>
        <button type="button" class="remove-payment-row btn bg-red-50 text-red-700">Remove</button>
      </div>
      @endforeach
    </div>
  </section>

  <section class="card flex items-center justify-between gap-4">
    <div>
      <p class="text-sm text-slate-500">Total additional payments</p>
      <p id="payment-total" class="text-2xl font-black">₦{{ number_format($feesTotalKobo / 100, 2) }}</p>
    </div>
    <button class="btn bg-blue-600 text-white">Save Additional Payments</button>
  </section>

  <a href="{{ route('admin.car-loans.index') }}" class="btn bg-slate-100">Cancel</a>
</form>

<template id="custom-payment-template">
  <div class="custom-payment-row grid md:grid-cols-[1fr_220px_auto] gap-3 items-end">
    <div>
      <label class="lbl">Payment name</label>
      <input class="input custom-payment-name" placeholder="e.g. Delivery fee" required>
    </div>
    <div>
      <label class="lbl">Amount (₦)</label>
      <input type="number" min="0" step="0.01" class="input payment-amount custom-payment-amount" required>
    </div>
    <button type="button" class="remove-payment-row btn bg-red-50 text-red-700">Remove</button>
  </div>
</template>

@push('scripts')
<script>
(() => {
  const rows = document.getElementById('custom-payment-rows');
  const template = document.getElementById('custom-payment-template');
  const addButton = document.getElementById('add-payment-row');
  let nextIndex = rows.querySelectorAll('.custom-payment-row').length;
  const money = new Intl.NumberFormat('en-NG', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
  const recalculate = () => {
    const total = [...document.querySelectorAll('.payment-amount')]
      .reduce((sum, input) => sum + Number(input.value || 0), 0);
    document.getElementById('payment-total').textContent = `₦${money.format(total)}`;
  };
  addButton.addEventListener('click', () => {
    const row = template.content.firstElementChild.cloneNode(true);
    row.querySelector('.custom-payment-name').name = `custom_payments[${nextIndex}][name]`;
    row.querySelector('.custom-payment-amount').name = `custom_payments[${nextIndex}][amount]`;
    nextIndex++;
    rows.appendChild(row);
  });
  rows.addEventListener('input', recalculate);
  rows.addEventListener('click', (event) => {
    const button = event.target.closest('.remove-payment-row');
    if (button) {
      button.closest('.custom-payment-row').remove();
      recalculate();
    }
  });
  document.querySelectorAll('.payment-amount').forEach((input) => input.addEventListener('input', recalculate));
  recalculate();
})();
</script>
@endpush
@endsection
