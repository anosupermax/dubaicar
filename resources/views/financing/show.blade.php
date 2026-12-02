@extends('layouts.app')
@section('title', $financing->agreement_number)
@section('content')
@php $fmt = fn($k) => '₦'.number_format($k/100,2); @endphp
<div class="flex items-center gap-2 mb-4 flex-wrap"><h1 class="text-xl font-black">{{ $financing->agreement_number }}</h1><span class="badge bg-blue-100 text-blue-700">{{ $financing->status }}</span>
<span class="ml-auto flex gap-2">@if(in_array($financing->status,['Pending Approval']))<form method="POST" action="{{ route('financing.approve',$financing) }}" class="flex gap-2">@csrf<input name="reason" class="input !w-44" placeholder="Reason/notes"><button name="decision" value="Approved" class="btn bg-green-600 text-white">Approve</button><button name="decision" value="Rejected" class="btn bg-red-600 text-white">Reject</button></form>@endif</span></div>
<div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-4">
<div class="card"><p class="text-xs text-slate-500">Total Cost</p><p class="font-black">{{ $fmt($financing->total_cost_kobo) }}</p></div>
<div class="card"><p class="text-xs text-slate-500">60% Deposit</p><p class="font-black text-green-700">{{ $fmt($financing->deposit_kobo) }}</p></div>
<div class="card"><p class="text-xs text-slate-500">40% Balance</p><p class="font-black text-amber-600">{{ $fmt($financing->balance_kobo) }}</p></div>
<div class="card"><p class="text-xs text-slate-500">Monthly</p><p class="font-black">{{ $fmt($financing->monthly_amount_kobo) }}</p></div>
</div>
<div class="card mb-4"><p class="text-sm">Customer: <b>{{ $financing->customer->full_name ?? '' }}</b> ({{ $financing->customer->phone ?? '' }}) • Vehicle: <b>{{ $financing->vehicle->plate_number ?? '' }}</b> {{ $financing->vehicle->make ?? '' }} {{ $financing->vehicle->model ?? '' }} • Start: {{ $financing->start_date }} • Guarantor: {{ $financing->guarantor_name ?? '—' }}</p></div>
<div class="card"><div class="flex items-center mb-2"><p class="font-bold">12-Month Repayment Schedule</p><a href="{{ route('payments.create',['financing_agreement_id'=>$financing->id,'customer_id'=>$financing->customer_id,'payment_type'=>'40% Balance']) }}" class="btn bg-green-600 text-white ml-auto">+ Record Payment</a></div>
<div class="overflow-x-auto"><table class="tbl w-full min-w-[640px]"><tr><th>#</th><th>Due Date</th><th>Amount</th><th>Paid</th><th>Status</th><th></th></tr>
@foreach($financing->schedules as $s)<tr><td>{{ $s->installment_number }}</td><td>{{ $s->due_date->format('d M Y') }}</td><td>{{ $fmt($s->amount_kobo) }}</td><td>{{ $fmt($s->amount_paid_kobo) }}</td>
<td><span class="badge {{ $s->status=='Paid'?'bg-green-100 text-green-700':($s->status=='Overdue'?'bg-red-100 text-red-700':($s->status=='Partially Paid'?'bg-amber-100 text-amber-800':'bg-slate-100 text-slate-600')) }}">{{ $s->status }}</span></td>
<td>@if(!in_array($s->status,['Paid','Waived','Cancelled']))<a href="{{ route('payments.create',['payment_schedule_id'=>$s->id,'financing_agreement_id'=>$financing->id,'customer_id'=>$financing->customer_id,'payment_type'=>'40% Balance']) }}" class="text-blue-700 font-semibold">Pay →</a>@endif</td></tr>@endforeach
</table></div></div>
@endsection
