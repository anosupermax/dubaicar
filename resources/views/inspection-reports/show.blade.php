@extends('layouts.app')
@section('title',$inspectionReport->reference)
@section('content')
@push('head')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
@page { size:A4; margin:12mm; }
#inspection-report {
  --report-ink:#344363;
  --report-muted:#758097;
  --report-line:#e4e7ef;
  --report-lavender:#eef0fc;
  --report-page:#f8f9fb;
  --report-green:#77e2ae;
  --report-red:#f3c1c5;
  max-width:820px !important;
  color:var(--report-ink);
  font-family:Inter,"Segoe UI",sans-serif;
  font-size:13px;
  -webkit-print-color-adjust:exact;
  print-color-adjust:exact;
}
.report-page {
  min-height:1090px;
  padding:32px !important;
  background:var(--report-page) !important;
  border:0 !important;
  border-radius:0 !important;
  box-shadow:none !important;
  color:var(--report-ink);
  break-inside:avoid;
}
.report-page h1,.report-page h2,.report-page h3,.report-page h4 {
  color:var(--report-ink);
  letter-spacing:-.02em;
}
.report-page h2 { font-size:24px; font-weight:800; }
.report-page .bg-slate-100 {
  background:var(--report-lavender) !important;
  color:var(--report-ink) !important;
}
.report-page .bg-slate-900 { background:#344363 !important; }
.report-page .border-slate-100,.report-page .border-slate-200 {
  border-color:var(--report-line) !important;
}
.report-page .border-slate-200 { background:#fff; }
.report-page .text-slate-800,.report-page .text-slate-700 { color:var(--report-ink) !important; }
.report-page .text-slate-600,.report-page .text-slate-500 { color:var(--report-muted) !important; }
.report-page .rounded-lg { border-radius:5px !important; }
.report-page .report-card-heading {
  padding:11px 14px;
  font-size:11px;
  font-weight:800;
  letter-spacing:.075em;
  text-transform:uppercase;
}
.report-page .checklist-columns {
  display:grid;
  grid-template-columns:repeat(2,minmax(0,1fr));
  gap:14px;
}
.report-page .checklist-column { display:flex; flex-direction:column; gap:12px; }
.report-page .checklist-item { padding:7px 10px; font-size:12px; }
.report-page .checklist-item-row { min-height:24px; }
.report-page .status-icon {
  display:inline-flex;
  width:20px;
  height:20px;
  flex:none;
  align-items:center;
  justify-content:center;
  border-radius:9999px;
  font-size:12px;
  font-weight:800;
}
.report-page .status-pass { background:var(--report-green); color:#17834f; }
.report-page .status-issue { background:var(--report-red); color:#bb4b58; }
.report-page .status-neutral { background:#e8ebf2; color:#69748a; }
.report-page .history-grid {
  display:grid;
  grid-template-columns:repeat(2,minmax(0,1fr));
}
.report-page .history-grid > div + div { border-left:1px solid var(--report-line); }
.report-page .history-row {
  display:flex;
  justify-content:space-between;
  gap:12px;
  padding:8px 13px;
  border-top:1px solid var(--report-line);
  font-size:12px;
}
.report-page .quality-label { color:#e36b1d; font-size:16px; font-weight:800; }
.report-page .quality-stars { color:#f2a521; letter-spacing:2px; font-size:18px; }
.report-page .report-photo-grid {
  display:grid;
  grid-template-columns:repeat(3,minmax(0,1fr));
  gap:12px;
}
.report-page .report-photo-card {
  overflow:hidden;
  border:1px solid var(--report-line);
  border-radius:5px;
  background:#fff;
}
.report-page .report-photo-card img {
  display:block;
  width:100%;
  aspect-ratio:3 / 2;
  object-fit:cover;
}
.report-page .report-photo-caption {
  min-height:40px;
  padding:7px 9px;
  color:var(--report-muted);
  font-size:11px;
  line-height:1.45;
}
.report-page .report-disclaimer-heading {
  margin:-16px -16px 12px;
  padding:11px 16px;
  background:#344363;
  color:#fff !important;
  font-weight:800;
  letter-spacing:.025em;
}
.report-page .report-legal-card {
  border:1px solid var(--report-line);
  border-radius:5px;
  background:#fff;
  padding:16px;
}
.report-page .report-legal-heading {
  margin:-16px -16px 12px;
  padding:11px 16px;
  background:var(--report-lavender);
  color:var(--report-ink);
  font-weight:800;
}
.report-page .report-legal-title {
  margin:0 0 16px;
  padding:12px 16px;
  background:var(--report-lavender);
  color:var(--report-ink);
  font-weight:800;
}
@media print {
  body { background:#fff !important; color:#172554 !important; }
  body * { visibility:hidden; }
  #inspection-report, #inspection-report * { visibility:visible; }
  #inspection-report { position:absolute; inset:0; width:100%; max-width:none; padding:0; }
  .no-print { display:none !important; }
  .report-page { min-height:0 !important; padding:0 !important; break-after:page; page-break-after:always; box-shadow:none !important; border:0 !important; border-radius:0 !important; }
  .report-page:last-child { break-after:auto; page-break-after:auto; }
  a { color:inherit !important; text-decoration:none !important; }
  img { break-inside:avoid; }
}
@media (max-width:640px) {
  .report-page { min-height:0; padding:20px !important; }
  .report-page .checklist-columns,.report-page .history-grid { grid-template-columns:1fr; }
  .report-page .history-grid > div + div { border-left:0; }
  .report-page .report-photo-grid { grid-template-columns:repeat(2,minmax(0,1fr)); }
}
</style>
@endpush
<div class="no-print flex items-center gap-3 mb-4 flex-wrap">
  <a href="{{ route('admin.inspection-reports.index') }}" class="text-sm text-blue-700">← Inspection Reports</a>
  <h1 class="font-black text-xl">{{ $inspectionReport->reference }}</h1>
  <a href="{{ route('admin.inspection-reports.send-form',$inspectionReport) }}" class="btn bg-emerald-600 text-white ml-auto">Send report</a>
  <a href="https://wa.me/?text={{ rawurlencode('Dubai Car Clinic inspection report '.$inspectionReport->reference.' ('.$inspectionReport->vehicle_make.' '.$inspectionReport->vehicle_model.'). This secure PDF link expires in 7 days: '.$shareUrl) }}" target="_blank" rel="noopener noreferrer" class="btn bg-green-600 text-white">Share on WhatsApp</a>
  <a href="{{ route('admin.inspection-reports.edit',$inspectionReport) }}" class="btn bg-amber-100 text-amber-900 ml-auto">Edit</a>
  <form method="POST" action="{{ route('admin.inspection-reports.destroy',$inspectionReport) }}">@csrf @method('DELETE')<button class="btn bg-red-100 text-red-800">Delete</button></form>
  <button type="button" onclick="window.print()" class="btn bg-blue-600 text-white">Print / Save PDF</button>
</div>
<div id="inspection-report" class="max-w-5xl mx-auto space-y-5 text-slate-800">
  <section class="report-page card border border-slate-200 min-h-[900px] !p-7 md:!p-10">
    <div class="flex items-start gap-4 border-b border-slate-200 pb-5">
      <img src="{{ asset('images/dcc-logo.png') }}" alt="Dubai Car Clinic logo" class="w-16 h-14 object-contain shrink-0">
      <div><h1 class="text-2xl font-black text-slate-800">Dubai Car Clinic Limited</h1><p class="text-sm text-slate-500">Pre-Purchase Vehicle Inspection Report</p></div>
      <div class="ml-auto text-right text-xs text-slate-500"><b>{{ $inspectionReport->reference }}</b><br>Official inspection record</div>
    </div>
    <p class="text-sm text-slate-600 mt-4 leading-relaxed">This report documents the observable physical and operational condition of the vehicle at the time and place of inspection. It is prepared solely for vehicle-financing evaluation.</p>
    <p class="text-xs text-slate-600 mt-2"><b>Customer:</b> {{ $inspectionReport->customer_name }} · {{ $inspectionReport->customer_phone ?: 'Phone not recorded' }}</p>
    <div class="grid md:grid-cols-2 gap-4 mt-5">
      <div class="space-y-4">
        <div class="border border-slate-200 rounded-lg p-4"><p class="text-xs uppercase tracking-wide text-slate-500 font-bold">Inspection date</p><p class="font-bold mt-1">{{ $inspectionReport->inspection_date->format('d F Y · H:i') }}</p></div>
        <div class="border border-slate-200 rounded-lg p-4"><p class="text-xs uppercase tracking-wide text-slate-500 font-bold">Powertrain</p><p class="font-semibold mt-1">{{ $inspectionReport->powertrain ?: 'Not recorded' }}</p></div>
        <div class="border border-slate-200 rounded-lg p-4"><p class="text-xs uppercase tracking-wide text-slate-500 font-bold">Vehicle quality rating</p><p class="quality-label mt-1">{{ $inspectionReport->quality_label }}</p><p><span class="quality-stars">{{ str_repeat('★', (int) round((float) $inspectionReport->quality_rating)) }}{{ str_repeat('☆', max(0, 5 - (int) round((float) $inspectionReport->quality_rating))) }}</span> <span class="text-sm">{{ number_format((float) $inspectionReport->quality_rating, 1) }} / 5</span></p></div>
        <div class="border border-slate-200 rounded-lg p-4"><p class="text-xs uppercase tracking-wide text-slate-500 font-bold">Final recommendation</p><p class="inline-block mt-2 rounded-full bg-orange-100 text-orange-800 px-4 py-2 font-bold">{{ $inspectionReport->recommendation }}</p></div>
      </div>
      <div class="border border-slate-200 rounded-lg overflow-hidden">
        <h2 class="report-card-heading bg-slate-100">Vehicle inspected</h2>
        @if($inspectionReport->cover_photo_path)
        <img src="{{ route('admin.inspection-reports.cover-photo',$inspectionReport) }}" alt="Main vehicle cover photo" class="w-full h-48 object-cover">
        @elseif($inspectionReport->photos)
        <img src="{{ route('admin.inspection-reports.photo',[$inspectionReport,0]) }}" alt="Vehicle inspection photo" class="w-full h-48 object-cover">
        @else
        <div class="h-48 bg-slate-100 flex items-center justify-center text-sm text-slate-500">No vehicle photo recorded</div>
        @endif
        <table class="w-full text-sm">
          @foreach(['Name' => trim($inspectionReport->vehicle_make.' '.$inspectionReport->vehicle_model), 'VIN' => $inspectionReport->vin, 'Trim' => $inspectionReport->vehicle_trim, 'Year' => $inspectionReport->vehicle_year, 'Mileage' => $inspectionReport->mileage, 'Transmission' => $inspectionReport->transmission, 'Condition' => $inspectionReport->vehicle_condition, 'Plate number' => $inspectionReport->plate_number] as $label => $value)
          <tr class="border-t border-slate-100"><th class="text-left font-medium px-3 py-2">{{ $label }}</th><td class="px-3 py-2 font-semibold">{{ $value ?: '—' }}</td></tr>
          @endforeach
        </table>
      </div>
    </div>
    <div class="mt-6 border border-slate-200 rounded-lg overflow-hidden">
      <h2 class="report-card-heading bg-slate-100">Vehicle history</h2>
      @php($historyColumns = array_chunk(\App\Models\InspectionReport::HISTORY_ITEMS, (int) ceil(count(\App\Models\InspectionReport::HISTORY_ITEMS) / 2), true))
      <div class="history-grid">
        @foreach($historyColumns as $historyColumn)
        <div>
          @foreach($historyColumn as $key => $label)
          @php($historyStatus = $inspectionReport->vehicle_history[$key] ?? 'unknown')
          <div class="history-row"><span>{{ $label }}</span><b class="capitalize">{{ $historyStatus === 'unknown' ? 'Unknown / not verified' : $historyStatus }}</b></div>
          @endforeach
        </div>
        @endforeach
      </div>
    </div>
  </section>

  <section class="report-page card border border-slate-200 min-h-[900px] !p-7 md:!p-10">
    <h2 class="text-2xl font-black mb-5">Inspection Summary</h2>
    @php($checklistSections = \App\Models\InspectionReport::CHECKLIST_SECTIONS)
    @php($checklistColumns = [
      array_intersect_key($checklistSections, array_flip(['exterior', 'interior'])),
      array_intersect_key($checklistSections, array_flip(['engine', 'electrical', 'comfort'])),
    ])
    <div class="checklist-columns">
      @foreach($checklistColumns as $checklistColumn)
      <div class="checklist-column">
      @foreach($checklistColumn as $section => $definition)
      <div class="border border-slate-200 rounded-lg overflow-hidden">
        <h3 class="report-card-heading bg-slate-100">{{ $definition['label'] }}</h3>
        @foreach($definition['items'] as $key => $label)
        @php($check = $inspectionReport->checklist[$section][$key] ?? [])
        @php($status = $check['status'] ?? 'not_checked')
        <div class="checklist-item border-t border-slate-100">
          <div class="checklist-item-row flex items-center gap-2">
            <span class="status-icon {{ $status === 'pass' ? 'status-pass' : ($status === 'issue' ? 'status-issue' : 'status-neutral') }}" aria-label="Status: {{ str_replace('_',' ',$status) }}">{{ $status === 'pass' ? '✓' : ($status === 'issue' ? '!' : '–') }}</span>
            <span class="sr-only">{{ str_replace('_',' ',$status) }}</span><b>{{ $label }}</b>
          </div>
          @if(!empty($check['notes']))<p class="pl-8 pt-1 text-xs text-slate-600">{{ $check['notes'] }}</p>@endif
        </div>
        @endforeach
      </div>
      @endforeach
      </div>
      @endforeach
    </div>
  </section>

  <section class="report-page card border border-slate-200 min-h-[900px] !p-7 md:!p-10">
    <h2 class="text-2xl font-black mb-4">Diagnostics and identified issues</h2>
    @if($inspectionReport->obd_report_url)
    <div class="bg-slate-900 text-white rounded-lg p-4 mb-5"><b>OBD report</b><br><a href="{{ $inspectionReport->obd_report_url }}" target="_blank" rel="noopener noreferrer" class="underline break-all">{{ $inspectionReport->obd_report_url }}</a></div>
    @endif
    <div class="border border-slate-200 rounded-lg overflow-hidden mb-5">
      <h3 class="report-card-heading bg-slate-100">Key issues identified</h3>
      <div class="p-4 text-sm whitespace-pre-line">{{ $inspectionReport->key_issues ?: 'No specific issue notes were recorded.' }}</div>
      @if($inspectionReport->key_issue_photos)
      <div class="px-4 pb-4">
        <h4 class="text-sm font-bold mb-3">Issue photos and matching write-ups</h4>
        <div class="grid md:grid-cols-2 gap-3">
          @foreach($inspectionReport->key_issue_photos as $index => $photo)
          @php($photoCaption = is_array($photo) ? ($photo['caption'] ?? null) : null)
        <div class="report-photo-card">
          <img src="{{ route('admin.inspection-reports.key-issue-photo',[$inspectionReport,$index]) }}" alt="Key issue photo {{ $index + 1 }}">
          <p class="report-photo-caption whitespace-pre-line">{{ $photoCaption ?: 'No issue write-up added for this photo.' }}</p>
          </div>
          @endforeach
        </div>
      </div>
      @endif
    </div>
    <div class="grid md:grid-cols-2 gap-4">
      <div class="border border-slate-200 rounded-lg overflow-hidden">
        <h3 class="report-card-heading bg-slate-100">Accessories inspection</h3>
        @foreach(\App\Models\InspectionReport::ACCESSORY_ITEMS as $key => $label)
        <div class="flex justify-between gap-3 p-3 border-t border-slate-100 text-sm"><span>{{ $label }}</span><b class="capitalize">{{ str_replace('_',' ',$inspectionReport->accessories[$key] ?? 'not_checked') }}</b></div>
        @endforeach
      </div>
      <div class="border border-slate-200 rounded-lg overflow-hidden">
        <h3 class="report-card-heading bg-slate-100">Fluid levels</h3>
        @foreach(\App\Models\InspectionReport::FLUID_ITEMS as $key => $label)
        <div class="flex justify-between gap-3 p-3 border-t border-slate-100 text-sm"><span>{{ $label }}</span><b class="capitalize">{{ str_replace('_',' ',$inspectionReport->fluid_levels[$key] ?? 'not_checked') }}</b></div>
        @endforeach
      </div>
    </div>
  </section>

  <section class="report-page card border border-slate-200 min-h-[900px] !p-7 md:!p-10">
    <h2 class="text-2xl font-black mb-2">General Images</h2>
    <p class="text-sm text-slate-500 mb-5">General vehicle photos with their matching captions.</p>
    @if($inspectionReport->photos)
    <div class="report-photo-grid">
      @foreach($inspectionReport->photos as $index => $photo)
      @php($photoCaption = is_array($photo) ? ($photo['caption'] ?? null) : null)
      <div class="report-photo-card">
        <img src="{{ route('admin.inspection-reports.photo',[$inspectionReport,$index]) }}" alt="Inspection photo {{ $index + 1 }}">
        <p class="report-photo-caption whitespace-pre-line">{{ $photoCaption ?: 'No write-up added for this photo.' }}</p>
      </div>
      @endforeach
    </div>
    @else
    <p class="rounded-lg border border-dashed border-slate-300 p-8 text-center text-sm text-slate-500">No photos were attached to this inspection.</p>
    @endif
    <p class="text-xs text-slate-500 mt-6">Page 4 of 7 · {{ $inspectionReport->reference }}</p>
  </section>

  <section class="report-page card border border-slate-200 min-h-[900px] !p-7 md:!p-10">
    <h2 class="text-2xl font-black mb-5">Inspector name and signature</h2>
    <div class="border border-slate-200 rounded-lg p-5 mb-5">
      <p class="text-xs uppercase font-bold text-slate-500">Inspector</p>
      <p class="font-bold text-lg mt-2">{{ $inspectionReport->inspector_name }}</p>
      <p class="text-sm text-slate-600 mt-1">Signature / reference: {{ $inspectionReport->inspector_signature ?: 'Not provided' }}</p>
    </div>
    <div class="border border-slate-200 rounded-lg overflow-hidden mb-4">
      <h3 class="report-card-heading bg-slate-100">Independence declaration</h3>
      <div class="p-4 text-sm leading-relaxed">
        <p>The inspector confirms they have no financial interest in this vehicle transaction and no known conflict affecting this assessment.</p>
        <p class="mt-3 font-semibold {{ $inspectionReport->independence_confirmed ? 'text-green-700' : 'text-red-700' }}">{{ $inspectionReport->independence_confirmed ? 'Declaration confirmed' : 'Declaration not confirmed' }}</p>
      </div>
    </div>
    <div class="border border-slate-200 rounded-lg overflow-hidden mb-4">
      <h3 class="report-card-heading bg-slate-100">Statement of accuracy</h3>
      <div class="p-4 text-sm leading-relaxed">
        <p>The inspector has reviewed the recorded details and confirms they reflect the inspection performed and observations made on the date shown in this report.</p>
        <p class="mt-3 font-semibold {{ $inspectionReport->accuracy_confirmed ? 'text-green-700' : 'text-red-700' }}">{{ $inspectionReport->accuracy_confirmed ? 'Statement confirmed' : 'Statement not confirmed' }}</p>
      </div>
    </div>
    <div class="border border-slate-200 rounded-lg overflow-hidden">
      <h3 class="report-card-heading bg-slate-100">Inspection declaration</h3>
      <div class="p-4 text-sm">
        <p>The inspector confirms this report records the assessment performed and the findings observed at that time.</p>
        <p class="mt-3 font-semibold {{ $inspectionReport->inspector_declaration ? 'text-green-700' : 'text-red-700' }}">{{ $inspectionReport->inspector_declaration ? 'Declaration confirmed' : 'Declaration not confirmed' }}</p>
      </div>
    </div>
    <p class="text-xs text-slate-500 mt-6">Filed by {{ $inspectionReport->inspector?->name ?? $inspectionReport->inspector_name }} · {{ $inspectionReport->created_at->format('d M Y, H:i') }} · Page 5 of 7</p>
  </section>

  <section class="report-page card border border-slate-200 min-h-[900px] !p-7 md:!p-10">
    <header class="border-b border-slate-200 pb-4 mb-5">
      <h2 class="text-xl font-black">DUBAI CAR CLINIC LIMITED</h2>
      <p class="font-bold">VEHICLE ACCEPTANCE DECLARATION &amp; DISCLAIMER</p>
      <p class="text-xs text-slate-500">Official Document for <a href="http://www.dubaicarclinic.com" class="underline">http://www.dubaicarclinic.com</a></p>
    </header>
    <div class="report-legal-card mb-5 text-sm leading-relaxed">
      <h3 class="report-legal-heading text-base mb-3">PART A: VEHICLE ACCEPTANCE DECLARATION</h3>
      <p class="mb-3">By proceeding with the vehicle or concluding any transaction in relation to the vehicle above, I/we (including my/our assigns, agents, legal or personal representatives, and successors) acknowledge, agree and declare, in favour of the Issuer, as follows:</p>
      <ol class="list-decimal pl-5 space-y-2">
        <li>I/we confirm that I/we have read, understood, and accepted this document, including all declarations, disclaimers, and limitations stated herein.</li>
        <li>I/we have fully reviewed the pre-purchase inspection report, and accept all issues, defects, conditions identified, and the risks associated with these findings and the vehicle.</li>
        <li>I/we assume full and sole responsibility for all present and future risks relating to the vehicle's condition, performance, functionality, and maintenance, whether or not identified in the report.</li>
        <li>I/we expressly waive and release the Issuer from any liability, claim, damage, cost, or loss arising from any error, omission, defect, or inaccuracy in the vehicle or in the inspection report, as well as any defect, deficiency, failure, or malfunction of the vehicle, whether existing, latent, patent, or arising in the future.</li>
        <li>I/we agree that any mechanical failure, breakdown, defect, or similar issue will not affect, release, reduce, void, delay, breach, or suspend my/our loan obligations, and shall not constitute a basis to void, delay or suspend any financial commitments or obligations owed to the Issuer.</li>
        <li>I/we confirm that I/we have had the opportunity to independently inspect and evaluate the vehicle and to make an informed decision. Customer physical inspection or his friends or relative can inspect any of our services at our office. By proceeding with this transaction, I/we acknowledge that all reliance on the inspection report is at my/our sole risk and hereby irrevocably waive any claim, relief, damage, liability or loss against the Issuer in connection with the vehicle's condition, performance, suitability, or the contents or accuracy of the report.</li>
      </ol>
    </div>
    <div class="report-legal-card text-sm leading-relaxed">
      <h3 class="report-disclaimer-heading text-base">PART B: OFFICIAL DISCLAIMER - PRE-PURCHASE INSPECTION REPORT</h3>
      <p class="font-bold mb-3">Please read this disclaimer very carefully. This is a binding document.</p>
      <p class="mb-2">This pre-purchase inspection report is a <b>limited visual and operational assessment</b> conducted solely for <b>vehicle financing-evaluation purposes</b>, and reflects the observable condition of the vehicle <b>at the time and place of inspection.</b></p>
      <p class="mb-2"><b>THIS REPORT IS NOT A WARRANTY, REPRESENTATION OR GUARANTEE</b> of the vehicle's present or future condition, mechanical, electrical or technical soundness, safety, reliability, performance, or value.</p>
      <p class="mb-2">The inspection <b>does not involve disassembly or invasive testing</b> of any component, including engine, transmission, suspension, chassis, or body panels.</p>
      <p class="mb-2">Consequently, this report <b>may not identify all defects, faults, intermittent issues, internal wear and tear, latent or patent defects</b> or similar conditions. The Issuer shall not be responsible or liable for any such defects or conditions, whether or not defects are identified in this report.</p>
      <p class="mb-2">The recipient agrees that this report is provided <b>solely as an informational tool</b> and does not establish any responsibility or liability for the Issuer for any defect, error, omission, inaccuracy, breakdown or failure of the vehicle.</p>
      <p class="mb-2">The Issuer makes <b>no representation, warranty, or assurance,</b> whether express or implied, that this report is complete, sufficient, or exhaustive for the buyer's decision-making, purchase, or financing considerations.</p>
      <p><b>"Issuer"</b> as used in this document refers to the entity issuing this report (<b>Dubai Car Clinic Limited</b>) and any institution providing financing for the purchase of the vehicle, jointly and severally.</p>
    </div>
    <p class="text-xs text-slate-500 mt-5">{{ $inspectionReport->reference }} · Page 6 of 7</p>
  </section>

  <section class="report-page card border border-slate-200 min-h-[900px] !p-7 md:!p-10">
    <div class="report-legal-card">
    <h2 class="report-legal-title text-xl font-black">PART C: MANDATORY OFFICIAL POLICIES FOR ALL TRANSACTIONS</h2>
    <ol class="list-decimal pl-5 space-y-3 text-sm leading-relaxed">
      <li><b>MANDATORY PHYSICAL INSPECTION:</b> Customer, his friends or relative must physically inspect any vehicle/service at our office (Mon-Fri 9AM-5PM) before payment. Videos and pictures are not enough.</li>
      <li><b>EVERY CAR MUST BE INSURED:</b> Comprehensive Insurance is MANDATORY for all financed cars, swapped cars, and cars under Service Now Pay Later before release.</li>
      <li><b>MAX KYC IS APPLIED:</b> Maximum Know-Your-Customer verification is mandatory for all Pay 40% &amp; Drive Home, Car Swap with Loan, and Service Now Pay Later customers.</li>
      <li><b>NO PERSONAL ACCOUNT PAYMENT:</b> No staff is authorized to collect money into personal account. All payments must go to <b>OFFICIAL COMPANY ACCOUNT ONLY.</b> Always call management to confirm: <b>09028002258.</b> Beware of scammers.</li>
      <li><b>FREE DIAGNOSIS + 1 YEAR WARRANTY:</b> FREE Comprehensive Diagnosis for all cars 2010-2027 + FREE A/C Diagnosis + 1 YEAR WARRANTY on repairs + 1 YEAR A/C WARRANTY on A/C repairs.</li>
    </ol>

    <div class="border-t border-slate-200 mt-6 pt-5">
      <h2 class="report-legal-title text-xl font-black">PART D: CUSTOMER ACCEPTANCE &amp; SIGNATURE</h2>
      <p class="text-sm mb-4">I confirm I have read, understood, and accepted the Vehicle Acceptance Declaration and Disclaimer above.</p>
      <div class="grid md:grid-cols-2 gap-x-6 gap-y-4 text-sm">
        <div><p class="font-semibold">Customer Full Name:</p><p class="border-b border-slate-400 min-h-8 py-1">{{ $inspectionReport->customer_acceptance_name ?: $inspectionReport->customer_name }}</p></div>
        <div><p class="font-semibold">Phone Number:</p><p class="border-b border-slate-400 min-h-8 py-1">{{ $inspectionReport->customer_phone ?: '' }}</p></div>
        <div><p class="font-semibold">Customer Signature / Thumbprint:</p><p class="border-b border-slate-400 min-h-8 py-1">{{ $inspectionReport->customer_signature ?: '' }}</p></div>
        <div><p class="font-semibold">Date:</p><p class="border-b border-slate-400 min-h-8 py-1">{{ $inspectionReport->inspection_date->format('d F Y') }}</p></div>
        <div><p class="font-semibold">Vehicle Details (Make/Model/Year/Chassis):</p><p class="border-b border-slate-400 min-h-8 py-1">{{ trim($inspectionReport->vehicle_make.' '.$inspectionReport->vehicle_model.' '.$inspectionReport->vehicle_year.' '.$inspectionReport->vin) }}</p></div>
        <div><p class="font-semibold">Sales / Inspection Officer:</p><p class="border-b border-slate-400 min-h-8 py-1">{{ $inspectionReport->inspector_name }}</p></div>
      </div>
      <div class="flex items-end justify-between gap-5 mt-5">
        <div class="text-xs"><b>For: DUBAI CAR CLINIC LIMITED - <a href="http://www.dubaicarclinic.com" class="underline">http://www.dubaicarclinic.com</a></b></div>
        <div class="w-36 h-20 border border-dashed border-slate-400 flex items-center justify-center text-xs text-slate-500">Official Stamp:</div>
      </div>
    </div>
    </div>
    <div class="text-center text-xs mt-5">
      <p class="font-bold">DUBAI CAR CLINIC LIMITED</p>
      <p class="italic">Your Trusted Car Plug - Drive With Confidence!</p>
      <p class="italic">We Sell, We Swap, We Fix, You Pay Small Small!</p>
      <p><a href="http://www.dubaicarclinic.com" class="underline">http://www.dubaicarclinic.com</a></p>
    </div>
    <p class="text-xs text-slate-500 mt-4">{{ $inspectionReport->reference }} · Page 7 of 7</p>
  </section>
</div>
@endsection
