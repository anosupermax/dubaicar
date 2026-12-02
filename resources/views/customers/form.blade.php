@extends('layouts.app')
@section('title', ($customer->exists ? 'Edit' : 'Add').' Customer')
@section('content')
<h1 class="text-xl font-black mb-4">{{ $customer->exists ? 'Edit' : 'Add' }} Customer</h1>
<form method="POST" action="{{ $customer->exists ? route('customers.update',$customer) : route('customers.store') }}" enctype="multipart/form-data" class="card grid md:grid-cols-2 gap-4">
@csrf @if($customer->exists) @method('PUT') @endif
<div><label class="lbl">Full Name *</label><input name="full_name" value="{{ old('full_name',$customer->full_name) }}" class="input" required></div>
<div><label class="lbl">Phone *</label><input name="phone" value="{{ old('phone',$customer->phone) }}" class="input" required></div>
<div><label class="lbl">Email</label><input name="email" type="email" value="{{ old('email',$customer->email) }}" class="input"></div>
<div><label class="lbl">State</label><input name="state" value="{{ old('state',$customer->state) }}" class="input"></div>
<div><label class="lbl">LGA</label><input name="lga" value="{{ old('lga',$customer->lga) }}" class="input"></div>
<div class="md:col-span-2"><label class="lbl">Address</label><input name="address" value="{{ old('address',$customer->address) }}" class="input"></div>
<div><label class="lbl">Valid ID Type</label><input name="id_type" value="{{ old('id_type',$customer->id_type) }}" class="input" placeholder="Driver's Licence / NIN / Passport"></div>
<div><label class="lbl">ID Number</label><input name="id_number" value="{{ old('id_number',$customer->id_number) }}" class="input"></div>
<div><label class="lbl">ID Document (jpg/png/pdf, max 5MB)</label><input type="file" name="id_document" class="input"></div>
<div><label class="lbl">Proof of Address</label><input type="file" name="proof_of_address" class="input"></div>
<div><label class="lbl">Guarantor Name</label><input name="guarantor_name" value="{{ old('guarantor_name',$customer->guarantor_name) }}" class="input"></div>
<div><label class="lbl">Guarantor Phone</label><input name="guarantor_phone" value="{{ old('guarantor_phone',$customer->guarantor_phone) }}" class="input"></div>
<div class="md:col-span-2"><label class="lbl">Guarantor Address</label><input name="guarantor_address" value="{{ old('guarantor_address',$customer->guarantor_address) }}" class="input"></div>
<div><label class="lbl">Guarantor ID</label><input type="file" name="guarantor_id" class="input"></div>
<div><label class="lbl">Notes</label><input name="notes" value="{{ old('notes',$customer->notes) }}" class="input"></div>
<div class="md:col-span-2 flex gap-2"><button class="btn bg-blue-600 text-white">Save Customer</button><a href="{{ route('customers.index') }}" class="btn bg-slate-200">Cancel</a></div>
</form>
@endsection
