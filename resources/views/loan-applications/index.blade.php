@extends('layouts.app')
@section('title','Car Loan Applications')
@section('content')
<div class="flex items-center justify-between flex-wrap gap-3 mb-4">
  <div>
    <h1 class="text-xl font-black">📝 Car Loan Applications</h1>
    <p class="text-sm text-slate-500 mt-1">Applications submitted from the public Car Loan page.</p>
  </div>
</div>

<form method="GET" class="card mb-4 flex flex-wrap gap-3 items-end">
  <div class="flex-1 min-w-[220px]">
    <label class="lbl">Search</label>
    <input name="search" value="{{ request('search') }}" class="input" placeholder="Reference, name, phone or email">
  </div>
  <div>
    <label class="lbl">Status</label>
    <select name="status" class="input">
      <option value="">All statuses</option>
      @foreach($statuses as $st)
      <option value="{{ $st }}" @selected(request('status') === $st)>{{ $st }}</option>
      @endforeach
    </select>
  </div>
  <button class="btn bg-blue-600 text-white">Filter</button>
  @if(request()->hasAny(['search', 'status']))
  <a href="{{ route('loan-applications.index') }}" class="btn bg-slate-100">Reset</a>
  @endif
</form>

<div class="card overflow-x-auto p-0">
  <table class="tbl w-full">
    <thead>
      <tr>
        <th>Reference</th>
        <th>Applicant</th>
        <th>Type</th>
        <th>Selected Car</th>
        <th>Income</th>
        <th>Status</th>
        <th>Date</th>
        <th></th>
      </tr>
    </thead>
    <tbody>
      @forelse($applications as $application)
      <tr>
        <td class="font-mono text-xs">{{ $application->reference }}</td>
        <td>
          <p class="font-bold">{{ $application->full_name }}</p>
          <p class="text-xs text-slate-500">{{ $application->phone }} • {{ $application->email }}</p>
        </td>
        <td>{{ $application->applicant_type }}</td>
        <td class="max-w-[220px]">
          <p>{{ $application->car_interest }}</p>
          @if($application->loan_car_price_kobo)
          <p class="text-xs text-slate-500">₦{{ number_format($application->loan_car_price_kobo / 100, 2) }}</p>
          @endif
        </td>
        <td>₦{{ number_format((float) $application->net_monthly_income, 2) }}</td>
        <td>
          @php
            $badge = match($application->status) {
              'Approved' => 'bg-green-100 text-green-700',
              'Declined' => 'bg-red-100 text-red-700',
              'KYC In Progress' => 'bg-amber-100 text-amber-700',
              'Contacted' => 'bg-blue-100 text-blue-700',
              default => 'bg-slate-100 text-slate-600',
            };
          @endphp
          <span class="badge {{ $badge }}">{{ $application->status }}</span>
        </td>
        <td class="text-xs text-slate-500">{{ $application->created_at->format('M d, Y H:i') }}</td>
        <td class="text-right"><a href="{{ route('loan-applications.show', $application) }}" class="btn bg-blue-600 text-white">View</a></td>
      </tr>
      @empty
      <tr><td colspan="8" class="text-center text-slate-500 py-8">No applications found.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>

<div class="mt-4">{{ $applications->links() }}</div>
@endsection
