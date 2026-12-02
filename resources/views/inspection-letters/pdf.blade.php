<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>{{ $inspectionLetter->reference }}</title>
<style>
  @page { size: A4; margin: 14mm 15mm 11mm; }
  * { box-sizing: border-box; }
  body { margin: 0; font-family: "DejaVu Sans", sans-serif; color: #171717; font-size: 10pt; line-height: 1.4; }
  table.layout { width: 100%; border-collapse: collapse; }
  table.layout td { vertical-align: top; width: 50%; }
  .details { font-size: 11pt; line-height: 1.8; padding-right: 6mm; }
  .letter-brand { text-align: center; margin-bottom: 8mm; }
  .letter-brand img { height: 18mm; width: auto; }
  .letter-brand-name { position: relative; width: 100%; height: 11mm; margin-top: 2mm; }
  .brand-layer { position: absolute; top: 0; left: 0; right: 0; font-family: "DejaVu Sans", sans-serif; font-size: 22pt; font-weight: bold; line-height: 1; white-space: nowrap; }
  .brand-layer-4 { color: #1e3a8a; top: 1.6mm; left: 1.6mm; right: -1.6mm; }
  .brand-layer-3 { color: #1d4ed8; top: 1.2mm; left: 1.2mm; right: -1.2mm; }
  .brand-layer-2 { color: #2563eb; top: 0.8mm; left: 0.8mm; right: -0.8mm; }
  .brand-layer-1 { color: #3b82f6; top: 0.4mm; left: 0.4mm; right: -0.4mm; }
  .brand-layer-0 { color: #60a5fa; }
  .details p { margin: 0; }
  .customer-heading { margin-top: 8mm; font-size: 12pt; font-weight: bold; }
  .photo { height: 58mm; border: 1px solid #444; text-align: center; padding: 1mm; }
  .photo img { max-width: 100%; max-height: 56mm; }
  .copy { margin-top: 10mm; font-size: 10pt; line-height: 1.4; }
  .copy p { margin: 0 0 3mm; }
  .copy ol { margin: 0 0 3mm; padding-left: 6mm; }
  .copy li { margin-bottom: 1.5mm; }
  .signature { margin-top: 8mm; }
  .signature table { border-collapse: collapse; }
  .signature td { vertical-align: middle; padding-right: 4mm; }
  .signature img { width: 20mm; }
  .footer { position: fixed; bottom: -4mm; left: 0; right: 0; text-align: center; font-size: 7pt; color: #666; }
  .footer p { margin: 0; }
</style>
</head>
<body>
@include('inspection-letters.partials.brand', ['logoUrl' => $logoUrl])
<table class="layout">
  <tr>
    <td>
      <div class="details">
        <p><strong>Car Name:</strong> {{ $inspectionLetter->car_name }}</p>
        <p><strong>VIN:</strong> {{ $inspectionLetter->vin ?: '—' }}</p>
        <p><strong>Rating:</strong> {{ $inspectionLetter->rating }}</p>
        <p><strong>Car Price:</strong> ₦{{ number_format((float) $inspectionLetter->car_price, 2) }}</p>
        <p class="customer-heading">Customer Information</p>
        <p><strong>Name:</strong> {{ $inspectionLetter->customer_name }}</p>
        <p><strong>Phone:</strong> {{ $inspectionLetter->customer_phone }}</p>
        <p><strong>Email:</strong> {{ $inspectionLetter->customer_email ?: '—' }}</p>
      </div>
    </td>
    <td>
      <div class="photo">
        @if($carPhotoPath)
          <img src="{{ $carPhotoPath }}" alt="Picture of {{ $inspectionLetter->car_name }}">
        @endif
      </div>
    </td>
  </tr>
</table>

<div class="copy">
  <p><strong>Good afternoon Sir/Ma,</strong></p>
  <p>We have received your application for <strong>PAY 40% &amp; DRIVE YOUR CAR HOME</strong> under our <strong>flexible financing plan.</strong></p>
  <p>For us to continue with this application, kindly press the ACCEPT button on your email or WhatsApp message to proceed with your application.</p>
  <p><strong>PLEASE NOTE:</strong></p>
  <ol>
    <li><strong>MAX KYC VERIFICATION:</strong> Your application will now go through MAX KYC verification. This will take <strong>1-2 weeks.</strong></li>
    <li><strong>NO PAYMENT NOW:</strong> Do not make any payment until verification for affordability and credibility is complete and has been officially approved.</li>
    <li><strong>MANDATORY PHYSICAL INSPECTION:</strong> After approval, you or your trusted person (friend/relative) MUST come for physical car inspection (Mon-Fri 9AM-5PM).</li>
    <li><strong>OFFICIAL ACCOUNT ONLY:</strong> All payments after approval must be made to our OFFICIAL COMPANY ACCOUNT ONLY. No staff is authorized to collect money into a personal account.</li>
  </ol>
  <p>Once you press ACCEPT, our verification team will contact you.</p>
  <p>Thank you for choosing Dubai Car Clinic Limited.</p>

  <div class="signature">
    <table>
      <tr>
        @if($logoUrl)
          <td><img src="{{ $logoUrl }}" alt="Dubai Car Clinic logo"></td>
        @endif
        <td><strong>Best Regards,<br>Management<br>Dubai Car Clinic Limited</strong></td>
      </tr>
    </table>
  </div>
</div>

<div class="footer">
  <p>Car Inspection Letter</p>
  <p>{{ $inspectionLetter->created_at->format('l, F j, Y g:i:s A') }}</p>
</div>
</body>
</html>
