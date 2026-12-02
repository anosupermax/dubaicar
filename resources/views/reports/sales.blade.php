@extends('layouts.app')
@section('title','Sales Report')
@section('content')
<h1 class="text-xl font-black mb-4">🧾 Sales Report ({{ $data['from'] }} → {{ $data['to'] }})</h1>
<form method="GET" class="card mb-4 flex gap-2"><select name="preset" class="input !w-40">@foreach(['today'=>'Today','this_week'=>'This Week','this_month'=>'This Month','last_month'=>'Last Month'] as $k=>$v)<option value="{{ $k }}" {{ request('preset','today')==$k?'selected':'' }}>{{ $v }}</option>@endforeach</select><button class="btn bg-black text-white">Apply</button></form>
<div class="grid grid-cols-2 gap-3 mb-4"><div class="card"><p class="text-xs text-slate-500">Cars Sold</p><p class="text-xl font-black">{{ $data['sold']->count() }}</p></div><div class="card"><p class="text-xs text-slate-500">Sales Revenue</p><p class="text-xl font-black text-green-700">₦{{ number_format($data['revenue']/100,2) }}</p></div></div>
<div class="card !p-0 overflow-x-auto"><table class="tbl w-full"><tr><th>Stock No</th><th>Vehicle</th><th>Buyer</th><th>Price</th><th>Date</th></tr>
@forelse($data['sold'] as $s)<tr><td class="text-xs">{{ $s->stock_number }}</td><td>{{ $s->make }} {{ $s->model }}</td><td>{{ $s->buyer_name }}</td><td>₦{{ number_format($s->sale_price_kobo/100,2) }}</td><td class="text-xs">{{ $s->sale_date }}</td></tr>
@empty<tr><td colspan="5" class="text-center text-slate-500 py-4">No sales in range.</td></tr>@endforelse
</table></div>
@endsection
