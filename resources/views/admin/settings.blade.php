@extends('layouts.app')
@section('title','Settings')
@section('content')
<h1 class="text-xl font-black mb-4">⚙️ Settings</h1>
<form method="POST" action="{{ route('admin.settings-save') }}" class="card grid md:grid-cols-2 gap-4">
@csrf
<div><label class="lbl">Company Name</label><input name="company_name" value="{{ $settings->firstWhere('key','company_name')?->value ?? 'Dubai Car Clinic Ltd' }}" class="input"></div>
<div><label class="lbl">Location</label><input name="location" value="{{ $settings->firstWhere('key','location')?->value ?? 'Abuja, Nigeria' }}" class="input"></div>
<div><label class="lbl">Phone</label><input name="phone" value="{{ $settings->firstWhere('key','phone')?->value }}" class="input"></div>
<div><label class="lbl">Email</label><input name="email" value="{{ $settings->firstWhere('key','email')?->value }}" class="input"></div>
<div class="md:col-span-2"><label class="lbl">Terms & Conditions (60/40)</label><textarea name="terms_6040" rows="3" class="input">{{ $settings->firstWhere('key','terms_6040')?->value }}</textarea></div>
<div class="md:col-span-2"><button class="btn bg-blue-600 text-white">Save Settings</button></div>
</form>

<section class="mt-8">
  <h2 class="text-xl font-black mb-4">Website enquiries</h2>
  @forelse($websiteEnquiries as $enquiry)
    @php($data = json_decode($enquiry->value, true) ?? [])
    @php($vehicle = $data['vehicle'] ?? null)
    <article class="card mb-4 grid md:grid-cols-[180px_1fr] gap-5">
      @if(!empty($vehicle['image']))
        <img src="{{ $vehicle['image'] }}" alt="{{ $vehicle['name'] ?? 'Enquired vehicle' }}" class="w-full h-36 rounded-xl object-cover">
      @endif
      <div>
        <div class="flex flex-wrap items-baseline justify-between gap-2">
          <h3 class="font-bold text-lg">{{ $data['name'] ?? 'Website visitor' }}</h3>
          <time class="text-xs text-slate-400">{{ $enquiry->created_at?->format('M j, Y g:i A') }}</time>
        </div>
        @if(!empty($data['phone']))<p class="text-sm mt-1">Phone: {{ $data['phone'] }}</p>@endif
        @if($vehicle)
          <p class="text-sm font-semibold text-sky-300 mt-2">Enquiring about {{ $vehicle['name'] ?? 'a vehicle' }}</p>
          @if(!empty($vehicle['stock_number']))<p class="text-xs text-slate-400">Stock: {{ $vehicle['stock_number'] }}</p>@endif
        @endif
        @if(!empty($data['message']))<p class="text-sm text-slate-300 whitespace-pre-wrap mt-3">{{ $data['message'] }}</p>@endif
      </div>
    </article>
  @empty
    <p class="text-sm text-slate-400">No website enquiries yet.</p>
  @endforelse
  {{ $websiteEnquiries->links() }}
</section>
@endsection
