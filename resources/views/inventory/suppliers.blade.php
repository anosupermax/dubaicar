@extends('layouts.app')
@section('title','Suppliers')
@section('content')
<h1 class="text-xl font-black mb-4">🏭 Suppliers & Categories</h1>
<div class="grid md:grid-cols-2 gap-4">
<div class="card"><p class="font-bold mb-2">Add Supplier</p>
<form method="POST" action="{{ route('inventory.supplier-store') }}" class="space-y-2">@csrf<input name="name" class="input" placeholder="Supplier name *" required><input name="phone" class="input" placeholder="Phone"><input name="email" class="input" placeholder="Email"><input name="address" class="input" placeholder="Address"><input name="contact_person" class="input" placeholder="Contact person"><button class="btn bg-blue-600 text-white">Add Supplier</button></form>
<div class="mt-3">@forelse($suppliers as $s)<div class="border-t py-3">
<form method="POST" action="{{ route('inventory.supplier-update',$s) }}" class="grid md:grid-cols-2 gap-2">@csrf @method('PUT')
<input name="name" value="{{ $s->name }}" class="input" required><input name="phone" value="{{ $s->phone }}" class="input" placeholder="Phone">
<input name="email" type="email" value="{{ $s->email }}" class="input" placeholder="Email"><input name="contact_person" value="{{ $s->contact_person }}" class="input" placeholder="Contact person">
<input name="address" value="{{ $s->address }}" class="input md:col-span-2" placeholder="Address">
<button class="text-amber-700 font-semibold md:col-span-2 text-left">Save supplier</button></form>
@if($s->parts_count === 0)<form method="POST" action="{{ route('inventory.supplier-destroy',$s) }}" class="mt-2">@csrf @method('DELETE')<button class="text-red-700 font-semibold">Delete</button></form>@else<p class="text-xs text-slate-500 mt-2">Linked to {{ $s->parts_count }} part(s)</p>@endif
</div>@empty<p class="text-sm text-slate-500">No suppliers.</p>@endforelse</div><div class="mt-3">{{ $suppliers->links() }}</div></div>
<div class="card"><p class="font-bold mb-2">Add Part Category</p>
<form method="POST" action="{{ route('inventory.category-store') }}" class="space-y-2">@csrf<input name="name" class="input" placeholder="Category *" required><input name="description" class="input" placeholder="Description"><button class="btn bg-black text-white">Add Category</button></form>
<div class="mt-3">@forelse($categories as $c)<div class="border-t py-3 space-y-2"><form method="POST" action="{{ route('inventory.category-update',$c) }}">@csrf @method('PUT')
<input name="name" value="{{ $c->name }}" class="input" required><textarea name="description" class="input" placeholder="Description">{{ $c->description }}</textarea>
<button class="text-amber-700 font-semibold">Save category</button></form>
@if($c->parts_count === 0)<form method="POST" action="{{ route('inventory.category-destroy',$c) }}">@csrf @method('DELETE')<button class="text-red-700 font-semibold">Delete</button></form>@else<p class="text-xs text-slate-500">Linked to {{ $c->parts_count }} part(s)</p>@endif
</div>@empty<p class="text-sm text-slate-500">No categories.</p>@endforelse</div></div>
</div>
@endsection
