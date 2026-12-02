<!DOCTYPE html>
<html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Login — Dubai Car Clinic Ltd</title><script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Archivo:wght@700;800;900&family=Inter:wght@400;500;600&display=swap" rel="stylesheet"></head>
<body class="min-h-screen bg-[#05070D] flex items-center justify-center p-4 relative overflow-hidden" style="font-family:'Inter',sans-serif">
<img src="{{ asset('images/hero.jpg') }}" alt="" class="absolute inset-0 w-full h-full object-cover opacity-25">
<div class="absolute inset-0 bg-gradient-to-b from-[#05070D]/60 via-[#05070D]/85 to-[#05070D]"></div>
<div class="relative w-full max-w-md rounded-3xl p-8 border border-[#2F5BFF]/30" style="background:linear-gradient(180deg,#0C1430,#070B1C)">
  <div class="flex items-center gap-3 mb-6">
    <img src="{{ asset('images/dcc-logo.png') }}" alt="Dubai Car Clinic logo" class="w-16 h-12 object-contain">
    <div><p class="font-black text-white" style="font-family:'Archivo'">DUBAI CAR CLINIC LTD</p><p class="text-xs text-slate-400">Abuja, Nigeria — Administrator Portal</p></div>
  </div>
  <span class="inline-flex items-center gap-2 text-[11px] font-bold uppercase tracking-widest text-sky-300 bg-sky-500/10 border border-sky-500/30 rounded-full px-3 py-1 mb-5">🔐 Admin Access</span>
  @if($errors->any())<div class="mb-4 bg-red-500/10 border border-red-500/40 text-red-300 rounded-xl px-4 py-3 text-sm">@foreach($errors->all() as $e)<p>{{ $e }}</p>@endforeach</div>@endif
  <form method="POST" action="{{ route('admin.login.post') }}">@csrf
    <label class="text-xs font-bold text-slate-400">Email or username</label>
    <input name="username" type="text" value="{{ old('username') }}" placeholder="Enter your email or username" required autofocus autocomplete="username" class="w-full bg-black/50 border border-white/15 rounded-xl px-4 py-3 mt-1 mb-4 text-white focus:border-[#2F5BFF] focus:outline-none">
    <label class="text-xs font-bold text-slate-400">Password</label>
    <input name="password" type="password" required autocomplete="current-password" class="w-full bg-black/50 border border-white/15 rounded-xl px-4 py-3 mt-1 mb-4 text-white focus:border-[#2F5BFF] focus:outline-none">
    <label class="text-sm text-slate-300 flex items-center gap-2 mb-5"><input type="checkbox" name="remember"> Remember me</label>
    <button class="w-full bg-[#1E3A8A] hover:bg-[#2F5BFF] transition text-white font-bold rounded-xl py-3 border border-white/20">Sign In as Admin →</button>
  </form>
  <p class="text-center text-xs text-slate-500 mt-5"><a href="{{ route('home') }}" class="underline hover:text-white">← Back to website</a></p>
</div>
</body></html>
