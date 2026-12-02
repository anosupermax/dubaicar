@extends('layouts.app')
@section('title', $job->job_card_number)

@push('head')
<style>
  .job-document{position:relative;isolation:isolate;width:210mm;max-width:calc(100vw - 2rem);min-height:297mm;margin:1.5rem auto;padding:8mm;background:#fff;color:#161616;box-shadow:0 10px 35px rgba(15,23,42,.16);font-family:"Times New Roman",serif;font-size:10pt;line-height:1.15}
  .job-document::before{content:"";position:absolute;z-index:-1;pointer-events:none;left:4%;top:58%;width:92%;height:38%;background:url("{{ asset('images/job-card-watermark.png') }}") center/contain no-repeat;opacity:.045}
  .job-document-head{text-align:center}
  .job-document-logo{display:block;width:40mm;height:19mm;object-fit:contain;margin:0 auto 1mm}
  .job-document-title{margin:0;color:#ed1c24;font-family:Arial,sans-serif;font-size:24pt;font-weight:800;line-height:1.05}
  .job-document-contact{font-size:9pt;line-height:1.13}
  .job-document-tin{margin:1mm 2mm 0;text-align:right;font-family:Arial,sans-serif;font-size:15pt;font-weight:800}
  .job-document-date{margin:0 2mm 1mm;font-size:9pt}
  .job-document table{width:100%;border-collapse:collapse;table-layout:fixed}
  .job-document td,.job-document th{border:1px solid #222;padding:1.1mm 1.5mm;vertical-align:top}
  .job-details{font-size:10pt}
  .job-details .label{display:block}
  .job-details .red,.job-items-print .red{color:#ed1c24}
  .job-details .center{text-align:center}
  .job-details .vehicle-cell{height:25mm}
  .job-details .location-cell{width:29%;vertical-align:middle}
  .job-details .work-categories{padding:0}
  .job-details .work-categories-heading{padding:1mm;text-align:center;border-bottom:1px solid #222}
  .job-details .work-categories-values{display:grid;grid-template-columns:repeat(3,1fr);min-height:11mm;text-align:center}
  .job-details .work-categories-values span{padding:1mm;border-right:1px solid #222;overflow-wrap:anywhere}
  .job-details .work-categories-values span:last-child{border-right:0}
  .job-details .complaint{height:25mm;white-space:pre-wrap}
  .job-items-print{margin-top:4mm}
  .job-items-print th{font-weight:400;text-align:center}
  .job-items-print td{height:7mm}
  .job-items-print .qty{text-align:center}
  .job-items-print .total-row td{height:11mm;vertical-align:middle}
  @media(max-width:640px){.job-document{padding:5mm;font-size:9pt}.job-document-title{font-size:18pt}.job-document-contact{font-size:7.5pt}}
  @media print{
    @page{size:A4;margin:0}
    html,body{width:210mm!important;margin:0!important;background:#fff!important}
    body *{visibility:hidden!important}
    .job-document,.job-document *{visibility:visible!important}
    .job-document{position:absolute;left:0;top:0;width:210mm;max-width:none;min-height:297mm;margin:0;padding:8mm;box-shadow:none}
  }
</style>
@endpush

@section('content')
@php
  $fmt = fn($k) => '₦'.number_format($k/100,2);
  $documentRows = $job->items->values();
  for ($rowIndex = $documentRows->count(); $rowIndex < 13; $rowIndex++) {
      $documentRows->push(null);
  }
  $documentTotalKobo = $job->items->isNotEmpty() ? (int) $job->items->sum('total_kobo') : (int) $job->final_cost_kobo;
  $documentAmount = fn($kobo) => number_format($kobo / 100, ((int) $kobo % 100) === 0 ? 0 : 2);
@endphp
<div class="flex items-center gap-2 mb-4 flex-wrap no-print">
  <h1 class="text-xl font-black">{{ $job->job_card_number }}</h1>
  <span class="badge bg-blue-100 text-blue-700">{{ $job->status }}</span>
  @if($job->is_return)<span class="badge bg-amber-100 text-amber-800">Return Job</span>@endif
  <span class="ml-auto flex gap-2 flex-wrap">
    <button type="button" onclick="window.print()" class="btn bg-blue-600 text-white">Print Job Card</button>
    <a href="{{ route('jobs.edit',$job) }}" class="btn bg-slate-900 text-white">Edit</a>
    <a href="{{ route('returns.create',['job_card_id'=>$job->id]) }}" class="btn bg-amber-500 text-white">↩ Return</a>
    <a href="{{ route('warranty.create',['job_card_id'=>$job->id]) }}" class="btn bg-green-600 text-white">🛡 Warranty</a>
  </span>
</div>
<article class="job-document" aria-label="Printable job card preview">
  <header class="job-document-head">
    <img src="{{ asset('images/job-card-logo.png') }}" alt="Dubai Car Clinic RC 1682678" class="job-document-logo">
    <h1 class="job-document-title">DUBAI CAR CLINIC LTD</h1>
    <div class="job-document-contact">
      <div>Behind Gudu Market by Lokogoma, Abuja.</div>
      <div>Branch: Db3012, Apo Urban Market, Opposite Shoprite, Apo Resettlement, Abuja.</div>
      <div>fb:Dubaicarclinic Tw:dubaicarclinic Insta:dubaicarclinic2</div>
      <div>Website:Dubaicarclinic.com.ng</div>
      <div>E-mail: info@dubaicarclinic</div>
      <div>Phone: 09028002258, 08130839283</div>
    </div>
  </header>
  <p class="job-document-tin">TIN: 22540297-0001</p>
  <p class="job-document-date">Date: {{ $job->date_in?->format('d/m/Y') }}</p>
  <table class="job-details">
    <colgroup><col style="width:29%"><col style="width:71%"></colgroup>
    <tbody>
      <tr>
        <td><span class="label">Job Card Number</span><span class="red">{{ $job->job_card_number }}</span></td>
        <td class="center"><span class="label">Undertaken by</span><span class="red">{{ $job->technician->name ?? '' }}</span></td>
      </tr>
      <tr>
        <td><span class="label">CUSTOMER NAME</span>{{ $job->customer->full_name ?? '' }}</td>
        <td class="center"><span class="label">Customer phone number</span>{{ $job->customer->phone ?? '' }}</td>
      </tr>
      <tr>
        <td class="vehicle-cell">
          <div>{{ trim(($job->vehicle->model ?? '').' '.($job->vehicle->make ?? '')) }}</div>
          <div class="mt-3">Colour: <span class="red">{{ $job->vehicle->color ?? '' }}</span></div>
          <div class="mt-3">Registration <span class="red">{{ $job->plate_number }}</span></div>
        </td>
        <td class="center"><span class="label">Service adviser name</span><span class="red">{{ $job->service_adviser_name ?: ($job->serviceAdviser->name ?? '') }}</span></td>
      </tr>
      <tr>
        <td><span class="label">Chassis No.</span><span class="red">{{ $job->vehicle->vin ?? '' }}</span></td>
        <td class="center"><span class="label">Service assistance name</span><span class="red">{{ $job->service_assistant_name }}</span></td>
      </tr>
      <tr>
        <td rowspan="2" class="location-cell"><span class="label">Location</span>{{ $job->location }}</td>
        <td class="work-categories">
          <div class="work-categories-heading">Day work, Content, Extra</div>
        </td>
      </tr>
      <tr><td class="work-categories work-categories-values"><span>{{ $job->day_work }}</span><span>{{ $job->content }}</span><span>{{ $job->extra }}</span></td></tr>
      <tr><td colspan="2" class="complaint"><span class="label">Customer complain.</span>{{ $job->customer_complaint }}</td></tr>
    </tbody>
  </table>
  <table class="job-items-print">
    <colgroup><col style="width:8%"><col style="width:43%"><col style="width:17%"><col style="width:32%"></colgroup>
    <thead><tr><th>QTY</th><th>MATERIALS</th><th>PRICE</th><th>AMOUNT</th></tr></thead>
    <tbody>
      @foreach($documentRows as $item)
        <tr>
          <td class="qty">{{ $item?->quantity }}</td>
          <td>{{ $item?->description }}</td>
          <td class="red">{{ $item ? $documentAmount($item->unit_price_kobo) : '' }}</td>
          <td class="red">{{ $item ? $documentAmount($item->total_kobo) : '' }}</td>
        </tr>
      @endforeach
      <tr class="total-row">
        <td></td><td colspan="2">TOTAL</td><td>{{ $documentAmount($documentTotalKobo) }}</td>
      </tr>
    </tbody>
  </table>
</article>

<div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-4">
<div class="card"><p class="text-xs text-slate-500">Customer</p><p class="font-bold text-sm">{{ $job->customer->full_name ?? '' }}</p><p class="text-xs">{{ $job->customer->phone ?? '' }}</p></div>
<div class="card"><p class="text-xs text-slate-500">Vehicle</p><p class="font-bold text-sm">{{ $job->plate_number }}</p><p class="text-xs">{{ $job->vehicle->make ?? '' }} {{ $job->vehicle->model ?? '' }}</p></div>
<div class="card"><p class="text-xs text-slate-500">Final Cost</p><p class="font-black">{{ $fmt($job->final_cost_kobo) }}</p></div>
<div class="card"><p class="text-xs text-slate-500">Balance</p><p class="font-black {{ $job->balanceKobo()>0?'text-red-600':'text-green-700' }}">{{ $fmt($job->balanceKobo()) }}</p><p class="text-xs">Paid: {{ $fmt($job->totalPaidKobo()) }}</p></div>
</div>
<div class="grid md:grid-cols-2 gap-4 no-print">
<div class="card"><p class="font-bold mb-2">Workflow</p>
<p class="text-sm">Technician: <b>{{ $job->technician->name ?? 'Unassigned' }}</b> • In: {{ $job->date_in }} • Expected: {{ $job->expected_delivery ?? '—' }}</p>
<p class="text-sm mt-2">Complaint: {{ $job->customer_complaint }}</p>
<p class="text-sm mt-1">Diagnosis: {{ $job->diagnosis ?? '—' }}</p>
<p class="text-sm mt-1">Scanner: {{ $job->scanner_result ?? '—' }}</p>
<p class="text-sm mt-1">AC: {{ $job->ac_temp_before ?? '—' }} → {{ $job->ac_temp_after ?? '—' }} ({{ $job->ac_test_method ?? '' }})</p>
<form method="POST" action="{{ route('jobs.status',$job) }}" class="mt-3 flex flex-wrap gap-2">@csrf
<select name="status" class="input !w-52">@foreach(\App\Models\JobCard::STATUSES as $st)<option {{ $job->status==$st?'selected':'' }}>{{ $st }}</option>@endforeach</select>
<select name="technician_id" class="input !w-52"><option value="">Keep technician</option>@foreach(\App\Models\Technician::where('status','Active')->get() as $t)<option value="{{ $t->id }}">{{ $t->name }}</option>@endforeach</select>
<button class="btn bg-blue-600 text-white">Update Status</button></form></div>
<div class="card"><p class="font-bold mb-2">Parts & Labour</p>
@forelse($job->items as $it)<p class="text-sm py-1 border-t">{{ $it->description }} × {{ $it->quantity }} — {{ $fmt($it->total_kobo) }} <span class="text-slate-400">({{ $it->type }})</span></p>@empty<p class="text-sm text-slate-500">No items yet.</p>@endforelse
<form method="POST" action="{{ route('jobs.items',$job) }}" class="mt-3 grid grid-cols-2 gap-2">@csrf
<input name="description" class="input col-span-2" placeholder="Description *" required>
<input name="quantity" type="number" min="1" value="1" class="input"><input name="unit_price" type="number" step="0.01" placeholder="Unit price ₦ *" class="input" required>
<select name="part_id" class="input"><option value="">No stock link</option>@foreach(\App\Models\Part::orderBy('name')->get() as $p)<option value="{{ $p->id }}">{{ $p->name }} ({{ $p->quantity }} left)</option>@endforeach</select>
<select name="type" class="input"><option value="part">Part</option><option value="labour">Labour</option><option value="service">Service</option></select>
<button class="btn bg-black text-white col-span-2">Add Item (deducts stock if linked)</button></form></div>
</div>
<div class="grid md:grid-cols-3 gap-4 mt-4 no-print">
<div class="card"><p class="font-bold mb-2">Quality Control</p>
@if($job->qc_completed_at)<p class="text-sm text-green-700 font-semibold">✅ Completed {{ $job->qc_completed_at->format('d M Y H:i') }}</p><p class="text-sm">{{ $job->qc_notes }}</p>
@else<form method="POST" action="{{ route('jobs.qc',$job) }}" class="space-y-2">@csrf<input name="ac_temp_before" class="input" placeholder="AC before (e.g. 24°C)"><input name="ac_temp_after" class="input" placeholder="AC after (e.g. 8°C)"><input name="ac_test_method" class="input" placeholder="Testing method"><label class="text-sm flex gap-2 items-center"><input type="checkbox" name="test_drive_done" value="1"> Test drive done</label><input name="test_drive_notes" class="input" placeholder="Test drive notes"><input name="scanner_result" class="input" placeholder="Scanner check"><textarea name="qc_notes" class="input" placeholder="QC notes / manager sign-off"></textarea><button class="btn bg-green-600 text-white">Complete QC</button></form>@endif</div>
<div class="card"><p class="font-bold mb-2">Payments</p>
@forelse($job->payments as $p)<p class="text-sm py-1 border-t">{{ $p->payment_type }} — {{ $fmt($p->amount_kobo) }} ({{ $p->payment_method }}) <a class="text-blue-700" href="{{ route('payments.receipt',$p) }}">Receipt</a></p>@empty<p class="text-sm text-slate-500">No payments yet.</p>@endforelse
<a href="{{ route('payments.create',['job_card_id'=>$job->id,'customer_id'=>$job->customer_id]) }}" class="btn bg-green-600 text-white mt-2">+ Record Payment</a></div>
<div class="card"><p class="font-bold mb-2">Delivery</p>
@if($job->delivered_at)<p class="text-sm text-green-700 font-semibold">✅ Delivered {{ $job->delivered_at->format('d M Y H:i') }}</p>
@else<form method="POST" action="{{ route('jobs.deliver',$job) }}">@csrf<button class="btn bg-blue-600 text-white">Confirm Delivery (QC + payment checked)</button></form>@endif
@if($job->financing)<p class="text-sm mt-2">📑 <a class="text-blue-700 font-semibold" href="{{ route('financing.show',$job->financing) }}">{{ $job->financing->agreement_number }}</a></p>@endif
@if($job->warranty)<p class="text-sm mt-1">🛡 <a class="text-blue-700 font-semibold" href="{{ route('warranty.show',$job->warranty) }}">{{ $job->warranty->warranty_number }}</a></p>@endif</div>
</div>
@endsection
