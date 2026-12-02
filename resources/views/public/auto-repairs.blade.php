@extends('layouts.public')
@section('title','Auto Repairs — Repair Now, Pay Small Small | Dubai Car Clinic Ltd')
@section('content')

<section class="relative py-20 md:py-24 overflow-hidden">
  <img src="{{ asset('images/workshop.jpg') }}" alt="Auto repair workshop at Dubai Car Clinic" class="absolute inset-0 w-full h-full object-cover opacity-35">
  <div class="absolute inset-0 bg-gradient-to-b from-[#05070D]/75 via-[#0A1230]/85 to-[#05070D]"></div>
  <div class="relative max-w-5xl mx-auto px-4 text-center">
    <p class="tracking-[.3em] text-sky2 font-bold text-xs">DUBAI CAR CLINIC LIMITED</p>
    <h1 class="font-display font-black text-4xl md:text-6xl mt-3">Auto Repairs</h1>
    <p class="text-xl text-slate-300 mt-4">Repair now, pay small small. Fix it right and drive with confidence.</p>
    <div class="mt-10 grid grid-cols-3 max-w-lg mx-auto gap-4">
      <div><p class="font-display font-black text-2xl md:text-3xl">60%</p><p class="text-xs text-slate-400">Pay now</p></div>
      <div><p class="font-display font-black text-2xl md:text-3xl">12</p><p class="text-xs text-slate-400">Months to spread</p></div>
      <div><p class="font-display font-black text-2xl md:text-3xl">1–3</p><p class="text-xs text-slate-400">Days KYC</p></div>
    </div>
    <div class="mt-7 flex flex-wrap justify-center gap-3">
      <a href="{{ route('public.inspection') }}" class="btn-royal">Book an Inspection →</a>
      <a href="tel:+2349028002258" class="btn-ghost">Call 09028002258</a>
    </div>
  </div>
</section>

<section class="max-w-7xl mx-auto px-4 py-14 md:py-20 grid lg:grid-cols-3 gap-8 items-start">
  <div class="lg:col-span-2">
    <p class="text-sky2 font-bold tracking-[.25em] text-xs">1. ABOUT OUR AUTO CLINIC</p>
    <h2 class="font-display font-black text-3xl md:text-4xl mt-2">Not just car sales. A full auto clinic.</h2>
    <p class="text-slate-300 mt-3">Dubai Car Clinic Limited is not just about car sales. We have a fully equipped Auto Repair Workshop at Urban Market, Opposite ShopRite, Apo Resettlement, Abuja. We specialize in diagnosis, servicing, and complete overhaul of all car brands from 2010–2027.</p>
    <p class="font-bold text-white mt-3">We fix it right, so you drive with confidence.</p>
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
      <p class="text-sky2 font-bold tracking-[.25em] text-xs">2. OUR SERVICE FINANCING MODEL</p>
      <h2 class="font-display font-black text-3xl md:text-4xl mt-2">Repair now, pay small small.</h2>
      <p class="text-slate-300 mt-3">We understand that major car repairs can be expensive and urgent. That's why we offer flexible service financing.</p>
      <div class="card-dark p-4 border-[#2F5BFF]/40 mt-6">
        <p class="font-bold text-white">PAY 60% OF TOTAL REPAIR BILL NOW AND WE SCHEDULE 40% FOR UP TO 12 MONTHS!</p>
      </div>
      <p class="text-slate-300 mt-4">Don't park your car because of lack of funds. Fix it now and spread the balance.</p>
    </div>
    <div class="card-dark p-6 md:p-8">
      <p class="text-sky2 font-bold tracking-[.25em] text-xs">EXAMPLE</p>
      <h3 class="font-display font-black text-2xl mt-2 mb-5">₦1,000,000 repair bill</h3>
      <div class="space-y-3 text-sm">
        <div class="flex justify-between items-center bg-black/30 rounded-xl px-4 py-3"><span class="text-slate-300">Total Repair Bill</span><span class="font-display font-black text-lg">₦1,000,000</span></div>
        <div class="flex justify-between items-center bg-[#1E3A8A]/30 border border-[#2F5BFF]/30 rounded-xl px-4 py-3"><span class="text-slate-200">You Pay Now (60%) — repair starts immediately</span><span class="font-display font-black text-lg text-sky2">₦600,000</span></div>
        <div class="flex justify-between items-center bg-black/30 rounded-xl px-4 py-3"><span class="text-slate-300">Balance (40%) — up to 12 months with minimal charges</span><span class="font-display font-black text-lg">₦400,000</span></div>
      </div>
      <p class="text-xs text-slate-500 mt-4">Illustration only. Final bill, monthly repayment and applicable charges are confirmed after diagnosis and approval.</p>
    </div>
  </div>
</section>

<section class="max-w-7xl mx-auto px-4 py-14 md:py-20">
  <p class="text-sky2 font-bold tracking-[.25em] text-xs">3. SERVICES COVERED UNDER FINANCING</p>
  <h2 class="font-display font-black text-3xl md:text-4xl mt-2 mb-7">We finance all major and minor repairs.</h2>
  <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-3">
    @foreach(['Engine Overhaul / Replacement','Gearbox Repair / Replacement','Complete Electrical & Brain Box Works','AC Cooling System Repair & Gas Refilling','Suspension, Shock Absorber & Steering Works','Brake System & ABS Repair','Body Work, Panel Beating & Painting','General Servicing & Oil Change','Scanning & Full Diagnosis','Tyres, Battery & Accessories'] as $s)
    <div class="card-dark p-4 flex gap-2 items-center"><span class="text-emerald-400">✓</span><p class="text-sm text-slate-300">{{ $s }}</p></div>
    @endforeach
  </div>
  <p class="text-sm text-slate-400 mt-5"><span class="font-bold text-white">All Brands:</span> Toyota, Lexus, Mercedes-Benz, Honda, Hyundai, Kia, Nissan, Ford, BMW, Audi, Range Rover, etc. — including Buses &amp; Trucks.</p>
</section>

<section class="bg-[#070B1C] border-y border-white/10">
  <div class="max-w-7xl mx-auto px-4 py-14 md:py-20">
    <p class="text-sky2 font-bold tracking-[.25em] text-xs">4. WHO CAN APPLY?</p>
    <h2 class="font-display font-black text-3xl md:text-4xl mt-2 mb-7">Financing for every serious car owner.</h2>
    <div class="grid sm:grid-cols-2 lg:grid-cols-5 gap-4">
      @foreach([['Salary Earners','Private & government workers'],['Business Owners','Self-employed & registered businesses'],['Car Financing Customers','Existing Dubai Car Clinic financing customers'],['Walk-In Customers','With verifiable means of income'],['Corporate Fleet Owners','Company & fleet maintenance']] as $w)
      <div class="card-dark p-5"><p class="font-display font-bold">{{ $w[0] }}</p><p class="text-sm text-slate-400 mt-1">{{ $w[1] }}</p></div>
      @endforeach
    </div>
  </div>
</section>

<section class="max-w-7xl mx-auto px-4 py-14 md:py-20">
  <p class="text-sky2 font-bold tracking-[.25em] text-xs">5. KYC &amp; DUE DILIGENCE</p>
  <h2 class="font-display font-black text-3xl md:text-4xl mt-2">MAX KYC is applied.</h2>
  <p class="text-slate-400 mt-3">To prevent fraud, MAXIMUM KYC is applied for all service financing. Our verification includes:</p>
  <div class="mt-6 grid sm:grid-cols-2 lg:grid-cols-4 gap-3">
    @foreach(['Identity Verification (NIN)','Address Verification (Utility Bill)','Employment / Business Verification','BVN Verification','Bank Statement Analysis (3–6 Months)','Next of Kin Verification','Car Ownership Verification'] as $k)
    <div class="card-dark p-4 flex gap-2 items-center"><span class="text-emerald-400">✓</span><p class="text-sm text-slate-300">{{ $k }}</p></div>
    @endforeach
  </div>
  <p class="text-sm font-bold text-amber-400 mt-6">No service financing will be approved without passing KYC.</p>
</section>

<section class="max-w-7xl mx-auto px-4 pb-14 md:pb-20">
  <p class="text-sky2 font-bold tracking-[.25em] text-xs">6. REQUIREMENTS FOR SERVICE FINANCING</p>
  <h2 class="font-display font-black text-3xl md:text-4xl mt-2 mb-7">What to prepare.</h2>
  <div class="grid md:grid-cols-2 gap-6">
    <div class="card-dark p-6">
      <p class="font-display font-black text-xl">A. Salary Earners</p>
      <ul class="mt-4 space-y-2 text-sm text-slate-300 list-disc list-inside">
        @foreach(['NIN','BVN','Home / Office Address','3 Months Bank Statement','Office ID or Employment Letter','Utility Bill','Phone','Next of Kin Details'] as $r)
        <li>{{ $r }}</li>
        @endforeach
      </ul>
    </div>
    <div class="card-dark p-6">
      <p class="font-display font-black text-xl">B. Business Owners</p>
      <ul class="mt-4 space-y-2 text-sm text-slate-300 list-disc list-inside">
        @foreach(['NIN','BVN','CAC (if available)','Home / Business Address','3–6 Months Bank Statement','Utility Bill','Next of Kin Details'] as $r)
        <li>{{ $r }}</li>
        @endforeach
      </ul>
    </div>
  </div>
</section>

<section class="bg-[#070B1C] border-y border-white/10">
  <div class="max-w-7xl mx-auto px-4 py-14 md:py-20">
    <p class="text-sky2 font-bold tracking-[.25em] text-xs">7. PROCESS</p>
    <h2 class="font-display font-black text-3xl md:text-4xl mt-2 mb-7">Four simple steps.</h2>
    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
      @foreach([
        ['01','Diagnosis & Billing','Bring your car to our workshop. We scan, diagnose the fault, and give you a transparent total bill.'],
        ['02','Document Submission & KYC','1–3 days of verification. NO PAYMENT required at this stage.'],
        ['03','Approval & 60% Payment','After approval, pay 60% into our OFFICIAL COMPANY ACCOUNT ONLY. Repair starts immediately.'],
        ['04','Pick Your Car & Spread 40%','Pick your car after repair and repay the balance 40% monthly for up to 12 months.'],
      ] as $s)
      <div class="card-dark p-4"><p class="font-display font-black text-sky2">{{ $s[0] }}</p><p class="font-bold mt-1">{{ $s[1] }}</p><p class="text-xs text-slate-400 mt-1">{{ $s[2] }}</p></div>
      @endforeach
    </div>
  </div>
</section>

<section class="max-w-7xl mx-auto px-4 py-14 md:py-20">
  <p class="text-sky2 font-bold tracking-[.25em] text-xs">8. IMPORTANT OFFICIAL POLICY</p>
  <h2 class="font-display font-black text-3xl md:text-4xl mt-2 mb-6">Protect yourself. Repair with confidence.</h2>
  <div class="grid gap-3">
    @foreach([
      ['No Personal Account Payment','No staff is authorized to collect money into a personal account. All payments must go to the OFFICIAL COMPANY ACCOUNT ONLY. Beware of scammers.'],
      ['Genuine Parts Guarantee','We use only genuine or standard quality parts with warranty.'],
      ['Physical Inspection','Customer must inspect and confirm repair before final collection.'],
    ] as $p)
    <div class="card-dark p-4 flex gap-3"><span class="text-amber-400 text-xl shrink-0">⚠</span><div><p class="font-bold">{{ $p[0] }}</p><p class="text-xs text-slate-400 mt-1">{{ $p[1] }}</p></div></div>
    @endforeach
  </div>
</section>

<section class="bg-[#070B1C] border-y border-white/10">
  <div class="max-w-7xl mx-auto px-4 py-14 md:py-20">
    <p class="text-sky2 font-bold tracking-[.25em] text-xs">9. WHY REPAIR WITH DUBAI CAR CLINIC?</p>
    <h2 class="font-display font-black text-3xl md:text-4xl mt-2 mb-7">Clinic-grade care for every car.</h2>
    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-3">
      @foreach(['Expert Technicians For All Brands','Genuine Parts & Warranty','Transparent Billing — No Hidden Charges','Fast & Reliable Service','Pay 60% & Spread 40% For 12 Months','In-House After-Sales Support','Located at Urban Market, Opp ShopRite, Apo, Abuja — Easy to Access'] as $b)
      <div class="card-dark p-4 flex gap-2 items-center"><span class="text-emerald-400">✓</span><p class="text-sm text-slate-300">{{ $b }}</p></div>
      @endforeach
    </div>
  </div>
</section>

<section class="max-w-7xl mx-auto px-4 py-14 md:py-20">
  <div class="relative overflow-hidden rounded-3xl border border-[#2F5BFF]/30">
    <img src="{{ asset('images/road.jpg') }}" alt="Road to your repaired car" class="absolute inset-0 w-full h-full object-cover" loading="lazy">
    <div class="absolute inset-0 bg-gradient-to-r from-[#05070D]/95 via-[#0A1230]/90 to-[#1E3A8A]/60"></div>
    <div class="relative p-7 md:p-10">
      <p class="text-sky2 font-bold tracking-[.25em] text-xs">DUBAI CAR CLINIC LIMITED</p>
      <h2 class="font-display font-black text-2xl md:text-3xl mt-2">We Sell, We Swap, We Fix, We Finance!</h2>
      <p class="text-sm text-slate-300 mt-3">Urban Market, Opposite ShopRite, Apo Resettlement, Abuja.</p>
      <p class="text-sm text-slate-300 mt-1">09028002258 | dubaicarclinic1@gmail.com | info@dubaicarclinic.com</p>
      <p class="text-sm text-slate-400 mt-1">www.dubaicarclinic.com</p>
      <p class="text-sm text-slate-400 mt-1">Facebook: dubaicarclinic | Instagram: dubaicarclinic_ng | TikTok: dubaicarclinic20</p>
      <div class="mt-5 flex flex-wrap gap-3">
        <a href="{{ route('public.inspection') }}" class="btn-royal">Book an Inspection →</a>
        <a href="{{ route('public.contact') }}" class="btn-ghost">Contact Us</a>
      </div>
    </div>
  </div>
</section>

@endsection
