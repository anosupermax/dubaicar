@extends('layouts.app')
@section('title','Edit Payment')
@section('content')
<h1 class="text-xl font-black mb-4">Edit Payment {{ $payment->receipt_number }}</h1>
<div class="card bg-amber-50 border border-amber-200 text-sm mb-4">⚠️ Changes are audited: user, date, time, previous value, new value and your reason are recorded. Voiding requires Owner confirmation.</div>
<form method="POST" action="{{ route('payments.update',$payment) }}" class="card grid md:grid-cols-2 gap-4">
@csrf @method('PUT')
<div><label class="lbl">Method</label><select name="payment_method" class="input">@foreach(['Cash','Transfer','POS','Online'] as $m)<option {{ $payment->payment_method==$m?'selected':'' }}>{{ $m }}</option>@endforeach</select></div>
<div><label class="lbl">Notes</label><input name="notes" value="{{ $payment->notes }}" class="input"></div>
<div class="md:col-span-2"><label class="lbl">Reason for change * (recorded in audit log)</label><textarea name="reason" class="input" rows="2" required></textarea></div>
<div class="md:col-span-2 flex gap-2"><button class="btn bg-blue-600 text-white">Save (audited)</button><a href="{{ route('payments.show',$payment) }}" class="btn bg-slate-200">Cancel</a></div>
</form>
<form method="POST" action="{{ route('payments.destroy',$payment) }}" class="card mt-4" onsubmit="return confirm('Void this payment? This is sensitive and will be logged. Continue?')">@csrf @method('DELETE')
<label class="lbl">Void payment — reason *</label><div class="flex gap-2"><input name="reason" class="input" required placeholder="Why is this payment being voided?"><button class="btn bg-red-600 text-white">Void Payment</button></div></form>
@endsection
