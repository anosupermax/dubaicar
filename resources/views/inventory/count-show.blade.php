@extends('layouts.app')
@section('title','Count Detail')
@section('content')
<h1 class="text-xl font-black mb-1">Count — {{ $count->count_date }}</h1>
<p class="text-sm text-slate-500 mb-4">Manager: {{ $count->manager_on_duty }} • Status: {{ $count->status }}</p>
<div class="card !p-0 overflow-x-auto mb-4"><table class="tbl w-full"><tr><th>Part</th><th>Expected</th><th>Actual</th><th>Diff</th><th>Reason</th></tr>
@foreach($count->items as $it)<tr><td>{{ $it->part->name ?? '' }}</td><td>{{ $it->expected_quantity }}</td><td>{{ $it->actual_quantity }}</td><td class="font-bold {{ $it->difference<0?'text-red-600':'text-green-700' }}">{{ $it->difference }}</td><td>{{ $it->reason ?? '—' }}</td></tr>@endforeach
</table></div>
<div class="grid md:grid-cols-2 gap-4">
<div class="card"><p class="font-bold mb-2">Accountant Verification</p>@if($count->accountant_verification)<p class="text-sm">{{ $count->accountant_verification }}</p>@else<form method="POST" action="{{ route('inventory.count-verify',$count) }}">@csrf<input type="hidden" name="field" value="accountant_verification"><textarea name="text" class="input" required placeholder="Verified…"></textarea><button class="btn bg-blue-600 text-white mt-2">Verify</button></form>@endif</div>
<div class="card"><p class="font-bold mb-2">Owner Review</p>@if($count->owner_review)<p class="text-sm">{{ $count->owner_review }}</p>@else<form method="POST" action="{{ route('inventory.count-verify',$count) }}">@csrf<input type="hidden" name="field" value="owner_review"><textarea name="text" class="input" required placeholder="Reviewed…"></textarea><button class="btn bg-black text-white mt-2">Review</button></form>@endif</div>
</div>
@endsection
