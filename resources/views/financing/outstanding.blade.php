@extends('layouts.app')
@section('title','Outstanding 40%')
@section('content')
<h1 class="text-xl font-black mb-4">⚠️ Outstanding 40% Balances</h1>
<div class="card !p-0 overflow-x-auto"><table class="tbl w-full min-w-[760px]">
<tr><th>Due</th><th>Customer</th><th>Agreement</th><th>#</th><th>Amount</th><th>Paid</th><th>Balance</th><th>Status</th></tr>
@forelse($schedules as $s)<tr><td>{{ $s->due_date->format('d M Y') }}</td><td>{{ $s->agreement->customer->full_name ?? '' }}</td><td class="text-xs">{{ $s->agreement->agreement_number ?? '' }}</td><td>{{ $s->installment_number }}</td><td>₦{{ number_format($s->amount_kobo/100,2) }}</td><td>₦{{ number_format($s->amount_paid_kobo/100,2) }}</td><td class="font-bold text-red-600">₦{{ number_format(($s->amount_kobo-$s->amount_paid_kobo)/100,2) }}</td><td><span class="badge {{ $s->status=='Overdue'?'bg-red-100 text-red-700':'bg-amber-100 text-amber-800' }}">{{ $s->status }}</span></td></tr>
@empty<tr><td colspan="8" class="text-center text-slate-500 py-6">Nothing outstanding. 🎉</td></tr>@endforelse
</table></div><div class="mt-4">{{ $schedules->links() }}</div>
@endsection
