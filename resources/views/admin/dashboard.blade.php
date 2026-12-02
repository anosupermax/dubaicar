@extends('layouts.app')
@section('title','Admin Dashboard')
@section('content')
<div class="flex flex-wrap items-center gap-3 mb-5">
  <div>
    <h1 class="text-xl md:text-2xl font-black">🛡️ Admin Dashboard</h1>
    <p class="text-sm text-slate-500">Signed in as {{ auth()->user()->name }} — @{{ auth()->user()->username ?? auth()->user()->email }}</p>
  </div>
  <div class="ml-auto flex flex-wrap gap-2">
    <a href="{{ route('admin.users') }}" class="btn bg-blue-600 text-white">👤 Manage Staff</a>
    <a href="{{ route('admin.audit') }}" class="btn bg-black text-white">📜 Audit Logs</a>
    <a href="{{ route('admin.settings') }}" class="btn bg-slate-200">⚙️ Settings</a>
  </div>
</div>

<div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-6 gap-3 mb-5">
  <div class="card"><p class="text-xs text-slate-500">Staff Accounts</p><p class="text-2xl font-black text-blue-700">{{ $stats['staff'] }}</p></div>
  <div class="card"><p class="text-xs text-slate-500">Active Staff</p><p class="text-2xl font-black text-green-700">{{ $stats['active_staff'] }}</p></div>
  <div class="card"><p class="text-xs text-slate-500">Customers</p><p class="text-2xl font-black">{{ $stats['customers'] }}</p></div>
  <div class="card"><p class="text-xs text-slate-500">Vehicles</p><p class="text-2xl font-black">{{ $stats['vehicles'] }}</p></div>
  <div class="card"><p class="text-xs text-slate-500">Active Jobs</p><p class="text-2xl font-black text-amber-600">{{ $stats['jobs'] }}</p></div>
  <div class="card"><p class="text-xs text-slate-500">Car Sales</p><p class="text-2xl font-black">{{ $stats['cars_available'] }}</p></div>
</div>

<div class="grid lg:grid-cols-2 gap-4">
  <div class="card">
    <h2 class="font-bold text-lg">🔑 Admin Credentials</h2>
    <p class="text-xs text-slate-500 mb-4">Update the username and password used to sign in to the admin portal.</p>
    @if(auth()->user()->username === 'admin' && \Illuminate\Support\Facades\Hash::check('admin', auth()->user()->password))
    <p class="text-xs text-amber-700 bg-amber-50 border border-amber-200 rounded-lg px-3 py-2 mb-4">You are using the default admin / admin login. Please change it now.</p>
    @endif
    <form method="POST" action="{{ route('admin.credentials') }}" class="space-y-3">
      @csrf
      <div><label class="lbl">Admin Username</label><input name="username" value="{{ old('username', auth()->user()->username) }}" required class="input"></div>
      <div><label class="lbl">Current Password</label><input name="current_password" type="password" required autocomplete="current-password" class="input"></div>
      <div><label class="lbl">New Password</label><input name="password" type="password" minlength="8" autocomplete="new-password" class="input"><p class="text-[11px] text-slate-400 mt-1">Leave blank to keep your current password.</p></div>
      <div><label class="lbl">Confirm New Password</label><input name="password_confirmation" type="password" minlength="8" autocomplete="new-password" class="input"></div>
      <button class="btn bg-blue-600 text-white">Update Credentials</button>
    </form>
  </div>

  <div class="card !p-0 overflow-hidden">
    <div class="flex items-center px-5 pt-5 pb-3"><h2 class="font-bold text-lg">📜 Recent Activity</h2><a href="{{ route('admin.audit') }}" class="ml-auto text-xs font-semibold text-blue-700">View all →</a></div>
    <div class="overflow-x-auto">
      <table class="tbl w-full min-w-[480px]">
        <tr><th>Action</th><th>By</th><th>When</th></tr>
        @forelse($logs as $log)
        <tr><td class="font-semibold">{{ $log->action }}</td><td>{{ $log->user?->name ?? 'System' }}</td><td class="text-slate-500">{{ $log->created_at->diffForHumans() }}</td></tr>
        @empty
        <tr><td colspan="3" class="text-slate-500">No activity yet.</td></tr>
        @endforelse
      </table>
    </div>
  </div>
</div>
@endsection
