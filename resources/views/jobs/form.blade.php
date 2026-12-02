@extends('layouts.app')
@section('title', ($job->exists ? 'Edit' : 'New').' Job Card')

@push('head')
<style>
  .job-form-section{background:#fff;border:1px solid #e2e8f0;border-radius:1rem;padding:1.25rem}
  .job-form-section h2{font-size:1rem;font-weight:800;color:#0f172a;margin-bottom:1rem}
  .job-form-section .hint{font-size:.78rem;color:#64748b}
  .job-items th,.job-items td{padding:.5rem;border-bottom:1px solid #e2e8f0;text-align:left}
  .job-items th{font-size:.75rem;color:#475569}
</style>
@endpush

@section('content')
@php
  $initialItems = old('items', $job->exists ? [] : [['description' => '', 'quantity' => '', 'unit_price' => '']]);
@endphp
<div class="flex items-center justify-between gap-3 mb-4">
  <div>
    <h1 class="text-xl font-black">{{ $job->exists ? 'Edit '.$job->job_card_number : 'New Job Card' }}</h1>
    <p class="text-sm text-slate-500">Enter the vehicle acceptance and job details in the order shown on the printed job card.</p>
  </div>
</div>

<form method="POST" action="{{ $job->exists ? route('jobs.update',$job) : route('jobs.store') }}" class="space-y-4">
  @csrf
  @if($job->exists) @method('PUT') @endif

  <section class="job-form-section">
    <h2>Job Card Details</h2>
    <div class="grid md:grid-cols-2 gap-4">
      <div>
        <label class="lbl" for="customer_id">Customer name *</label>
        <select id="customer_id" name="customer_id" class="input" required>
          <option value="">Select customer</option>
          @foreach($customers as $customer)
            <option value="{{ $customer->id }}" {{ old('customer_id',$job->customer_id)==$customer->id?'selected':'' }}>{{ $customer->full_name }} — {{ $customer->phone }}</option>
          @endforeach
        </select>
      </div>
      <div>
        <label class="lbl" for="vehicle_id">Vehicle *</label>
        <select id="vehicle_id" name="vehicle_id" class="input" required>
          <option value="">Select vehicle</option>
          @foreach($vehicles as $vehicle)
            <option value="{{ $vehicle->id }}" {{ old('vehicle_id',$job->vehicle_id)==$vehicle->id?'selected':'' }}>{{ $vehicle->make }} {{ $vehicle->model }} — {{ $vehicle->plate_number }}</option>
          @endforeach
        </select>
      </div>
      <div>
        <label class="lbl" for="date_in">Date *</label>
        <input id="date_in" type="date" name="date_in" value="{{ old('date_in',$job->date_in?->format('Y-m-d') ?? now()->toDateString()) }}" class="input" required>
      </div>
      <div>
        <label class="lbl" for="technician_id">Undertaken by</label>
        <select id="technician_id" name="technician_id" class="input">
          <option value="">Unassigned</option>
          @foreach($technicians as $technician)
            <option value="{{ $technician->id }}" {{ old('technician_id',$job->technician_id)==$technician->id?'selected':'' }}>{{ $technician->name }} ({{ $technician->specialization ?? 'General' }})</option>
          @endforeach
        </select>
      </div>
      <div>
        <label class="lbl" for="service_adviser_name">Service adviser name</label>
        <input id="service_adviser_name" name="service_adviser_name" value="{{ old('service_adviser_name',$job->service_adviser_name ?? $defaultServiceAdviserName) }}" class="input">
      </div>
      <div>
        <label class="lbl" for="service_assistant_name">Service assistant name</label>
        <input id="service_assistant_name" name="service_assistant_name" value="{{ old('service_assistant_name',$job->service_assistant_name) }}" class="input">
      </div>
      <div>
        <label class="lbl" for="location">Location</label>
        <input id="location" name="location" value="{{ old('location',$job->location ?? 'Abuja') }}" class="input">
      </div>
    </div>
  </section>

  <section class="job-form-section">
    <h2>Work Categories</h2>
    <div class="grid md:grid-cols-3 gap-4">
      <div><label class="lbl" for="day_work">Day work</label><input id="day_work" name="day_work" value="{{ old('day_work',$job->day_work) }}" class="input"></div>
      <div><label class="lbl" for="content">Content</label><input id="content" name="content" value="{{ old('content',$job->content) }}" class="input"></div>
      <div><label class="lbl" for="extra">Extra</label><input id="extra" name="extra" value="{{ old('extra',$job->extra) }}" class="input"></div>
    </div>
  </section>

  <section class="job-form-section">
    <h2>Customer Complaint *</h2>
    <textarea name="customer_complaint" rows="4" class="input" required>{{ old('customer_complaint',$job->customer_complaint) }}</textarea>
  </section>

  <section class="job-form-section">
    <div class="flex items-start justify-between gap-3 mb-3">
      <div>
        <h2 class="!mb-1">Materials, Parts & Work</h2>
        <p class="hint">Amounts are calculated from quantity × price. Item rows entered here are document lines and do not deduct inventory.</p>
      </div>
      @unless($job->exists)
        <button id="add-job-item" type="button" class="btn bg-slate-100">+ Add item</button>
      @endunless
    </div>
    @if($job->exists)
      <div class="overflow-x-auto">
        <table class="job-items w-full">
          <thead><tr><th>Qty</th><th>Materials / Work</th><th>Price</th><th>Amount</th></tr></thead>
          <tbody>
          @forelse($job->items as $item)
            <tr>
              <td>{{ $item->quantity }}</td>
              <td>{{ $item->description }}</td>
              <td>₦{{ number_format($item->unit_price_kobo / 100, 2) }}</td>
              <td>₦{{ number_format($item->total_kobo / 100, 2) }}</td>
            </tr>
          @empty
            <tr><td colspan="4" class="text-sm text-slate-500">No material lines yet. Add them from the job card workflow after saving.</td></tr>
          @endforelse
          </tbody>
        </table>
      </div>
      <p class="hint mt-3">To preserve existing stock-linked items, manage line items from the job card workflow.</p>
    @else
      <div class="overflow-x-auto">
        <table class="job-items w-full">
          <thead><tr><th class="w-20">Qty</th><th>Materials / Work</th><th class="w-40">Price (₦)</th><th class="w-40">Amount</th><th></th></tr></thead>
          <tbody id="job-item-rows">
          @foreach($initialItems as $index => $item)
            <tr class="job-item-row">
              <td><input name="items[{{ $index }}][quantity]" type="number" min="1" step="1" value="{{ $item['quantity'] ?? '' }}" class="input item-quantity" aria-label="Item quantity"></td>
              <td><input name="items[{{ $index }}][description]" value="{{ $item['description'] ?? '' }}" class="input" placeholder="Material or work description"></td>
              <td><input name="items[{{ $index }}][unit_price]" type="number" min="0" step="0.01" value="{{ $item['unit_price'] ?? '' }}" class="input item-price" aria-label="Item price"></td>
              <td class="item-amount text-sm font-semibold">₦0.00</td>
              <td><button type="button" class="remove-job-item text-red-700 text-sm" aria-label="Remove item">Remove</button></td>
            </tr>
          @endforeach
          </tbody>
          <tfoot><tr><th colspan="3" class="text-right">Total</th><th id="job-item-total">₦0.00</th><th></th></tr></tfoot>
        </table>
      </div>
    @endif
  </section>

  <section class="job-form-section">
    <h2>Workshop Tracking</h2>
    <p class="hint mb-4">These internal workflow fields are kept on the job card but are not printed on the customer document.</p>
    <div class="grid md:grid-cols-3 gap-4">
      <div>
        <label class="lbl" for="status">Status</label>
        <select id="status" name="status" class="input">
          @foreach(\App\Models\JobCard::STATUSES as $status)
            <option value="{{ $status }}" {{ old('status',$job->status)===$status?'selected':'' }}>{{ $status }}</option>
          @endforeach
        </select>
      </div>
      <div><label class="lbl" for="expected_delivery">Expected delivery</label><input id="expected_delivery" type="date" name="expected_delivery" value="{{ old('expected_delivery',$job->expected_delivery?->format('Y-m-d')) }}" class="input"></div>
      <div><label class="lbl" for="mileage">Mileage</label><input id="mileage" name="mileage" value="{{ old('mileage',$job->mileage) }}" class="input"></div>
      <div><label class="lbl" for="fuel_level">Fuel level</label><input id="fuel_level" name="fuel_level" value="{{ old('fuel_level',$job->fuel_level) }}" class="input"></div>
      <div><label class="lbl" for="ac_temp_before">AC temperature before</label><input id="ac_temp_before" name="ac_temp_before" value="{{ old('ac_temp_before',$job->ac_temp_before) }}" class="input" placeholder="e.g. 24°C"></div>
      <div><label class="lbl" for="ac_temp_after">AC temperature after</label><input id="ac_temp_after" name="ac_temp_after" value="{{ old('ac_temp_after',$job->ac_temp_after) }}" class="input" placeholder="e.g. 8°C"></div>
      <div class="md:col-span-3"><label class="lbl" for="ac_test_method">AC test method</label><input id="ac_test_method" name="ac_test_method" value="{{ old('ac_test_method',$job->ac_test_method) }}" class="input"></div>
      <div class="md:col-span-3"><label class="lbl" for="diagnosis">Diagnosis</label><textarea id="diagnosis" name="diagnosis" rows="2" class="input">{{ old('diagnosis',$job->diagnosis) }}</textarea></div>
      <div class="md:col-span-3"><label class="lbl" for="scanner_result">Scanner result</label><textarea id="scanner_result" name="scanner_result" rows="2" class="input">{{ old('scanner_result',$job->scanner_result) }}</textarea></div>
      <div><label class="lbl" for="recommended_work">Recommended work</label><textarea id="recommended_work" name="recommended_work" rows="2" class="input">{{ old('recommended_work',$job->recommended_work) }}</textarea></div>
      <div><label class="lbl" for="approved_work">Approved work</label><textarea id="approved_work" name="approved_work" rows="2" class="input">{{ old('approved_work',$job->approved_work) }}</textarea></div>
    </div>
  </section>

  <div class="flex gap-2">
    <button class="btn bg-blue-600 text-white">{{ $job->exists ? 'Save Changes' : 'Save Job Card' }}</button>
    <a href="{{ $job->exists ? route('jobs.show',$job) : route('jobs.index') }}" class="btn bg-slate-200">Cancel</a>
  </div>
</form>

@unless($job->exists)
<template id="job-item-template">
  <tr class="job-item-row">
    <td><input type="number" min="1" step="1" class="input item-quantity" aria-label="Item quantity"></td>
    <td><input class="input" placeholder="Material or work description"></td>
    <td><input type="number" min="0" step="0.01" class="input item-price" aria-label="Item price"></td>
    <td class="item-amount text-sm font-semibold">₦0.00</td>
    <td><button type="button" class="remove-job-item text-red-700 text-sm" aria-label="Remove item">Remove</button></td>
  </tr>
</template>
@push('scripts')
<script>
(() => {
  const rows = document.getElementById('job-item-rows');
  const template = document.getElementById('job-item-template');
  let nextIndex = rows.querySelectorAll('.job-item-row').length;
  const money = new Intl.NumberFormat('en-NG', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
  const recalculate = () => {
    let total = 0;
    rows.querySelectorAll('.job-item-row').forEach((row) => {
      const quantity = Number(row.querySelector('.item-quantity').value || 0);
      const price = Number(row.querySelector('.item-price').value || 0);
      const amount = quantity * price;
      total += amount;
      row.querySelector('.item-amount').textContent = `₦${money.format(amount)}`;
    });
    document.getElementById('job-item-total').textContent = `₦${money.format(total)}`;
  };
  document.getElementById('add-job-item').addEventListener('click', () => {
    const row = template.content.firstElementChild.cloneNode(true);
    row.querySelector('.item-quantity').name = `items[${nextIndex}][quantity]`;
    row.querySelector('td:nth-child(2) input').name = `items[${nextIndex}][description]`;
    row.querySelector('.item-price').name = `items[${nextIndex}][unit_price]`;
    nextIndex++;
    rows.appendChild(row);
  });
  rows.addEventListener('input', recalculate);
  rows.addEventListener('click', (event) => {
    const button = event.target.closest('.remove-job-item');
    if (button && rows.querySelectorAll('.job-item-row').length > 1) {
      button.closest('.job-item-row').remove();
      recalculate();
    }
  });
  recalculate();
})();
</script>
@endpush
@endunless
@endsection
