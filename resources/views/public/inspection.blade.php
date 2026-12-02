@extends('layouts.public')
@section('title','Car Inspection — Come and See Before You Pay | Dubai Car Clinic Ltd')
@section('content')

<section class="relative py-20 md:py-24 overflow-hidden">
  <img src="{{ asset('images/workshop.jpg') }}" alt="Physical car inspection at Dubai Car Clinic" class="absolute inset-0 w-full h-full object-cover opacity-40">
  <div class="absolute inset-0 bg-gradient-to-b from-[#05070D]/75 via-[#0A1230]/85 to-[#05070D]"></div>
  <div class="relative max-w-5xl mx-auto px-4 text-center">
    <p class="tracking-[.3em] text-sky2 font-bold text-xs">CUSTOMER PHYSICAL INSPECTION &amp; BOOKING PROFILE</p>
    <h1 class="font-display font-black text-4xl md:text-6xl mt-3">Car Inspection</h1>
    <p class="text-xl text-slate-300 mt-4">Come and see before you pay — your satisfaction is our priority!</p>
    <p class="text-sm text-slate-400 mt-3">Mon–Fri 9AM–5PM &nbsp;•&nbsp; Sat: On Appointment Only &nbsp;•&nbsp; Public Holidays Observed</p>
    <div class="mt-7 flex flex-wrap justify-center gap-3">
      <a href="#book" class="btn-royal">Book Inspection →</a>
      <a href="https://wa.me/2349028002258" target="_blank" rel="noopener" class="btn-ghost">WhatsApp 09028002258</a>
    </div>
  </div>
</section>

<section class="max-w-7xl mx-auto px-4 py-14 md:py-20 grid lg:grid-cols-3 gap-8 items-start">
  <div class="lg:col-span-2">
    <p class="text-sky2 font-bold tracking-[.25em] text-xs">1. OUR INSPECTION POLICY</p>
    <h2 class="font-display font-black text-3xl md:text-4xl mt-2">What you see is what you pay for.</h2>
    <p class="text-slate-300 mt-3">At Dubai Car Clinic Limited, we believe in transparency.</p>
    <div class="card-dark p-5 border-[#2F5BFF]/40 mt-5">
      <p class="font-bold text-white">CUSTOMER PHYSICAL INSPECTION OR HIS FRIENDS OR RELATIVE CAN INSPECT ANY OF OUR SERVICES. WE ENCOURAGE YOU TO VISIT AND CONFIRM EVERYTHING YOURSELF.</p>
    </div>
    <p class="text-slate-300 mt-4">Whether you want to buy a car, swap a car, do auto repair, or check a car for financing — you or your trusted representative can inspect it physically at our office.</p>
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
  <div class="max-w-7xl mx-auto px-4 py-14 md:py-20">
    <p class="text-sky2 font-bold tracking-[.25em] text-xs">2. WHAT CAN YOU INSPECT?</p>
    <h2 class="font-display font-black text-3xl md:text-4xl mt-2 mb-7">See everything. Test everything.</h2>
    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-3">
      @foreach([
        'Inspect Any Car Before Payment (2010–2027 models)',
        'Inspect Engine, Gear, Interior, Exterior, AC Cooling',
        'Start The Car, Drive The Car, Test Everything',
        'Inspect Original Customs Duty Papers',
        'Inspect Our Workshop & Service Facilities',
        'Inspect Our Spare Parts & Genuine Parts',
        'Free Diagnosis For All Cars 2010–2027 + Free A/C Diagnosis',
      ] as $i)
      <div class="card-dark p-4 flex gap-2 items-center"><span class="text-emerald-400 shrink-0">✓</span><p class="text-sm text-slate-300">{{ $i }}</p></div>
      @endforeach
    </div>
  </div>
</section>

<section class="max-w-7xl mx-auto px-4 py-14 md:py-20">
  <p class="text-sky2 font-bold tracking-[.25em] text-xs">3. WHO CAN INSPECT?</p>
  <h2 class="font-display font-black text-3xl md:text-4xl mt-2 mb-7">You or someone you trust.</h2>
  <div class="grid sm:grid-cols-2 lg:grid-cols-5 gap-3">
    @foreach([['You','The customer — directly'],['Your Friend','A trusted friend'],['Your Relative','Family member'],['Your Agent','Trusted agent / mechanic / representative'],['Remote Customers','Send a trusted person — videos and pictures are NOT enough']] as $w)
    <div class="card-dark p-4"><p class="font-bold text-white">{{ $w[0] }}</p><p class="text-xs text-slate-400 mt-1">{{ $w[1] }}</p></div>
    @endforeach
  </div>
  <p class="text-sm text-amber-400 font-bold mt-5">For remote customers outside Abuja, sending a trusted person is MANDATORY before any payment.</p>
</section>

<section class="bg-[#070B1C] border-y border-white/10">
  <div class="max-w-7xl mx-auto px-4 py-14 md:py-20 grid lg:grid-cols-2 gap-6 items-start">
    <div class="card-dark p-6 md:p-8">
      <p class="text-sky2 font-bold tracking-[.25em] text-xs">4. OFFICE HOURS &amp; VISITATION</p>
      <h2 class="font-display font-black text-2xl md:text-3xl mt-2 mb-5">Our office is open for physical inspection.</h2>
      <div class="space-y-3 text-sm">
        <div class="flex justify-between items-center bg-black/30 rounded-xl px-4 py-3"><span class="text-slate-300">Monday – Friday</span><span class="font-bold text-white">9:00 AM – 5:00 PM</span></div>
        <div class="flex justify-between items-center bg-black/30 rounded-xl px-4 py-3"><span class="text-slate-300">Saturday</span><span class="font-bold text-white">Closed / On Appointment Only</span></div>
        <div class="flex justify-between items-center bg-black/30 rounded-xl px-4 py-3"><span class="text-slate-300">Sunday</span><span class="font-bold text-white">Closed</span></div>
      </div>
      <p class="text-sm text-slate-400 mt-4">We observe all public holidays. We advise all customers to come within official hours for proper attention and full inspection.</p>
    </div>
    <div class="card-dark p-6 md:p-8">
      <p class="text-sky2 font-bold tracking-[.25em] text-xs">OFFICE ADDRESS</p>
      <h2 class="font-display font-black text-2xl mt-2">Come visit us in Abuja.</h2>
      <p class="text-slate-300 mt-3">Dubai Car Clinic Limited,<br>Urban Market, Opposite ShopRite,<br>Apo Resettlement, Abuja.</p>
      <p class="text-slate-300 mt-2">Phone: <a class="text-sky2 hover:underline" href="tel:+2349028002258">09028002258</a></p>
      <div class="mt-5 flex flex-wrap gap-3">
        <a href="https://wa.me/2349028002258" target="_blank" rel="noopener" class="btn-royal !py-2.5 !px-5 text-sm">WhatsApp Us</a>
        <a href="tel:+2349028002258" class="btn-ghost !py-2.5 !px-5 text-sm">Call Now</a>
      </div>
    </div>
  </div>
</section>

<section class="max-w-7xl mx-auto px-4 py-14 md:py-20">
  <p class="text-sky2 font-bold tracking-[.25em] text-xs">5. HOW TO BOOK FOR INSPECTION</p>
  <h2 class="font-display font-black text-3xl md:text-4xl mt-2 mb-7">Easy 3 steps.</h2>
  <div class="grid md:grid-cols-3 gap-4">
    @foreach([
      ['01','Choose Service','Tell us what you want to inspect: Car for Sale, Car for Swap, Repair Service, or Financing Car.'],
      ['02','Book A Date & Time','Book your inspection slot via WhatsApp, call, email, our website, or social media. Send your name, phone, car of interest, who will come, preferred date & time.'],
      ['03','Come & Inspect','Come to our office at the booked time. Our sales/service team will attend to you. No payment required to inspect.'],
    ] as $s)
    <div class="card-dark p-5"><p class="font-display font-black text-sky2">{{ $s[0] }}</p><p class="font-bold mt-1">{{ $s[1] }}</p><p class="text-sm text-slate-400 mt-2">{{ $s[2] }}</p></div>
    @endforeach
  </div>
  <div class="card-dark p-6 mt-5">
    <p class="font-display font-bold">Book your slot via:</p>
    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-3 mt-4 text-sm text-slate-300">
      <p>WhatsApp: <a class="text-sky2 hover:underline" href="https://wa.me/2349028002258" target="_blank" rel="noopener">09028002258</a></p>
      <p>Call: <a class="text-sky2 hover:underline" href="tel:+2349028002258">09028002258</a></p>
      <p>Email: <a class="text-sky2 hover:underline" href="mailto:dubaicarclinic1@gmail.com">dubaicarclinic1@gmail.com</a></p>
      <p>Website: <a class="text-sky2 hover:underline" href="#book">Click "Book Inspection"</a></p>
    </div>
    <p class="text-sm text-slate-400 mt-3">DM us on Facebook: dubaicarclinic | Instagram: dubaicarclinic_ng | TikTok: dubaicarclinic20</p>
    <p class="text-xs text-slate-500 mt-3">Send us: Your Name, Phone Number, Car of Interest (e.g., Toyota Camry 2018), Who Will Come For Inspection (Self/Friend/Relative), Preferred Date &amp; Time (Monday–Friday 9am–5pm).</p>
  </div>
</section>

<section id="book" class="bg-[#070B1C] border-y border-white/10 scroll-mt-24">
  <div class="max-w-7xl mx-auto px-4 py-14 md:py-20 grid lg:grid-cols-2 gap-8 items-start">
    <div>
      <p class="text-sky2 font-bold tracking-[.25em] text-xs">BOOK YOUR INSPECTION TODAY</p>
      <h2 class="font-display font-black text-3xl md:text-4xl mt-2">See it, start it,<br>drive it, pay for it!</h2>
      <p class="text-slate-300 mt-3">Reserve your inspection slot online and our team will confirm your appointment. No payment is required to inspect.</p>
      <div class="mt-6 flex flex-wrap gap-3">
        <a href="https://wa.me/2349028002258" target="_blank" rel="noopener" class="btn-ghost">Book via WhatsApp</a>
        <a href="tel:+2349028002258" class="btn-ghost">Call 09028002258</a>
      </div>
    </div>
    <div class="card-dark p-7">
      <p class="font-display font-bold text-xl mb-4">Reserve your slot</p>
      @if(session('success'))<div class="bg-emerald-500/10 border border-emerald-500/40 text-emerald-300 rounded-xl px-4 py-3 text-sm mb-4">{{ session('success') }}</div>@endif
      @if($errors->any())<div class="bg-red-500/10 border border-red-500/40 text-red-300 rounded-xl px-4 py-3 text-sm mb-4">@foreach($errors->all() as $e)<p>{{ $e }}</p>@endforeach</div>@endif
      <form method="POST" action="{{ route('public.inspection-store') }}" class="space-y-3">@csrf
        <input name="name" class="w-full bg-black/50 border border-white/15 rounded-xl px-4 py-3 text-sm focus:border-[#2F5BFF] focus:outline-none" placeholder="Your name *" required>
        <input name="phone" class="w-full bg-black/50 border border-white/15 rounded-xl px-4 py-3 text-sm focus:border-[#2F5BFF] focus:outline-none" placeholder="Phone *" required>
        <input name="interest" class="w-full bg-black/50 border border-white/15 rounded-xl px-4 py-3 text-sm focus:border-[#2F5BFF] focus:outline-none" placeholder="Car / Service interested in (e.g. Toyota Camry 2018)">
        <select name="inspector" class="w-full bg-black/50 border border-white/15 rounded-xl px-4 py-3 text-sm focus:border-[#2F5BFF] focus:outline-none">
          <option value="Self">Who will inspect? — Self</option>
          <option value="Friend">Who will inspect? — Friend</option>
          <option value="Relative">Who will inspect? — Relative</option>
          <option value="Agent">Who will inspect? — Trusted Agent / Mechanic</option>
        </select>
        <div class="grid grid-cols-2 gap-2">
          <input type="date" name="preferred_date" class="w-full bg-black/50 border border-white/15 rounded-xl px-4 py-3 text-sm focus:border-[#2F5BFF] focus:outline-none [color-scheme:dark]">
          <input type="time" name="preferred_time" class="w-full bg-black/50 border border-white/15 rounded-xl px-4 py-3 text-sm focus:border-[#2F5BFF] focus:outline-none [color-scheme:dark]">
        </div>
        <textarea name="notes" rows="2" class="w-full bg-black/50 border border-white/15 rounded-xl px-4 py-3 text-sm focus:border-[#2F5BFF] focus:outline-none" placeholder="Notes (optional)"></textarea>
        <button class="btn-royal w-full justify-center">Book Inspection Slot →</button>
      </form>
    </div>
  </div>
</section>

<section class="max-w-7xl mx-auto px-4 py-14 md:py-20">
  <p class="text-sky2 font-bold tracking-[.25em] text-xs">6. MANDATORY POLICIES FOR INSPECTION</p>
  <h2 class="font-display font-black text-3xl md:text-4xl mt-2 mb-6">Your protection comes first.</h2>
  <div class="grid gap-3">
    @foreach([
      ['Every Car Must Be Insured','After inspection and before release/delivery, comprehensive insurance is MANDATORY.'],
      ['MAX KYC Is Applied','For all financing, swap for loan, and service now pay later customers, full KYC verification is mandatory before final payment.'],
      ['No Payment Before Inspection','We will NEVER ask you to pay before physical inspection and approval. Our financing takes 1–2 weeks and NO PAYMENT is required within this period.'],
      ['No Personal Account Payment','No staff is authorized to collect money into a personal account. All payments must go to the OFFICIAL COMPANY ACCOUNT ONLY. Always call management to confirm: 09028002258.'],
    ] as $p)
    <div class="card-dark p-4 flex gap-3"><span class="text-amber-400 text-xl shrink-0">⚠</span><div><p class="font-bold">{{ $p[0] }}</p><p class="text-xs text-slate-400 mt-1">{{ $p[1] }}</p></div></div>
    @endforeach
  </div>
</section>

<section class="bg-[#070B1C] border-y border-white/10">
  <div class="max-w-7xl mx-auto px-4 py-14 md:py-20">
    <p class="text-sky2 font-bold tracking-[.25em] text-xs">7. WHY WE INSIST ON PHYSICAL INSPECTION?</p>
    <h2 class="font-display font-black text-3xl md:text-4xl mt-2 mb-7">Confidence before you pay.</h2>
    <div class="grid sm:grid-cols-2 lg:grid-cols-5 gap-3">
      @foreach(['To Protect You From Scammers','To Ensure You Buy What You Have Seen & Confirmed','To Build Trust & Transparency','To Avoid Complaints After Payment','To Give You Confidence Before You Pay 40%'] as $w)
      <div class="card-dark p-4 flex gap-2 items-center"><span class="text-emerald-400 shrink-0">✓</span><p class="text-sm text-slate-300">{{ $w }}</p></div>
      @endforeach
    </div>
  </div>
</section>

<section class="max-w-7xl mx-auto px-4 py-14 md:py-20">
  <p class="text-sky2 font-bold tracking-[.25em] text-xs">8. FREE VALUE ADDED DURING INSPECTION</p>
  <h2 class="font-display font-black text-3xl md:text-4xl mt-2 mb-7">More than just a look.</h2>
  <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-3">
    @foreach(['Free Comprehensive Diagnosis (2010–2027)','Free Car A/C Diagnosis','Free Expert Advice On Car Maintenance','1 Year Warranty Information On Our Repairs'] as $f)
    <div class="card-dark p-4 flex gap-2 items-center"><span class="text-emerald-400 shrink-0">✓</span><p class="text-sm text-slate-300">{{ $f }}</p></div>
    @endforeach
  </div>
</section>

<section class="max-w-7xl mx-auto px-4 pb-16 md:pb-20">
  <div class="relative overflow-hidden rounded-3xl border border-[#2F5BFF]/30">
    <img src="{{ asset('images/road.jpg') }}" alt="Visit Dubai Car Clinic for inspection" class="absolute inset-0 w-full h-full object-cover" loading="lazy">
    <div class="absolute inset-0 bg-gradient-to-r from-[#05070D]/95 via-[#0A1230]/90 to-[#1E3A8A]/60"></div>
    <div class="relative p-7 md:p-10">
      <p class="text-sky2 font-bold tracking-[.25em] text-xs">DUBAI CAR CLINIC LIMITED</p>
      <h2 class="font-display font-black text-2xl md:text-3xl mt-2">Visit Us, Inspect, And Drive With Confidence!</h2>
      <p class="text-sm text-slate-300 mt-3">Urban Market, Opposite ShopRite, Apo Resettlement, Abuja.</p>
      <p class="text-sm text-slate-300 mt-1">Monday to Friday: 9AM–5PM | Public Holidays Observed</p>
      <p class="text-sm text-slate-300 mt-1">09028002258 | dubaicarclinic1@gmail.com | info@dubaicarclinic.com</p>
      <p class="text-sm text-slate-400 mt-1">www.dubaicarclinic.com</p>
      <div class="mt-5 flex flex-wrap gap-3">
        <a href="#book" class="btn-royal">Book Your Inspection →</a>
        <a href="{{ route('public.contact') }}" class="btn-ghost">Contact Us</a>
      </div>
    </div>
  </div>
</section>

@endsection
