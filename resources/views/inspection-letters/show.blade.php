@extends('layouts.app')
@section('title',$inspectionLetter->reference)
@push('head')
<style>
@page { size:A4; margin:0; }
.letter-sheet { position:relative; width:min(100%,210mm); min-height:297mm; margin:0 auto; padding:14mm 15mm 11mm; background:#fff; color:#171717; }
.letter-brand { display:flex; flex-direction:column; align-items:flex-end; text-align:right; margin-bottom:5mm; }
.letter-brand img { height:15mm; width:auto; object-fit:contain; }
.letter-brand-name { margin-top:1mm; font-family:"Brush Script MT","Segoe Script","DejaVu Serif",cursive; font-size:20pt; font-weight:700; line-height:1.05; color:#1d4ed8; }
.letter-photo { width:100%; height:58mm; border:1px solid #444; display:flex; align-items:center; justify-content:center; overflow:hidden; }
.letter-photo img { width:100%; height:100%; object-fit:contain; }
.letter-details { padding-top:53mm; }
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
  <a href="{{ route('admin.inspection-letters.edit',$inspectionLetter) }}" class="btn bg-amber-100 text-amber-900">Edit</a>
  <form method="POST" action="{{ route('admin.inspection-letters.destroy',$inspectionLetter) }}">@csrf @method('DELETE')<button class="btn bg-red-100 text-red-800">Delete</button></form>
  <button type="button" onclick="window.print()" class="btn bg-blue-600 text-white">Print / Save PDF</button>
</div>
<article id="inspection-letter" class="letter-sheet card border border-slate-200 shadow-sm">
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
    <div>
      <div class="letter-brand">
        <img src="{{ asset('images/dcc-logo.png') }}" alt="Dubai Car Clinic logo">
        <p class="letter-brand-name">Dubai Car Clinic Limited</p>
      </div>
      <div class="letter-photo">
        <img src="{{ route('admin.inspection-letters.photo',$inspectionLetter) }}" alt="Picture of {{ $inspectionLetter->car_name }}">
      </div>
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
