@extends('layouts.public')
@section('title','Car Sales — Dubai Car Clinic Ltd')
@section('content')
<section class="max-w-7xl mx-auto px-4 pb-16">
  <form method="GET" action="{{ route('public.cars') }}" role="search" class="mb-6 flex flex-col sm:flex-row gap-3">
    <label for="car-search" class="sr-only">Search available cars</label>
    <input id="car-search" type="search" name="q" value="{{ $search }}" placeholder="Search by make, model, year, color or keyword" class="w-full rounded-xl border border-white/15 bg-black/30 px-4 py-3 text-white placeholder:text-slate-400 focus:border-sky-400 focus:outline-none">
    <button type="submit" class="btn-royal !py-3 !px-6">Search cars</button>
    @if($search !== '')
      <a href="{{ route('public.cars') }}" class="btn-royal !py-3 !px-6 text-center">Clear</a>
    @endif
  </form>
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
