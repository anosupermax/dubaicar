@extends('layouts.app')
@section('title','Technician Form')
@section('content')
<h1 class="text-xl font-black mb-4">Technician</h1>
<form method="POST" action="{{ $tech->exists ? route('technicians.update',$tech) : route('technicians.store') }}" class="card grid md:grid-cols-2 gap-4">
@csrf @if($tech->exists) @method('PUT') @endif
<div><label class="lbl">Name *</label><input name="name" value="{{ old('name',$tech->name) }}" class="input" required></div>
<div><label class="lbl">Phone</label><input name="phone" value="{{ old('phone',$tech->phone) }}" class="input"></div>
<div><label class="lbl">Specialization</label><input name="specialization" value="{{ old('specialization',$tech->specialization) }}" class="input" placeholder="AC / Diagnostics / Engine…"></div>
<div><label class="lbl">Employment Date</label><input type="date" name="employment_date" value="{{ old('employment_date', optional($tech->employment_date)->format('Y-m-d')) }}" class="input"></div>
<div><label class="lbl">Linked Login (optional)</label><select name="user_id" class="input"><option value="">—</option>@foreach($users as $u)<option value="{{ $u->id }}" {{ $tech->user_id==$u->id?'selected':'' }}>{{ $u->name }}</option>@endforeach</select></div>
<div><label class="lbl">Status</label><select name="status" class="input"><option {{ $tech->status=='Active'?'selected':'' }}>Active</option><option {{ $tech->status=='Inactive'?'selected':'' }}>Inactive</option></select></div>
<div class="md:col-span-2"><button class="btn bg-blue-600 text-white">Save</button></div>
</form>
@endsection
