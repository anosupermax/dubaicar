@extends('layouts.app')
@section('title','Car Sales')
@section('content')
<div class="flex items-center mb-4"><h1 class="text-xl font-black">🏷️ Car Sales</h1><a href="{{ route('sales.vehicle-create') }}" class="btn bg-blue-600 text-white ml-auto">+ Add Car</a></div>
<div class="grid md:grid-cols-3 gap-4">
@forelse($vehicles as $v)<div class="card !p-0 overflow-hidden"><img src="{{ $v->display_image }}" alt="{{ $v->make }} {{ $v->model }}" class="w-full h-40 object-cover" loading="lazy"><div class="p-4"><p class="font-black">{{ $v->make }} {{ $v->model }} ({{ $v->year }})</p><p class="text-xs text-slate-500">{{ $v->stock_number }} • {{ $v->color }} • {{ $v->mileage }}</p><p class="text-xs text-slate-400">Listed {{ $v->created_at->format('d M Y, H:i') }}</p><p class="font-black text-blue-700 mt-1">₦{{ number_format($v->price_kobo/100,2) }}</p><p><span class="badge {{ $v->sale_status=='Available'?'bg-green-100 text-green-700':($v->sale_status=='Sold'?'bg-slate-200 text-slate-600':'bg-amber-100 text-amber-800') }}">{{ $v->sale_status }}</span></p><div class="flex items-center gap-3"><a href="{{ route('sales.vehicle-show',$v) }}" class="text-blue-700 text-sm font-semibold">Details</a>@if($v->sale_status === 'Available' && $v->payments_count === 0)<a href="{{ route('sales.vehicle-edit',$v) }}" class="text-amber-700 text-sm font-semibold">Edit</a><form method="POST" action="{{ route('sales.vehicle-destroy',$v) }}">@csrf @method('DELETE')<button class="text-red-700 text-sm font-semibold">Delete</button></form>@endif</div></div></div>
@empty<p class="text-slate-500">No cars listed.</p>@endforelse
</div><div class="mt-4">{{ $vehicles->links() }}</div>
@endsection
