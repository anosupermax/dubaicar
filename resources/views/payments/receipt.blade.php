<!DOCTYPE html><html><head><meta charset="UTF-8"><title>Receipt {{ $payment->receipt_number }}</title><script src="https://cdn.tailwindcss.com"></script>
<style>@media print{.no-print{display:none}}</style></head>
<body class="bg-slate-100 p-4">
<div class="max-w-xl mx-auto bg-white rounded-xl shadow p-8">
<div class="text-center border-b pb-4 mb-4"><img src="{{ asset('images/dcc-logo.png') }}" alt="Dubai Car Clinic logo" class="w-20 h-14 object-contain mx-auto"><p class="font-black text-lg">DUBAI CAR CLINIC LTD</p><p class="text-xs text-slate-500">ABUJA, NIGERIA</p><p class="font-bold mt-2 tracking-widest">PAYMENT RECEIPT</p></div>
<p class="text-sm">Receipt No: <b>{{ $payment->receipt_number }}</b><br>Date: <b>{{ $payment->payment_date }}</b></p>
<p class="text-sm mt-2">Customer: <b>{{ $payment->customer->full_name ?? '—' }}</b><br>Phone: {{ $payment->customer->phone ?? '—' }}</p>
<p class="text-sm mt-2">Vehicle: {{ $payment->jobCard->vehicle->make ?? '' }} {{ $payment->jobCard->vehicle->model ?? '' }}<br>Plate Number: <b>{{ $payment->jobCard->plate_number ?? '—' }}</b></p>
<p class="text-sm mt-2">Job Card: <b>{{ $payment->jobCard->job_card_number ?? '—' }}</b><br>Payment Type: <b>{{ $payment->payment_type }}</b></p>
<p class="text-2xl font-black mt-3">₦{{ number_format($payment->amount_kobo/100,2) }}</p>
<p class="text-sm mt-2">Payment Method: <b>{{ $payment->payment_method }}</b><br>Reference: <b>{{ $payment->payment_reference }}</b></p>
<p class="text-sm mt-4">Received By: {{ $payment->received_by }}<br><br>Thank you for choosing Dubai Car Clinic Ltd.</p>
<div class="no-print mt-6 flex gap-2"><button onclick="window.print()" class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-bold">Print / Save PDF</button><a href="{{ route('payments.show',$payment) }}" class="bg-slate-200 px-4 py-2 rounded-lg text-sm font-bold">Back</a></div>
</div></body></html>
