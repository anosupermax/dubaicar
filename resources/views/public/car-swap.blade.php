@extends('layouts.public')
@section('title','Car Swap — Swap, Upgrade & Pay Small Small | Dubai Car Clinic Ltd')
@section('content')

<section class="relative py-20 md:py-24 overflow-hidden">
  <img src="{{ asset('images/car-porsche.jpg') }}" alt="Car swap and upgrade at Dubai Car Clinic" class="absolute inset-0 w-full h-full object-cover opacity-35">
  <div class="absolute inset-0 bg-gradient-to-b from-[#05070D]/75 via-[#0A1230]/85 to-[#05070D]"></div>
  <div class="relative max-w-5xl mx-auto px-4 text-center">
    <p class="tracking-[.3em] text-sky2 font-bold text-xs">DUBAI CAR CLINIC LIMITED</p>
    <h1 class="font-display font-black text-4xl md:text-6xl mt-3">Car Swap</h1>
    <p class="text-xl text-slate-300 mt-4">Upgrade your current car to a more expensive car without paying the full difference at once.</p>
    <div class="mt-10 grid grid-cols-3 max-w-lg mx-auto gap-4">
      <div><p class="font-display font-black text-2xl md:text-3xl">40%</p><p class="text-xs text-slate-400">Of the difference</p></div>
      <div><p class="font-display font-black text-2xl md:text-3xl">38</p><p class="text-xs text-slate-400">Months to spread</p></div>
      <div><p class="font-display font-black text-2xl md:text-3xl">1–2</p><p class="text-xs text-slate-400">Weeks approval</p></div>
    </div>
    <div class="mt-7 flex flex-wrap justify-center gap-3">
      <a href="{{ route('public.cars') }}" class="btn-royal">View Available Cars →</a>
      <a href="{{ route('public.contact') }}" class="btn-ghost">Book a Valuation</a>
    </div>
  </div>
</section>

<section class="max-w-7xl mx-auto px-4 py-14 md:py-20 grid lg:grid-cols-3 gap-8 items-start">
  <div class="lg:col-span-2">
    <p class="text-sky2 font-bold tracking-[.25em] text-xs">1. WHAT IS CAR SWAP FOR LOAN?</p>
    <h2 class="font-display font-black text-3xl md:text-4xl mt-2">Upgrade now. Pay small small.</h2>
    <p class="text-slate-300 mt-3">Car Swap for Loan allows you to upgrade your current car to a more expensive car without paying the full difference at once.</p>
    <p class="text-slate-300 mt-2">You bring your old car, we value it, you choose a new car. If the new car is more expensive, you DON'T need to pay the balance immediately. You only pay 40% of the DIFFERENCE and spread the remaining 60% for up to 38 MONTHS!</p>
  </div>
  <div class="card-dark p-6 text-sm space-y-1.5">
    <p class="font-display font-bold text-lg mb-3">Contact Details</p>
    <p class="text-slate-400">Website: <a class="text-sky2 hover:underline" href="http://www.dubaicarclinic.com">www.dubaicarclinic.com</a></p>
    <p class="text-slate-400">Email: <a class="text-sky2 hover:underline" href="mailto:dubaicarclinic1@gmail.com">dubaicarclinic1@gmail.com</a> | <a class="text-sky2 hover:underline" href="mailto:info@dubaicarclinic.com">info@dubaicarclinic.com</a></p>
    <p class="text-slate-400">Phone: <a class="text-sky2 hover:underline" href="tel:+2349028002258">09028002258</a></p>
    <p class="text-slate-400">Location: Urban Market, Opp ShopRite, Apo, Abuja</p>
    <p class="font-bold text-white pt-3">Social Media</p>
    <p class="text-slate-400">Facebook: dubaicarclinic</p>
    <p class="text-slate-400">Instagram: dubaicarclinic_ng</p>
    <p class="text-slate-400">TikTok: dubaicarclinic20</p>
  </div>
</section>

<section class="bg-[#070B1C] border-y border-white/10">
  <div class="max-w-7xl mx-auto px-4 py-14 md:py-20 grid lg:grid-cols-2 gap-8 items-start">
    <div>
      <p class="text-sky2 font-bold tracking-[.25em] text-xs">2. HOW IT WORKS</p>
      <h2 class="font-display font-black text-3xl md:text-4xl mt-2">Only pay 40% of the difference.</h2>
      <p class="text-slate-300 mt-3">Instead of paying the full difference at once, you pay just 40% of the difference and drive your new car home — then spread the 60% balance for up to 38 months with small monthly payments.</p>
      <div class="mt-6 grid gap-3">
        @foreach([
          ['Flexible Upgrade','Choose any car from our 2010–2027 lot — Toyota, Lexus, Benz, Honda and more.'],
          ['Free Valuation','Bring your old car for free physical inspection and valuation at our office.'],
          ['Same Day Swap','After approval and payment, drive your upgraded car home the same day.'],
        ] as $f)
        <div class="card-dark p-4 flex gap-3 items-center"><span class="text-emerald-400 text-xl">✓</span><div><p class="font-bold">{{ $f[0] }}</p><p class="text-xs text-slate-400">{{ $f[1] }}</p></div></div>
        @endforeach
      </div>
    </div>
    <div class="card-dark p-6 md:p-8">
      <p class="text-sky2 font-bold tracking-[.25em] text-xs">EXAMPLE</p>
      <h3 class="font-display font-black text-2xl mt-2 mb-5">Upgrade from ₦8M to ₦15M</h3>
      <div class="space-y-3 text-sm">
        <div class="flex justify-between items-center bg-black/30 rounded-xl px-4 py-3"><span class="text-slate-300">Your Old Car Value</span><span class="font-display font-black text-lg">₦8,000,000</span></div>
        <div class="flex justify-between items-center bg-black/30 rounded-xl px-4 py-3"><span class="text-slate-300">New Car You Want</span><span class="font-display font-black text-lg">₦15,000,000</span></div>
        <div class="flex justify-between items-center bg-black/30 rounded-xl px-4 py-3"><span class="text-slate-300">Difference to Pay</span><span class="font-display font-black text-lg">₦7,000,000</span></div>
        <div class="flex justify-between items-center bg-[#1E3A8A]/30 border border-[#2F5BFF]/30 rounded-xl px-4 py-3"><span class="text-slate-200">Your Equity (40%) — pay &amp; drive home</span><span class="font-display font-black text-lg text-sky2">₦2,800,000</span></div>
        <div class="flex justify-between items-center bg-black/30 rounded-xl px-4 py-3"><span class="text-slate-300">Balance (60%) — up to 38 months</span><span class="font-display font-black text-lg">₦4,200,000</span></div>
      </div>
      <p class="text-xs text-slate-500 mt-4">Illustration only. Final terms, monthly repayment and applicable interest are confirmed after approval.</p>
    </div>
  </div>
</section>

<section class="max-w-7xl mx-auto px-4 py-14 md:py-20">
  <p class="text-sky2 font-bold tracking-[.25em] text-xs">3. 5-STEP PROCESS</p>
  <h2 class="font-display font-black text-3xl md:text-4xl mt-2 mb-7">From valuation to keys.</h2>
  <div class="grid sm:grid-cols-2 lg:grid-cols-5 gap-4">
    @foreach([
      ['01','Bring Your Car For Valuation','Bring your car to our office for free physical inspection and valuation.'],
      ['02','Choose Your Upgrade','Select your dream car from our 2010–2027 lot (Toyota, Lexus, Benz, Honda, etc.).'],
      ['03','Submit Documents & KYC','Submit documents for the LOAN on the difference amount. MAX KYC is applied.'],
      ['04','Approval (1–2 Weeks)','Within 1–2 weeks you will be approved. NO PAYMENT required during this period.'],
      ['05','Inspection, Insurance & Swap','Inspect the new car (or send a trusted agent), pay 40% of difference + Comprehensive Insurance into the OFFICIAL COMPANY ACCOUNT ONLY, and drive your upgraded car home the same day.'],
    ] as $s)
    <div class="card-dark p-4"><p class="font-display font-black text-sky2">{{ $s[0] }}</p><p class="font-bold mt-1">{{ $s[1] }}</p><p class="text-xs text-slate-400 mt-1">{{ $s[2] }}</p></div>
    @endforeach
  </div>
  <div class="card-dark p-6 mt-5">
    <p class="font-display font-bold">Documents &amp; KYC (for the loan on the difference)</p>
    <div class="grid md:grid-cols-2 gap-5 mt-4 text-sm">
      <div>
        <p class="font-bold text-white">Salary Earners</p>
        <p class="text-slate-400 mt-1">Employment Letter, ID, 6 Months Statement, Pay Slip, NIN, BVN, Utility Bill, Next of Kin.</p>
      </div>
      <div>
        <p class="font-bold text-white">Business Owners</p>
        <p class="text-slate-400 mt-1">CAC, Personal &amp; Business Statement, NIN, BVN, Next of Kin.</p>
      </div>
    </div>
  </div>
</section>

<section class="bg-[#070B1C] border-y border-white/10">
  <div class="max-w-7xl mx-auto px-4 py-14 md:py-20">
    <p class="text-sky2 font-bold tracking-[.25em] text-xs">4. WHO CAN DO CAR SWAP FOR LOAN?</p>
    <h2 class="font-display font-black text-3xl md:text-4xl mt-2 mb-7">Upgrade without full cash.</h2>
    <div class="grid sm:grid-cols-3 gap-4">
      @foreach([['Salary Earners','Private & government workers'],['Business Owners','Self-employed & registered businesses'],['Anyone With A Car To Swap','Upgrade your car without paying the full difference in cash']] as $w)
      <div class="card-dark p-5"><p class="font-display font-bold">{{ $w[0] }}</p><p class="text-sm text-slate-400 mt-1">{{ $w[1] }}</p></div>
      @endforeach
    </div>
  </div>
</section>

<section class="max-w-7xl mx-auto px-4 py-14 md:py-20">
  <p class="text-sky2 font-bold tracking-[.25em] text-xs">5. MANDATORY CONDITIONS</p>
  <h2 class="font-display font-black text-3xl md:text-4xl mt-2 mb-6">Your protection comes first.</h2>
  <div class="grid gap-3">
    @foreach([
      ['Every Car Must Be Insured','Comprehensive Insurance is MANDATORY for all swapped & financed cars. No release without insurance.'],
      ['Physical Inspection Is Mandatory','You must inspect the new car yourself or via a trusted agent before payment. Video is not enough.'],
      ['MAX KYC Is Applied','All loan swaps go through full verification.'],
      ['No Personal Account Payment','No staff is allowed to collect money into a personal account. Beware of scammers.'],
    ] as $p)
    <div class="card-dark p-4 flex gap-3"><span class="text-amber-400 text-xl shrink-0">⚠</span><div><p class="font-bold">{{ $p[0] }}</p><p class="text-xs text-slate-400 mt-1">{{ $p[1] }}</p></div></div>
    @endforeach
  </div>
</section>

<section class="bg-[#070B1C] border-y border-white/10">
  <div class="max-w-7xl mx-auto px-4 py-14 md:py-20">
    <p class="text-sky2 font-bold tracking-[.25em] text-xs">6. BENEFITS</p>
    <h2 class="font-display font-black text-3xl md:text-4xl mt-2 mb-7">Why swap with us.</h2>
    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-3">
      @foreach(['Upgrade Without Complete Cash','Best Value For Your Old Car','Pay Only 40% of Difference & Drive New Car','Spread Balance for 38 Months','Same Day Swap After Approval','Original Customs Duty & Untouched Engine/Gear on New Car','In-House Service Support'] as $b)
      <div class="card-dark p-4 flex gap-2 items-center"><span class="text-emerald-400">✓</span><p class="text-sm text-slate-300">{{ $b }}</p></div>
      @endforeach
    </div>
  </div>
</section>

<section class="max-w-7xl mx-auto px-4 py-14 md:py-20">
  <p class="text-sky2 font-bold tracking-[.25em] text-xs">7. DOCUMENTS REQUIRED FOR YOUR OLD CAR</p>
  <h2 class="font-display font-black text-3xl md:text-4xl mt-2 mb-6">Clean papers, smooth swap.</h2>
  <div class="grid sm:grid-cols-2 lg:grid-cols-5 gap-3">
    @foreach(['Proof of Ownership','Registration Papers','Custom Papers','Valid ID','No Police Case or Outstanding Loan'] as $d)
    <div class="card-dark p-4"><p class="text-sm text-slate-300">{{ $d }}</p></div>
    @endforeach
  </div>
</section>

<section class="max-w-7xl mx-auto px-4 pb-16 md:pb-20">
  <div class="relative overflow-hidden rounded-3xl border border-[#2F5BFF]/30">
    <img src="{{ asset('images/road.jpg') }}" alt="Road to your upgraded car" class="absolute inset-0 w-full h-full object-cover" loading="lazy">
    <div class="absolute inset-0 bg-gradient-to-r from-[#05070D]/95 via-[#0A1230]/90 to-[#1E3A8A]/60"></div>
    <div class="relative p-7 md:p-10">
      <p class="text-sky2 font-bold tracking-[.25em] text-xs">DUBAI CAR CLINIC LIMITED</p>
      <h2 class="font-display font-black text-2xl md:text-3xl mt-2">Swap, Upgrade, Drive &amp; Pay Small Small!</h2>
      <p class="text-sm text-slate-300 mt-3">Urban Market, Opposite ShopRite, Apo Resettlement, Abuja.</p>
      <p class="text-sm text-slate-300 mt-1">09028002258 | dubaicarclinic1@gmail.com | info@dubaicarclinic.com</p>
      <p class="text-sm text-slate-400 mt-1">www.dubaicarclinic.com</p>
      <p class="text-sm text-slate-400 mt-1">Facebook: dubaicarclinic | Instagram: dubaicarclinic_ng | TikTok: dubaicarclinic20</p>
      <div class="mt-5 flex flex-wrap gap-3">
        <a href="{{ route('public.contact') }}" class="btn-royal">Contact Us →</a>
        <a href="tel:+2349028002258" class="btn-ghost">Call 09028002258</a>
      </div>
    </div>
  </div>
</section>

@endsection
