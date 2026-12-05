@extends('layouts.public')
@section('title', $car->make.' '.$car->model.' — Dubai Car Clinic Ltd')
@section('content')
<section class="max-w-6xl mx-auto px-4 py-12 grid lg:grid-cols-2 gap-8">
  <div class="grid grid-cols-2 gap-3 content-start">
    @foreach($car->display_images as $image)
    <img src="{{ $image }}" alt="{{ $car->make }} {{ $car->model }} photo {{ $loop->iteration }}" class="{{ $loop->first ? 'col-span-2 h-[320px] md:h-[440px]' : 'h-36 md:h-48' }} w-full rounded-3xl border border-[#2F5BFF]/25 object-cover">
    @endforeach
  </div>
  <div>
    <p class="text-sky2 font-bold tracking-[.25em] text-xs">{{ $car->stock_number }} • {{ $car->sale_status }}</p>
    <h1 class="font-display font-black text-4xl mt-2">{{ $car->make }} {{ $car->model }}</h1>
    <p class="text-slate-400 mt-1">{{ $car->year }} • {{ $car->color ?? '—' }} • {{ $car->mileage ?? '—' }} • VIN {{ $car->vin ?? '—' }}</p>
    <p class="font-display font-black text-3xl text-sky2 mt-4">₦{{ number_format($car->price_kobo/100,2) }}</p>
    <p class="text-slate-300 mt-4 text-sm leading-relaxed">{{ $car->description }}</p>
    <div class="grid grid-cols-2 gap-3 mt-6 text-sm">
      @foreach([['✓ Inspected','Full multi-point check'],['✓ Verified','Clean documentation'],['✓ Warranty talk','Ask about cover'],['✓ Delivery','Nationwide available']] as $b)
      <div class="card-dark p-3"><p class="font-bold">{{ $b[0] }}</p><p class="text-xs text-slate-400">{{ $b[1] }}</p></div>
      @endforeach
    </div>
    <div class="flex flex-wrap gap-3 mt-6">
      <a href="{{ route('public.contact') }}" class="btn-royal">Enquire About This Car →</a>
      <a href="{{ route('public.car-loan', ['car' => 1]) }}#apply" class="btn-royal">Car Financing →</a>
      <a href="{{ route('public.cars') }}" class="btn-ghost">← All cars</a>
    </div>
  </div>
</section>
@endsection
