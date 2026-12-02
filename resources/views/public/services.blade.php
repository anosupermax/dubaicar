@extends('layouts.public')
@section('title','Our Services — Dubai Car Clinic Ltd')
@section('content')
<section class="max-w-7xl mx-auto px-4 pt-14 pb-8">
  <p class="text-sky2 font-bold tracking-[.25em] text-xs">COMPANY SERVICES</p>
  <h1 class="font-display font-black text-4xl md:text-5xl mt-2">Everything your car needs.<br>One roof.</h1>
</section>
<section class="max-w-7xl mx-auto px-4 pb-16 grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
  @foreach([
    ['car-sales','Car Sales','images/car-bmw.jpg','Hand-picked, inspected vehicles with verified papers.'],
    ['car-purchase','Car Purchase','images/car-red.jpg','Sell us your car — fair valuation, fast payment.'],
    ['car-swap','Car Swap','images/car-porsche.jpg','Trade up: we value both cars, you pay the difference.'],
    ['auto-repair','Auto Repair','images/workshop.jpg','Dealer-level repairs, genuine parts, QC-checked.'],
    ['diagnostics','Diagnostics','images/engine.jpg','Computerised scanning that finds the real fault fast.'],
    ['pay-later','Service Now, Pay Later','images/service.jpg','60% today, 40% over 12 months. 1-year AC warranty.'],
    ['auto-loans','Car Loan','images/interior.jpg','Pay 40% equity & drive — spread 60% for up to 38 months.'],
    ['delivery','Nationwide Delivery','images/road.jpg','Bought in Abuja, delivered anywhere in Nigeria.'],
    ['inspection','Physical Inspection','images/hero.jpg','Pre-purchase and condition inspections you can trust.'],
  ] as $s)
  <a href="{{ $s[0]==='pay-later' ? route('public.pay-later') : ($s[0]==='auto-loans' ? route('public.car-loan') : route('public.service',$s[0])) }}" class="card-dark overflow-hidden img-zoom group">
    <div class="h-48 overflow-hidden"><img src="{{ asset($s[2]) }}" alt="{{ $s[1] }}" class="w-full h-full object-cover" loading="lazy"></div>
    <div class="p-5"><p class="font-display font-bold text-lg">{{ $s[1] }}</p><p class="text-sm text-slate-400 mt-1">{{ $s[3] }}</p>
    <p class="text-sm font-bold text-sky2 mt-3 group-hover:translate-x-1 transition">Learn more →</p></div>
  </a>
  @endforeach
</section>
@endsection
