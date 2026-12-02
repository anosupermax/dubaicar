@extends('layouts.app')
@section('title', $payment->receipt_number)
@section('content')
@php $fmt = fn($k) => '₦'.number_format($k/100,2); @endphp
<h1 class="text-xl font-black mb-4">Payment {{ $payment->receipt_number }}</h1>
<div class="card mb-4 text-sm space-y-1">
<p>Reference: <b>{{ $payment->payment_reference }}</b> • Type: <b>{{ $payment->payment_type }}</b> • Method: <b>{{ $payment->payment_method }}</b></p>
<p>Amount: <b class="text-green-700">{{ $fmt($payment->amount_kobo) }}</b> • Date: {{ $payment->payment_date }} • Status: <b>{{ $payment->status }}</b></p>
<p>Customer: {{ $payment->customer->full_name ?? '—' }} • Job: {{ $payment->jobCard->job_card_number ?? '—' }}</p>
<p>Notes: {{ $payment->notes ?? '—' }}</p>
<div class="flex gap-2 pt-2"><a href="{{ route('payments.receipt',$payment) }}" class="btn bg-blue-600 text-white">🖨 Print Receipt</a><a href="{{ route('payments.edit',$payment) }}" class="btn bg-slate-900 text-white">Edit (reason required)</a></div>
</div>
@endsection
