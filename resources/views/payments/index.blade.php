@extends('layouts.app')
@section('title','Payments')
@section('content')
<div class="flex items-center gap-2 mb-4 flex-wrap"><h1 class="text-xl font-black">💳 Payments</h1>
<form method="GET" class="flex gap-2 ml-auto"><input name="search" value="{{ request('search') }}" class="input !w-44" placeholder="Reference/receipt…"><select name="method" class="input !w-32"><option value="">Method</option>@foreach(['Cash','Transfer','POS','Online'] as $m)<option {{ request('method')==$m?'selected':'' }}>{{ $m }}</option>@endforeach</select><select name="type" class="input !w-40"><option value="">Type</option>@foreach(['60% Deposit','40% Balance','Full Service Payment','Car Sale','Car Deposit','Other'] as $t)<option {{ request('type')==$t?'selected':'' }}>{{ $t }}</option>@endforeach</select><button class="btn bg-black text-white">Go</button></form>
<a href="{{ route('payments.create') }}" class="btn bg-green-600 text-white">+ Record Payment</a></div>
<div class="card !p-0 overflow-x-auto"><table class="tbl w-full min-w-[860px]">
<tr><th>Receipt</th><th>Reference</th><th>Customer</th><th>Type</th><th>Amount</th><th>Method</th><th>Date</th><th>Actions</th></tr>
@forelse($payments as $p)<tr><td class="text-xs font-bold">{{ $p->receipt_number }}</td><td class="text-xs">{{ $p->payment_reference }}</td><td>{{ $p->customer->full_name ?? '—' }}</td><td>{{ $p->payment_type }}</td><td class="font-bold text-green-700">₦{{ number_format($p->amount_kobo/100,2) }}</td><td>{{ $p->payment_method }}</td><td>{{ $p->payment_date }}</td><td class="whitespace-nowrap"><div class="flex items-center gap-3"><a href="{{ route('payments.show',$p) }}" class="text-blue-700 font-semibold">View</a><a href="{{ route('payments.edit',$p) }}" class="text-amber-700 font-semibold">Edit</a><a href="{{ route('payments.receipt',$p) }}" class="text-green-700 font-semibold">Receipt</a>@if($p->status !== 'Voided')<form method="POST" action="{{ route('payments.destroy',$p) }}">@csrf @method('DELETE')<input type="hidden" name="reason" value="Voided from the payments table by an administrator."><button type="submit" class="text-red-700 font-semibold">Void</button></form>@endif</div></td></tr>
@empty<tr><td colspan="8" class="text-center text-slate-500 py-6">No payments recorded yet.</td></tr>@endforelse
</table></div><div class="mt-4">{{ $payments->links() }}</div>
@endsection
