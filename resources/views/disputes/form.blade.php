@extends('layouts.app')
@section('title','Open Dispute')
@section('content')
<h1 class="text-xl font-black mb-4">Open Dispute</h1>
<form method="POST" action="{{ route('disputes.store') }}" class="card grid md:grid-cols-2 gap-4">
@csrf
<div><label class="lbl">Customer</label><select name="customer_id" class="input"><option value="">—</option>@foreach($customers as $c)<option value="{{ $c->id }}">{{ $c->full_name }}</option>@endforeach</select></div>
<div><label class="lbl">Return Job</label><select name="return_job_id" class="input"><option value="">—</option>@foreach($returns as $r)<option value="{{ $r->id }}">{{ $r->return_number }}</option>@endforeach</select></div>
<div><label class="lbl">Job Card</label><select name="job_card_id" class="input"><option value="">—</option>@foreach($jobs as $j)<option value="{{ $j->id }}">{{ $j->job_card_number }}</option>@endforeach</select></div>
<div><label class="lbl">Parties (comma separated)</label><input name="parties" class="input" placeholder="Customer, Workshop Manager, Technician"></div>
<div class="md:col-span-2"><label class="lbl">Description *</label><textarea name="description" rows="3" class="input" required></textarea></div>
<div class="md:col-span-2"><button class="btn bg-slate-900 text-white">Open Dispute</button></div>
</form>
@endsection
