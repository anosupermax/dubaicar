@extends('layouts.app')
@section('title','Buy Cars')
@section('content')
<h1 class="text-xl font-black mb-4">🤝 Buy Cars (Trade-In Offers)</h1>
<div class="card mb-4"><p class="font-bold mb-2">New Offer</p>
<form method="POST" action="{{ route('sales.purchase-store') }}" class="grid md:grid-cols-3 gap-2">@csrf
<input name="seller_name" class="input" placeholder="Seller *" required><input name="seller_phone" class="input" placeholder="Phone"><input name="make" class="input" placeholder="Make *" required><input name="model" class="input" placeholder="Model *" required><input name="year" type="number" class="input" placeholder="Year"><input name="plate_number" class="input" placeholder="Plate"><input name="offer_price" type="number" step="0.01" class="input" placeholder="Offer ₦ *" required><input name="agreed_price" type="number" step="0.01" class="input" placeholder="Agreed ₦"><textarea name="inspection_notes" class="input md:col-span-3" placeholder="Inspection notes"></textarea>
<button class="btn bg-blue-600 text-white md:col-span-3">Save Offer</button></form></div>
<div class="card !p-0 overflow-x-auto"><table class="tbl w-full"><tr><th>Seller</th><th>Vehicle</th><th>Offer</th><th>Agreed</th><th>Status</th><th>Actions</th></tr>
@forelse($purchases as $p)<tr><td>{{ $p->seller_name }}</td><td>{{ $p->make }} {{ $p->model }}</td><td>₦{{ number_format($p->offer_price_kobo/100,2) }}</td><td>₦{{ number_format($p->agreed_price_kobo/100,2) }}</td><td>{{ $p->status }}</td><td>@if($p->status === 'Under Review' && $p->payment_status === 'Pending')<div class="flex gap-3"><a href="{{ route('sales.purchase-edit',$p) }}" class="text-amber-700 font-semibold">Edit</a><form method="POST" action="{{ route('sales.purchase-destroy',$p) }}">@csrf @method('DELETE')<button class="text-red-700 font-semibold">Delete</button></form></div>@else<span class="text-xs text-slate-500">Locked</span>@endif</td></tr>
@empty<tr><td colspan="6" class="text-center text-slate-500 py-4">No offers.</td></tr>@endforelse
</table></div><div class="mt-4">{{ $purchases->links() }}</div>
@endsection
