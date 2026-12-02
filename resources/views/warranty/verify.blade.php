@extends('layouts.public')
@section('title','Verify Warranty')
@section('content')
<section class="max-w-xl mx-auto px-4 py-16">
  <div class="card-dark p-8 text-center">
    <p class="text-sky2 font-bold tracking-[.25em] text-xs">WARRANTY VERIFICATION</p>
    <p class="font-display font-black text-[#7FA6FF] text-2xl mt-3">{{ $warranty->warranty_number }}</p>
    <p class="mt-2 text-sm text-slate-300">{{ $warranty->customer->full_name ?? '' }} • {{ $warranty->vehicle->plate_number ?? '' }}</p>
    <p class="text-xs text-slate-500 mt-1">{{ $warranty->covered_component }} • valid to {{ $warranty->expiry_date->format('d M Y') }}</p>
    @if($warranty->isValid())
    <p class="inline-block mt-4 text-sm font-bold bg-emerald-500/15 border border-emerald-500/40 text-emerald-300 px-5 py-2 rounded-full">✅ ACTIVE WARRANTY</p>
    @else
    <p class="inline-block mt-4 text-sm font-bold bg-red-500/15 border border-red-500/40 text-red-300 px-5 py-2 rounded-full">⛔ NOT VALID ({{ $warranty->status }})</p>
    @endif
  </div>
</section>
@endsection
