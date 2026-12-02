@extends('layouts.app')
@section('title','Settings')
@section('content')
<h1 class="text-xl font-black mb-4">⚙️ Settings</h1>
<form method="POST" action="{{ route('admin.settings-save') }}" class="card grid md:grid-cols-2 gap-4">
@csrf
<div><label class="lbl">Company Name</label><input name="company_name" value="{{ $settings->firstWhere('key','company_name')?->value ?? 'Dubai Car Clinic Ltd' }}" class="input"></div>
<div><label class="lbl">Location</label><input name="location" value="{{ $settings->firstWhere('key','location')?->value ?? 'Abuja, Nigeria' }}" class="input"></div>
<div><label class="lbl">Phone</label><input name="phone" value="{{ $settings->firstWhere('key','phone')?->value }}" class="input"></div>
<div><label class="lbl">Email</label><input name="email" value="{{ $settings->firstWhere('key','email')?->value }}" class="input"></div>
<div class="md:col-span-2"><label class="lbl">Terms & Conditions (60/40)</label><textarea name="terms_6040" rows="3" class="input">{{ $settings->firstWhere('key','terms_6040')?->value }}</textarea></div>
<div class="md:col-span-2"><button class="btn bg-blue-600 text-white">Save Settings</button></div>
</form>
@endsection
