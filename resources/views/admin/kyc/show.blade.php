@extends('layouts.app')
@section('title', 'KYC Verification')
@section('content')
<div class="flex flex-wrap items-center gap-3 mb-5">
  <div>
    <a href="{{ route('admin.kyc.index') }}" class="text-sm text-blue-700">← KYC</a>
    <h1 class="text-xl font-black mt-1">KYC Verification #{{ $verification->id }}</h1>
  </div>
  <p class="text-sm text-slate-500 ml-auto">{{ $verification->checked_at->format('d M Y, H:i') }}</p>
</div>

<div class="card mb-5">
  <dl class="grid sm:grid-cols-2 gap-4 text-sm">
    <div><dt class="text-slate-500">Checked by</dt><dd class="font-semibold">{{ $verification->createdBy?->name ?? 'Deleted user' }}</dd></div>
    <div><dt class="text-slate-500">Consent recorded</dt><dd class="font-semibold">{{ $verification->consented_at->format('d M Y, H:i') }}</dd></div>
    <div><dt class="text-slate-500">BVN</dt><dd class="font-mono">{{ $maskedBvn }}</dd></div>
    <div><dt class="text-slate-500">NIN</dt><dd class="font-mono">{{ $maskedNin }}</dd></div>
  </dl>
</div>

<div class="grid lg:grid-cols-2 gap-5">
  @foreach([
    ['label' => 'BVN', 'verified' => $verification->bvn_verified, 'message' => $bvnMessage, 'requestId' => $bvnRequestId, 'identity' => $bvnIdentity, 'photo' => data_get($verification->bvn_response, 'body.data.photo')],
    ['label' => 'NIN', 'verified' => $verification->nin_verified, 'message' => $ninMessage, 'requestId' => $ninRequestId, 'identity' => $ninIdentity, 'photo' => data_get($verification->nin_response, 'body.data.photo')],
  ] as $result)
  <section class="card">
    <div class="flex items-center justify-between gap-3">
      <h2 class="font-bold text-lg">{{ $result['label'] }} result</h2>
      <span class="badge {{ $result['verified'] ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">{{ $result['verified'] ? 'Verified' : 'Not verified' }}</span>
    </div>
    <p class="text-sm text-slate-600 mt-2">{{ $result['message'] }}</p>
    @if($result['requestId'])
      <p class="text-xs text-slate-500 mt-2">LumiID request ID: <span class="font-mono">{{ $result['requestId'] }}</span></p>
    @endif
    @if($result['identity'])
      <dl class="mt-4 space-y-2 text-sm">
        @foreach($result['identity'] as $label => $value)
          <div class="grid grid-cols-[8rem_1fr] gap-3 border-t border-slate-100 pt-2">
            <dt class="text-slate-500">{{ $label }}</dt>
            <dd class="font-medium break-words">{{ $value }}</dd>
          </div>
        @endforeach
      </dl>
    @endif
    @if($result['photo'])
      <p class="mt-4 rounded-lg bg-slate-50 p-3 text-xs text-slate-600">LumiID returned a biometric image. It is retained only inside the encrypted KYC record and is not displayed on this page.</p>
    @endif
  </section>
  @endforeach
</div>

<p class="text-xs text-slate-500 mt-5">Identifiers and full provider responses are encrypted at rest and automatically pruned after {{ config('services.lumiid.retention_days', 365) }} days.</p>
@endsection
