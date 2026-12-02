@extends('layouts.app')
@section('title', $customer->full_name)
@section('content')
@php $fmt = fn($k) => '₦'.number_format($k/100,2); @endphp
<div class="flex items-center gap-3 mb-4"><h1 class="text-xl font-black">{{ $customer->full_name }}</h1><a href="{{ route('customers.edit',$customer) }}" class="btn bg-slate-900 text-white ml-auto">Edit</a><a href="{{ route('vehicles.create',['customer_id'=>$customer->id]) }}" class="btn bg-blue-600 text-white">+ Vehicle</a></div>
<div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-4">
  <div class="card"><p class="text-xs text-slate-500">Vehicles</p><p class="text-xl font-black">{{ $customer->vehicles->count() }}</p></div>
  <div class="card"><p class="text-xs text-slate-500">Jobs</p><p class="text-xl font-black">{{ $customer->jobCards->count() }}</p></div>
  <div class="card"><p class="text-xs text-slate-500">Total Paid</p><p class="text-xl font-black text-green-700">{{ $fmt($totalPaid) }}</p></div>
  <div class="card"><p class="text-xs text-slate-500">Outstanding 40%</p><p class="text-xl font-black text-amber-600">{{ $fmt($outstanding) }}</p></div>
</div>
<div class="grid md:grid-cols-2 gap-4">
<div class="card"><p class="font-bold mb-2">Contact & ID</p>
<p class="text-sm">📞 {{ $customer->phone }}<br>✉️ {{ $customer->email ?? '—' }}<br>📍 {{ $customer->address ?? '—' }}, {{ $customer->lga ?? '' }} {{ $customer->state ?? '' }}<br>🪪 {{ $customer->id_type ?? '—' }}: {{ $customer->id_number ?? '—' }}<br>👤 Guarantor: {{ $customer->guarantor_name ?? '—' }} ({{ $customer->guarantor_phone ?? '—' }})</p>
<div class="flex flex-wrap gap-2 mt-3">
@if($customer->id_document_path)<a href="{{ route('customers.document',[$customer,'id_document_path']) }}" class="btn bg-slate-100 text-xs">ID Document</a>@endif
@if($customer->proof_of_address_path)<a href="{{ route('customers.document',[$customer,'proof_of_address_path']) }}" class="btn bg-slate-100 text-xs">Proof of Address</a>@endif
@if($customer->guarantor_id_path)<a href="{{ route('customers.document',[$customer,'guarantor_id_path']) }}" class="btn bg-slate-100 text-xs">Guarantor ID</a>@endif
</div></div>
<div class="card"><p class="font-bold mb-2">Activity Timeline</p>
@forelse($customer->jobCards as $j)<p class="text-sm py-1.5 border-t">🧾 <a class="text-blue-700 font-semibold" href="{{ route('jobs.show',$j) }}">{{ $j->job_card_number }}</a> — {{ $j->status }} <span class="text-slate-400">{{ $j->date_in }}</span></p>@empty<p class="text-sm text-slate-500">No job history yet.</p>@endforelse
@forelse($customer->payments as $p)<p class="text-sm py-1.5 border-t">💳 {{ $p->payment_type }} — {{ $fmt($p->amount_kobo) }} <span class="text-slate-400">{{ $p->payment_date }}</span></p>@endforelse
</div>
</div>
<div class="card mt-4"><p class="font-bold mb-2">Vehicles</p>
@forelse($customer->vehicles as $v)<p class="text-sm py-1 border-t"><a class="text-blue-700 font-semibold" href="{{ route('vehicles.show',$v) }}">{{ $v->plate_number }}</a> — {{ $v->make }} {{ $v->model }} ({{ $v->year }})</p>@empty<p class="text-sm text-slate-500">No vehicles registered.</p>@endforelse</div>
@endsection
