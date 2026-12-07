<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>@yield('title','Dubai Car Clinic Ltd — Premium Cars & Auto Care in Abuja')</title>
<meta name="description" content="Dubai Car Clinic Ltd, Abuja Nigeria — verified cars for sale, professional diagnostics, transparent servicing and Service Now Pay Later financing.">
<script src="https://cdn.tailwindcss.com"></script>
<script>
(() => {
  let theme = 'light';
  try {
    theme = localStorage.getItem('dcc-theme') === 'dark' ? 'dark' : 'light';
  } catch (error) {
    // Keep the site usable if browser storage is unavailable.
  }
  document.documentElement.dataset.theme = theme;
})();
</script>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Archivo:wght@500;600;700;800;900&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<script>
tailwind.config = {
  theme: { extend: {
    colors: { ink:'#05070D', navy:'#0A1230', royal:'#1E3A8A', electric:'#2F5BFF', sky2:'#7FA6FF' },
    fontFamily: { display:['Archivo','sans-serif'], body:['Inter','sans-serif'] }
  } }
};
</script>
<style>
  body{background:#F4F7FB;color:#172033;font-family:'Inter',sans-serif;transition:background-color .2s ease,color .2s ease}
  h1,h2,h3,.font-display{font-family:'Archivo',sans-serif}
  .glass{background:rgba(255,255,255,.9);backdrop-filter:blur(14px)}
  .gold-line{background:linear-gradient(90deg,transparent,#2F5BFF,transparent);height:1px}
  .card-dark{background:linear-gradient(180deg,#fff,#f8faff);border:1px solid #dce5f1;border-radius:1.1rem;box-shadow:0 10px 28px -24px rgba(15,35,75,.45)}
  .btn-royal{background:#1E3A8A;color:#fff;font-weight:700;border-radius:.8rem;padding:.85rem 1.8rem;display:inline-flex;align-items:center;gap:.5rem;transition:.2s;border:1px solid rgba(127,166,255,.35)}
  .btn-royal:hover{background:#2F5BFF;transform:translateY(-1px);box-shadow:0 12px 30px -8px rgba(47,91,255,.55)}
  .btn-ghost{border:1px solid #cbd6e5;background:rgba(255,255,255,.82);color:#1e3a8a;font-weight:600;border-radius:.8rem;padding:.85rem 1.8rem;display:inline-flex;align-items:center;gap:.5rem;transition:.2s}
  .btn-ghost:hover{border-color:#2F5BFF;background:rgba(47,91,255,.12)}
  .navlink{color:#475569;font-size:.85rem;font-weight:500;transition:.15s}
  .navlink:hover,.navlink.active{color:#1e3a8a}
  .img-zoom img{transition:transform .6s ease}
  .img-zoom:hover img{transform:scale(1.06)}
  .marquee{display:flex;gap:3.5rem;white-space:nowrap;animation:scroll 26s linear infinite}
  @keyframes scroll{to{transform:translateX(-50%)}}
  html[data-theme="light"] main .text-slate-300{color:#475569!important}
  html[data-theme="light"] main .text-slate-400{color:#64748b!important}
  html[data-theme="light"] main .text-slate-500{color:#64748b!important}
  html[data-theme="light"] main .text-sky2{color:#1d4ed8!important}
  html[data-theme="light"] main .home-hero-content .text-sky2{color:#9cb8ff!important}
  html[data-theme="light"] main .text-emerald-400{color:#047857!important}
  html[data-theme="light"] main .text-amber-400{color:#b45309!important}
  html[data-theme="light"] main .text-white:not(.btn-royal):not(.btn-ghost):not([class~="bg-[#1E3A8A]"]){color:#172033!important}
  html[data-theme="light"] main [data-car-gallery] .text-white{color:#fff!important}
  html[data-theme="light"] main [class~="bg-[#070B1C]"],
  html[data-theme="light"] main [class~="bg-[#05070D]"],
  html[data-theme="light"] main [class~="bg-[#0A1230]"]{background:#edf3fb!important;border-color:#dce5f1!important}
  html[data-theme="light"] main [class*="bg-black/30"],
  html[data-theme="light"] main [class*="bg-black/50"]{background-color:#fff!important}
  html[data-theme="light"] main [class*="border-white/"]{border-color:#dce5f1!important}
  html[data-theme="light"] main input:not([type="checkbox"]):not([type="radio"]),
  html[data-theme="light"] main textarea,
  html[data-theme="light"] main select{background-color:#fff!important;border-color:#cbd5e1!important;color:#172033!important}
  html[data-theme="light"] main select{color-scheme:light}
  html[data-theme="light"] main input::placeholder,
  html[data-theme="light"] main textarea::placeholder{color:#64748b!important}
  html[data-theme="light"] main .home-hero-content{color:#fff}
  html[data-theme="light"] main .home-hero-content .text-slate-300{color:#e2e8f0!important}
  html[data-theme="light"] main .home-hero-content .text-slate-400{color:#cbd5e1!important}
  html[data-theme="light"] .image-cta-content{color:#fff}
  html[data-theme="light"] .image-cta-content .btn-ghost{background:rgba(255,255,255,.08);border-color:rgba(255,255,255,.45);color:#fff}
  html[data-theme="light"] header .glass{background:rgba(255,255,255,.94)}
  html[data-theme="light"] header{border-color:#dce5f1}
  html[data-theme="light"] header .text-sky2{color:#1d4ed8}
  html[data-theme="light"] header [class~="bg-[#0A1230]"]{background:#fff!important}
  html[data-theme="light"] header #paylater-menu .text-white{color:#172033!important}
  html[data-theme="light"] header #paylater-menu .text-slate-400{color:#64748b!important}
  html[data-theme="light"] header #paylater-menu [class*="hover:bg-white/5"]:hover{background:#eff6ff!important}
  html[data-theme="light"] footer{background:#101827}
  html[data-theme="dark"] body{background:#05070D;color:#E8EDF7}
  html[data-theme="dark"] .glass{background:rgba(5,7,13,.72)}
  html[data-theme="dark"] .card-dark{background:linear-gradient(180deg,#0C1430,#070B1C);border-color:rgba(47,91,255,.22);box-shadow:none}
  html[data-theme="dark"] .btn-ghost{background:transparent;border-color:rgba(255,255,255,.25);color:#fff}
  html[data-theme="dark"] .navlink{color:#C4CEE6}
  html[data-theme="dark"] .navlink:hover,html[data-theme="dark"] .navlink.active{color:#fff}
  .theme-toggle{position:absolute;right:1rem;top:50%;z-index:60;display:inline-flex;align-items:center;gap:.55rem;padding:.65rem .9rem;border:1px solid rgba(30,58,138,.18);border-radius:9999px;background:#fff;color:#173b83;font:600 .875rem 'Inter',sans-serif;box-shadow:0 10px 30px rgba(15,35,75,.2);transform:translateY(-50%);transition:transform .2s,box-shadow .2s}
  .theme-toggle:hover{transform:translateY(calc(-50% - 2px));box-shadow:0 14px 34px rgba(15,35,75,.26)}
  .theme-toggle:focus-visible{outline:3px solid #2F5BFF;outline-offset:3px}
  html[data-theme="dark"] .theme-toggle{background:#101a31;color:#f8fafc;border-color:rgba(127,166,255,.35)}
  @media(max-width:480px){.theme-toggle{right:.75rem;padding:.6rem .75rem;font-size:.8rem}}
</style>
</head>
<body class="antialiased">
<!-- Top strip -->
<div class="relative sticky top-0 z-50 bg-[#1E3A8A] text-white text-[12px] font-semibold tracking-wide">
  <div class="max-w-7xl mx-auto px-4 pr-40 sm:pr-48 py-1.5 min-h-12 flex items-center gap-4 justify-between">
    <p class="truncate">📍 Abuja, Nigeria &nbsp;•&nbsp; Mon–Fri 9:00am – 5:00pm &nbsp;•&nbsp; Sat 10:00am – 3:00pm</p>
    <p class="hidden lg:block whitespace-nowrap">Service Now, Pay Later — 60% today, 40% over 12 months</p>
  </div>
  <button type="button" class="theme-toggle" id="theme-toggle" aria-pressed="false" aria-label="Switch to dark mode">
    <span id="theme-toggle-icon" aria-hidden="true">☾</span>
    <span id="theme-toggle-label">Switch to dark mode</span>
  </button>
</div>
<!-- Nav -->
<header class="sticky top-12 z-40 glass border-b border-white/10">
  <div class="max-w-7xl mx-auto px-4 py-3 flex items-center gap-3">
    <a href="{{ route('home') }}" class="flex items-center gap-3">
      <img src="{{ asset('images/dcc-logo.png') }}" alt="Dubai Car Clinic logo" class="w-16 h-12 object-contain">
      <div class="leading-tight"><p class="font-display font-black tracking-wide text-[15px]">DUBAI CAR CLINIC</p><p class="text-[11px] text-sky2 tracking-[.25em]">ABUJA • NIGERIA</p></div>
    </a>
    <nav class="ml-auto hidden lg:flex items-center gap-4">
      <a href="{{ route('home') }}" class="navlink {{ request()->routeIs('home')?'active':'' }}">Home</a>
      <a href="{{ route('public.about') }}" class="navlink {{ request()->routeIs('public.about')?'active':'' }}">About</a>
      <a href="{{ route('public.cars') }}" class="navlink {{ request()->routeIs('public.cars','public.car-show')?'active':'' }}">Car Sales</a>
      <a href="{{ route('public.car-purchase') }}" class="navlink {{ request()->routeIs('public.car-purchase')?'active':'' }}">Car Purchase</a>
      <a href="{{ route('public.car-swap') }}" class="navlink {{ request()->routeIs('public.car-swap')?'active':'' }}">Car Swap</a>
      <a href="{{ route('public.auto-repairs') }}" class="navlink {{ request()->routeIs('public.auto-repairs')?'active':'' }}">Auto Repairs</a>
      <a href="{{ route('public.inspection') }}" class="navlink {{ request()->routeIs('public.inspection')?'active':'' }}">Car Inspection</a>
      <a href="{{ route('public.services') }}" class="navlink {{ request()->routeIs('public.services','public.service')?'active':'' }}">Services</a>
      <div class="relative">
        <button type="button" id="paylater-trigger" onclick="document.getElementById('paylater-menu').classList.toggle('hidden')" class="navlink inline-flex items-center gap-1.5 {{ request()->routeIs('public.pay-later','public.car-loan')?'active':'' }}">Pay Later <span class="text-[9px] text-slate-400">▼</span></button>
        <div id="paylater-menu" class="hidden absolute left-0 top-full pt-3 w-72 z-50">
          <div class="rounded-2xl border border-[#2F5BFF]/30 bg-[#0A1230] shadow-2xl p-2">
            <a href="{{ route('public.pay-later') }}" class="block rounded-xl px-3 py-2.5 hover:bg-white/5 transition {{ request()->routeIs('public.pay-later')?'bg-white/5':'' }}">
              <p class="text-sm font-bold text-white">1. Car Service</p>
              <p class="text-[11px] text-slate-400 mt-0.5">Service now, pay later — 60% today, 40% over 12 months</p>
            </a>
            <a href="{{ route('public.car-loan') }}" class="block rounded-xl px-3 py-2.5 hover:bg-white/5 transition {{ request()->routeIs('public.car-loan')?'bg-white/5':'' }}">
              <p class="text-sm font-bold text-white">2. Car Loan</p>
              <p class="text-[11px] text-slate-400 mt-0.5">Pay 40% equity & drive — spread 60% for up to 38 months</p>
            </a>
          </div>
        </div>
      </div>
      <a href="{{ route('public.contact') }}" class="navlink {{ request()->routeIs('public.contact')?'active':'' }}">Contact</a>
    </nav>
    <div class="ml-auto lg:ml-6 flex items-center gap-2">
      <a href="{{ route('public.inspection') }}" class="hidden md:inline-flex lg:hidden xl:inline-flex btn-royal !py-2.5 !px-5 text-sm">Book Inspection</a>
      <button class="lg:hidden text-2xl px-2" onclick="document.getElementById('mnav').classList.toggle('hidden')">☰</button>
    </div>
  </div>
  <div id="mnav" class="hidden lg:hidden border-t border-white/10 px-4 py-3 space-y-2 glass">
    @foreach([['home','Home'],['public.about','About'],['public.cars','Car Sales'],['public.car-purchase','Car Purchase'],['public.car-swap','Car Swap'],['public.auto-repairs','Auto Repairs'],['public.inspection','Car Inspection'],['public.services','Services']] as $l)
    <a href="{{ route($l[0]) }}" class="block navlink py-1.5">{{ $l[1] }}</a>
    @endforeach
    <p class="pt-2 pb-1 text-[11px] font-bold tracking-[.2em] text-slate-500">PAY LATER</p>
    <a href="{{ route('public.pay-later') }}" class="block navlink py-1.5 pl-3 {{ request()->routeIs('public.pay-later')?'active':'' }}">1. Car Service — Pay Later</a>
    <a href="{{ route('public.car-loan') }}" class="block navlink py-1.5 pl-3 {{ request()->routeIs('public.car-loan')?'active':'' }}">2. Car Loan — 40% Equity</a>
    @foreach([['public.inspection','Book Inspection'],['public.contact','Contact']] as $l)
    <a href="{{ route($l[0]) }}" class="block navlink py-1.5">{{ $l[1] }}</a>
    @endforeach
  </div>
</header>

<main>@yield('content')</main>

<!-- CTA band -->
<section class="relative mt-0">
  <img src="{{ asset('images/road.jpg') }}" alt="Open highway at dusk" class="absolute inset-0 w-full h-full object-cover" loading="lazy">
  <div class="absolute inset-0 bg-gradient-to-r from-[#05070D] via-[#05070D]/85 to-[#1E3A8A]/60"></div>
  <div class="relative max-w-7xl mx-auto px-4 py-16 md:py-20 flex flex-col md:flex-row md:items-center gap-6 image-cta-content">
    <div><p class="text-sky2 font-bold tracking-[.25em] text-xs">READY WHEN YOU ARE</p>
    <h2 class="font-display font-black text-3xl md:text-4xl mt-2">Your car deserves<br>clinic-grade care.</h2></div>
    <div class="md:ml-auto flex flex-wrap gap-3">
      <a href="{{ route('public.inspection') }}" class="btn-royal">Book Inspection →</a>
      <a href="{{ route('public.cars') }}" class="btn-ghost">Browse Cars</a>
    </div>
  </div>
</section>

<script>
document.addEventListener('click', function (e) {
  const menu = document.getElementById('paylater-menu');
  const trigger = document.getElementById('paylater-trigger');
  if (!menu || menu.classList.contains('hidden')) return;
  if (!menu.contains(e.target) && !trigger.contains(e.target)) menu.classList.add('hidden');
});
</script>
<footer class="bg-[#03040A] border-t border-white/10">
  <div class="max-w-7xl mx-auto px-4 py-12 grid md:grid-cols-4 gap-8 text-sm">
    <div>
      <div class="flex items-center gap-3 mb-3"><img src="{{ asset('images/dcc-logo.png') }}" alt="Dubai Car Clinic logo" class="w-14 h-10 object-contain">
      <p class="font-display font-black">DUBAI CAR CLINIC LTD</p></div>
      <p class="text-slate-400">Your trusted car plug in Nigeria — we sell, swap, fix and finance. Clean foreign-used cars with original customs duty, expert repairs and flexible payment.</p>
      <p class="text-slate-500 text-xs mt-2">Facebook: dubaicarclinic | Instagram: dubaicarclinic_ng | TikTok: dubaicarclinic20</p>
    </div>
    <div><p class="font-display font-bold mb-3 text-white">Explore</p>
      <ul class="space-y-2 text-slate-400"><li><a class="hover:text-white" href="{{ route('public.cars') }}">Car Sales</a></li><li><a class="hover:text-white" href="{{ route('public.car-purchase') }}">Car Purchase</a></li><li><a class="hover:text-white" href="{{ route('public.car-swap') }}">Car Swap</a></li><li><a class="hover:text-white" href="{{ route('public.auto-repairs') }}">Auto Repairs</a></li><li><a class="hover:text-white" href="{{ route('public.inspection') }}">Car Inspection</a></li><li><a class="hover:text-white" href="{{ route('public.services') }}">Our Services</a></li><li><a class="hover:text-white" href="{{ route('public.pay-later') }}">Car Service, Pay Later</a></li><li><a class="hover:text-white" href="{{ route('public.car-loan') }}">Car Loan</a></li><li><a class="hover:text-white" href="{{ route('public.inspection') }}">Book Inspection</a></li></ul></div>
    <div><p class="font-display font-bold mb-3 text-white">Services</p>
      <ul class="space-y-2 text-slate-400"><li>Auto Repair & Diagnostics</li><li>Car Purchase & Swap</li><li>Auto Loans Facilitation</li><li>Nationwide Delivery</li></ul></div>
    <div><p class="font-display font-bold mb-3 text-white">Visit Us</p>
      <ul class="space-y-2 text-slate-400"><li>📍 Urban Market, Opp ShopRite, Apo, Abuja</li><li>🕗 Mon–Fri 9:00am – 5:00pm</li><li>🕗 Sat 10:00am – 3:00pm</li><li>Public Holidays Observed</li><li><a class="hover:text-white underline" href="{{ route('public.contact') }}">Contact us →</a></li></ul></div>
  </div>
  <div class="border-t border-white/10"><div class="max-w-7xl mx-auto px-4 py-4 flex flex-col sm:flex-row gap-2 justify-between text-xs text-slate-500">
    <p>© {{ date('Y') }} Dubai Car Clinic Ltd. All rights reserved.</p><p>No personal account payments — official company account only. Terms & Conditions apply.</p>
  </div></div>
</footer>
@stack('scripts')
<script>
(() => {
  const button = document.getElementById('theme-toggle');
  const label = document.getElementById('theme-toggle-label');
  const icon = document.getElementById('theme-toggle-icon');
  if (!button || !label || !icon) return;

  const updateButton = () => {
    const isDark = document.documentElement.dataset.theme === 'dark';
    button.setAttribute('aria-pressed', String(isDark));
    button.setAttribute('aria-label', `Switch to ${isDark ? 'light' : 'dark'} mode`);
    label.textContent = `Switch to ${isDark ? 'light' : 'dark'} mode`;
    icon.textContent = isDark ? '☀' : '☾';
  };

  button.addEventListener('click', () => {
    const theme = document.documentElement.dataset.theme === 'dark' ? 'light' : 'dark';
    document.documentElement.dataset.theme = theme;
    try {
      localStorage.setItem('dcc-theme', theme);
    } catch (error) {
      // The selected theme still applies for this page when storage is unavailable.
    }
    updateButton();
  });

  updateButton();
})();
</script>
</body>
</html>
