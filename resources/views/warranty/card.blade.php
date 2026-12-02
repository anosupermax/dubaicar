<!DOCTYPE html><html><head><meta charset="UTF-8"><title>Warranty {{ $warranty->warranty_number }}</title><script src="https://cdn.tailwindcss.com"></script><style>@media print{.no-print{display:none}}</style></head>
<body class="bg-slate-100 p-4"><div class="max-w-xl mx-auto bg-white rounded-xl shadow p-8 text-center">
<img src="{{ asset('images/dcc-logo.png') }}" alt="Dubai Car Clinic logo" class="w-20 h-14 object-contain mx-auto"><p class="font-black text-lg">DUBAI CAR CLINIC LTD</p><p class="font-bold text-blue-700 tracking-widest mt-1">1 YEAR AC WARRANTY</p>
<div class="text-left text-sm mt-4 space-y-1">
<p>Warranty No: <b>{{ $warranty->warranty_number }}</b></p><p>Customer: <b>{{ $warranty->customer->full_name ?? '' }}</b></p>
<p>Vehicle: {{ $warranty->vehicle->make ?? '' }} {{ $warranty->vehicle->model ?? '' }}</p><p>Plate: <b>{{ $warranty->vehicle->plate_number ?? '' }}</b></p>
<p>Job Card: <b>{{ $warranty->jobCard->job_card_number ?? '' }}</b></p><p>Repair: {{ $warranty->repair_description }}</p>
<p>Start Date: <b>{{ $warranty->start_date }}</b> • Expiry Date: <b>{{ $warranty->expiry_date }}</b></p>
<p class="text-xs text-slate-500 mt-2">Terms & Conditions: {{ $warranty->terms }}</p>
<p class="text-xs mt-2">Verify: {{ route('warranty.verify', $warranty->warranty_number) }}</p>
</div>
<div class="no-print mt-6 flex gap-2 justify-center"><button onclick="window.print()" class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-bold">Print / PDF</button><a href="{{ route('warranty.show',$warranty) }}" class="bg-slate-200 px-4 py-2 rounded-lg text-sm font-bold">Back</a></div>
</div></body></html>
