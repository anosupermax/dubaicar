@extends('layouts.app')
@section('title', 'Preliminary Credit Assessment')
@section('content')
<div class="flex flex-wrap items-center gap-3 mb-5">
  <div>
    <a href="{{ route('admin.kyc.index') }}" class="text-sm text-blue-700">← KYC</a>
    <h1 class="text-xl font-black mt-1">Credit Score — {{ $application->reference }}</h1>
    <p class="text-sm text-slate-500 mt-1">{{ $application->full_name }}</p>
  </div>
  <a href="{{ route('admin.kyc.show', $verification) }}" class="btn bg-slate-100 ml-auto">View KYC result</a>
</div>

<section class="card border-l-4 border-amber-400 mb-5">
  <p class="text-xs uppercase tracking-wide text-slate-500 font-bold">Preliminary affordability score</p>
  @if($assessment['score'] !== null)
    <p class="text-4xl font-black mt-2">{{ $assessment['score'] }}<span class="text-lg text-slate-400"> / 100</span></p>
  @else
    <p class="text-2xl font-black mt-2">Not enough information</p>
  @endif
  <p class="mt-3 font-bold text-amber-800">Recommendation: Manual review required</p>
  <p class="mt-2 text-sm text-slate-600">This indicative score is not a credit-bureau score and does not approve or decline the loan. It uses only the applicant’s reported net monthly income and selected vehicle price. Existing debts, expenses, verified income, interest, fees, repayment history, and credit-bureau information are not available in these records.</p>
</section>

<div class="grid lg:grid-cols-2 gap-5">
  <section class="card">
    <h2 class="font-bold text-lg mb-4">Affordability estimate</h2>
    <dl class="space-y-3 text-sm">
      <div class="flex justify-between gap-4 border-b border-slate-100 pb-2">
        <dt class="text-slate-500">Reported net monthly income</dt>
        <dd class="font-semibold">{{ $assessment['monthly_income_kobo'] > 0 ? '₦'.\App\Services\Money::toNaira($assessment['monthly_income_kobo']) : 'Not provided' }}</dd>
      </div>
      <div class="flex justify-between gap-4 border-b border-slate-100 pb-2">
        <dt class="text-slate-500">Estimated financed balance (60%)</dt>
        <dd class="font-semibold">{{ $assessment['balance_financed_kobo'] > 0 ? '₦'.\App\Services\Money::toNaira($assessment['balance_financed_kobo']) : 'Not available' }}</dd>
      </div>
      <div class="flex justify-between gap-4 border-b border-slate-100 pb-2">
        <dt class="text-slate-500">Estimated installment over up to 38 months</dt>
        <dd class="font-semibold">{{ $assessment['estimated_monthly_installment_kobo'] > 0 ? '₦'.\App\Services\Money::toNaira($assessment['estimated_monthly_installment_kobo']) : 'Not available' }}</dd>
      </div>
      <div class="flex justify-between gap-4">
        <dt class="text-slate-500">Estimated installment / income</dt>
        <dd class="font-semibold">{{ $assessment['payment_to_income_percent'] !== null ? number_format($assessment['payment_to_income_percent'], 1).'%' : 'Not available' }}</dd>
      </div>
    </dl>
    <p class="text-xs text-slate-500 mt-4">Score formula: 100 minus the estimated installment-to-income percentage, rounded to the nearest point and limited to 0–100. The installment assumes the advertised 60% balance is spread evenly over the maximum 38-month term; actual repayment may be higher.</p>
  </section>

  <section class="card">
    <h2 class="font-bold text-lg mb-4">Separate verification and file checks</h2>
    <dl class="space-y-3 text-sm">
      <div class="flex justify-between gap-4">
        <dt class="text-slate-500">BVN identity check</dt>
        <dd><span class="badge {{ $verification->bvn_verified ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">{{ $verification->bvn_verified ? 'Verified' : 'Not verified' }}</span></dd>
      </div>
      <div class="flex justify-between gap-4">
        <dt class="text-slate-500">NIN identity check</dt>
        <dd><span class="badge {{ $verification->nin_verified ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">{{ $verification->nin_verified ? 'Verified' : 'Not verified' }}</span></dd>
      </div>
      <div class="flex justify-between gap-4 border-t border-slate-100 pt-3">
        <dt class="text-slate-500">Required documents uploaded</dt>
        <dd class="font-semibold">{{ count($assessment['documents_present']) }} / {{ count($assessment['documents_required']) }}</dd>
      </div>
    </dl>
    <ul class="mt-3 space-y-2 text-sm">
      @foreach($assessment['documents_required'] as $document)
        <li class="flex justify-between gap-3">
          <span>{{ $document }}</span>
          <span class="{{ in_array($document, $assessment['documents_present'], true) ? 'text-green-700' : 'text-red-700' }}">
            {{ in_array($document, $assessment['documents_present'], true) ? 'Uploaded' : 'Missing' }}
          </span>
        </li>
      @endforeach
    </ul>
    <p class="text-xs text-slate-500 mt-4">KYC results and uploaded-file presence are shown as separate review checks; they do not add points to the affordability score.</p>
  </section>
</div>
@endsection
