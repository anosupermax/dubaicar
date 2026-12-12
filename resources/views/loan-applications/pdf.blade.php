<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Loan Application {{ $application->reference }}</title>
<style>
  @page { size: A4; margin: 14mm 15mm 12mm; }
  * { box-sizing: border-box; }
  body { margin: 0; font-family: "DejaVu Sans", sans-serif; color: #171717; font-size: 9.5pt; line-height: 1.45; }
  .header { width: 100%; border-collapse: collapse; border-bottom: 2px solid #1e3a8a; padding-bottom: 3mm; }
  .header td { vertical-align: middle; padding-bottom: 3mm; }
  .header img { height: 16mm; width: auto; }
  .header .company { font-size: 15pt; font-weight: bold; color: #1e3a8a; }
  .header .doc-title { font-size: 10pt; color: #555; }
  .header .meta { text-align: right; font-size: 9pt; color: #555; }
  .header .meta strong { color: #171717; font-size: 10pt; }
  .status { display: inline-block; margin-top: 1.5mm; padding: 1mm 3mm; border-radius: 3mm; background: #e8eefc; color: #1e3a8a; font-weight: bold; font-size: 8.5pt; }
  h2.section { margin: 6mm 0 2mm; padding: 1.5mm 3mm; background: #1e3a8a; color: #fff; font-size: 10pt; }
  table.data { width: 100%; border-collapse: collapse; }
  table.data td { border: 1px solid #d8dce5; padding: 1.6mm 2.6mm; vertical-align: top; }
  table.data td.label { width: 30%; background: #f4f6fb; font-weight: bold; color: #444; font-size: 8.5pt; text-transform: uppercase; }
  table.data td.value { width: 70%; }
  table.docs { width: 100%; border-collapse: collapse; }
  table.docs th { background: #f4f6fb; border: 1px solid #d8dce5; padding: 1.6mm 2.6mm; text-align: left; font-size: 8.5pt; color: #444; }
  table.docs td { border: 1px solid #d8dce5; padding: 1.6mm 2.6mm; }
  .provided { color: #15803d; font-weight: bold; }
  .missing { color: #b91c1c; font-weight: bold; }
  .footer { position: fixed; bottom: -5mm; left: 0; right: 0; text-align: center; font-size: 7pt; color: #666; }
  .footer p { margin: 0; }
</style>
</head>
<body>
@php
  $money = fn ($value) => $value === null ? null : '₦' . number_format((float) $value, 2);
  $personal = [
    ['Full name', $application->full_name],
    ['Phone', $application->phone],
    ['Email', $application->email],
    ['Date of birth', $application->dob?->format('d F Y')],
    ['Marital status', $application->marital_status],
    ['NIN', $application->nin],
    ['BVN', $application->bvn],
    ['Applicant type', $application->applicant_type],
    ['Home address', $application->home_address],
    ['Office / business address', $application->office_address],
  ];
  $employment = [
    ['Employer / business', $application->employer_name],
    ['Job title / nature of business', $application->job_title],
    ['Net monthly income', $money($application->net_monthly_income)],
    ['Selected car', $application->car_interest],
    ['Selected car price', $application->loan_car_price_kobo === null ? null : '₦' . number_format($application->loan_car_price_kobo / 100, 2)],
  ];
  $kin = [
    ['Name', $application->next_of_kin_name],
    ['Phone', $application->next_of_kin_phone],
    ['Email', $application->next_of_kin_email],
    ['Relationship', $application->next_of_kin_relationship],
    ['Address', $application->next_of_kin_address],
  ];
  $documents = [
    'Passport photograph (optional)' => $application->passport_photo_path,
    'Government-issued ID / NIN slip' => $application->id_document_path,
    'Recent utility bill' => $application->utility_bill_path,
    '6-month personal statement' => $application->bank_statement_path,
  ];
  if ($application->applicant_type === 'Salary Earner') {
    $documents['Employment / offer letter'] = $application->employment_letter_path;
    $documents['Office ID card'] = $application->office_id_card_path;
    $documents['3-month pay slip'] = $application->pay_slip_path;
  } else {
    $documents['6-month business statement'] = $application->business_bank_statement_path;
    $documents['CAC certificate'] = $application->cac_certificate_path;
    $documents['CAC Form 2'] = $application->cac_form2_path;
    $documents['CAC Form 7'] = $application->cac_form7_path;
    if ($application->cac_documents_path) {
      $documents['Legacy CAC documents'] = $application->cac_documents_path;
    }
  }
@endphp

<table class="header">
  <tr>
    <td style="width:20mm;">
      @if($logoUrl)<img src="{{ $logoUrl }}" alt="Dubai Car Clinic logo">@endif
    </td>
    <td>
      <div class="company">Dubai Car Clinic Limited</div>
      <div class="doc-title">Car Loan Application</div>
    </td>
    <td class="meta">
      <strong>{{ $application->reference }}</strong><br>
      Submitted {{ $application->created_at->format('d F Y, g:i A') }}<br>
      <span class="status">{{ $application->status }}</span>
    </td>
  </tr>
</table>

<h2 class="section">Personal Information</h2>
<table class="data">
  @foreach($personal as $row)
  <tr>
    <td class="label">{{ $row[0] }}</td>
    <td class="value">{{ filled($row[1]) ? $row[1] : '—' }}</td>
  </tr>
  @endforeach
</table>

<h2 class="section">Employment / Business &amp; Car Interest</h2>
<table class="data">
  @foreach($employment as $row)
  <tr>
    <td class="label">{{ $row[0] }}</td>
    <td class="value">{{ filled($row[1]) ? $row[1] : '—' }}</td>
  </tr>
  @endforeach
</table>

<h2 class="section">Next of Kin</h2>
<table class="data">
  @foreach($kin as $row)
  <tr>
    <td class="label">{{ $row[0] }}</td>
    <td class="value">{{ filled($row[1]) ? $row[1] : '—' }}</td>
  </tr>
  @endforeach
</table>

<h2 class="section">Documents Submitted</h2>
<table class="docs">
  <thead>
    <tr><th>Document</th><th style="width:25%;">Status</th></tr>
  </thead>
  <tbody>
    @foreach($documents as $name => $path)
    <tr>
      <td>{{ $name }}</td>
      <td>
        @if($path)
          <span class="provided">Provided</span>
        @else
          <span class="missing">Not provided</span>
        @endif
      </td>
    </tr>
    @endforeach
  </tbody>
</table>

<div class="footer">
  <p>Car Loan Application · {{ $application->reference }}</p>
  <p>Generated {{ now()->format('l, F j, Y g:i A') }}</p>
</div>
</body>
</html>
