<p>Hello,</p>

<p>Please find attached the vehicle inspection report for {{ $inspectionReport->customer_name }}.</p>

<p>
  <strong>Report:</strong> {{ $inspectionReport->reference }}<br>
  <strong>Vehicle:</strong> {{ $inspectionReport->vehicle_make }} {{ $inspectionReport->vehicle_model }}<br>
  <strong>Inspection date:</strong> {{ $inspectionReport->inspection_date->format('d M Y') }}
</p>

<p>Regards,<br>Dubai Car Clinic Limited</p>
