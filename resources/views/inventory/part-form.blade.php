@extends('layouts.app')
@section('title','Part Form')
@section('content')
<h1 class="text-xl font-black mb-4">Part</h1>
<form method="POST" action="{{ $part->exists ? route('inventory.part-update',$part) : route('inventory.part-store') }}" class="card grid md:grid-cols-3 gap-4">
@csrf @if($part->exists) @method('PUT') @endif
<div><label class="lbl">Part Name *</label><input name="name" value="{{ old('name',$part->name) }}" class="input" required></div>
<div><label class="lbl">Part Number</label><input name="part_number" value="{{ old('part_number',$part->part_number) }}" class="input"></div>
<div><label class="lbl">Category</label><select name="category_id" class="input"><option value="">—</option>@foreach($categories as $c)<option value="{{ $c->id }}" {{ $part->category_id==$c->id?'selected':'' }}>{{ $c->name }}</option>@endforeach</select></div>
<div><label class="lbl">Vehicle Make</label><input name="vehicle_make" value="{{ old('vehicle_make',$part->vehicle_make) }}" class="input"></div>
<div><label class="lbl">Vehicle Model</label><input name="vehicle_model" value="{{ old('vehicle_model',$part->vehicle_model) }}" class="input"></div>
<div><label class="lbl">Supplier</label><select name="supplier_id" class="input"><option value="">—</option>@foreach($suppliers as $s)<option value="{{ $s->id }}" {{ $part->supplier_id==$s->id?'selected':'' }}>{{ $s->name }}</option>@endforeach</select></div>
<div><label class="lbl">Cost Price (₦) *</label><input type="number" step="0.01" name="cost_price" value="{{ old('cost_price', $part->exists ? $part->cost_price_kobo/100 : '') }}" class="input" required></div>
<div><label class="lbl">Selling Price (₦) *</label><input type="number" step="0.01" name="selling_price" value="{{ old('selling_price', $part->exists ? $part->selling_price_kobo/100 : '') }}" class="input" required></div>
@if(!$part->exists)<div><label class="lbl">Opening Qty *</label><input type="number" name="quantity" value="{{ old('quantity',0) }}" class="input" required></div>@endif
<div><label class="lbl">Reorder Level *</label><input type="number" name="reorder_level" value="{{ old('reorder_level',$part->reorder_level ?? 5) }}" class="input" required></div>
<div><label class="lbl">Location</label><input name="location" value="{{ old('location',$part->location) }}" class="input"></div>
<div><label class="text-sm flex items-center gap-2"><input type="checkbox" name="is_high_risk" value="1" {{ $part->is_high_risk?'checked':'' }}> High-risk item (AC gas, compressor…)</label></div>
<div class="md:col-span-3"><button class="btn bg-blue-600 text-white">Save Part</button></div>
</form>
@endsection
