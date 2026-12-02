<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>@yield('title', 'Dashboard') — Dubai Car Clinic Ltd</title>
<script src="https://cdn.tailwindcss.com"></script>
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
<script>
tailwind.config = { theme: { extend: { colors: { dcc: { blue:'#0D6EFD', black:'#000000', bg:'#F5F7FA', success:'#16A34A', danger:'#DC2626', warn:'#F59E0B' } } } } };
</script>
<style>body{font-family:'Segoe UI',system-ui,sans-serif}.sidebar-link{display:flex;align-items:center;gap:.65rem;padding:.55rem .8rem;border-radius:.65rem;font-size:.86rem;color:#cbd5e1}.sidebar-link:hover{background:#1e293b;color:#fff}.sidebar-link.active{background:#0D6EFD;color:#fff}.badge{font-size:.7rem;font-weight:600;padding:.15rem .55rem;border-radius:9999px}.card{background:#fff;border-radius:1rem;box-shadow:0 1px 3px rgba(0,0,0,.08);padding:1.25rem}.tbl th{font-size:.72rem;text-transform:uppercase;letter-spacing:.05em;color:#64748b;text-align:left;padding:.6rem .75rem;background:#f8fafc}.tbl td{padding:.65rem .75rem;font-size:.86rem;border-top:1px solid #f1f5f9}.btn{display:inline-flex;align-items:center;gap:.4rem;font-size:.83rem;font-weight:600;padding:.55rem 1rem;border-radius:.6rem}.input{width:100%;border:1px solid #cbd5e1;border-radius:.6rem;padding:.6rem .8rem;font-size:.9rem}.input:focus{outline:none;border-color:#0D6EFD;box-shadow:0 0 0 3px rgba(13,110,253,.15)}label.lbl{font-size:.78rem;font-weight:600;color:#334155;margin-bottom:.25rem;display:block}</style>
@stack('head')
</head>
<body class="bg-[#F5F7FA] text-slate-800">
<div class="flex min-h-screen" x-data="{ mobileNav:false }">
  @php($activeUser = auth()->user())
  <!-- Sidebar -->
  <aside class="hidden lg:flex flex-col w-64 shrink-0 bg-black text-white min-h-screen sticky top-0 h-screen overflow-y-auto">
    <div class="p-5 flex items-center gap-3 border-b border-slate-800">
      <img src="{{ asset('images/dcc-logo.png') }}" alt="Dubai Car Clinic logo" class="w-14 h-10 object-contain shrink-0">
      <div><p class="font-bold text-sm leading-tight">DUBAI CAR CLINIC</p><p class="text-[11px] text-slate-400">Abuja, Nigeria</p></div>
    </div>
    <nav class="p-4 space-y-1 text-sm">
      @foreach(\App\Models\User::MENU_GROUPS as $menuGroup)
      @php($visibleMenuItems = array_filter($menuGroup['items'], fn ($menuItem) => $activeUser->shouldShowMenu($menuItem['key']) && (empty($menuGroup['owner_only']) || $activeUser->role === 'owner')))
      @if(count($visibleMenuItems))
      @if($menuGroup['label'])
      <p class="text-[11px] uppercase tracking-wider text-slate-500 pt-3 px-2">{{ $menuGroup['label'] }}</p>
      @endif
      @foreach($visibleMenuItems as $menuItem)
      @php($activePattern = $menuItem['active'] ?? $menuItem['route'])
      <a href="{{ route($menuItem['route']) }}" class="sidebar-link {{ request()->routeIs($activePattern) ? 'active' : '' }}">{{ $menuItem['label'] }}</a>
      @endforeach
      @endif
      @endforeach
    </nav>
  </aside>

  <div class="flex-1 min-w-0">
    <!-- Topbar -->
    <header class="bg-white shadow-sm sticky top-0 z-20 px-4 py-3 flex items-center gap-3">
      <button class="lg:hidden btn bg-slate-100" @click="mobileNav=true">☰</button>
      <a href="{{ route('dashboard') }}" class="lg:hidden shrink-0"><img src="{{ asset('images/dcc-logo.png') }}" alt="Dubai Car Clinic logo" class="w-12 h-9 object-contain"></a>
      @if($activeUser->shouldShowMenu('global_search'))
      <form action="{{ route('search') }}" method="GET" class="hidden md:flex flex-1 max-w-md">
        <input name="q" value="{{ request('q') }}" class="input" placeholder="Search customer, phone, plate, VIN, job card, receipt…">
      </form>
      @endif
      <div class="ml-auto flex items-center gap-3">
        <a href="{{ route('notifications') }}" class="relative text-xl">🔔
          @if(auth()->user()?->unreadNotifications()->count())
          <span class="absolute -top-1 -right-1 bg-red-600 text-white text-[10px] w-4 h-4 rounded-full flex items-center justify-center">{{ auth()->user()->unreadNotifications()->count() }}</span>
          @endif
        </a>
        <div class="text-right hidden sm:block">
          <p class="text-sm font-bold">{{ auth()->user()?->name }}</p>
          <p class="text-[11px] text-slate-500 capitalize">{{ str_replace('_',' ', auth()->user()?->role ?? '') }}</p>
        </div>
        <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn bg-black text-white">Logout</button></form>
      </div>
    </header>

    <main class="p-4 md:p-6 max-w-7xl mx-auto">
      @if(session('success'))<div class="mb-4 bg-green-50 border border-green-200 text-green-800 rounded-xl px-4 py-3 text-sm">{{ session('success') }}</div>@endif
      @if($errors->any())<div class="mb-4 bg-red-50 border border-red-200 text-red-800 rounded-xl px-4 py-3 text-sm"><ul class="list-disc ml-5">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif
      @yield('content')
    </main>
  </div>

  <!-- Mobile drawer -->
  <div x-show="mobileNav" class="fixed inset-0 z-30 lg:hidden" style="display:none">
    <div class="absolute inset-0 bg-black/50" @click="mobileNav=false"></div>
    <div class="absolute left-0 top-0 bottom-0 w-72 bg-black text-white p-4 overflow-y-auto">
      <button class="btn bg-slate-800 text-white mb-3" @click="mobileNav=false">✕ Close</button>
      <nav class="space-y-1 text-sm">
        @foreach(\App\Models\User::MENU_GROUPS as $menuGroup)
        @php($visibleMenuItems = array_filter($menuGroup['items'], fn ($menuItem) => $activeUser->shouldShowMenu($menuItem['key']) && (empty($menuGroup['owner_only']) || $activeUser->role === 'owner')))
        @if(count($visibleMenuItems))
        @if($menuGroup['label'])
        <p class="text-[11px] uppercase tracking-wider text-slate-500 pt-3 px-2">{{ $menuGroup['label'] }}</p>
        @endif
        @foreach($visibleMenuItems as $menuItem)
        @php($activePattern = $menuItem['active'] ?? $menuItem['route'])
        <a href="{{ route($menuItem['route']) }}" class="sidebar-link {{ request()->routeIs($activePattern) ? 'active' : '' }}">{{ $menuItem['label'] }}</a>
        @endforeach
        @endif
        @endforeach
      </nav>
    </div>
  </div>
</div>
@stack('scripts')
</body>
</html>
