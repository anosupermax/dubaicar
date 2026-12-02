@extends('layouts.public')
@section('title','Car Purchase — Dubai Car Clinic Ltd')
@section('content')

<section class="relative py-20 md:py-24 overflow-hidden">
  <img src="{{ asset('images/car-red.jpg') }}" alt="Car purchase and financing from Dubai Car Clinic" class="absolute inset-0 w-full h-full object-cover opacity-35">
  <div class="absolute inset-0 bg-gradient-to-b from-[#05070D]/75 via-[#0A1230]/85 to-[#05070D]"></div>
  <div class="relative max-w-5xl mx-auto px-4 text-center">
    <p class="tracking-[.3em] text-sky2 font-bold text-xs">DUBAI CAR CLINIC LIMITED</p>
    <h1 class="font-display font-black text-4xl md:text-6xl mt-3">Car Purchase</h1>
    <p class="text-xl text-slate-300 mt-4">Comprehensive Car Financing / Loan Profile — Drive Now, Pay Later.</p>
    <div class="mt-10 grid grid-cols-3 max-w-lg mx-auto gap-4">
      <div><p class="font-display font-black text-2xl md:text-3xl">40%</p><p class="text-xs text-slate-400">Equity to drive</p></div>
      <div><p class="font-display font-black text-2xl md:text-3xl">38</p><p class="text-xs text-slate-400">Months max tenor</p></div>
      <div><p class="font-display font-black text-2xl md:text-3xl">1–2</p><p class="text-xs text-slate-400">Weeks approval</p></div>
    </div>
  </div>
</section>

<section class="max-w-7xl mx-auto px-4 py-14 md:py-20 grid lg:grid-cols-3 gap-8 items-start">
  <div class="lg:col-span-2">
    <p class="text-sky2 font-bold tracking-[.25em] text-xs">1. ABOUT US</p>
    <h2 class="font-display font-black text-3xl md:text-4xl mt-2">Your trusted auto dealership in Abuja.</h2>
    <p class="text-slate-300 mt-3">Dubai Car Clinic Limited is a trusted auto dealership located at Urban Market, Opposite ShopRite, Apo Resettlement, Abuja. We specialize in the sales of clean Foreign Used (Tokunbo), Direct Imports, and Brand New vehicles from 2010 to 2027 with Original Customs Duty and untampered engine &amp; gear.</p>
  </div>
  <div class="card-dark p-6 text-sm space-y-1.5">
    <p class="font-display font-bold text-lg mb-3">Contact Details</p>
    <p class="text-slate-400">Website: <a class="text-sky2 hover:underline" href="http://www.dubaicarclinic.com">www.dubaicarclinic.com</a></p>
    <p class="text-slate-400">Email: <a class="text-sky2 hover:underline" href="mailto:dubaicarclinic1@gmail.com">dubaicarclinic1@gmail.com</a> | <a class="text-sky2 hover:underline" href="mailto:info@dubaicarclinic.com">info@dubaicarclinic.com</a></p>
    <p class="text-slate-400">Phone: <a class="text-sky2 hover:underline" href="tel:+2349028002258">09028002258</a></p>
    <p class="font-bold text-white pt-3">Social Media</p>
    <p class="text-slate-400">Facebook: dubaicarclinic</p>
    <p class="text-slate-400">Instagram: dubaicarclinic_ng</p>
    <p class="text-slate-400">TikTok: dubaicarclinic20</p>
  </div>
</section>

<section class="bg-[#070B1C] border-y border-white/10">
  <div class="max-w-7xl mx-auto px-4 py-14 md:py-20 grid lg:grid-cols-2 gap-8 items-start">
    <div>
      <p class="text-sky2 font-bold tracking-[.25em] text-xs">2. OUR FINANCING MODEL</p>
      <h2 class="font-display font-black text-3xl md:text-4xl mt-2">Drive now, pay later.</h2>
      <p class="text-slate-300 mt-3">Our flexible auto financing scheme is designed to make car ownership easy for every eligible Nigerian.</p>
      <div class="mt-6 space-y-3">
        <div class="card-dark p-4 border-[#2F5BFF]/40"><p class="font-bold text-white">PAY 40% EQUITY CONTRIBUTION AND DRIVE HOME YOUR CAR IMMEDIATELY.</p></div>
        <div class="card-dark p-4"><p class="font-bold text-white">SPREAD THE BALANCE 60% FOR UP TO 38 MONTHS MAX.</p></div>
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
    </div>
  </div>
</section>

<section class="max-w-7xl mx-auto px-4 py-14 md:py-20">
  <p class="text-sky2 font-bold tracking-[.25em] text-xs">3. KEY FEATURES</p>
  <h2 class="font-display font-black text-3xl md:text-4xl mt-2 mb-7">Built around you.</h2>
  <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
    @foreach([
      ['Financing Tenor','Up to 38 months maximum'],
      ['Equity','40% minimum contribution'],
      ['Fast Approval','Within 1–2 weeks'],
      ['Documentation','Original customs duty & full documentation on all vehicles'],
      ['In-House Support','Service & maintenance support from our workshop'],
      ['No Hidden Charges','Transparent terms from start to finish'],
    ] as $f)
    <div class="card-dark p-5"><p class="font-display font-bold">{{ $f[0] }}</p><p class="text-sm text-slate-400 mt-1">{{ $f[1] }}</p></div>
    @endforeach
  </div>
</section>

<section class="max-w-7xl mx-auto px-4 pb-14 md:pb-20">
  <div class="card-dark p-6 md:p-8 border-amber-400/40">
    <p class="text-amber-400 font-bold tracking-[.25em] text-xs">4. MANDATORY INSURANCE POLICY</p>
    <h2 class="font-display font-black text-2xl md:text-3xl mt-2">Every car financed by Dubai Car Clinic Limited must be insured.</h2>
    <p class="text-slate-300 mt-3 text-sm md:text-base">For your safety and security, Comprehensive Insurance is MANDATORY for all financed vehicles. This protects you, the vehicle, and the financing. The insurance covers theft, accidents, fire, and third-party liabilities throughout the financing period. No car will be released without valid comprehensive insurance.</p>
  </div>
</section>

<section class="bg-[#070B1C] border-y border-white/10">
  <div class="max-w-7xl mx-auto px-4 py-14 md:py-20">
    <p class="text-sky2 font-bold tracking-[.25em] text-xs">5. WHO CAN APPLY?</p>
    <h2 class="font-display font-black text-3xl md:text-4xl mt-2 mb-7">Financing for every eligible Nigerian.</h2>
    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
      @foreach([['Salary Earners','Private & government workers'],['Business Owners','Self-employed & registered businesses'],['Corporate Organisations','Company & fleet purchases'],['Ride-Hailing Drivers','Uber / Bolt — subject to approval']] as $w)
      <div class="card-dark p-5"><p class="font-display font-bold">{{ $w[0] }}</p><p class="text-sm text-slate-400 mt-1">{{ $w[1] }}</p></div>
      @endforeach
    </div>
  </div>
</section>

<section class="max-w-7xl mx-auto px-4 py-14 md:py-20">
  <p class="text-sky2 font-bold tracking-[.25em] text-xs">6. KYC &amp; DUE DILIGENCE</p>
  <h2 class="font-display font-black text-3xl md:text-4xl mt-2">MAX KYC is applied.</h2>
  <p class="text-slate-400 mt-3">Maximum KYC (Know Your Customer) is applied to all applicants. Our verification includes:</p>
  <div class="mt-6 grid sm:grid-cols-2 lg:grid-cols-4 gap-3">
    @foreach(['NIN Verification','Address Verification','Employment / Business Verification','BVN Verification','Bank Statement Analysis (6 Months)','Credit History Check','Next of Kin Verification','Vehicle Inspection Confirmation Before Payment'] as $k)
    <div class="card-dark p-4 flex gap-2 items-center"><span class="text-emerald-400">✓</span><p class="text-sm text-slate-300">{{ $k }}</p></div>
    @endforeach
  </div>
  <p class="text-sm font-bold text-amber-400 mt-6">No financing will be approved without passing our KYC check.</p>
</section>

<section class="max-w-7xl mx-auto px-4 pb-14 md:pb-20">
  <p class="text-sky2 font-bold tracking-[.25em] text-xs">7. REQUIREMENTS</p>
  <h2 class="font-display font-black text-3xl md:text-4xl mt-2 mb-7">What to prepare.</h2>
  <div class="grid md:grid-cols-2 gap-6">
    <div class="card-dark p-6">
      <p class="font-display font-black text-xl">A. Salary Earners</p>
      <ul class="mt-4 space-y-2 text-sm text-slate-300 list-disc list-inside">
        @foreach(['Employment Letter','Office ID Card','NIN','Home / Office Address','Email','Phone','Date of Birth','Marital Status','Net Salary','6 Months Bank Statement','3 Months Pay Slip','Recent Utility Bill (less than 3 months)','BVN','Next of Kin Full Details'] as $r)
        <li>{{ $r }}</li>
        @endforeach
      </ul>
    </div>
    <div class="card-dark p-6">
      <p class="font-display font-black text-xl">B. Business Owners</p>
      <ul class="mt-4 space-y-2 text-sm text-slate-300 list-disc list-inside">
        @foreach(['CAC Certificate','Form 2 & Form 7','Personal & Business 6 Months Statement','NIN','BVN','Business & Home Address','Email','Phone','Date of Birth','Marital Status','Utility Bill','Next of Kin Full Details'] as $r)
        <li>{{ $r }}</li>
        @endforeach
      </ul>
    </div>
  </div>
</section>

<section class="bg-[#070B1C] border-y border-white/10">
  <div class="max-w-7xl mx-auto px-4 py-14 md:py-20">
    <p class="text-sky2 font-bold tracking-[.25em] text-xs">8. FINANCING PROCESS</p>
    <h2 class="font-display font-black text-3xl md:text-4xl mt-2 mb-7">Five steps from application to keys.</h2>
    <div class="grid sm:grid-cols-2 lg:grid-cols-5 gap-4">
      @foreach([
        ['01','Profile Creation & Document Submission','Create your profile and submit all required documents.'],
        ['02','KYC & Qualification','1–2 weeks of verification. NO payment required.'],
        ['03','Approval & Physical Car Inspection','Approval is confirmed, then physical inspection is mandatory.'],
        ['04','Equity Payment (40%) + Insurance','Pay into the OFFICIAL COMPANY ACCOUNT ONLY.'],
        ['05','Drive Home & Monthly Repayment','Drive home and repay the 60% balance for up to 38 months.'],
      ] as $s)
      <div class="card-dark p-4"><p class="font-display font-black text-sky2">{{ $s[0] }}</p><p class="font-bold mt-1">{{ $s[1] }}</p><p class="text-xs text-slate-400 mt-1">{{ $s[2] }}</p></div>
      @endforeach
    </div>
  </div>
</section>

<section class="max-w-7xl mx-auto px-4 py-14 md:py-20">
  <p class="text-sky2 font-bold tracking-[.25em] text-xs">9. IMPORTANT NOTICE</p>
  <h2 class="font-display font-black text-3xl md:text-4xl mt-2 mb-6">Protect yourself. No personal account payments.</h2>
  <div class="grid gap-3">
    @foreach([
      'No staff is authorized to collect money into a personal account. Beware of scammers.',
      'We never ask for any payment before approval and physical inspection.',
      'Physical inspection by you or your trusted agent is MANDATORY.',
    ] as $n)
    <div class="card-dark p-4 flex gap-3"><span class="text-amber-400 text-xl shrink-0">⚠</span><p class="text-sm text-slate-300">{{ $n }}</p></div>
    @endforeach
  </div>
</section>

<section class="max-w-7xl mx-auto px-4 pb-16 md:pb-20">
  <div class="card-dark p-6 md:p-8">
    <p class="text-sky2 font-bold tracking-[.25em] text-xs">10. AVAILABLE VEHICLES (2010 – 2027)</p>
    <h2 class="font-display font-black text-3xl md:text-4xl mt-2 mb-6">Find your next car.</h2>
    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4 text-sm">
      @foreach([
        ['Toyota','Corolla, Camry, Highlander, Venza, RAV4, Sienna, Avalon, 4Runner, Land Cruiser/Prado, Hilux, Tacoma/Tundra'],
        ['Lexus','RX, ES, IS, GS, GX, LX, NX, UX, TX'],
        ['Mercedes-Benz','GLK, GLC, ML/GLE, GL/GLS, C300, E350, S550, G-Wagon'],
        ['Honda','Accord, Civic, CR-V, Pilot, Odyssey'],
        ['Hyundai / Kia','Sonata, Elantra, Santa Fe, Tucson, Optima/K5, Sorento, Sportage'],
        ['Nissan / Infiniti / Acura','Altima, Maxima, Pathfinder, Murano, Rogue, Patrol, QX60, QX80, MDX, RDX'],
        ['American','Ford Edge, Explorer, F-150, Chevrolet Equinox, Tahoe, Jeep Wrangler, Grand Cherokee, Dodge Charger, Challenger, Chrysler 300'],
        ['German & Luxury','BMW X3, X5, X6, X7, Audi Q5, Q7, Range Rover Sport, Evoque, Vogue, Defender, Porsche Cayenne'],
        ['Trucks, Buses & Commercial','Toyota Hiace, Coaster, Nissan Urvan, Mercedes Sprinter, Tippers, Trailer Head, Flatbed, Tanker, Lowbed'],
      ] as $b)
      <div class="bg-black/30 rounded-xl p-4"><p class="font-bold text-white">{{ $b[0] }}</p><p class="text-slate-400 mt-1">{{ $b[1] }}</p></div>
      @endforeach
    </div>
    <div class="mt-7 flex flex-wrap gap-3">
      <a href="{{ route('public.cars') }}" class="btn-royal !py-2.5 !px-5 text-sm">Browse Cars →</a>
      <a href="tel:+2349028002258" class="btn-ghost !py-2.5 !px-5 text-sm">Call 09028002258</a>
    </div>
  </div>
</section>

<section class="max-w-7xl mx-auto px-4 pb-16 md:pb-20">
  <div class="relative overflow-hidden rounded-3xl border border-[#2F5BFF]/30">
    <img src="{{ asset('images/road.jpg') }}" alt="Road to your next car" class="absolute inset-0 w-full h-full object-cover" loading="lazy">
    <div class="absolute inset-0 bg-gradient-to-r from-[#05070D]/95 via-[#0A1230]/90 to-[#1E3A8A]/60"></div>
    <div class="relative p-7 md:p-10">
      <p class="text-sky2 font-bold tracking-[.25em] text-xs">DUBAI CAR CLINIC LIMITED</p>
      <h2 class="font-display font-black text-2xl md:text-3xl mt-2">Your Trusted Car Plug — Driving Your Dreams To Reality!</h2>
      <p class="text-sm text-slate-300 mt-3">Urban Market, Opposite ShopRite, Apo Resettlement, Abuja.</p>
      <p class="text-sm text-slate-300 mt-1">09028002258 | dubaicarclinic1@gmail.com | info@dubaicarclinic.com</p>
      <p class="text-sm text-slate-400 mt-1">www.dubaicarclinic.com</p>
      <p class="text-sm text-slate-400 mt-1">Facebook: dubaicarclinic | Instagram: dubaicarclinic_ng | TikTok: dubaicarclinic20</p>
      <div class="mt-5 flex flex-wrap gap-3">
        <a href="{{ route('public.contact') }}" class="btn-royal">Contact Us →</a>
        <a href="mailto:dubaicarclinic1@gmail.com" class="btn-ghost">Email Us</a>
      </div>
    </div>
  </div>
</section>

@endsection
