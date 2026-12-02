@extends('layouts.public')
@section('title', ucwords(str_replace('-',' ',$slug)).' — Dubai Car Clinic Ltd')
@section('content')
<section class="relative py-20 overflow-hidden">
  <img src="{{ asset('images/engine.jpg') }}" alt="{{ $slug }}" class="absolute inset-0 w-full h-full object-cover opacity-30">
  <div class="absolute inset-0 bg-gradient-to-b from-[#05070D]/80 to-[#05070D]"></div>
  <div class="relative max-w-3xl mx-auto px-4">
    <p class="text-sky2 font-bold tracking-[.25em] text-xs">SERVICE DETAIL</p>
    <h1 class="font-display font-black text-4xl md:text-5xl mt-2 capitalize">{{ str_replace('-',' ',$slug) }}</h1>
    <p class="text-slate-300 mt-4">Dubai Car Clinic Ltd, Abuja, delivers professional {{ str_replace('-',' ',$slug) }} with transparent pricing, documented processes and verified outcomes. Start with a physical inspection — drive in, or talk to us first.</p>
    <div class="mt-6 flex flex-wrap gap-3"><a href="{{ route('public.inspection') }}" class="btn-royal">Book Inspection →</a><a href="{{ route('public.contact') }}" class="btn-ghost">Contact Us</a></div>
  </div>
</section>
@endsection
