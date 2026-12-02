@extends('layouts.app')
@section('title',$inspectionLetter->reference)
@push('head')
<style>
@page { size:A4; margin:0; }
.letter-sheet { position:relative; width:min(100%,210mm); min-height:297mm; margin:0 auto; padding:14mm 15mm 11mm; background:#fff; color:#171717; }
.letter-brand { text-align:center; margin-bottom:8mm; }
.letter-brand img { height:18mm; width:auto; object-fit:contain; }
.letter-brand-name { position:relative; width:100%; height:11mm; margin-top:2mm; }
.brand-layer { position:absolute; top:0; left:0; right:0; font-family:"DejaVu Sans","Arial Black",sans-serif; font-size:22pt; font-weight:700; line-height:1; letter-spacing:.3px; white-space:nowrap; }
.brand-layer-4 { color:#1e3a8a; top:1.6mm; left:1.6mm; right:-1.6mm; }
.brand-layer-3 { color:#1d4ed8; top:1.2mm; left:1.2mm; right:-1.2mm; }
.brand-layer-2 { color:#2563eb; top:.8mm; left:.8mm; right:-.8mm; }
.brand-layer-1 { color:#3b82f6; top:.4mm; left:.4mm; right:-.4mm; }
.brand-layer-0 { color:#60a5fa; }
.letter-photo { width:100%; height:58mm; border:1px solid #444; display:flex; align-items:center; justify-content:center; overflow:hidden; }
.letter-photo img { width:100%; height:100%; object-fit:contain; }
.letter-details { padding-top:0; }
.letter-copy { font-size:10pt; line-height:1.28; }
@media print {
  body { background:#fff !important; }
  body * { visibility:hidden; }
  #inspection-letter, #inspection-letter * { visibility:visible; }
  #inspection-letter { position:absolute; inset:0; width:210mm; max-width:none; margin:0; }
  .letter-sheet { min-height:297mm; padding:14mm 15mm 11mm; box-shadow:none !important; border:0 !important; }
  .no-print { display:none !important; }
}
</style>
@endpush
@section('content')
<div class="no-print flex items-center gap-3 mb-4 flex-wrap">
  <a href="{{ route('admin.inspection-letters.index') }}" class="text-sm text-blue-700">← Inspection Letters</a>
  <h1 class="font-black text-xl">{{ $inspectionLetter->reference }}</h1>
  <a href="{{ route('admin.inspection-letters.send-form',$inspectionLetter) }}" class="btn bg-emerald-600 text-white ml-auto">Send letter</a>
  <a href="https://wa.me/?text={{ rawurlencode('Dubai Car Clinic inspection letter '.$inspectionLetter->reference.' for '.$inspectionLetter->car_name.'. This secure PDF link expires in 7 days: '.$shareUrl) }}" target="_blank" rel="noopener noreferrer" class="btn bg-green-600 text-white">Share on WhatsApp</a>
  <a href="{{ route('admin.inspection-letters.edit',$inspectionLetter) }}" class="btn bg-amber-100 text-amber-900">Edit</a>
  <form method="POST" action="{{ route('admin.inspection-letters.destroy',$inspectionLetter) }}">@csrf @method('DELETE')<button class="btn bg-red-100 text-red-800">Delete</button></form>
  <button type="button" onclick="window.print()" class="btn bg-blue-600 text-white">Print / Save PDF</button>
</div>
<article id="inspection-letter" class="letter-sheet card border border-slate-200 shadow-sm">
  @include('inspection-letters.partials.brand', ['logoUrl' => asset('images/dcc-logo.png')])
  <div class="grid grid-cols-2 gap-4">
    <div class="letter-details text-[15px] leading-7">
      <p><b>Car Name:</b> {{ $inspectionLetter->car_name }}</p>
      <p><b>VIN:</b> {{ $inspectionLetter->vin ?: '—' }}</p>
      <p><b>Rating:</b> {{ $inspectionLetter->rating }}</p>
      <p><b>Car Price:</b> ₦{{ number_format((float) $inspectionLetter->car_price, 2) }}</p>
      <div class="mt-8">
        <p class="text-lg font-semibold">Customer Information</p>
        <p><b>Name:</b> {{ $inspectionLetter->customer_name }}</p>
        <p><b>Phone:</b> {{ $inspectionLetter->customer_phone }}</p>
        <p><b>Email:</b> {{ $inspectionLetter->customer_email ?: '—' }}</p>
      </div>
    </div>
    <div class="letter-photo">
      <img src="{{ route('admin.inspection-letters.photo',$inspectionLetter) }}" alt="Picture of {{ $inspectionLetter->car_name }}">
    </div>
  </div>

  <div class="letter-copy mt-8">
    <p class="font-bold mb-4">Good afternoon Sir/Ma,</p>
    <p class="mb-3">We have received your application for <b>PAY 40% &amp; DRIVE YOUR CAR HOME</b> under our <b>flexible financing plan.</b></p>
    <p class="mb-4">For us to continue with this application, kindly press the ACCEPT button on your email or WhatsApp message to proceed with your application.</p>
    <p class="font-bold mb-2">PLEASE NOTE:</p>
    <ol class="list-decimal pl-6 space-y-1">
      <li><b>MAX KYC VERIFICATION:</b> Your application will now go through MAX KYC verification. This will take <b>1-2 weeks.</b></li>
      <li><b>NO PAYMENT NOW:</b> Do not make any payment until verification for affordability and credibility is complete and has been officially approved.</li>
      <li><b>MANDATORY PHYSICAL INSPECTION:</b> After approval, you or your trusted person (friend/relative) MUST come for physical car inspection (Mon-Fri 9AM-5PM).</li>
      <li><b>OFFICIAL ACCOUNT ONLY:</b> All payments after approval must be made to our OFFICIAL COMPANY ACCOUNT ONLY. No staff is authorized to collect money into a personal account.</li>
    </ol>
    <p class="mt-4">Once you press ACCEPT, our verification team will contact you.</p>
    <p class="mt-3">Thank you for choosing Dubai Car Clinic Limited.</p>
    <div class="mt-4 flex items-center gap-3">
      <img src="{{ asset('images/dcc-logo.png') }}" alt="Dubai Car Clinic logo" class="w-16 h-11 object-contain">
      <p class="font-bold">Best Regards,<br>Management<br>Dubai Car Clinic Limited</p>
    </div>
  </div>
  <footer class="absolute bottom-4 left-0 right-0 text-center text-[9px] text-slate-500">
    <p>Car Inspection Letter</p>
    <p>{{ $inspectionLetter->created_at->format('l, F j, Y g:i:s A') }}</p>
  </footer>
</article>
@endsection
