@extends('layouts.app')
@section('title', 'KYC')
@section('content')
<div class="flex flex-wrap items-center gap-3 mb-5">
  <div>
    <h1 class="text-xl font-black">KYC — BVN &amp; NIN Verification</h1>
    <p class="text-sm text-slate-500 mt-1">Verify both identity numbers through LumiID.</p>
  </div>
</div>

@if(!$lumiidConfigured)
<div class="mb-5 rounded-xl border border-amber-300 bg-amber-50 p-4 text-sm text-amber-900">
  LumiID is not configured. Add both <code>LUMIID_APP_ID</code> and <code>LUMIID_SECRET_KEY</code> to the server environment before running checks.
</div>
@else
<form method="POST" action="{{ route('admin.kyc.verify') }}" class="card max-w-3xl space-y-5">
  @csrf
  @if($sourceApplication)
  <input type="hidden" name="loan_application_id" value="{{ $sourceApplication->id }}">
  <div class="rounded-xl border border-blue-200 bg-blue-50 p-4 text-sm text-blue-900">
    BVN and NIN were loaded from loan application <strong>{{ $sourceApplication->reference }}</strong> for {{ $sourceApplication->full_name }}. Review the identifiers before continuing. The loan application’s general consent does not replace the applicant’s authorization for this identity check.
  </div>
  @endif
  <div class="grid md:grid-cols-2 gap-4">
    <div>
      <label for="bvn" class="lbl">BVN (11 digits) *</label>
      <input id="bvn" name="bvn" value="{{ $prefillBvn }}" inputmode="numeric" pattern="[0-9]{11}" maxlength="11" autocomplete="off" class="input" required>
    </div>
    <div>
      <label for="nin" class="lbl">NIN (11 digits) *</label>
      <input id="nin" name="nin" value="{{ $prefillNin }}" inputmode="numeric" pattern="[0-9]{11}" maxlength="11" autocomplete="off" class="input" required>
    </div>
  </div>
  <label class="flex items-start gap-3 text-sm text-slate-700">
    <input type="checkbox" name="consent" value="1" class="mt-1" required>
    <span>I confirm that the person has authorized these BVN and NIN checks and that we have a lawful basis to process and retain the results.</span>
  </label>
  <button class="btn bg-blue-600 text-white" {{ !$lumiidConfigured ? 'disabled' : '' }}>Verify BVN and NIN</button>
</form>
@endif

<section class="mt-8">
  <h2 class="font-bold text-lg mb-3">Recent KYC Checks</h2>
  <div class="card overflow-x-auto">
    <table class="tbl w-full">
      <thead><tr><th>Date</th><th>Checked by</th><th>BVN</th><th>NIN</th><th>Assessment</th><th></th></tr></thead>
      <tbody>
      @forelse($verifications as $verification)
        <tr>
          <td>{{ $verification->checked_at->format('d M Y, H:i') }}</td>
          <td>{{ $verification->createdBy?->name ?? 'Deleted user' }}</td>
          <td><span class="badge {{ $verification->bvn_verified ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">{{ $verification->bvn_verified ? 'Verified' : 'Not verified' }}</span></td>
          <td><span class="badge {{ $verification->nin_verified ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">{{ $verification->nin_verified ? 'Verified' : 'Not verified' }}</span></td>
          <td>
            @if($verification->loanApplication)
              <a href="{{ route('admin.kyc.credit-score', $verification) }}" class="btn bg-blue-600 text-white !py-1.5 !px-3 text-xs">Credit score</a>
            @else
              <span class="text-xs text-slate-400">No unique application match</span>
            @endif
          </td>
          <td><a href="{{ route('admin.kyc.show', $verification) }}" class="font-semibold text-blue-700">View result</a></td>
        </tr>
      @empty
        <tr><td colspan="6" class="text-center text-slate-500">No KYC checks have been run.</td></tr>
      @endforelse
      </tbody>
    </table>
    <div class="mt-4">{{ $verifications->links() }}</div>
  </div>
</section>
@endsection
