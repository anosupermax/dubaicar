@extends('layouts.public')
@section('title','Contact Us — Dubai Car Clinic Ltd')
@section('content')
<section class="max-w-6xl mx-auto px-4 py-14 grid lg:grid-cols-2 gap-8">
  <div>
    <p class="text-sky2 font-bold tracking-[.25em] text-xs">GET IN TOUCH</p>
    <h1 class="font-display font-black text-4xl md:text-5xl mt-2">Talk to the clinic.</h1>
    <p class="text-slate-400 mt-3">Sales, servicing, inspections or pay-later enquiries — send a message and our team will call you back.</p>
    <div class="mt-6 space-y-3 text-sm">
      <div class="card-dark p-4">📍 <b>Abuja, Nigeria</b><br><span class="text-slate-400">Mon–Sat, 8:00am – 6:00pm</span></div>
      <div class="card-dark p-4">⚡ <b>Fast response</b><br><span class="text-slate-400">Inspection bookings confirmed by phone.</span></div>
    </div>
    @if($selectedCar)
      <div class="mt-6">
        <p class="font-display font-bold text-lg mb-2">Enquiring about {{ $selectedCar->make }} {{ $selectedCar->model }}@if($selectedCar->year) {{ $selectedCar->year }}@endif</p>
        <img src="{{ $selectedCar->display_image }}" alt="{{ $selectedCar->make }} {{ $selectedCar->model }} enquiry photo" class="rounded-3xl border border-[#2F5BFF]/25 h-56 w-full object-cover" loading="lazy">
      </div>
    @else
      <img src="{{ asset('images/interior.jpg') }}" alt="Premium car interior" class="rounded-3xl border border-[#2F5BFF]/25 mt-6 h-56 w-full object-cover" loading="lazy">
    @endif
  </div>
  <div class="card-dark p-7">
    <p class="font-display font-bold text-xl mb-4">Send a message</p>
    @if(session('success'))<div class="bg-emerald-500/10 border border-emerald-500/40 text-emerald-300 rounded-xl px-4 py-3 text-sm mb-4">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="bg-red-500/10 border border-red-500/40 text-red-300 rounded-xl px-4 py-3 text-sm mb-4">@foreach($errors->all() as $e)<p>{{ $e }}</p>@endforeach</div>@endif
    <form method="POST" action="{{ route('public.contact-store') }}" class="space-y-3">@csrf
      @if($selectedCar)<input type="hidden" name="vehicle_sale_id" value="{{ $selectedCar->id }}">@endif
      <input name="name" class="w-full bg-black/50 border border-white/15 rounded-xl px-4 py-3 text-sm focus:border-[#2F5BFF] focus:outline-none" placeholder="Your name *" required>
      <input name="phone" class="w-full bg-black/50 border border-white/15 rounded-xl px-4 py-3 text-sm focus:border-[#2F5BFF] focus:outline-none" placeholder="Phone *" required>
      <textarea name="message" rows="5" class="w-full bg-black/50 border border-white/15 rounded-xl px-4 py-3 text-sm focus:border-[#2F5BFF] focus:outline-none" placeholder="How can we help? *" required></textarea>
      <button class="btn-royal w-full justify-center">Send Message →</button>
    </form>
  </div>
</section>
@endsection
