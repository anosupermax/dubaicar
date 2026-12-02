@extends('layouts.app')
@section('title','New Physical Count')
@section('content')
<h1 class="text-xl font-black mb-4">Saturday Physical Count</h1>
<form method="POST" action="{{ route('inventory.count-store') }}" class="card space-y-3">
@csrf
<div class="grid md:grid-cols-2 gap-4"><div><label class="lbl">Count Date *</label><input type="date" name="count_date" value="{{ date('Y-m-d') }}" class="input" required></div>
<div><label class="lbl">Manager on Duty *</label><input name="manager_on_duty" class="input" required></div></div>
<table class="tbl w-full"><tr><th>Part</th><th>Expected</th><th>Actual *</th><th>Reason</th></tr>
@foreach($parts as $i=>$p)<tr><td>{{ $p->name }}<input type="hidden" name="items[{{ $i }}][part_id]" value="{{ $p->id }}"></td><td>{{ $p->quantity }}</td><td><input type="number" min="0" name="items[{{ $i }}][actual_quantity]" value="{{ $p->quantity }}" class="input" required></td><td><input name="items[{{ $i }}][reason]" class="input" placeholder="Reason if different"></td></tr>@endforeach
</table>
<div><label class="lbl">Manager Notes</label><textarea name="manager_notes" class="input" rows="2"></textarea></div>
<button class="btn bg-blue-600 text-white">Submit Count (shortages raise alert)</button>
</form>
@endsection
