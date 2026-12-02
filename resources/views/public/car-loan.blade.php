@extends('layouts.public')
@section('title','Car Loan — Pay 40% & Drive | Dubai Car Clinic Ltd')
@section('content')

<style>
  @media print {
    body * { visibility: hidden; }
    #apply, #apply * { visibility: visible; }
    #apply { position: absolute; left: 0; top: 0; width: 100%; background: #fff !important; color: #000 !important; }
    #apply .card-dark { background: #fff !important; border-color: #999 !important; }
    #apply input, #apply select, #apply textarea { background: #fff !important; color: #000 !important; border-color: #999 !important; }
    #apply .no-print { display: none !important; }
  }
</style>

<section id="loan-cars" class="max-w-7xl mx-auto px-4 py-12 md:py-16">
  <p class="text-sky2 font-bold tracking-[.25em] text-xs">CHOOSE YOUR CAR</p>
  <h1 class="font-display font-black text-3xl md:text-5xl mt-2">Cars available for financing</h1>
  <p class="text-slate-400 mt-3 mb-7">Select a car to start your financing profile. No payment is required to apply.</p>
  <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
    @forelse($loanCars as $car)
    <article class="card-dark overflow-hidden {{ $selectedCar?->id === $car->id ? 'ring-2 ring-[#2F5BFF]' : '' }}">
      <img src="{{ $car->display_image }}" alt="{{ $car->make }} {{ $car->model }}" class="w-full h-52 object-cover" loading="lazy">
      <div class="p-5">
        <h2 class="font-display font-black text-xl">{{ $car->make }} {{ $car->model }} {{ $car->year }}</h2>
        <p class="text-xs text-slate-400 mt-1">{{ collect([$car->color, $car->mileage])->filter()->join(' · ') }}</p>
        @if($car->description)<p class="text-sm text-slate-300 mt-3">{{ $car->description }}</p>@endif
        <div class="mt-4 border-t border-white/10 pt-4">
          <p class="text-xs text-slate-400">Car price</p>
          <p class="font-display font-black text-2xl">₦{{ number_format($car->price_kobo / 100, 2) }}</p>
          <p class="text-xs text-sky2 mt-1">Illustrative 40% equity: ₦{{ number_format($car->price_kobo * 0.4 / 100, 2) }}</p>
        </div>
        <a href="{{ route('public.car-loan', ['car' => $car->id]) }}#apply" class="btn-royal w-full justify-center mt-4">
          {{ $selectedCar?->id === $car->id ? 'Continue with this car →' : 'Choose this car →' }}
        </a>
      </div>
    </article>
    @empty
    <div class="card-dark p-6 sm:col-span-2 lg:col-span-3">
      <p class="font-bold">No cars are currently listed for financing.</p>
      <p class="text-sm text-slate-400 mt-1">Please check back soon or contact our team for assistance.</p>
    </div>
    @endforelse
  </div>
  @if($loanCars->hasPages())
  <div class="mt-6">{{ $loanCars->links() }}</div>
  @endif
</section>

<section class="relative py-20 md:py-28 overflow-hidden">
  <img src="{{ asset('images/car-red.jpg') }}" alt="Financed car from Dubai Car Clinic" class="absolute inset-0 w-full h-full object-cover opacity-35">
  <div class="absolute inset-0 bg-gradient-to-b from-[#05070D]/75 via-[#0A1230]/85 to-[#05070D]"></div>
  <div class="relative max-w-5xl mx-auto px-4 text-center">
    <p class="tracking-[.3em] text-sky2 font-bold text-xs">STILL SAVING FOR YOUR DREAM CAR? 👀📈</p>
    <h1 class="font-display font-black text-4xl md:text-6xl mt-3">WHY WAIT?<br>PAY 40% AND DRIVE YOUR CAR NOW! 🔥</h1>
    <p class="text-lg md:text-xl text-slate-300 mt-4">At Dubai Car Clinic Limited, we make car ownership easy.</p>
    <div class="inline-block mt-7 bg-gradient-to-r from-[#1E3A8A] to-[#2F5BFF] rounded-2xl px-8 md:px-12 py-5 border border-white/20 shadow-2xl">
      <p class="font-display font-black text-2xl">40% Equity. Balance in Installments.</p>
      <p class="text-slate-200">Approval in 1–2 weeks. No payment during verification.</p>
    </div>
    <div class="mt-7 flex flex-wrap justify-center gap-3">
      <a href="{{ route('public.cars') }}" class="btn-royal">View Available Cars →</a>
      <a href="#loan-cars" class="btn-ghost">Choose a Car</a>
    </div>
    <p class="mt-5 text-slate-400 text-sm">Visit our page now and pick your ride before it's gone ⏳🚘</p>
  </div>
</section>

<section class="bg-[#070B1C] border-y border-white/10">
  <div class="max-w-7xl mx-auto px-4 py-12 md:py-16">
    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
      @foreach([
        ['Clean, Well-Serviced Cars','Foreign used cars with original customs duty'],
        ['Flexible Payment Plans','40% equity, balance in installments'],
        ['In-House Repairs & After-Sales','Service and maintenance support from our workshop'],
        ['Fast Financing Approval','1–2 weeks to full approval'],
      ] as $p)
      <div class="card-dark p-5 flex gap-3 items-start"><span class="text-emerald-400 text-xl">✓</span><div><p class="font-display font-bold">{{ $p[0] }}</p><p class="text-sm text-slate-400 mt-1">{{ $p[1] }}</p></div></div>
      @endforeach
    </div>
  </div>
</section>

<section class="max-w-7xl mx-auto px-4 py-14 md:py-20 grid lg:grid-cols-2 gap-8 items-start">
  <div>
    <p class="text-sky2 font-bold tracking-[.25em] text-xs">WHY CHOOSE US</p>
    <h2 class="font-display font-black text-3xl md:text-4xl mt-2">DUBAI CAR CLINIC LIMITED —<br>YOUR TRUSTED CAR PLUG IN ABUJA</h2>
    <p class="text-slate-400 mt-3">We are located at Urban Market, Opposite ShopRite, Apo Resettlement, Abuja. We sell only clean cars with untampered engine &amp; gear.</p>
    <div class="grid gap-3 mt-6">
      @foreach([
        ['Financing Tenor','Up to 38 months maximum'],
        ['Minimum Equity','40% of the car price'],
        ['Fast Approval','1–2 weeks, no payment required during KYC'],
        ['Documentation','Original customs duty & full vehicle papers'],
        ['After-Sales','In-house service & maintenance support'],
        ['Transparency','No hidden charges'],
      ] as $f)
      <div class="card-dark p-4 flex gap-3 items-center"><span class="text-emerald-400 text-xl">✓</span><div><p class="font-bold">{{ $f[0] }}</p><p class="text-xs text-slate-400">{{ $f[1] }}</p></div></div>
      @endforeach
    </div>
  </div>
  <div class="card-dark p-6 md:p-8">
    <p class="text-sky2 font-bold tracking-[.25em] text-xs">EXAMPLE</p>
    <h3 class="font-display font-black text-2xl mt-2 mb-5">₦10,000,000 car</h3>
    <div class="space-y-3 text-sm">
      <div class="flex justify-between items-center bg-black/30 rounded-xl px-4 py-3"><span class="text-slate-300">Car Price</span><span class="font-display font-black text-lg">₦10,000,000</span></div>
      <div class="flex justify-between items-center bg-[#1E3A8A]/30 border border-[#2F5BFF]/30 rounded-xl px-4 py-3"><span class="text-slate-200">Your Equity (40%) — pay &amp; drive home</span><span class="font-display font-black text-lg text-sky2">₦4,000,000</span></div>
      <div class="flex justify-between items-center bg-black/30 rounded-xl px-4 py-3"><span class="text-slate-300">Balance (60%) — up to 38 months</span><span class="font-display font-black text-lg">₦6,000,000</span></div>
    </div>
    <p class="text-xs text-slate-500 mt-4">Illustration only. Final terms, monthly repayment and applicable interest are confirmed after approval.</p>
    <div class="mt-5 flex flex-wrap gap-3">
      <a href="#loan-cars" class="btn-royal !py-2.5 !px-5 text-sm">Choose a Car</a>
      <a href="https://wa.me/2349028002258" target="_blank" rel="noopener" class="btn-ghost !py-2.5 !px-5 text-sm">WhatsApp</a>
    </div>
  </div>
</section>

<section class="max-w-7xl mx-auto px-4 pb-14 md:pb-20">
  <p class="text-sky2 font-bold tracking-[.25em] text-xs">CAR FINANCING — SIMPLE REQUIREMENTS</p>
  <h2 class="font-display font-black text-3xl md:text-4xl mt-2 mb-2">We finance eligible customers.</h2>
  <p class="text-slate-400 mb-7">Simple requirements, maximum KYC — for your protection and ours.</p>
  <div class="grid md:grid-cols-2 gap-6">
    <div class="card-dark p-6">
      <p class="font-display font-black text-xl">A. For Salary Earners</p>
      <ol class="mt-4 space-y-2 text-sm text-slate-300 list-decimal list-inside">
        @foreach(['Employment / Offer Letter','Office ID Card','Government Issued ID (NIN)','Home Address & Office Address','Email Address & Phone Number','Date of Birth & Marital Status','Net Monthly Salary','Recent Utility Bill of Residence (not more than 3 months old)','BVN','Recent 6 Months Statement of Account till date (soft copy)','Recent 3 Months Pay Slip','Next of Kin Details: Name, Address, Phone Number, Email, Relationship'] as $r)
        <li>{{ $r }}</li>
        @endforeach
      </ol>
    </div>
    <div class="card-dark p-6">
      <p class="font-display font-black text-xl">B. For Business Owners</p>
      <ol class="mt-4 space-y-2 text-sm text-slate-300 list-decimal list-inside">
        @foreach(['CAC Documents (Certificate, Form 2 & Form 7)','Recent 6 Months Statement of Account — Personal & Business (soft copy)','Recent Utility Bill of Residence (not more than 3 months old)','Valid Means of Identification (NIN)','BVN','Business Address & Residential Address','Email Address, Phone Number, Date of Birth, Marital Status','Next of Kin Details: Name, Address, Phone Number, Email, Relationship'] as $r)
        <li>{{ $r }}</li>
        @endforeach
      </ol>
    </div>
  </div>
</section>

<section class="max-w-7xl mx-auto px-4 pb-14 md:pb-20">
  <div class="relative overflow-hidden rounded-3xl border border-[#2F5BFF]/30">
    <img src="{{ asset('images/road.jpg') }}" alt="Road to your next car" class="absolute inset-0 w-full h-full object-cover" loading="lazy">
    <div class="absolute inset-0 bg-gradient-to-r from-[#05070D]/95 via-[#0A1230]/90 to-[#1E3A8A]/60"></div>
    <div class="relative p-7 md:p-10">
      <p class="text-sky2 font-bold tracking-[.25em] text-xs">OFFICIAL FINANCING &amp; INSPECTION POLICY 🚘⚠️</p>
      <h2 class="font-display font-black text-3xl md:text-4xl mt-2">Read this before you apply.</h2>
      <p class="text-slate-300 mt-3 max-w-3xl">Dear Esteemed Customer, this clarifies our car financing process. Our car/truck financing takes <b class="text-white">1 to 2 WEEKS</b> to be fully completed and approved.</p>
      <div class="mt-5 bg-amber-500/10 border border-amber-500/40 rounded-2xl p-5">
        <p class="font-display font-bold text-amber-300">OUR STAND</p>
        <p class="text-sm text-slate-200 mt-1">Within this 1–2 weeks period, Dubai Car Clinic Ltd or any staff will <b>NEVER</b> ask you for any payment.</p>
      </div>
      <p class="font-bold mt-6 mb-3">PAYMENT IS ONLY REQUIRED AFTER THE FOLLOWING 5 CONDITIONS ARE MET:</p>
      <div class="grid sm:grid-cols-2 lg:grid-cols-5 gap-3">
        @foreach([
          ['01','Profile created','Your profile is fully created and your details are available with us.'],
          ['02','Documents submitted','You have submitted all required documents and met our financing requirements.'],
          ['03','Approved','You have been confirmed QUALIFIED and APPROVED for the loan.'],
          ['04','Physical inspection','You or your trusted agent have inspected, started, driven and confirmed the car in Abuja.'],
          ['05','Terms agreed','You have agreed on the final price and financing terms.'],
        ] as $s)
        <div class="card-dark p-4"><p class="font-display font-black text-sky2">{{ $s[0] }}</p><p class="font-bold mt-1">{{ $s[1] }}</p><p class="text-xs text-slate-400 mt-1">{{ $s[2] }}</p></div>
        @endforeach
      </div>
      <p class="text-sm text-slate-300 mt-5">Only after all these conditions are satisfied will you receive official company account details for payment.</p>
      <div class="grid md:grid-cols-2 gap-4 mt-5">
        <div class="card-dark p-4"><p class="font-bold">FOR REMOTE CUSTOMERS</p><p class="text-xs text-slate-400 mt-1">If you are outside Abuja, you MUST send a trusted person for physical inspection. Videos and pictures are not enough — inspection is compulsory. We will never force you to pay for a car you have not seen.</p></div>
        <div class="card-dark p-4"><p class="font-bold text-amber-300">BEWARE OF SCAMMERS</p><p class="text-xs text-slate-400 mt-1">No staff of Dubai Car Clinic Ltd is authorized to collect money into a personal account. For any payment confirmation, always call management directly on 09028002258.</p></div>
      </div>
    </div>
  </div>
</section>

<section class="max-w-7xl mx-auto px-4 pb-14 md:pb-20">
  <div class="card-dark p-6 md:p-8">
    <p class="text-sky2 font-bold tracking-[.25em] text-xs">OFFICIAL MASTER LIST OF CARS WE SELL (2010 TO 2027)</p>
    <h2 class="font-display font-black text-2xl md:text-3xl mt-2">Pick your ride from our lot.</h2>
    <p class="text-sm text-slate-400 mt-2">All our cars are Foreign Used, Direct Tokunbo &amp; Brand New — all with Original Customs Duty, Untampered Engine &amp; Gear, and Financing Option Available.</p>
    <div class="mt-5 space-y-3 text-sm">
      @foreach([
        ['TOYOTA','Corolla, Camry, Highlander, Venza, RAV4, Sienna, Avalon, 4Runner, Land Cruiser/Prado, Hilux, Tacoma/Tundra (2010–2027)'],
        ['LEXUS','RX, ES, IS, GS, GX, LX, NX, UX, TX (2010–2027)'],
        ['MERCEDES-BENZ','GLK, GLC, ML/GLE, GL/GLS, C300, E350, S550, G-Wagon'],
        ['HONDA','Accord, Civic, CR-V, Pilot, Odyssey'],
        ['HYUNDAI / KIA','Sonata, Elantra, Santa Fe, Tucson, Optima/K5, Sorento, Sportage'],
        ['NISSAN / INFINITI / ACURA','Altima, Maxima, Pathfinder, Murano, Rogue, Patrol, QX60, QX80, MDX, RDX'],
        ['AMERICAN','Ford Edge, Explorer, F-150, Chevrolet Equinox, Tahoe, Jeep Wrangler, Grand Cherokee, Dodge Charger, Challenger, Chrysler 300'],
        ['GERMAN & LUXURY','BMW X3, X5, X6, X7, Audi Q5, Q7, Range Rover Sport, Evoque, Vogue, Defender, Porsche Cayenne'],
        ['TRUCKS, BUSES & COMMERCIAL','Toyota Hiace, Coaster, Nissan Urvan, Mercedes Sprinter, All Tippers, Trailer Head, Flatbed, Tanker, Lowbed'],
      ] as $b)
      <div class="flex flex-col sm:flex-row gap-1 sm:gap-3"><p class="font-bold text-white w-52 shrink-0">{{ $b[0] }}</p><p class="text-slate-400">{{ $b[1] }}</p></div>
      @endforeach
    </div>
    <div class="mt-6 flex flex-wrap gap-3 no-print">
      <a href="{{ route('public.cars') }}" class="btn-royal !py-2.5 !px-5 text-sm">Browse Cars →</a>
      <a href="{{ route('public.inspection') }}" class="btn-ghost !py-2.5 !px-5 text-sm">Book Inspection</a>
    </div>
  </div>
</section>

@if($selectedCar)
<section id="apply" class="max-w-5xl mx-auto px-4 pb-16 md:pb-20">
  <div class="card-dark p-6 md:p-9">
    <div class="flex flex-col md:flex-row md:items-end gap-4 justify-between">
      <div>
        <p class="text-sky2 font-bold tracking-[.25em] text-xs">CAR LOAN APPLICATION</p>
        <h2 class="font-display font-black text-3xl md:text-4xl mt-2">Start your financing profile.</h2>
        <p class="text-slate-400 mt-2 text-sm">Fill in your details and upload the required documents. Our team will contact you to complete KYC. <b class="text-white">No payment is required during this stage.</b></p>
      </div>
      <div class="mt-5 rounded-2xl border border-[#2F5BFF]/40 bg-[#1E3A8A]/20 p-4">
        <p class="text-xs text-slate-400">Selected car</p>
        <p class="font-display font-bold text-lg">{{ $selectedCar->make }} {{ $selectedCar->model }} {{ $selectedCar->year }}</p>
        <p class="text-sm text-sky2">₦{{ number_format($selectedCar->price_kobo / 100, 2) }}</p>
      </div>
      <button type="button" onclick="window.print()" class="btn-ghost !py-2.5 !px-5 text-sm no-print">🖨 Print / Save as PDF</button>
    </div>

    @if(session('success'))
    <div class="bg-emerald-500/10 border border-emerald-500/40 text-emerald-300 rounded-xl px-4 py-3 text-sm mt-5">
      {{ session('success') }}
      @if(session('loan_reference'))<br><b class="text-white">Reference: {{ session('loan_reference') }}</b>@endif
    </div>
    @endif
    @if($errors->any())
    <div class="bg-red-500/10 border border-red-500/40 text-red-300 rounded-xl px-4 py-3 text-sm mt-5">
      @foreach($errors->all() as $e)<p>{{ $e }}</p>@endforeach
    </div>
    @endif

    <form method="POST" action="{{ route('public.car-loan-apply') }}" enctype="multipart/form-data" class="mt-6 space-y-6">@csrf
      <input type="hidden" name="loan_car_id" value="{{ $selectedCar->id }}">
      <div>
        <p class="font-display font-bold text-lg border-b border-white/10 pb-2 mb-4">1. Personal Information</p>
        <div class="grid sm:grid-cols-2 gap-3">
          <input name="full_name" value="{{ old('full_name') }}" class="w-full bg-black/50 border border-white/15 rounded-xl px-4 py-3 text-sm focus:border-[#2F5BFF] focus:outline-none" placeholder="Full name *" required>
          <input name="phone" value="{{ old('phone') }}" class="w-full bg-black/50 border border-white/15 rounded-xl px-4 py-3 text-sm focus:border-[#2F5BFF] focus:outline-none" placeholder="Phone number *" required>
          <input type="email" name="email" value="{{ old('email') }}" class="w-full bg-black/50 border border-white/15 rounded-xl px-4 py-3 text-sm focus:border-[#2F5BFF] focus:outline-none" placeholder="Email address *" required>
          <input type="date" name="dob" value="{{ old('dob') }}" class="w-full bg-black/50 border border-white/15 rounded-xl px-4 py-3 text-sm focus:border-[#2F5BFF] focus:outline-none [color-scheme:dark]" required>
          <select name="marital_status" class="w-full bg-black/50 border border-white/15 rounded-xl px-4 py-3 text-sm focus:border-[#2F5BFF] focus:outline-none" required>
            <option value="" class="bg-[#0A1230]">Marital status *</option>
            @foreach(['Single','Married','Divorced','Widowed'] as $m)
            <option value="{{ $m }}" class="bg-[#0A1230]" @selected(old('marital_status')===$m)>{{ $m }}</option>
            @endforeach
          </select>
          <input name="nin" value="{{ old('nin') }}" inputmode="numeric" maxlength="11" class="w-full bg-black/50 border border-white/15 rounded-xl px-4 py-3 text-sm focus:border-[#2F5BFF] focus:outline-none" placeholder="NIN (11 digits) *" required>
          <input name="bvn" value="{{ old('bvn') }}" inputmode="numeric" maxlength="11" class="w-full bg-black/50 border border-white/15 rounded-xl px-4 py-3 text-sm focus:border-[#2F5BFF] focus:outline-none" placeholder="BVN (11 digits) *" required>
          <input name="home_address" value="{{ old('home_address') }}" class="w-full bg-black/50 border border-white/15 rounded-xl px-4 py-3 text-sm focus:border-[#2F5BFF] focus:outline-none" placeholder="Home address *" required>
          <input name="office_address" value="{{ old('office_address') }}" class="w-full bg-black/50 border border-white/15 rounded-xl px-4 py-3 text-sm focus:border-[#2F5BFF] focus:outline-none sm:col-span-2" placeholder="Office / business address *" required>
        </div>
      </div>

      <div>
        <p class="font-display font-bold text-lg border-b border-white/10 pb-2 mb-4">2. Employment / Business</p>
        <div class="grid sm:grid-cols-2 gap-3">
          <select id="applicant_type" name="applicant_type" class="w-full bg-black/50 border border-white/15 rounded-xl px-4 py-3 text-sm focus:border-[#2F5BFF] focus:outline-none" required>
            <option value="" class="bg-[#0A1230]">Applicant type *</option>
            <option value="Salary Earner" class="bg-[#0A1230]" @selected(old('applicant_type')==='Salary Earner')>Salary Earner</option>
            <option value="Business Owner" class="bg-[#0A1230]" @selected(old('applicant_type')==='Business Owner')>Business Owner</option>
          </select>
          <input name="employer_name" value="{{ old('employer_name') }}" class="w-full bg-black/50 border border-white/15 rounded-xl px-4 py-3 text-sm focus:border-[#2F5BFF] focus:outline-none" placeholder="Employer / business name *" required>
          <input name="job_title" value="{{ old('job_title') }}" class="w-full bg-black/50 border border-white/15 rounded-xl px-4 py-3 text-sm focus:border-[#2F5BFF] focus:outline-none" placeholder="Job title / nature of business">
          <input name="net_monthly_income" value="{{ old('net_monthly_income') }}" inputmode="decimal" class="w-full bg-black/50 border border-white/15 rounded-xl px-4 py-3 text-sm focus:border-[#2F5BFF] focus:outline-none" placeholder="Net monthly salary / income (₦) *" required>
        </div>
      </div>

      <div>
        <p class="font-display font-bold text-lg border-b border-white/10 pb-2 mb-4">3. Car & Next of Kin</p>
        <div class="grid sm:grid-cols-2 gap-3">
          <div class="sm:col-span-2 rounded-xl border border-white/10 px-4 py-3 text-sm text-slate-200">Selected: <b>{{ $selectedCar->make }} {{ $selectedCar->model }} {{ $selectedCar->year }}</b> — ₦{{ number_format($selectedCar->price_kobo / 100, 2) }}</div>
          <input name="next_of_kin_name" value="{{ old('next_of_kin_name') }}" class="w-full bg-black/50 border border-white/15 rounded-xl px-4 py-3 text-sm focus:border-[#2F5BFF] focus:outline-none" placeholder="Next of kin name *" required>
          <input name="next_of_kin_phone" value="{{ old('next_of_kin_phone') }}" class="w-full bg-black/50 border border-white/15 rounded-xl px-4 py-3 text-sm focus:border-[#2F5BFF] focus:outline-none" placeholder="Next of kin phone *" required>
          <input type="email" name="next_of_kin_email" value="{{ old('next_of_kin_email') }}" class="w-full bg-black/50 border border-white/15 rounded-xl px-4 py-3 text-sm focus:border-[#2F5BFF] focus:outline-none" placeholder="Next of kin email">
          <input name="next_of_kin_relationship" value="{{ old('next_of_kin_relationship') }}" class="w-full bg-black/50 border border-white/15 rounded-xl px-4 py-3 text-sm focus:border-[#2F5BFF] focus:outline-none" placeholder="Relationship *" required>
          <input name="next_of_kin_address" value="{{ old('next_of_kin_address') }}" class="w-full bg-black/50 border border-white/15 rounded-xl px-4 py-3 text-sm focus:border-[#2F5BFF] focus:outline-none sm:col-span-2" placeholder="Next of kin address *" required>
        </div>
      </div>

      <div>
        <p class="font-display font-bold text-lg border-b border-white/10 pb-2 mb-4">4. Upload Documents</p>
        <div class="grid sm:grid-cols-2 gap-4 text-sm">
          @foreach([
            ['passport_photo','Passport photograph *','image only, max 5MB','image/jpeg,image/png,image/webp'],
            ['id_document','Valid ID / NIN slip *','jpg, png or pdf, max 5MB','image/jpeg,image/png,image/webp,application/pdf'],
            ['utility_bill','Recent utility bill *','not more than 3 months old','image/jpeg,image/png,image/webp,application/pdf'],
            ['bank_statement','6 months bank statement *','personal & business for business owners','image/jpeg,image/png,image/webp,application/pdf'],
            ['pay_slip','3 months pay slip','required for salary earners; optional for business owners','image/jpeg,image/png,image/webp,application/pdf'],
            ['cac_documents','CAC documents','certificate, Form 2 & Form 7 (required for business owners)','image/jpeg,image/png,image/webp,application/pdf'],
          ] as $f)
          @php($conditionalDocument = in_array($f[0], ['pay_slip', 'cac_documents'], true))
          <div>
            <label class="block text-xs font-bold text-slate-300 mb-1">{{ $f[1] }} <span data-required-indicator="{{ $f[0] }}"></span></label>
            <input id="{{ $f[0] }}" type="file" name="{{ $f[0] }}" accept="{{ $f[3] }}" @if($conditionalDocument) data-required-for="{{ $f[0] === 'pay_slip' ? 'Salary Earner' : 'Business Owner' }}" @else required @endif class="w-full bg-black/50 border border-white/15 rounded-xl px-3 py-2.5 text-xs file:mr-3 file:rounded-lg file:border-0 file:bg-[#1E3A8A] file:px-3 file:py-1.5 file:text-xs file:font-bold file:text-white">
            <p class="text-[11px] text-slate-500 mt-1">{{ $f[2] }}</p>
          </div>
          @endforeach
        </div>
      </div>

      <label class="flex items-start gap-3 text-sm text-slate-300">
        <input type="checkbox" name="consent" value="1" class="mt-1 accent-[#2F5BFF]" required>
        <span>I confirm the information above is correct. I understand that no payment is required until my profile is approved and I have physically inspected the vehicle, and that all payments must go to the official company account only.</span>
      </label>

      <button class="btn-royal w-full justify-center">Submit Application →</button>
    </form>
  </div>
</section>
@push('scripts')
<script>
(() => {
  const applicantType = document.getElementById('applicant_type');
  if (!applicantType) return;
  const updateDocumentRequirements = () => {
    document.querySelectorAll('[data-required-for]').forEach((input) => {
      const required = input.dataset.requiredFor === applicantType.value;
      input.required = required;
      const indicator = document.querySelector(`[data-required-indicator="${input.name}"]`);
      if (indicator) indicator.textContent = required ? '*' : '';
    });
  };
  applicantType.addEventListener('change', updateDocumentRequirements);
  updateDocumentRequirements();
})();
</script>
@endpush
@endif

<section class="max-w-7xl mx-auto px-4 pb-16 md:pb-20">
  <div class="card-dark p-6 md:p-8 flex flex-col md:flex-row md:items-center gap-5">
    <div>
      <p class="text-sky2 font-bold tracking-[.25em] text-xs">BEWARE OF SCAMMERS</p>
      <h2 class="font-display font-black text-2xl md:text-3xl mt-2">No personal account payments. Ever.</h2>
      <p class="text-sm text-slate-400 mt-2">Dubai Car Clinic Ltd never asks for payment before approval and physical inspection. For any payment confirmation, call management directly on 09028002258.</p>
    </div>
    <div class="md:ml-auto flex flex-wrap gap-3 shrink-0 no-print">
      <a href="tel:+2349028002258" class="btn-royal">Call 09028002258</a>
      <a href="mailto:dubaicarclinic1@gmail.com" class="btn-ghost">Email Us</a>
    </div>
  </div>
</section>

@endsection
