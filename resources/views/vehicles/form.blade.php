@extends('layouts.app')
@section('title', ($vehicle->exists ? 'Edit' : 'Add').' Vehicle')
@section('content')
<h1 class="text-xl font-black mb-4">{{ $vehicle->exists ? 'Edit' : 'Add' }} Vehicle</h1>
<form method="POST" action="{{ $vehicle->exists ? route('vehicles.update',$vehicle) : route('vehicles.store') }}" class="card grid md:grid-cols-3 gap-4">
@csrf @if($vehicle->exists) @method('PUT') @endif
<div><label class="lbl">Customer *</label><select name="customer_id" class="input" required>@foreach($customers as $c)<option value="{{ $c->id }}" {{ (old('customer_id',$vehicle->customer_id ?? $preselected ?? '')==$c->id)?'selected':'' }}>{{ $c->full_name }} — {{ $c->phone }}</option>@endforeach</select></div>
<div><label class="lbl">Plate Number *</label><input name="plate_number" value="{{ old('plate_number',$vehicle->plate_number) }}" class="input" required></div>
<div><label class="lbl">VIN / Chassis</label><input name="vin" value="{{ old('vin',$vehicle->vin) }}" class="input"></div>
<div><label class="lbl">Make *</label><select name="make" class="input" required><option value="">Select…</option>@foreach(['Mercedes-Benz','Toyota','Honda','Lexus','BMW','Audi','Hyundai','Kia','Nissan','Ford','Range Rover','Other'] as $m)<option {{ old('make',$vehicle->make)==$m?'selected':'' }}>{{ $m }}</option>@endforeach</select></div>
<div><label class="lbl">Model *</label><input name="model" value="{{ old('model',$vehicle->model) }}" class="input" required></div>
<div><label class="lbl">Year *</label><input name="year" type="number" min="1990" max="2027" value="{{ old('year',$vehicle->year) }}" class="input" required></div>
<div><label class="lbl">Type</label><input name="vehicle_type" value="{{ old('vehicle_type',$vehicle->vehicle_type) }}" class="input" placeholder="Sedan / SUV…"></div>
<div><label class="lbl">Color</label><input name="color" value="{{ old('color',$vehicle->color) }}" class="input"></div>
<div><label class="lbl">Mileage</label><input name="mileage" value="{{ old('mileage',$vehicle->mileage) }}" class="input"></div>
<div><label class="lbl">Fuel Level</label><select name="fuel_level" class="input"><option value="">—</option>@foreach(['Empty','1/4','1/2','3/4','Full'] as $f)<option {{ old('fuel_level',$vehicle->fuel_level)==$f?'selected':'' }}>{{ $f }}</option>@endforeach</select></div>
<div><label class="lbl">Transmission</label><select name="transmission" class="input"><option value="">—</option><option {{ old('transmission',$vehicle->transmission)=='Automatic'?'selected':'' }}>Automatic</option><option {{ old('transmission',$vehicle->transmission)=='Manual'?'selected':'' }}>Manual</option></select></div>
<div><label class="lbl">Engine</label><input name="engine" value="{{ old('engine',$vehicle->engine) }}" class="input"></div>
<div class="md:col-span-3"><label class="lbl">Condition</label><textarea name="condition" class="input" rows="2">{{ old('condition',$vehicle->condition) }}</textarea></div>
<div class="md:col-span-3"><label class="lbl">Accident History</label><textarea name="accident_history" class="input" rows="2">{{ old('accident_history',$vehicle->accident_history) }}</textarea></div>
<div class="md:col-span-3"><label class="lbl">Previous Repairs</label><textarea name="previous_repairs" class="input" rows="2">{{ old('previous_repairs',$vehicle->previous_repairs) }}</textarea></div>
<div class="md:col-span-3"><label class="lbl">Notes</label><textarea name="notes" class="input" rows="2">{{ old('notes',$vehicle->notes) }}</textarea></div>
<div class="md:col-span-3 flex gap-2"><button class="btn bg-blue-600 text-white">Save Vehicle</button><a href="{{ route('vehicles.index') }}" class="btn bg-slate-200">Cancel</a></div>
</form>
@endsection
