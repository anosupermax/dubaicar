<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <style>
    @page { size: A4; margin: 11mm; }
    * { box-sizing: border-box; }
    body { margin: 0; color: #344363; font-family: DejaVu Sans, sans-serif; font-size: 9pt; line-height: 1.35; }
    h1,h2,h3,h4,p { margin: 0; }
    h1 { font-size: 21pt; line-height: 1.15; }
    h2 { font-size: 17pt; margin-bottom: 5mm; }
    h3 { font-size: 10pt; }
    p { margin-bottom: 2mm; }
    .page { page-break-after: always; }
    .page:last-child { page-break-after: auto; }
    .muted { color: #758097; }
    .small { font-size: 7.5pt; }
    .tiny { font-size: 6.5pt; }
    .brand { display: table; width: 100%; padding-bottom: 4mm; border-bottom: 1px solid #dfe3ed; margin-bottom: 4mm; }
    .brand > div { display: table-cell; vertical-align: middle; }
    .brand .brand-logo { width: 18mm; }
    .brand-logo img { width: 16mm; max-height: 16mm; }
    .brand .brand-reference { width: 40mm; text-align: right; }
    .brand-name { font-size: 17pt; font-weight: bold; }
    .section-title { padding: 2.5mm 3mm; background: #eef0fc; font-weight: bold; font-size: 8pt; text-transform: uppercase; }
    .card { border: 1px solid #e4e7ef; border-radius: 2mm; overflow: hidden; background: #fff; }
    .card-body { padding: 3mm; }
    .two-col,.three-col { width: 100%; border-collapse: separate; border-spacing: 3mm 0; table-layout: fixed; }
    .two-col > tbody > tr > td,.three-col > tbody > tr > td { width: 50%; vertical-align: top; }
    .three-col > tbody > tr > td { width: 33.333%; }
    .facts { width: 100%; border-collapse: collapse; }
    .facts th,.facts td { border-top: 1px solid #edf0f5; padding: 1.6mm 2mm; text-align: left; vertical-align: top; }
    .facts th { width: 38%; font-weight: normal; }
    .history { width: 100%; border-collapse: collapse; }
    .history td { border-top: 1px solid #e4e7ef; padding: 1.8mm 2mm; vertical-align: top; }
    .history td:last-child { text-align: right; font-weight: bold; text-transform: capitalize; }
    .check-section { margin-bottom: 3mm; }
    .check-item { padding: 1.6mm 2mm; border-top: 1px solid #edf0f5; }
    .status { display: inline-block; width: 5mm; height: 5mm; line-height: 5mm; text-align: center; border-radius: 50%; font-weight: bold; margin-right: 1mm; }
    .pass { color: #17834f; background: #d6f7e6; }
    .issue { color: #bb4b58; background: #fbe0e2; }
    .neutral { color: #69748a; background: #e8ebf2; }
    .status-row { display: table; width: 100%; }
    .status-row span { display: table-cell; vertical-align: middle; }
    .status-row .notes { display: block; padding: 1mm 0 0 7mm; color: #758097; font-size: 7pt; }
    .quality { color: #e36b1d; font-weight: bold; font-size: 12pt; }
    .stars { color: #f2a521; font-size: 13pt; }
    .vehicle-photo { width: 100%; height: 43mm; object-fit: cover; }
    .photo-grid { width: 100%; border-collapse: separate; border-spacing: 2mm; table-layout: fixed; }
    .photo-grid td { width: 33.333%; vertical-align: top; padding: 1mm; border: 1px solid #e4e7ef; }
    .photo-grid img { width: 100%; height: 34mm; object-fit: cover; }
    .issue-grid { width: 100%; border-collapse: separate; border-spacing: 2mm; table-layout: fixed; }
    .issue-grid td { width: 50%; vertical-align: top; padding: 1mm; border: 1px solid #e4e7ef; }
    .issue-grid img { width: 100%; height: 39mm; object-fit: cover; }
    .caption { padding: 1.5mm; font-size: 7pt; white-space: pre-line; }
    .legal-card { border: 1px solid #e4e7ef; padding: 4mm; margin-bottom: 4mm; }
    .legal-heading { background: #eef0fc; font-weight: bold; padding: 2.5mm 3mm; margin: -4mm -4mm 3mm; }
    .disclaimer-heading { background: #344363; color: white; font-weight: bold; padding: 2.5mm 3mm; margin: -4mm -4mm 3mm; }
    .legal-disclaimer .legal-card { padding: 3mm; margin-bottom: 2mm; }
    .legal-disclaimer .legal-heading,.legal-disclaimer .disclaimer-heading { margin: -3mm -3mm 2mm; }
    ol { margin: 2mm 0 0; padding-left: 6mm; }
    li { margin-bottom: 1.6mm; }
    .legal { font-size: 8pt; line-height: 1.35; }
    .signature-grid { width: 100%; border-collapse: separate; border-spacing: 3mm 2mm; table-layout: fixed; }
    .signature-grid td { width: 50%; vertical-align: top; }
    .signature-line { border-bottom: 1px solid #9aa3b5; min-height: 8mm; padding: 1mm 0; }
    .footer { margin-top: 4mm; color: #758097; font-size: 7pt; }
    .center { text-align: center; }
    .right { text-align: right; }
    .nowrap { white-space: nowrap; }
  </style>
</head>
<body>
  @php
    $historyColumns = array_chunk(\App\Models\InspectionReport::HISTORY_ITEMS, (int) ceil(count(\App\Models\InspectionReport::HISTORY_ITEMS) / 2), true);
    $checklistSections = \App\Models\InspectionReport::CHECKLIST_SECTIONS;
    $checklistColumns = [
      array_intersect_key($checklistSections, array_flip(['exterior', 'interior'])),
      array_intersect_key($checklistSections, array_flip(['engine', 'electrical', 'comfort'])),
    ];
    $photoRows = array_chunk($photos, 3);
    $issuePhotoRows = array_chunk($issuePhotos, 2);
  @endphp

  <section class="page">
    <div class="brand">
      <div class="brand-logo">@if($logoUrl)<img src="{{ $logoUrl }}" alt="Dubai Car Clinic logo">@endif</div>
      <div><h1>Dubai Car Clinic Limited</h1><p class="muted">Pre-Purchase Vehicle Inspection Report</p></div>
      <div class="brand-reference"><b>{{ $inspectionReport->reference }}</b><br><span class="muted small">Official inspection record</span></div>
    </div>
    <p class="muted">This report documents the observable physical and operational condition of the vehicle at the time and place of inspection. It is prepared solely for vehicle-financing evaluation.</p>
    <p class="small"><b>Customer:</b> {{ $inspectionReport->customer_name }} · {{ $inspectionReport->customer_phone ?: 'Phone not recorded' }}</p>
    <table class="two-col">
      <tr>
        <td>
          <div class="card card-body">
            <p class="muted small">Inspection date</p><p><b>{{ $inspectionReport->inspection_date->format('d F Y · H:i') }}</b></p>
            <p class="muted small">Powertrain</p><p><b>{{ $inspectionReport->powertrain ?: 'Not recorded' }}</b></p>
            <p class="muted small">Vehicle quality rating</p><p class="quality">{{ $inspectionReport->quality_label }}</p>
            <p><span class="stars">{{ str_repeat('★', (int) round((float) $inspectionReport->quality_rating)) }}{{ str_repeat('☆', max(0, 5 - (int) round((float) $inspectionReport->quality_rating))) }}</span> {{ number_format((float) $inspectionReport->quality_rating, 1) }} / 5</p>
            <p class="muted small">Final recommendation</p><p><b>{{ $inspectionReport->recommendation }}</b></p>
          </div>
        </td>
        <td>
          <div class="card">
            <div class="section-title">Vehicle inspected</div>
            @if($coverPhotoPath)
              <img src="{{ $coverPhotoPath }}" alt="Main vehicle cover photo" class="vehicle-photo">
            @elseif($photos)
              <img src="{{ $photos[0]['path'] }}" alt="Vehicle inspection photo" class="vehicle-photo">
            @else
              <div class="vehicle-photo center muted">No vehicle photo recorded</div>
            @endif
            <table class="facts">
              @foreach(['Name' => trim($inspectionReport->vehicle_make.' '.$inspectionReport->vehicle_model), 'VIN' => $inspectionReport->vin, 'Trim' => $inspectionReport->vehicle_trim, 'Year' => $inspectionReport->vehicle_year, 'Mileage' => $inspectionReport->mileage, 'Transmission' => $inspectionReport->transmission, 'Condition' => $inspectionReport->vehicle_condition, 'Plate number' => $inspectionReport->plate_number] as $label => $value)
                <tr><th>{{ $label }}</th><td><b>{{ $value ?: '—' }}</b></td></tr>
              @endforeach
            </table>
          </div>
        </td>
      </tr>
    </table>
    <div class="card">
      <div class="section-title">Vehicle history</div>
      <table class="two-col history">
        <tr>
          @foreach($historyColumns as $column)
            <td>
              @foreach($column as $key => $label)
                @php($historyStatus = $inspectionReport->vehicle_history[$key] ?? 'unknown')
                <table class="history"><tr><td>{{ $label }}</td><td>{{ $historyStatus === 'unknown' ? 'Unknown / not verified' : $historyStatus }}</td></tr></table>
              @endforeach
            </td>
          @endforeach
        </tr>
      </table>
    </div>
    <p class="footer">{{ $inspectionReport->reference }} · Page 1 of 7</p>
  </section>

  <section class="page">
    <h2>Inspection Summary</h2>
    <table class="two-col">
      <tr>
        @foreach($checklistColumns as $column)
          <td>
            @foreach($column as $section => $definition)
              <div class="card check-section">
                <div class="section-title">{{ $definition['label'] }}</div>
                @foreach($definition['items'] as $key => $label)
                  @php($check = $inspectionReport->checklist[$section][$key] ?? [])
                  @php($status = $check['status'] ?? 'not_checked')
                  <div class="check-item">
                    <div class="status-row">
                      <span class="status {{ $status === 'pass' ? 'pass' : ($status === 'issue' ? 'issue' : 'neutral') }}">{{ $status === 'pass' ? '✓' : ($status === 'issue' ? '!' : '–') }}</span>
                      <span><b>{{ $label }}</b></span>
                    </div>
                    @if(!empty($check['notes']))<span class="notes">{{ $check['notes'] }}</span>@endif
                  </div>
                @endforeach
              </div>
            @endforeach
          </td>
        @endforeach
      </tr>
    </table>
    <p class="footer">{{ $inspectionReport->reference }} · Page 2 of 7</p>
  </section>

  <section class="page">
    <h2>Diagnostics and identified issues</h2>
    @if($inspectionReport->obd_report_url)
      <div class="card card-body" style="background:#344363;color:#fff;margin-bottom:4mm"><b>OBD report</b><br>{{ $inspectionReport->obd_report_url }}</div>
    @endif
    <div class="card" style="margin-bottom:4mm">
      <div class="section-title">Key issues identified</div>
      <div class="card-body" style="white-space:pre-line">{{ $inspectionReport->key_issues ?: 'No specific issue notes were recorded.' }}</div>
      @if($issuePhotos)
        <div class="card-body">
          <h3>Issue photos and matching write-ups</h3>
          <table class="issue-grid">
            @foreach($issuePhotoRows as $row)
              <tr>
                @foreach($row as $photo)
                  <td>
                    @if($photo['path'])<img src="{{ $photo['path'] }}" alt="Key issue photo">@endif
                    <p class="caption">{{ $photo['caption'] ?: 'No issue write-up added for this photo.' }}</p>
                  </td>
                @endforeach
                @if(count($row) === 1)<td></td>@endif
              </tr>
            @endforeach
          </table>
        </div>
      @endif
    </div>
    <table class="two-col">
      <tr>
        <td><div class="card">
          <div class="section-title">Accessories inspection</div>
          @foreach(\App\Models\InspectionReport::ACCESSORY_ITEMS as $key => $label)
            <table class="facts"><tr><th>{{ $label }}</th><td><b>{{ str_replace('_',' ',$inspectionReport->accessories[$key] ?? 'not_checked') }}</b></td></tr></table>
          @endforeach
        </div></td>
        <td><div class="card">
          <div class="section-title">Fluid levels</div>
          @foreach(\App\Models\InspectionReport::FLUID_ITEMS as $key => $label)
            <table class="facts"><tr><th>{{ $label }}</th><td><b>{{ str_replace('_',' ',$inspectionReport->fluid_levels[$key] ?? 'not_checked') }}</b></td></tr></table>
          @endforeach
        </div></td>
      </tr>
    </table>
    <p class="footer">{{ $inspectionReport->reference }} · Page 3 of 7</p>
  </section>

  <section class="page">
    <h2>General Images</h2>
    <p class="muted">General vehicle photos with their matching captions.</p>
    @if($photos)
      <table class="photo-grid">
        @foreach($photoRows as $row)
          <tr>
            @foreach($row as $photo)
              <td>
                @if($photo['path'])<img src="{{ $photo['path'] }}" alt="Inspection photo">@endif
                <p class="caption">{{ $photo['caption'] ?: 'No write-up added for this photo.' }}</p>
              </td>
            @endforeach
            @while(count($row) < 3)
              <td></td>
              @php($row[] = null)
            @endwhile
          </tr>
        @endforeach
      </table>
    @else
      <div class="card card-body center muted" style="margin-top:8mm">No photos were attached to this inspection.</div>
    @endif
    <p class="footer">{{ $inspectionReport->reference }} · Page 4 of 7</p>
  </section>

  <section class="page">
    <h2>Inspector name and signature</h2>
    <div class="card card-body" style="margin-bottom:4mm">
      <p class="muted small">Inspector</p><p><b style="font-size:13pt">{{ $inspectionReport->inspector_name }}</b></p>
      <p class="muted">Signature / reference: {{ $inspectionReport->inspector_signature ?: 'Not provided' }}</p>
    </div>
    <div class="card" style="margin-bottom:4mm">
      <div class="section-title">Independence declaration</div>
      <div class="card-body"><p>The inspector confirms they have no financial interest in this vehicle transaction and no known conflict affecting this assessment.</p><b>{{ $inspectionReport->independence_confirmed ? 'Declaration confirmed' : 'Declaration not confirmed' }}</b></div>
    </div>
    <div class="card" style="margin-bottom:4mm">
      <div class="section-title">Statement of accuracy</div>
      <div class="card-body"><p>The inspector has reviewed the recorded details and confirms they reflect the inspection performed and observations made on the date shown in this report.</p><b>{{ $inspectionReport->accuracy_confirmed ? 'Statement confirmed' : 'Statement not confirmed' }}</b></div>
    </div>
    <div class="card">
      <div class="section-title">Inspection declaration</div>
      <div class="card-body"><p>The inspector confirms this report records the assessment performed and the findings observed at that time.</p><b>{{ $inspectionReport->inspector_declaration ? 'Declaration confirmed' : 'Declaration not confirmed' }}</b></div>
    </div>
    <p class="footer">Filed by {{ $inspectionReport->inspector?->name ?? $inspectionReport->inspector_name }} · {{ $inspectionReport->created_at->format('d M Y, H:i') }} · Page 5 of 7</p>
  </section>

  <section class="page legal legal-disclaimer">
    <div class="legal-card">
      <h2 style="font-size:15pt;margin-bottom:1mm">DUBAI CAR CLINIC LIMITED</h2>
      <h3>VEHICLE ACCEPTANCE DECLARATION &amp; DISCLAIMER</h3>
      <p class="muted small">Official Document for http://www.dubaicarclinic.com</p>
    </div>
    <div class="legal-card">
      <div class="legal-heading">PART A: VEHICLE ACCEPTANCE DECLARATION</div>
      <p>By proceeding with the vehicle or concluding any transaction in relation to the vehicle above, I/we (including my/our assigns, agents, legal or personal representatives, and successors) acknowledge, agree and declare, in favour of the Issuer, as follows:</p>
      <ol>
        <li>I/we confirm that I/we have read, understood, and accepted this document, including all declarations, disclaimers, and limitations stated herein.</li>
        <li>I/we have fully reviewed the pre-purchase inspection report, and accept all issues, defects, conditions identified, and the risks associated with these findings and the vehicle.</li>
        <li>I/we assume full and sole responsibility for all present and future risks relating to the vehicle's condition, performance, functionality, and maintenance, whether or not identified in the report.</li>
        <li>I/we expressly waive and release the Issuer from any liability, claim, damage, cost, or loss arising from any error, omission, defect, or inaccuracy in the vehicle or in the inspection report, as well as any defect, deficiency, failure, or malfunction of the vehicle, whether existing, latent, patent, or arising in the future.</li>
        <li>I/we agree that any mechanical failure, breakdown, defect, or similar issue will not affect, release, reduce, void, delay, breach, or suspend my/our loan obligations, and shall not constitute a basis to void, delay or suspend any financial commitments or obligations owed to the Issuer.</li>
        <li>I/we confirm that I/we have had the opportunity to independently inspect and evaluate the vehicle and to make an informed decision. Customer physical inspection or his friends or relative can inspect any of our services at our office. By proceeding with this transaction, I/we acknowledge that all reliance on the inspection report is at my/our sole risk and hereby irrevocably waive any claim, relief, damage, liability or loss against the Issuer in connection with the vehicle's condition, performance, suitability, or the contents or accuracy of the report.</li>
      </ol>
    </div>
    <div class="legal-card">
      <div class="disclaimer-heading">PART B: OFFICIAL DISCLAIMER - PRE-PURCHASE INSPECTION REPORT</div>
      <p><b>Please read this disclaimer very carefully. This is a binding document.</b></p>
      <p>This pre-purchase inspection report is a <b>limited visual and operational assessment</b> conducted solely for <b>vehicle financing-evaluation purposes</b>, and reflects the observable condition of the vehicle <b>at the time and place of inspection.</b></p>
      <p><b>THIS REPORT IS NOT A WARRANTY, REPRESENTATION OR GUARANTEE</b> of the vehicle's present or future condition, mechanical, electrical or technical soundness, safety, reliability, performance, or value.</p>
      <p>The inspection <b>does not involve disassembly or invasive testing</b> of any component, including engine, transmission, suspension, chassis, or body panels.</p>
      <p>Consequently, this report <b>may not identify all defects, faults, intermittent issues, internal wear and tear, latent or patent defects</b> or similar conditions. The Issuer shall not be responsible or liable for any such defects or conditions, whether or not defects are identified in this report.</p>
      <p>The recipient agrees that this report is provided <b>solely as an informational tool</b> and does not establish any responsibility or liability for the Issuer for any defect, error, omission, inaccuracy, breakdown or failure of the vehicle.</p>
      <p>The Issuer makes <b>no representation, warranty, or assurance,</b> whether express or implied, that this report is complete, sufficient, or exhaustive for the buyer's decision-making, purchase, or financing considerations.</p>
      <p><b>"Issuer"</b> as used in this document refers to the entity issuing this report (<b>Dubai Car Clinic Limited</b>) and any institution providing financing for the purchase of the vehicle, jointly and severally.</p>
    </div>
    <p class="footer">{{ $inspectionReport->reference }} · Page 6 of 7</p>
  </section>

  <section class="page legal">
    <div class="legal-card">
      <div class="legal-heading">PART C: MANDATORY OFFICIAL POLICIES FOR ALL TRANSACTIONS</div>
      <ol>
        <li><b>MANDATORY PHYSICAL INSPECTION:</b> Customer, his friends or relative must physically inspect any vehicle/service at our office (Mon-Fri 9AM-5PM) before payment. Videos and pictures are not enough.</li>
        <li><b>EVERY CAR MUST BE INSURED:</b> Comprehensive Insurance is MANDATORY for all financed cars, swapped cars, and cars under Service Now Pay Later before release.</li>
        <li><b>MAX KYC IS APPLIED:</b> Maximum Know-Your-Customer verification is mandatory for all Pay 40% &amp; Drive Home, Car Swap with Loan, and Service Now Pay Later customers.</li>
        <li><b>NO PERSONAL ACCOUNT PAYMENT:</b> No staff is authorized to collect money into personal account. All payments must go to <b>OFFICIAL COMPANY ACCOUNT ONLY.</b> Always call management to confirm: <b>09028002258.</b> Beware of scammers.</li>
        <li><b>FREE DIAGNOSIS + 1 YEAR WARRANTY:</b> FREE Comprehensive Diagnosis for all cars 2010-2027 + FREE A/C Diagnosis + 1 YEAR WARRANTY on repairs + 1 YEAR A/C WARRANTY on A/C repairs.</li>
      </ol>
      <hr>
      <div class="legal-heading">PART D: CUSTOMER ACCEPTANCE &amp; SIGNATURE</div>
      <p>I confirm I have read, understood, and accepted the Vehicle Acceptance Declaration and Disclaimer above.</p>
      <table class="signature-grid">
        <tr>
          <td><b>Customer Full Name:</b><div class="signature-line">{{ $inspectionReport->customer_acceptance_name ?: $inspectionReport->customer_name }}</div></td>
          <td><b>Phone Number:</b><div class="signature-line">{{ $inspectionReport->customer_phone }}</div></td>
        </tr>
        <tr>
          <td><b>Customer Signature / Thumbprint:</b><div class="signature-line">{{ $inspectionReport->customer_signature }}</div></td>
          <td><b>Date:</b><div class="signature-line">{{ $inspectionReport->inspection_date->format('d F Y') }}</div></td>
        </tr>
        <tr>
          <td><b>Vehicle Details (Make/Model/Year/Chassis):</b><div class="signature-line">{{ trim($inspectionReport->vehicle_make.' '.$inspectionReport->vehicle_model.' '.$inspectionReport->vehicle_year.' '.$inspectionReport->vin) }}</div></td>
          <td><b>Sales / Inspection Officer:</b><div class="signature-line">{{ $inspectionReport->inspector_name }}</div></td>
        </tr>
      </table>
      <table style="width:100%;margin-top:4mm"><tr>
        <td style="width:65%;vertical-align:bottom"><b>For: DUBAI CAR CLINIC LIMITED - http://www.dubaicarclinic.com</b></td>
        <td style="width:35%;height:20mm;border:1px dashed #9aa3b5;text-align:center;vertical-align:middle" class="muted">Official Stamp:</td>
      </tr></table>
    </div>
    <div class="center" style="margin-top:5mm">
      <p><b>DUBAI CAR CLINIC LIMITED</b></p>
      <p><i>Your Trusted Car Plug - Drive With Confidence!</i></p>
      <p><i>We Sell, We Swap, We Fix, You Pay Small Small!</i></p>
      <p>http://www.dubaicarclinic.com</p>
    </div>
    <p class="footer">{{ $inspectionReport->reference }} · Page 7 of 7</p>
  </section>
</body>
</html>
