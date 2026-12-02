@extends('layouts.app')
@section('title','Inspection Letters')
@section('content')
<div class="flex items-center gap-3 mb-4 flex-wrap">
  <div><h1 class="text-xl font-black">✉️ Inspection Letters</h1><p class="text-sm text-slate-500">Create and print PAY 40% &amp; DRIVE YOUR CAR HOME letters.</p></div>
  <a href="{{ route('admin.inspection-letters.create') }}" class="btn bg-blue-600 text-white ml-auto">+ New Inspection Letter</a>
</div>
<div class="card !p-0 overflow-x-auto">
  <table class="tbl w-full min-w-[700px]">
    <tr><th>Reference</th><th>Created</th><th>Car</th><th>VIN</th><th>Customer</th><th>Price</th><th></th></tr>
    @forelse($letters as $letter)
    <tr>
      <td class="font-bold text-xs">{{ $letter->reference }}</td>
      <td>{{ $letter->created_at->format('d M Y, H:i') }}</td>
      <td>{{ $letter->car_name }}</td>
      <td>{{ $letter->vin ?: '—' }}</td>
      <td>{{ $letter->customer_name }}</td>
      <td>₦{{ number_format((float) $letter->car_price, 2) }}</td>
      <td><div class="flex items-center gap-2">
        <a href="{{ route('admin.inspection-letters.show',$letter) }}" class="text-blue-700 font-semibold">Open</a>
        <a href="{{ route('admin.inspection-letters.send-form',$letter) }}" class="text-emerald-700 font-semibold">Send letter</a>
        <a href="{{ route('admin.inspection-letters.edit',$letter) }}" class="text-amber-700 font-semibold">Edit</a>
        <form method="POST" action="{{ route('admin.inspection-letters.destroy',$letter) }}">@csrf @method('DELETE')<button class="text-red-700 font-semibold">Delete</button></form>
      </div></td>
    </tr>
    @empty
    <tr><td colspan="7" class="text-center text-slate-500 py-8">No inspection letters have been filed yet.</td></tr>
    @endforelse
  </table>
</div>
<div class="mt-4">{{ $letters->links() }}</div>
@endsection
