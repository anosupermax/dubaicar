@extends('layouts.public')
@section('title','Car Sales — Dubai Car Clinic Ltd')
@section('content')
<section class="max-w-7xl mx-auto px-4 pt-14 pb-8">
  <p class="text-sky2 font-bold tracking-[.25em] text-xs">SHOWROOM</p>
  <h1 class="font-display font-black text-4xl md:text-5xl mt-2">Car Sales</h1>
  <p class="text-slate-400 mt-2">Every listing is inspected, verified and workshop-certified before it reaches this page.</p>

  <div class="card-dark p-6 md:p-8 mt-8 max-w-4xl">
    <p class="text-sky2 font-bold tracking-[.25em] text-xs">DUBAI CAR CLINIC LIMITED — CAR SALES PROFILE</p>
    <p class="text-slate-300 mt-3">Welcome to Dubai Car Clinic Limited, your trusted destination for quality foreign-used and Nigerian-used cars.</p>
    <p class="text-slate-300 mt-2">We specialize in giving out good quality cars at discounted prices. Our goal is simple: to help every customer drive their dream car without breaking the bank.</p>
    <h2 class="font-display font-bold text-xl mt-6">Why Buy From Us?</h2>
    <ul class="mt-3 grid sm:grid-cols-2 gap-x-6 gap-y-2 text-sm text-slate-300">
      <li><span class="font-bold text-white">Quality Guaranteed</span> — Every car is thoroughly inspected and tested before sale.</li>
      <li><span class="font-bold text-white">Discounted Prices</span> — Best market deals on all our vehicles.</li>
      <li><span class="font-bold text-white">Wide Selection</span> — Toyota, Lexus, Mercedes-Benz, Honda, Range Rover and more.</li>
      <li><span class="font-bold text-white">Nationwide Delivery</span> — We deliver to all states in Nigeria.</li>
      <li><span class="font-bold text-white">Trusted &amp; Reliable</span> — We value honesty and customer satisfaction.</li>
    </ul>
    <p class="text-slate-300 mt-6">Whether you are looking for a clean Family car, a Luxury SUV, or a strong business vehicle, Dubai Car Clinic Ltd has the perfect car for you.</p>
    <p class="font-bold text-white mt-5">Contact Us Today For Your Next Car.</p>
    <p class="text-slate-400 mt-1">Your satisfaction is our priority. Drive with confidence, drive with Dubai Car Clinic Ltd.</p>
    <a href="{{ route('public.contact') }}" class="btn-royal !py-2.5 !px-5 text-sm mt-5">Contact Us →</a>
  </div>
</section>
<section class="max-w-7xl mx-auto px-4 pb-16">
  <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
    @forelse($cars as $c)
    <a href="{{ route('public.car-show',$c) }}" class="card-dark overflow-hidden img-zoom group">
      <div class="h-56 overflow-hidden relative">
        <img src="{{ $c->display_image }}" alt="{{ $c->make }} {{ $c->model }}" class="w-full h-full object-cover" loading="lazy">
        <span class="absolute top-3 left-3 text-[11px] font-bold bg-[#1E3A8A] px-3 py-1 rounded-full">{{ $c->sale_status }}</span>
        <span class="absolute bottom-3 right-3 text-[11px] font-bold bg-black/70 px-3 py-1 rounded-full">{{ $c->stock_number }}</span>
      </div>
      <div class="p-5">
        <p class="font-display font-bold text-lg">{{ $c->make }} {{ $c->model }} <span class="text-slate-400 font-medium">({{ $c->year }})</span></p>
        <p class="text-xs text-slate-400 mt-1">{{ $c->color ?? '—' }} • {{ $c->mileage ?? '—' }} • {{ $c->plate_number ?? 'Fresh import' }}</p>
        <p class="text-sm text-slate-300 mt-2">{{ \Str::limit($c->description,110) }}</p>
        <div class="flex items-center justify-between mt-3"><p class="font-display font-black text-xl text-sky2">₦{{ number_format($c->price_kobo/100,2) }}</p><span class="text-sm font-bold group-hover:translate-x-1 transition">Details →</span></div>
      </div>
    </a>
    @empty
    <div class="card-dark p-10 sm:col-span-2 lg:col-span-3 text-center text-slate-400">No cars currently available. <a class="text-sky2 underline font-bold" href="{{ route('public.contact') }}">Contact us</a> and we'll source your spec.</div>
    @endforelse
  </div>
  <div class="mt-8">{{ $cars->links() }}</div>
</section>
@endsection
