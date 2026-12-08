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
  .applicant-choice{display:flex;align-items:flex-start;gap:.75rem;border:1px solid rgba(255,255,255,.15);border-radius:.9rem;padding:1rem;cursor:pointer;background:rgba(0,0,0,.3);transition:border-color .15s,background .15s,box-shadow .15s}
  .applicant-choice:hover{border-color:rgba(47,91,255,.55)}
  .applicant-choice:has(input:checked){border-color:#2F5BFF;background:rgba(47,91,255,.14);box-shadow:inset 0 0 0 1px #2F5BFF}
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
        @foreach(['Employment / Offer Letter','Office ID Card','Government Issued ID (NIN)','Home Address','Office Address','Email Address','Phone Number','Date of Birth','Marital Status','Net Monthly Salary','BVN','Recent Utility Bill of Residence (not more than 3 months old)','Recent 6 Months Statement of Account till date (soft copy)','Recent 3 Months Pay Slip','Next of Kin: Name, Address, Phone Number, Email & Relationship'] as $r)
        <li>{{ $r }}</li>
        @endforeach
      </ol>
    </div>
    <div class="card-dark p-6">
      <p class="font-display font-black text-xl">B. For Business Owners</p>
      <ol class="mt-4 space-y-2 text-sm text-slate-300 list-decimal list-inside">
        @foreach(['CAC Certificate','CAC Form 2','CAC Form 7','Recent 6 Months Statement of Account — Personal (soft copy)','Recent 6 Months Statement of Account — Business (soft copy)','Recent Utility Bill of Residence (not more than 3 months old)','Valid Means of Identification (NIN)','BVN','Business Address','Residential Address','Email Address','Phone Number','Date of Birth','Marital Status','Next of Kin: Name, Address, Phone Number, Email & Relationship'] as $r)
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

    @if($errors->any())
    <div class="bg-red-500/10 border border-red-500/40 text-red-300 rounded-xl px-4 py-3 text-sm mt-5">
      @foreach($errors->all() as $e)<p>{{ $e }}</p>@endforeach
    </div>
    @endif

    <form method="POST" action="{{ route('public.car-loan-apply') }}" enctype="multipart/form-data" class="mt-6 space-y-6">@csrf
      <input type="hidden" name="loan_car_id" value="{{ $selectedCar->id }}">
      @php
        $selectedType = old('applicant_type', 'Salary Earner');
        $fileTypes = 'image/jpeg,image/png,image/webp,application/pdf';
        $uploadClass = 'w-full bg-black/50 border border-white/15 rounded-xl px-3 py-2.5 text-xs file:mr-3 file:rounded-lg file:border-0 file:bg-[#1E3A8A] file:px-3 file:py-1.5 file:text-xs file:font-bold file:text-white';
        $commonDocuments = [
          ['passport_photo', 'Passport photograph', 'Optional · image only, max 5MB', 'image/jpeg,image/png,image/webp', false],
          ['id_document', 'Government-issued ID / NIN slip *', 'jpg, png or pdf, max 5MB', $fileTypes, true],
          ['utility_bill', 'Recent utility bill *', 'Not more than 3 months old', $fileTypes, true],
          ['bank_statement', '6-month statement of account *', 'Recent personal statement till date (soft copy)', $fileTypes, true],
        ];
        $salaryDocuments = [
          ['employment_letter', 'Employment / offer letter *', 'Latest employment or offer letter', $fileTypes, true],
          ['office_id_card', 'Office ID card *', 'Staff identity card', $fileTypes, true],
          ['pay_slip', '3-month pay slip *', 'Most recent three months', $fileTypes, true],
        ];
        $businessDocuments = [
          ['cac_certificate', 'CAC certificate *', 'Certificate of incorporation', $fileTypes, true],
          ['cac_form2', 'CAC Form 2 *', 'Particulars of directors', $fileTypes, true],
          ['cac_form7', 'CAC Form 7 *', 'Particulars of shares', $fileTypes, true],
          ['business_bank_statement', '6-month business statement *', 'Business account statement till date (soft copy)', $fileTypes, true],
        ];
        $applicantProfiles = [
          'Salary Earner' => [
            'key' => 'salary',
            'employment_label' => 'Employer name *',
            'job_title_label' => 'Job title / position',
            'income_label' => 'Net monthly salary in ₦ *',
            'documents' => $salaryDocuments,
            'documents_title' => 'Additional documents for salary earners',
            'documents_grid' => 'sm:grid-cols-3',
          ],
          'Business Owner' => [
            'key' => 'business',
            'employment_label' => 'Business name *',
            'job_title_label' => 'Nature of Business',
            'income_label' => 'Net monthly business income in ₦ *',
            'documents' => $businessDocuments,
            'documents_title' => 'Additional documents for business owners',
            'documents_grid' => 'sm:grid-cols-2',
          ],
        ];
      @endphp

      <div>
        <p class="font-display font-bold text-lg border-b border-white/10 pb-2 mb-4">1. How do you earn?</p>
        <div class="grid sm:grid-cols-2 gap-3">
          @foreach([
            ['Salary Earner', '💼 Salary Earner', 'Employed and paid a monthly salary'],
            ['Business Owner', '🏢 Business Owner', 'Self-employed or a registered business'],
          ] as $choice)
          <label class="applicant-choice">
            <input type="radio" name="applicant_type" value="{{ $choice[0] }}" class="mt-1 accent-[#2F5BFF]" @checked($selectedType === $choice[0]) required>
            <span>
              <span class="block font-display font-bold text-white">{{ $choice[1] }}</span>
              <span class="mt-0.5 block text-xs text-slate-400">{{ $choice[2] }}</span>
            </span>
          </label>
          @endforeach
        </div>
        <p class="text-[11px] text-slate-500 mt-2">Only the fields for your selected applicant type are shown.</p>
      </div>

      @foreach($applicantProfiles as $type => $profile)
      @php($activeApplicant = $selectedType === $type)
      <div data-type-section="{{ $type }}" @class(['space-y-6', 'hidden' => !$activeApplicant])>
        <section>
          <h3 class="font-display font-bold text-lg border-b border-white/10 pb-2 mb-4">2. Personal Information — {{ $type }}</h3>
          <div class="grid sm:grid-cols-2 gap-3">
            <input name="full_name" value="{{ old('full_name') }}" class="w-full bg-black/50 border border-white/15 rounded-xl px-4 py-3 text-sm focus:border-[#2F5BFF] focus:outline-none" placeholder="Full name *" required @disabled(!$activeApplicant)>
            <input name="phone" value="{{ old('phone') }}" class="w-full bg-black/50 border border-white/15 rounded-xl px-4 py-3 text-sm focus:border-[#2F5BFF] focus:outline-none" placeholder="Phone number *" required @disabled(!$activeApplicant)>
            <input type="email" name="email" value="{{ old('email') }}" class="w-full bg-black/50 border border-white/15 rounded-xl px-4 py-3 text-sm focus:border-[#2F5BFF] focus:outline-none" placeholder="Email address *" required @disabled(!$activeApplicant)>
            <label for="{{ $profile['key'] }}-loan-dob" class="block text-xs font-semibold text-slate-400">
              Date of birth *
              <input id="{{ $profile['key'] }}-loan-dob" type="date" name="dob" value="{{ old('dob') }}" class="mt-1 w-full bg-black/50 border border-white/15 rounded-xl px-4 py-3 text-sm focus:border-[#2F5BFF] focus:outline-none [color-scheme:dark]" required @disabled(!$activeApplicant)>
            </label>
            <select name="marital_status" class="w-full bg-black/50 border border-white/15 rounded-xl px-4 py-3 text-sm focus:border-[#2F5BFF] focus:outline-none" required @disabled(!$activeApplicant)>
              <option value="" class="bg-[#0A1230]">Marital status *</option>
              @foreach(['Single','Married','Divorced','Widowed'] as $maritalStatus)
              <option value="{{ $maritalStatus }}" class="bg-[#0A1230]" @selected(old('marital_status')===$maritalStatus)>{{ $maritalStatus }}</option>
              @endforeach
            </select>
            <input name="nin" value="{{ old('nin') }}" inputmode="numeric" maxlength="11" class="w-full bg-black/50 border border-white/15 rounded-xl px-4 py-3 text-sm focus:border-[#2F5BFF] focus:outline-none" placeholder="NIN (11 digits) *" required @disabled(!$activeApplicant)>
            <input name="bvn" value="{{ old('bvn') }}" inputmode="numeric" maxlength="11" class="w-full bg-black/50 border border-white/15 rounded-xl px-4 py-3 text-sm focus:border-[#2F5BFF] focus:outline-none" placeholder="BVN (11 digits) *" required @disabled(!$activeApplicant)>
            <input name="home_address" value="{{ old('home_address') }}" class="w-full bg-black/50 border border-white/15 rounded-xl px-4 py-3 text-sm focus:border-[#2F5BFF] focus:outline-none" placeholder="Home / residential address *" required @disabled(!$activeApplicant)>
            <input name="office_address" value="{{ old('office_address') }}" class="w-full bg-black/50 border border-white/15 rounded-xl px-4 py-3 text-sm focus:border-[#2F5BFF] focus:outline-none sm:col-span-2" placeholder="{{ $type === 'Business Owner' ? 'Business address *' : 'Office address *' }}" required @disabled(!$activeApplicant)>
          </div>
        </section>

        <section>
          <h3 class="font-display font-bold text-lg border-b border-white/10 pb-2 mb-4">3. {{ $type === 'Salary Earner' ? 'Employment Details' : 'Business Details' }} — {{ $type }}</h3>
          <div class="grid sm:grid-cols-2 gap-3">
            <input name="employer_name" value="{{ old('employer_name') }}" class="w-full bg-black/50 border border-white/15 rounded-xl px-4 py-3 text-sm focus:border-[#2F5BFF] focus:outline-none" placeholder="{{ $profile['employment_label'] }}" required @disabled(!$activeApplicant)>
            <input name="job_title" value="{{ old('job_title') }}" class="w-full bg-black/50 border border-white/15 rounded-xl px-4 py-3 text-sm focus:border-[#2F5BFF] focus:outline-none" placeholder="{{ $profile['job_title_label'] }}" @disabled(!$activeApplicant)>
            <input name="net_monthly_income" value="{{ old('net_monthly_income') }}" inputmode="decimal" class="w-full bg-black/50 border border-white/15 rounded-xl px-4 py-3 text-sm focus:border-[#2F5BFF] focus:outline-none sm:col-span-2" placeholder="{{ $profile['income_label'] }}" required @disabled(!$activeApplicant)>
          </div>
        </section>

        <section>
          <h3 class="font-display font-bold text-lg border-b border-white/10 pb-2 mb-4">4. Required Documents — {{ $type }}</h3>
          <p class="text-xs text-slate-400 mb-4">Upload clear copies. Each file can be jpg, png, webp or pdf up to 5MB.</p>
          <div class="grid sm:grid-cols-2 gap-4 text-sm">
            @foreach($commonDocuments as $document)
            @php($documentId = $profile['key'].'-'.$document[0])
            <div>
              <label class="block text-xs font-bold text-slate-300 mb-1" for="{{ $documentId }}">{{ $document[1] }}</label>
              <input id="{{ $documentId }}" type="file" name="{{ $document[0] }}" accept="{{ $document[3] }}" @if($document[4]) required @endif @disabled(!$activeApplicant) class="{{ $uploadClass }}">
              <p class="text-[11px] text-slate-500 mt-1">{{ $document[2] }}</p>
            </div>
            @endforeach
          </div>
          <p class="text-[11px] font-bold uppercase tracking-[.2em] text-sky2 mb-3 mt-5">{{ $profile['documents_title'] }}</p>
          <div class="grid {{ $profile['documents_grid'] }} gap-4 text-sm">
            @foreach($profile['documents'] as $document)
            @php($documentId = $profile['key'].'-'.$document[0])
            <div>
              <label class="block text-xs font-bold text-slate-300 mb-1" for="{{ $documentId }}">{{ $document[1] }}</label>
              <input id="{{ $documentId }}" type="file" name="{{ $document[0] }}" accept="{{ $document[3] }}" @if($document[4]) required @endif @disabled(!$activeApplicant) class="{{ $uploadClass }}">
              <p class="text-[11px] text-slate-500 mt-1">{{ $document[2] }}</p>
            </div>
            @endforeach
          </div>
        </section>

        <section>
          <h3 class="font-display font-bold text-lg border-b border-white/10 pb-2 mb-4">5. Next of Kin — {{ $type }}</h3>
          <div class="grid sm:grid-cols-2 gap-3">
            <input name="next_of_kin_name" value="{{ old('next_of_kin_name') }}" class="w-full bg-black/50 border border-white/15 rounded-xl px-4 py-3 text-sm focus:border-[#2F5BFF] focus:outline-none" placeholder="Next of kin name *" required @disabled(!$activeApplicant)>
            <input name="next_of_kin_phone" value="{{ old('next_of_kin_phone') }}" class="w-full bg-black/50 border border-white/15 rounded-xl px-4 py-3 text-sm focus:border-[#2F5BFF] focus:outline-none" placeholder="Next of kin phone number *" required @disabled(!$activeApplicant)>
            <input type="email" name="next_of_kin_email" value="{{ old('next_of_kin_email') }}" class="w-full bg-black/50 border border-white/15 rounded-xl px-4 py-3 text-sm focus:border-[#2F5BFF] focus:outline-none" placeholder="Next of kin email *" required @disabled(!$activeApplicant)>
            <input name="next_of_kin_relationship" value="{{ old('next_of_kin_relationship') }}" class="w-full bg-black/50 border border-white/15 rounded-xl px-4 py-3 text-sm focus:border-[#2F5BFF] focus:outline-none" placeholder="Next of kin relationship *" required @disabled(!$activeApplicant)>
            <input name="next_of_kin_address" value="{{ old('next_of_kin_address') }}" class="w-full bg-black/50 border border-white/15 rounded-xl px-4 py-3 text-sm focus:border-[#2F5BFF] focus:outline-none sm:col-span-2" placeholder="Next of kin address *" required @disabled(!$activeApplicant)>
          </div>
        </section>
      </div>
      @endforeach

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
  const radios = document.querySelectorAll('input[name="applicant_type"]');
  if (!radios.length) return;

  const syncApplicantType = () => {
    const selected = document.querySelector('input[name="applicant_type"]:checked')?.value || 'Salary Earner';

    document.querySelectorAll('[data-type-section]').forEach((section) => {
      const active = section.dataset.typeSection === selected;
      section.classList.toggle('hidden', !active);
      section.querySelectorAll('input, select, textarea').forEach((field) => {
        field.disabled = !active;
      });
    });
  };

  radios.forEach((radio) => radio.addEventListener('change', syncApplicantType));
  syncApplicantType();
})();
</script>
@endpush
@endif

@if(session('success'))
<dialog id="loan-success-modal" aria-labelledby="loan-success-title" class="w-[min(92vw,32rem)] rounded-3xl border border-emerald-200 bg-white p-0 text-slate-800 shadow-2xl backdrop:bg-slate-950/60">
  <div class="p-7 sm:p-8">
    <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-emerald-100 text-3xl text-emerald-700" aria-hidden="true">✓</div>
    <h2 id="loan-success-title" class="text-center font-display text-2xl font-black text-slate-900">Application submitted</h2>
    <p class="mt-3 text-center text-sm leading-relaxed text-slate-600">{{ session('success') }}</p>
    @if(session('loan_reference'))
    <p class="mt-4 rounded-xl bg-slate-50 px-4 py-3 text-center text-sm font-bold text-slate-800">Reference: {{ session('loan_reference') }}</p>
    @endif
    <button type="button" class="btn-royal mt-6 w-full justify-center" onclick="document.getElementById('loan-success-modal').close()">Close</button>
  </div>
</dialog>
<script>
  document.getElementById('loan-success-modal')?.showModal();
</script>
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
