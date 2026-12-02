@extends('layouts.public')
@section('title','Service Now, Pay Later — Dubai Car Clinic Ltd')
@section('content')
<section class="relative py-20 md:py-28 overflow-hidden">
  <img src="{{ asset('images/service.jpg') }}" alt="Car being serviced" class="absolute inset-0 w-full h-full object-cover opacity-35">
  <div class="absolute inset-0 bg-gradient-to-b from-[#05070D]/75 via-[#0A1230]/85 to-[#05070D]"></div>
  <div class="relative max-w-4xl mx-auto px-4 text-center">
    <p class="tracking-[.3em] text-sky2 font-bold text-xs">DUBAI CAR CLINIC LTD • ABUJA</p>
    <h1 class="font-display font-black text-4xl md:text-6xl mt-3">SERVICE YOUR CAR<br>& PAY LATER</h1>
    <p class="text-xl text-slate-300 mt-3">Drive worry-free. Pay with ease.</p>
    <div class="inline-block mt-7 bg-gradient-to-r from-[#1E3A8A] to-[#2F5BFF] rounded-2xl px-8 md:px-12 py-5 border border-white/20 shadow-2xl">
      <p class="font-display font-black text-2xl">Pay 60% upfront.</p>
      <p class="text-slate-200">Spread the remaining 40% over 12 months.</p>
    </div>
    <p class="mt-5 text-slate-300">Eligible: <b class="text-white">Mercedes-Benz & Toyota • 2014 – 2026</b></p>
    <p class="mt-1 text-emerald-400 font-bold">🎁 1 Year Warranty on qualifying AC repairs.</p>
  </div>
</section>
<section class="max-w-5xl mx-auto px-4 py-14 grid md:grid-cols-2 gap-8">
  <div>
    <h2 class="font-display font-black text-3xl mb-5">How it works</h2>
    @foreach([['Bring your vehicle','for a full diagnosis'],['Receive a quotation','transparent, itemised'],['Pay 60%','and approve the work'],['We service your vehicle','QC-checked & test-driven'],['Pay 40% over 12 months','monthly, stress-free']] as $i=>$s)
    <div class="flex gap-4 mb-4 items-start"><div class="w-9 h-9 shrink-0 rounded-full bg-[#1E3A8A] border border-[#2F5BFF]/50 flex items-center justify-center font-display font-black">{{ $i+1 }}</div>
    <div><p class="font-bold">{{ $s[0] }} <span class="text-slate-400 font-normal">— {{ $s[1] }}</span></p></div></div>
    @endforeach
  </div>
  <div>
    <h2 class="font-display font-black text-3xl mb-5">Requirements</h2>
    <div class="grid gap-3">
      @foreach([['Valid ID','Driver\'s licence, NIN or passport'],['Proof of Address','Utility bill or tenancy proof'],['Vehicle Documents','Registration & papers'],['Guarantor','Where required for the plan']] as $r)
      <div class="card-dark p-4 flex gap-3 items-center"><span class="text-emerald-400 text-xl">✓</span><div><p class="font-bold">{{ $r[0] }}</p><p class="text-xs text-slate-400">{{ $r[1] }}</p></div></div>
      @endforeach
    </div>
    <p class="text-xs text-slate-500 mt-4">Terms & Conditions Apply.</p>
    <div class="mt-4 flex flex-wrap gap-3"><a href="{{ route('public.inspection') }}" class="btn-royal">Book Diagnosis →</a><a href="{{ route('public.contact') }}" class="btn-ghost">Talk to Us</a></div>
  </div>
</section>
@endsection
