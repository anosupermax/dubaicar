@extends('layouts.app')
@section('title','Vehicle Intake — '.$vehicle->plate_number)
@section('content')
<h1 class="text-xl font-black mb-1">Vehicle Intake — {{ $vehicle->plate_number }}</h1>
<p class="text-sm text-slate-500 mb-4">Digital inspection. Photos can be captured with a phone camera.</p>
<form method="POST" action="{{ route('vehicles.intake-store',$vehicle) }}" enctype="multipart/form-data" class="card grid md:grid-cols-3 gap-4">
@csrf
<div><label class="lbl">Plate Number *</label><input name="plate_number" value="{{ $vehicle->plate_number }}" class="input" required></div>
<div><label class="lbl">Chassis Number</label><input name="chassis_number" value="{{ $vehicle->vin }}" class="input"></div>
<div><label class="lbl">Mileage</label><input name="mileage" value="{{ $vehicle->mileage }}" class="input"></div>
<div><label class="lbl">Fuel Level</label><select name="fuel_level" class="input">@foreach(['','Empty','1/4','1/2','3/4','Full'] as $f)<option value="{{ $f }}" {{ $vehicle->fuel_level==$f?'selected':'' }}>{{ $f ?: '—' }}</option>@endforeach</select></div>
<div><label class="lbl">Make *</label><input name="car_make" value="{{ $vehicle->make }}" class="input" required></div>
<div><label class="lbl">Model *</label><input name="car_model" value="{{ $vehicle->model }}" class="input" required></div>
<div><label class="lbl">Year</label><input name="car_year" type="number" value="{{ $vehicle->year }}" class="input"></div>
<div><label class="lbl">Color</label><input name="car_color" value="{{ $vehicle->color }}" class="input"></div>
<div><label class="lbl">Spare Tyre</label><select name="spare_tyre" class="input"><option value="">—</option><option>Present</option><option>Missing</option><option>Damaged</option></select></div>
<div><label class="lbl">Jack</label><select name="jack" class="input"><option value="">—</option><option>Present</option><option>Missing</option><option>Damaged</option></select></div>
<div><label class="lbl">Wheel Spanner</label><select name="wheel_spanner" class="input"><option value="">—</option><option>Present</option><option>Missing</option><option>Damaged</option></select></div>
<div><label class="lbl">Body</label><select name="body_condition" class="input"><option value="">—</option><option>No Damage</option><option>Dent</option><option>Scratch</option><option>Accident Damage</option></select></div>
<div class="md:col-span-3"><label class="lbl">Accident History</label><textarea name="accident_history" class="input" rows="2"></textarea></div>
<div><label class="lbl">Dents</label><input name="dents" class="input"></div>
<div><label class="lbl">Scratches</label><input name="scratches" class="input"></div>
<div><label class="lbl">Existing Damage</label><input name="existing_damage" class="input"></div>
<div class="md:col-span-3"><label class="lbl">Customer Complaint *</label><textarea name="customer_complaint" class="input" rows="3" required></textarea></div>
<div class="md:col-span-3"><label class="lbl">Photos (front, rear, left, right, dashboard, damage) — camera supported</label><input type="file" name="photos[]" accept="image/*" capture="environment" multiple class="input"></div>
<div class="md:col-span-3"><button class="btn bg-blue-600 text-white">Save Intake Inspection</button></div>
</form>
@endsection
