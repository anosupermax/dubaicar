@extends('layouts.app')
@section('title', $dispute->dispute_number)
@section('content')
<h1 class="text-xl font-black mb-1">{{ $dispute->dispute_number }} <span class="badge bg-slate-900 text-white">{{ $dispute->status }}</span></h1>
<p class="text-sm text-slate-500 mb-4">{{ $dispute->description }}</p>
<div class="grid md:grid-cols-2 gap-4">
<div class="card"><p class="font-bold mb-2">Evidence</p>
@forelse($dispute->evidence as $e)<p class="text-sm py-1 border-t">{{ $e->type }} — {{ $e->notes }}</p>@empty<p class="text-sm text-slate-500">No evidence attached yet.</p>@endforelse
<form method="POST" action="{{ route('disputes.evidence',$dispute) }}" enctype="multipart/form-data" class="mt-3 space-y-2">@csrf<input name="type" class="input" placeholder="Evidence type (photos, scanner, thermometer…)" required><input type="file" name="file" class="input" required><input name="notes" class="input" placeholder="Notes"><button class="btn bg-blue-600 text-white">Attach Evidence</button></form></div>
<div class="card"><p class="font-bold mb-2">Owner Decision</p>
@if($dispute->resolution)<p class="text-sm">✅ {{ $dispute->resolution }}</p>
@else<form method="POST" action="{{ route('disputes.resolve',$dispute) }}" class="space-y-2">@csrf
<select name="status" class="input"><option>Approve Workshop Fault</option><option>Approve Customer Fault</option><option>Approve New Fault</option><option>Approve Parts Failure</option><option>Request More Evidence</option><option>Closed</option></select>
<textarea name="resolution" class="input" rows="3" placeholder="Decision & reasoning *" required></textarea>
<button class="btn bg-green-600 text-white">Record Decision (audited)</button></form>@endif</div>
</div>
@endsection
