@extends('layouts.app')
@section('title', 'Edit Swap Valuation')
@section('content')
<h1 class="text-xl font-black mb-4">Edit Swap Valuation</h1>
<form method="POST" action="{{ route('sales.swap-update', $swap) }}" class="card grid md:grid-cols-2 gap-4">
  @csrf
  @method('PUT')
  <div class="md:col-span-2"><label class="lbl">Customer *</label><select name="customer_id" class="input" required><option value="">Select customer</option>@foreach($customers as $customer)<option value="{{ $customer->id }}" @selected((string) old('customer_id', $swap->customer_id) === (string) $customer->id)>{{ $customer->full_name }}</option>@endforeach</select></div>
  <div><label class="lbl">Customer Vehicle *</label><input name="customer_vehicle_desc" value="{{ old('customer_vehicle_desc', $swap->customer_vehicle_desc) }}" class="input" required></div>
  <div><label class="lbl">Customer Vehicle Value (₦) *</label><input name="customer_vehicle_value" type="number" step="0.01" value="{{ old('customer_vehicle_value', $swap->customer_vehicle_value_kobo / 100) }}" class="input" required></div>
  <div><label class="lbl">DCC Vehicle *</label><input name="dcc_vehicle_desc" value="{{ old('dcc_vehicle_desc', $swap->dcc_vehicle_desc) }}" class="input" required></div>
  <div><label class="lbl">DCC Vehicle Value (₦) *</label><input name="dcc_vehicle_value" type="number" step="0.01" value="{{ old('dcc_vehicle_value', $swap->dcc_vehicle_value_kobo / 100) }}" class="input" required></div>
  <div class="md:col-span-2 flex gap-2"><button class="btn bg-blue-600 text-white">Save Changes</button><a href="{{ route('sales.swaps') }}" class="btn bg-slate-100">Cancel</a></div>
</form>
@endsection
