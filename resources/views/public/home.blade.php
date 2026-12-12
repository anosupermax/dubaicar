@extends('layouts.public')
@section('title','Dubai Car Clinic Ltd — Buy, Service & Maintain Your Car')
@section('content')

<!-- HERO -->
<section class="relative min-h-[88vh] flex items-center overflow-hidden">
  <img src="{{ asset('images/hero.jpg') }}" alt="Premium car at Dubai Car Clinic" class="absolute inset-0 w-full h-full object-cover">
  <div class="absolute inset-0 bg-gradient-to-r from-[#05070D] via-[#05070D]/80 to-transparent"></div>
  <div class="absolute inset-0 bg-gradient-to-t from-[#05070D] via-transparent to-[#05070D]/40"></div>
  <div class="relative max-w-7xl mx-auto px-4 py-24 w-full home-hero-content">
    <div class="max-w-3xl">
      <p class="inline-flex items-center gap-2 text-xs font-bold tracking-[.25em] text-sky2 border border-[#2F5BFF]/40 bg-[#1E3A8A]/30 rounded-full px-4 py-1.5">● YOUR TRUSTED CAR PLUG IN NIGERIA</p>
      <h1 class="font-display font-black text-4xl md:text-6xl leading-[1.05] mt-5">Drive With Confidence.<br><span class="text-transparent bg-clip-text bg-gradient-to-r from-[#7FA6FF] to-[#2F5BFF]">Buy, Service &amp; Maintain</span> Your Car With Dubai Car Clinic Limited.</h1>
      <p class="mt-5 text-slate-300 text-base md:text-lg">We Sell, We Swap, We Fix, You Pay Small Small!</p>
      <p class="mt-2 text-sm text-slate-400">Abuja &nbsp;•&nbsp; Mon–Fri 9AM–5PM &nbsp;•&nbsp; Sat 10AM–3PM &nbsp;•&nbsp; Public Holidays Observed</p>
      <div class="mt-8 flex flex-wrap gap-3">
        <a href="{{ route('public.car-loan') }}" class="btn-royal">Pay 40% &amp; Own a Car →</a>
        <a href="{{ route('public.pay-later') }}" class="btn-ghost">Service With 60%</a>
        <a href="{{ route('public.cars') }}" class="btn-ghost">Browse Cars</a>
      </div>
      <div class="mt-10 grid grid-cols-3 max-w-md gap-4">
        <div><p class="font-display font-black text-2xl md:text-3xl">40%</p><p class="text-xs text-slate-400">Equity, own now</p></div>
        <div><p class="font-display font-black text-2xl md:text-3xl">60%</p><p class="text-xs text-slate-400">Service financing</p></div>
        <div><p class="font-display font-black text-2xl md:text-3xl">1-Yr</p><p class="text-xs text-slate-400">Warranty</p></div>
      </div>
    </div>
  </div>
</section>

<!-- BRAND MARQUEE -->
<div class="border-y border-white/10 bg-[#070B1C] py-4 overflow-hidden">
  <div class="marquee font-display font-bold text-slate-500 tracking-[.2em] text-sm">
    <span>CAR SALES ✦ CAR SWAP ✦ CAR FINANCING ✦ AUTO REPAIR ✦ FREE DIAGNOSIS ✦ NATIONWIDE DELIVERY ✦&nbsp;</span>
    <span>CAR SALES ✦ CAR SWAP ✦ CAR FINANCING ✦ AUTO REPAIR ✦ FREE DIAGNOSIS ✦ NATIONWIDE DELIVERY ✦&nbsp;</span>
  </div>
</div>

<!-- OFFERS -->
<section class="max-w-7xl mx-auto px-4 py-16 md:py-20">
  <div class="flex items-end justify-between flex-wrap gap-3 mb-8">
    <div><p class="text-sky2 font-bold tracking-[.25em] text-xs">PAY SMALL SMALL</p>
    <h2 class="font-display font-black text-3xl md:text-4xl mt-2">Pay 40% &amp; own a car.<br>Service your car with just 60%.</h2></div>
  </div>
  <div class="grid md:grid-cols-2 gap-5">
    <div class="card-dark p-6 md:p-8">
      <p class="text-sky2 font-bold tracking-[.25em] text-xs">OFFER 1</p>
      <h3 class="font-display font-black text-2xl mt-2">Pay 40% &amp; drive your car home.</h3>
      <p class="text-sm text-slate-400 mt-2">Own any car from 2010–2027 without complete cash!</p>
      <ul class="mt-5 space-y-2 text-sm text-slate-300">
        @foreach(['Choose any car from our lot','MAX KYC in 1–2 weeks (NO PAYMENT during verification)','Pay 40% after approval & drive home same day','Spread 60% for up to 38 MONTHS!'] as $o)
        <li class="flex gap-2"><span class="text-emerald-400">✓</span>{{ $o }}</li>
        @endforeach
      </ul>
      <a href="{{ route('public.car-loan') }}" class="btn-royal !py-2.5 !px-5 text-sm mt-6">Start Your Car Purchase →</a>
    </div>
    <div class="card-dark p-6 md:p-8">
      <p class="text-sky2 font-bold tracking-[.25em] text-xs">OFFER 2</p>
      <h3 class="font-display font-black text-2xl mt-2">Service now &amp; pay later.</h3>
      <p class="text-sm text-slate-400 mt-2">Don't park your car because of money!</p>
      <ul class="mt-5 space-y-2 text-sm text-slate-300">
        @foreach(['FREE Diagnosis for all cars 2010–2027 + FREE A/C Diagnosis','Pay only 60% of repair bill now','We schedule 40% for 12 MONTHS','1 YEAR WARRANTY ON ALL REPAIRS + 1 YEAR A/C WARRANTY ON ANY A/C REPAIRS!'] as $o)
        <li class="flex gap-2"><span class="text-emerald-400">✓</span>{{ $o }}</li>
        @endforeach
      </ul>
      <a href="{{ route('public.pay-later') }}" class="btn-royal !py-2.5 !px-5 text-sm mt-6">See Repair Financing →</a>
    </div>
  </div>
</section>

<!-- ABOUT -->
<section class="bg-[#070B1C] border-y border-white/10">
  <div class="max-w-7xl mx-auto px-4 py-16 md:py-20 grid lg:grid-cols-2 gap-10 items-center">
    <div>
      <p class="text-sky2 font-bold tracking-[.25em] text-xs">ABOUT DUBAI CAR CLINIC LIMITED</p>
      <h2 class="font-display font-black text-3xl md:text-4xl mt-2">More than car sales. Confidence to drive.</h2>
      <p class="text-slate-300 mt-3">Dubai Car Clinic Limited is a trusted auto dealership and auto clinic in Abuja, Nigeria. We sell clean Foreign Used Cars (Tokunbo) with Original Customs Duty (2010–2027) and we fix all car brands with expert technicians.</p>
      <p class="text-slate-300 mt-2">We are not just selling cars, we are giving Nigerians confidence to drive. With our flexible financing, free diagnosis, and 1-year warranty, you are covered.</p>
      <p class="font-display font-bold text-white mt-5">Our Strength: <span class="text-sky2">Transparency, Genuine Parts, Best Value, Flexible Payment.</span></p>
      <div class="mt-6 flex flex-wrap gap-3">
        <a href="{{ route('public.about') }}" class="btn-ghost !py-2.5 !px-5 text-sm">Learn About Us →</a>
        <a href="{{ route('public.car-purchase') }}" class="btn-ghost !py-2.5 !px-5 text-sm">Car Financing</a>
      </div>
    </div>
    <div class="grid grid-cols-2 gap-4">
      @foreach([['1000+','Cars Sold'],['5000+','Cars Serviced'],['All 36','States Delivery'],['1 Year','Warranty']] as $s)
      <div class="card-dark p-6 text-center"><p class="font-display font-black text-3xl text-sky2">{{ $s[0] }}</p><p class="text-xs text-slate-400 mt-1">{{ $s[1] }}</p></div>
      @endforeach
    </div>
  </div>
</section>

<!-- SERVICES -->
<section class="max-w-7xl mx-auto px-4 py-16 md:py-20">
  <div class="flex items-end justify-between flex-wrap gap-3 mb-8">
    <div><p class="text-sky2 font-bold tracking-[.25em] text-xs">OUR SERVICES</p>
    <h2 class="font-display font-black text-3xl md:text-4xl mt-2">One plug for everything<br>your car needs.</h2></div>
    <a href="{{ route('public.services') }}" class="btn-ghost !py-2.5 !px-5 text-sm">All services →</a>
  </div>
  <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
    @foreach([
      ['images/car-bmw.jpg','Car Sales (2010–2027)','Toyota, Lexus, Benz, Honda, Hyundai, Kia, Nissan, BMW, Audi, Range Rover, Buses & Trucks. All with original customs duty.','public.cars'],
      ['images/car-porsche.jpg','Car Swap / Trade-In','Bring your old car, we value it, you choose a new one. Swap same day. You can also swap with loan — pay 40% of difference.','public.car-swap'],
      ['images/workshop.jpg','Auto Service & Repair','Engine, Gearbox, Electrical, A/C, Suspension, Brakes, Body Work, Painting, Servicing. Genuine parts + expert hands.','public.auto-repairs'],
      ['images/road.jpg','Nationwide Delivery','Buy from anywhere in Nigeria. Send your trusted person to inspect in Abuja, pay into company account, we deliver to your doorstep with insurance.','public.service.delivery'],
    ] as $s)
    <a href="{{ $s[3]==='public.service.delivery' ? route('public.service','delivery') : route($s[3]) }}" class="card-dark overflow-hidden img-zoom group">
      <div class="h-44 overflow-hidden"><img src="{{ asset($s[0]) }}" alt="{{ $s[1] }}" class="w-full h-full object-cover" loading="lazy"></div>
      <div class="p-5"><p class="font-display font-bold text-lg">{{ $s[1] }}</p><p class="text-sm text-slate-400 mt-1">{{ $s[2] }}</p>
      <p class="text-sm font-bold text-sky2 mt-3 group-hover:translate-x-1 transition">Explore →</p></div>
    </a>
    @endforeach
  </div>
</section>

<!-- WHY TRUST -->
<section class="bg-[#070B1C] border-y border-white/10">
  <div class="max-w-7xl mx-auto px-4 py-16 md:py-20">
    <p class="text-sky2 font-bold tracking-[.25em] text-xs">WHY THOUSANDS TRUST DUBAI CAR CLINIC</p>
    <h2 class="font-display font-black text-3xl md:text-4xl mt-2 mb-7">Confidence in every drive.</h2>
    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-3">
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

<!-- LATEST CARS -->
<section class="max-w-7xl mx-auto px-4 py-16 md:py-20">
  <div class="flex items-end justify-between flex-wrap gap-3 mb-8">
    <div><p class="text-sky2 font-bold tracking-[.25em] text-xs">SHOWROOM</p>
    <h2 class="font-display font-black text-3xl md:text-4xl mt-2">Latest cars for sale (2010–2027).</h2></div>
    <a href="{{ route('public.cars') }}" class="btn-ghost !py-2.5 !px-5 text-sm">View all cars →</a>
  </div>
  <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
    @forelse($cars as $c)
    <a href="{{ route('public.car-show',$c) }}" class="card-dark overflow-hidden img-zoom group">
      <div class="h-56 overflow-hidden relative">
        <img src="{{ $c->display_image }}" alt="{{ $c->make }} {{ $c->model }}" class="w-full h-full object-cover" loading="lazy">
        <span class="absolute top-3 left-3 text-[11px] font-bold bg-[#1E3A8A] text-white px-3 py-1 rounded-full">{{ $c->sale_status }}</span>
      </div>
      <div class="p-5">
        <p class="font-display font-bold text-lg">{{ $c->make }} {{ $c->model }} <span class="text-slate-400 font-medium">({{ $c->year }})</span></p>
        <p class="text-xs text-slate-400 mt-1">{{ $c->color ?? '—' }} • {{ $c->mileage ?? '—' }}@if($c->plate_number) • {{ $c->plate_number }}@endif</p>
        <div class="flex items-center justify-between mt-3"><p class="font-display font-black text-xl text-sky2">₦{{ number_format($c->price_kobo/100,2) }}</p><span class="text-sm font-bold group-hover:translate-x-1 transition">View →</span></div>
      </div>
    </a>
    @empty
    <div class="card-dark p-8 sm:col-span-2 lg:col-span-3 text-center text-slate-400">New arrivals landing soon — <a class="text-sky2 underline font-bold" href="{{ route('public.contact') }}">contact us</a> to reserve ahead.</div>
    @endforelse
  </div>
  <div class="mt-10 text-center">
    <a href="{{ route('public.cars') }}" class="btn-royal">View more cars →</a>
  </div>
</section>

<!-- PHYSICAL INSPECTION -->
<section class="bg-[#070B1C] border-y border-white/10">
  <div class="max-w-7xl mx-auto px-4 py-16 md:py-20 grid lg:grid-cols-2 gap-8 items-start">
    <div>
      <p class="text-amber-400 font-bold tracking-[.25em] text-xs">PHYSICAL INSPECTION IS MANDATORY!</p>
      <h2 class="font-display font-black text-3xl md:text-4xl mt-2">See it before you pay for it.</h2>
      <p class="text-slate-300 mt-3">Customer physical inspection or his friends or relative can inspect any of our services.</p>
      <p class="text-slate-300 mt-2">We encourage you to visit our office and see before you pay.</p>
      <div class="card-dark p-5 mt-6">
        <p class="font-display font-bold text-white">Office Hours</p>
        <p class="text-sm text-slate-400 mt-1">Monday to Friday: 9:00am – 5:00pm</p>
        <p class="text-sm text-slate-400">Saturday: 10:00am – 3:00pm</p>
        <p class="text-sm text-slate-400">We observe all public holidays</p>
        <p class="text-sm text-slate-400 mt-3"><span class="font-bold text-white">Address:</span> Urban Market, Opposite ShopRite, Apo Resettlement, Abuja.</p>
      </div>
      <div class="mt-5 flex flex-wrap gap-3">
        <a href="https://wa.me/2349028002258" target="_blank" rel="noopener" class="btn-ghost">WhatsApp 09028002258</a>
        <a href="{{ route('public.inspection') }}" class="btn-ghost">Inspection Page</a>
      </div>
    </div>
    <div class="card-dark p-7">
      <p class="font-display font-bold text-xl mb-4">Book for inspection now</p>
      @if(session('success'))<div class="bg-emerald-500/10 border border-emerald-500/40 text-emerald-300 rounded-xl px-4 py-3 text-sm mb-4">{{ session('success') }}</div>@endif
      @if($errors->any())<div class="bg-red-500/10 border border-red-500/40 text-red-300 rounded-xl px-4 py-3 text-sm mb-4">@foreach($errors->all() as $e)<p>{{ $e }}</p>@endforeach</div>@endif
      <form method="POST" action="{{ route('public.inspection-store') }}" class="space-y-3">@csrf
        <input name="name" class="w-full bg-black/50 border border-white/15 rounded-xl px-4 py-3 text-sm focus:border-[#2F5BFF] focus:outline-none" placeholder="Your name *" required>
        <input name="phone" class="w-full bg-black/50 border border-white/15 rounded-xl px-4 py-3 text-sm focus:border-[#2F5BFF] focus:outline-none" placeholder="Phone *" required>
        <input name="interest" class="w-full bg-black/50 border border-white/15 rounded-xl px-4 py-3 text-sm focus:border-[#2F5BFF] focus:outline-none" placeholder="Car / Service interested in">
        <select name="inspector" class="w-full bg-black/50 border border-white/15 rounded-xl px-4 py-3 text-sm focus:border-[#2F5BFF] focus:outline-none">
          <option value="Self">Who will inspect? — Self</option>
          <option value="Friend">Who will inspect? — Friend</option>
          <option value="Relative">Who will inspect? — Relative</option>
        </select>
        <div class="grid grid-cols-2 gap-2">
          <input type="date" name="preferred_date" class="w-full bg-black/50 border border-white/15 rounded-xl px-4 py-3 text-sm focus:border-[#2F5BFF] focus:outline-none [color-scheme:dark]">
          <input type="time" name="preferred_time" class="w-full bg-black/50 border border-white/15 rounded-xl px-4 py-3 text-sm focus:border-[#2F5BFF] focus:outline-none [color-scheme:dark]">
        </div>
        <button class="btn-royal w-full justify-center">Book Inspection Slot →</button>
      </form>
      <p class="text-xs text-slate-500 mt-3">Prefer WhatsApp? Message <a class="text-sky2 underline" href="https://wa.me/2349028002258" target="_blank" rel="noopener">09028002258</a> to book your slot.</p>
    </div>
  </div>
</section>

<!-- CTA + OFFICIAL WARNING -->
<section class="max-w-7xl mx-auto px-4 py-16 md:py-20 grid lg:grid-cols-2 gap-6 items-start">
  <div class="relative overflow-hidden rounded-3xl border border-[#2F5BFF]/30">
    <img src="{{ asset('images/road.jpg') }}" alt="Drive with confidence" class="absolute inset-0 w-full h-full object-cover" loading="lazy">
    <div class="absolute inset-0 bg-gradient-to-r from-[#05070D]/95 via-[#0A1230]/90 to-[#1E3A8A]/60"></div>
    <div class="relative p-7 md:p-9">
      <p class="text-sky2 font-bold tracking-[.25em] text-xs">DRIVE WITH CONFIDENCE TODAY!</p>
      <h2 class="font-display font-black text-3xl mt-2">We Sell, We Swap, We Fix, You Pay Small Small!</h2>
      <p class="text-sm text-slate-300 mt-3">Whether you want to BUY with 40%, SWAP your car, SERVICE with 60%, or get FREE DIAGNOSIS — we are here for you.</p>
      <div class="mt-5 flex flex-wrap gap-3">
        <a href="{{ route('public.contact') }}" class="btn-royal">Contact Us →</a>
        <a href="tel:+2349028002258" class="btn-ghost">Call 09028002258</a>
      </div>
      <p class="text-xs text-slate-400 mt-5">09028002258 | dubaicarclinic1@gmail.com | info@dubaicarclinic.com</p>
      <p class="text-xs text-slate-400 mt-1">Facebook: dubaicarclinic | Instagram: dubaicarclinic_ng | TikTok: dubaicarclinic20</p>
    </div>
  </div>
  <div class="card-dark p-6 md:p-8 border-amber-400/40">
    <p class="text-amber-400 font-bold tracking-[.25em] text-xs">OFFICIAL WARNING</p>
    <ul class="mt-4 space-y-3 text-sm text-slate-300">
      @foreach([
        'No staff is authorized to collect money into a personal account. All payments to the OFFICIAL COMPANY ACCOUNT ONLY.',
        'Every financed and swapped car MUST be comprehensively insured.',
        'Physical inspection before payment is MANDATORY.',
        'MAX KYC is applied for security.',
        'Beware of scammers!',
      ] as $w)
      <li class="flex gap-2"><span class="text-amber-400 shrink-0">⚠</span>{{ $w }}</li>
      @endforeach
    </ul>
    <p class="text-xs text-slate-500 mt-5">Dubai Car Clinic Limited — Urban Market, Opp ShopRite, Apo Resettlement, Abuja.<br>Mon–Fri 9AM–5PM | Sat 10AM–3PM | Public Holidays Observed.</p>
  </div>
</section>

@endsection
