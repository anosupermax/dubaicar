@extends('layouts.public')
@section('title','About — Your Trusted Car Plug in Nigeria | Dubai Car Clinic Ltd')
@section('content')

<section class="relative py-20 md:py-24 overflow-hidden">
  <img src="{{ asset('images/workshop.jpg') }}" alt="Dubai Car Clinic workshop in Abuja" class="absolute inset-0 w-full h-full object-cover opacity-40">
  <div class="absolute inset-0 bg-gradient-to-b from-[#05070D]/70 via-[#05070D]/85 to-[#05070D]"></div>
  <div class="relative max-w-4xl mx-auto px-4 text-center">
    <p class="text-sky2 font-bold tracking-[.25em] text-xs">ABOUT DUBAI CAR CLINIC LIMITED</p>
    <h1 class="font-display font-black text-4xl md:text-6xl mt-3">Your Trusted Car Plug<br>in Nigeria.</h1>
    <p class="text-lg text-slate-300 mt-4">We Sell, We Swap, We Fix, You Pay Small Small!</p>
    <div class="mt-7 flex flex-wrap justify-center gap-3">
      <a href="{{ route('public.cars') }}" class="btn-royal">Browse Cars →</a>
      <a href="{{ route('public.contact') }}" class="btn-ghost">Contact Us</a>
    </div>
  </div>
</section>

<section class="max-w-7xl mx-auto px-4 py-14 md:py-20 grid lg:grid-cols-3 gap-8 items-start">
  <div class="lg:col-span-2">
    <p class="text-sky2 font-bold tracking-[.25em] text-xs">WHO WE ARE</p>
    <h2 class="font-display font-black text-3xl md:text-4xl mt-2">A leading auto dealership and auto service centre.</h2>
    <p class="text-slate-300 mt-3">Dubai Car Clinic Limited is a leading Auto Dealership and Auto Service Center in Nigeria. We are located at Urban Market, Opposite ShopRite, Apo Resettlement, Abuja.</p>
    <div class="mt-7 grid gap-3">
      @foreach([
        ['01','Car Sales','Sale of clean Foreign Used Cars (Tokunbo) & Brand New Cars from 2010 to 2027 models with Original Customs Duty.'],
        ['02','Auto Repair & Servicing','Professional Auto Repair, Diagnosis & Servicing for all car brands.'],
        ['03','Flexible Financing','Flexible Car Financing Solutions that make car ownership and car repair easy for every Nigerian.'],
      ] as $s)
      <div class="card-dark p-5 flex gap-4"><p class="font-display font-black text-sky2 text-xl shrink-0">{{ $s[0] }}</p><div><p class="font-bold text-white">{{ $s[1] }}</p><p class="text-sm text-slate-400 mt-1">{{ $s[2] }}</p></div></div>
      @endforeach
    </div>
    <p class="font-display font-bold text-lg text-white mt-7">Our Strength: <span class="text-sky2">Transparency, Genuine Parts, Best Value, Flexible Payment.</span></p>
  </div>
  <div class="card-dark p-6 text-sm space-y-1.5">
    <p class="font-display font-bold text-lg mb-3">Contact Details</p>
    <p class="text-slate-400">Website: <a class="text-sky2 hover:underline" href="http://www.dubaicarclinic.com">www.dubaicarclinic.com</a></p>
    <p class="text-slate-400">Email: <a class="text-sky2 hover:underline" href="mailto:dubaicarclinic1@gmail.com">dubaicarclinic1@gmail.com</a> | <a class="text-sky2 hover:underline" href="mailto:info@dubaicarclinic.com">info@dubaicarclinic.com</a></p>
    <p class="text-slate-400">Phone: <a class="text-sky2 hover:underline" href="tel:+2349028002258">09028002258</a></p>
    <p class="text-slate-400">Location: Urban Market, Opposite ShopRite, Apo Resettlement, Abuja</p>
    <p class="font-bold text-white pt-3">Social Media</p>
    <p class="text-slate-400">Facebook: dubaicarclinic</p>
    <p class="text-slate-400">Instagram: dubaicarclinic_ng</p>
    <p class="text-slate-400">TikTok: dubaicarclinic20</p>
    <p class="font-bold text-white pt-3">Office Hours</p>
    <p class="text-slate-400">Mon–Fri: 9:00am – 5:00pm</p>
    <p class="text-slate-400">Sat: 10:00am – 3:00pm</p>
    <p class="text-slate-400">Public Holidays Observed</p>
  </div>
</section>

<section class="max-w-7xl mx-auto px-4 pb-14 md:pb-20">
  <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-center">
    @foreach([['1000+','Cars Sold'],['5000+','Cars Serviced'],['36','States Delivery'],['1 Year','Warranty']] as $s)
    <div class="card-dark p-6"><p class="font-display font-black text-3xl text-sky2">{{ $s[0] }}</p><p class="text-xs text-slate-400 mt-1">{{ $s[1] }}</p></div>
    @endforeach
  </div>
</section>

<section class="bg-[#070B1C] border-y border-white/10">
  <div class="max-w-7xl mx-auto px-4 py-14 md:py-20">
    <p class="text-sky2 font-bold tracking-[.25em] text-xs">WHY THOUSANDS TRUST US</p>
    <h2 class="font-display font-black text-3xl md:text-4xl mt-2 mb-7">Confidence in every drive.</h2>
    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-3">
      @foreach([
        'Original Customs Duty Guarantee',
        'Untouched Engine & Gear',
        'FREE Diagnosis & FREE A/C Diagnosis',
        '1 YR Warranty On Repairs + 1 YR A/C Warranty On A/C Repairs',
        'Pay 40% & Own a Car — Spread 60% for 38 Months',
        'Service With 60% & Spread 40% for 12 Months',
        'Best Market Value — No Cheating',
        'Nationwide Delivery To All 36 States',
      ] as $b)
      <div class="card-dark p-4 flex gap-2 items-center"><span class="text-emerald-400">✓</span><p class="text-sm text-slate-300">{{ $b }}</p></div>
      @endforeach
    </div>
  </div>
</section>

<section class="max-w-7xl mx-auto px-4 py-14 md:py-20">
  <div class="relative overflow-hidden rounded-3xl border border-[#2F5BFF]/30">
    <img src="{{ asset('images/road.jpg') }}" alt="Road to your next car" class="absolute inset-0 w-full h-full object-cover" loading="lazy">
    <div class="absolute inset-0 bg-gradient-to-r from-[#05070D]/95 via-[#0A1230]/90 to-[#1E3A8A]/60"></div>
    <div class="relative p-7 md:p-10">
      <p class="text-sky2 font-bold tracking-[.25em] text-xs">DUBAI CAR CLINIC LIMITED</p>
      <h2 class="font-display font-black text-2xl md:text-3xl mt-2">Drive with confidence today!</h2>
      <p class="text-sm text-slate-300 mt-3">Whether you want to BUY with 40%, SWAP your car, SERVICE with 60%, or get FREE DIAGNOSIS — we are here for you.</p>
      <p class="text-sm text-slate-300 mt-2">Urban Market, Opposite ShopRite, Apo Resettlement, Abuja.</p>
      <p class="text-sm text-slate-300 mt-1">09028002258 | dubaicarclinic1@gmail.com | info@dubaicarclinic.com</p>
      <div class="mt-5 flex flex-wrap gap-3">
        <a href="{{ route('public.inspection') }}" class="btn-royal">Book Inspection →</a>
        <a href="https://wa.me/2349028002258" target="_blank" rel="noopener" class="btn-ghost">WhatsApp Us</a>
      </div>
    </div>
  </div>
</section>

@endsection
