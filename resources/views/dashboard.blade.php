@extends('layouts.app')
@section('title','Dashboard')
@section('content')
@php $fmt = fn($k) => '₦'.number_format($k/100,2); @endphp
<h1 class="text-xl md:text-2xl font-black mb-1">Welcome back, {{ auth()->user()->name }} 👋</h1>
<p class="text-sm text-slate-500 mb-5">{{ now()->format('l, d F Y') }} — Dubai Car Clinic Ltd, Abuja</p>

<h2 class="font-bold text-sm uppercase tracking-wider text-slate-500 mb-2">💰 Financial</h2>
<div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-5 gap-3 mb-5">
  <div class="card"><p class="text-xs text-slate-500">Today's Revenue</p><p class="text-lg font-black text-blue-700">{{ $fmt($todayRevenue) }}</p></div>
  <div class="card"><p class="text-xs text-slate-500">Today's Cash</p><p class="text-lg font-black">{{ $fmt($todayCash) }}</p></div>
  <div class="card"><p class="text-xs text-slate-500">Today's Transfers</p><p class="text-lg font-black">{{ $fmt($todayTransfer) }}</p></div>
  <div class="card"><p class="text-xs text-slate-500">Today's POS</p><p class="text-lg font-black">{{ $fmt($todayPos) }}</p></div>
  <div class="card"><p class="text-xs text-slate-500">Outstanding 40%</p><p class="text-lg font-black text-amber-600">{{ $fmt($outstanding40) }}</p></div>
  <div class="card"><p class="text-xs text-slate-500">Overdue ({{ $overdueCount }})</p><p class="text-lg font-black text-red-600">{{ $fmt($overdueKobo) }}</p></div>
  <div class="card"><p class="text-xs text-slate-500">Monthly Revenue</p><p class="text-lg font-black text-green-700">{{ $fmt($monthRevenue) }}</p></div>
  <div class="card"><p class="text-xs text-slate-500">Monthly Expenses</p><p class="text-lg font-black text-red-500">{{ $fmt($monthExpenses) }}</p></div>
  <div class="card"><p class="text-xs text-slate-500">Est. Profit (month)</p><p class="text-lg font-black {{ $monthRevenue-$monthExpenses>=0?'text-green-700':'text-red-600' }}">{{ $fmt($monthRevenue-$monthExpenses) }}</p></div>
</div>

<h2 class="font-bold text-sm uppercase tracking-wider text-slate-500 mb-2">🏭 Workshop</h2>
<div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-5">
  <div class="card"><p class="text-xs text-slate-500">Cars in Workshop</p><p class="text-2xl font-black text-blue-700">{{ $carsInWorkshop }}</p></div>
  <div class="card"><p class="text-xs text-slate-500">Jobs Today</p><p class="text-2xl font-black">{{ $jobsToday }}</p></div>
  <div class="card"><p class="text-xs text-slate-500">Completed Today</p><p class="text-2xl font-black text-green-700">{{ $jobsCompleted }}</p></div>
  <div class="card"><p class="text-xs text-slate-500">Pending Jobs</p><p class="text-2xl font-black text-amber-600">{{ $pendingJobs }}</p></div>
  <div class="card"><p class="text-xs text-slate-500">Return Jobs (open)</p><p class="text-2xl font-black text-red-600">{{ $returnJobs }}</p></div>
  <div class="card"><p class="text-xs text-slate-500">Active Warranties</p><p class="text-2xl font-black">{{ $warrantyJobs }}</p></div>
  <div class="card"><p class="text-xs text-slate-500">Awaiting Parts</p><p class="text-2xl font-black text-amber-600">{{ $awaitingParts }}</p></div>
  <div class="card"><p class="text-xs text-slate-500">Due This Week (40%)</p><p class="text-2xl font-black">{{ $dueThisWeek }}</p></div>
</div>

<div class="grid md:grid-cols-2 xl:grid-cols-4 gap-3 mb-5">
  <div class="card"><p class="text-xs text-slate-500 font-bold uppercase mb-1">Inventory</p><p class="text-sm">Parts: <b>{{ $totalParts }}</b> • Low: <b class="text-amber-600">{{ $lowStock }}</b> • Out: <b class="text-red-600">{{ $outOfStock }}</b></p><p class="text-sm mt-1">Value: <b>{{ $fmt($inventoryValue) }}</b></p></div>
  <div class="card"><p class="text-xs text-slate-500 font-bold uppercase mb-1">Sales</p><p class="text-sm">Available: <b>{{ $carsAvailable }}</b> • Sold: <b>{{ $carsSold }}</b> • Reserved: <b>{{ $pendingSales }}</b></p><p class="text-sm mt-1">Revenue: <b>{{ $fmt($salesRevenue) }}</b></p></div>
  <div class="card"><p class="text-xs text-slate-500 font-bold uppercase mb-1">60/40 Financing</p><p class="text-sm">Active: <b>{{ $active6040 }}</b></p><p class="text-sm mt-1">60% collected: <b class="text-green-700">{{ $fmt($collected60) }}</b></p></div>
  <div class="card"><p class="text-xs text-slate-500 font-bold uppercase mb-1">Quick Actions</p><div class="flex flex-wrap gap-2 mt-1"><a href="{{ route('customers.create') }}" class="btn bg-blue-600 text-white text-xs">+ Customer</a><a href="{{ route('jobs.create') }}" class="btn bg-black text-white text-xs">+ Job Card</a><a href="{{ route('payments.create') }}" class="btn bg-green-600 text-white text-xs">+ Payment</a></div></div>
</div>

<div class="grid md:grid-cols-2 gap-4">
  <div class="card">
    <p class="font-bold mb-3">Revenue — last 14 days</p>
    <div class="flex items-end gap-1 h-36">
      @php $max = max(1, $revenueByDay->max() ?? 1); @endphp
      @for($i=13;$i>=0;$i--) @php $d = now()->subDays($i)->toDateString(); $v = $revenueByDay[$d] ?? 0; $h = max(4, round($v/$max*120)); @endphp
      <div class="flex-1 flex flex-col items-center gap-1" title="{{ $d }}: {{ $fmt($v) }}"><div class="w-full bg-blue-600 rounded-t" style="height:{{ $h }}px"></div><span class="text-[9px] text-slate-400">{{ substr($d,8) }}</span></div>
      @endfor
    </div>
  </div>
  <div class="card">
    <p class="font-bold mb-3">Workshop jobs by status</p>
    @forelse($jobsByStatus as $status=>$count)
    <div class="flex items-center gap-2 mb-2 text-sm"><span class="w-44 truncate">{{ $status }}</span><div class="flex-1 bg-slate-100 rounded-full h-3"><div class="h-3 rounded-full bg-blue-600" style="width:{{ min(100, $count*10) }}%"></div></div><b>{{ $count }}</b></div>
    @empty<p class="text-sm text-slate-500">No jobs yet.</p>@endforelse
  </div>
</div>
@endsection
