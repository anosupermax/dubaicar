@extends('layouts.app')
@section('title', 'Car Loan Listings')
@section('content')
<div class="flex items-center justify-between flex-wrap gap-3 mb-4">
  <div>
    <h1 class="text-xl font-black">🚘 Car Loan Listings</h1>
    <p class="text-sm text-slate-500 mt-1">Cars shown to customers on the public car-loan page.</p>
  </div>
  <div class="flex items-center gap-2">
    @if($cars->total() > 0)
    <form method="POST" action="{{ route('admin.car-loans.destroy-all') }}" onsubmit="return confirm('Permanently delete all loan-car listings and their uploaded photos? Existing loan applications will be kept without the deleted car links.')">
      @csrf @method('DELETE')
      <button class="btn bg-red-50 text-red-700">Delete All Cars</button>
    </form>
    @endif
    <a href="{{ route('admin.car-loans.create') }}" class="btn bg-blue-600 text-white">+ Add Car</a>
  </div>
</div>

<div class="card overflow-x-auto p-0">
  <table class="tbl w-full">
    <thead>
      <tr><th>Car</th><th>Price</th><th>Applications</th><th>Status</th><th></th></tr>
    </thead>
    <tbody>
      @forelse($cars as $car)
      <tr>
        <td>
          <div class="flex items-center gap-3 min-w-56">
            <img src="{{ $car->display_image }}" alt="{{ $car->make }} {{ $car->model }}" class="w-16 h-12 rounded-lg object-cover bg-slate-100">
            <div>
              <p class="font-bold">{{ $car->make }} {{ $car->model }} {{ $car->year }}</p>
              <p class="text-xs text-slate-500">{{ collect([$car->color, $car->mileage])->filter()->join(' · ') ?: 'No additional details' }}</p>
            </div>
          </div>
        </td>
        <td class="font-semibold">₦{{ number_format($car->price_kobo / 100, 2) }}</td>
        <td>{{ $car->applications_count }}</td>
        <td>
          <span class="badge {{ $car->is_active ? 'bg-green-100 text-green-700' : 'bg-slate-100 text-slate-600' }}">
            {{ $car->is_active ? 'Active' : 'Hidden' }}
          </span>
        </td>
        <td class="text-right whitespace-nowrap">
          <a href="{{ route('admin.car-loans.additional-payments', $car) }}" class="btn bg-amber-100 text-amber-800">Additional Payment</a>
          <a href="{{ route('admin.car-loans.edit', $car) }}" class="btn bg-blue-600 text-white">Edit</a>
          @if($car->applications_count)
          <span class="text-xs text-slate-400" title="Listings with applications cannot be deleted. Deactivate them instead.">Has applications</span>
          @else
          <form method="POST" action="{{ route('admin.car-loans.destroy', $car) }}" class="inline">
            @csrf @method('DELETE')
            <button class="btn bg-red-50 text-red-700">Delete</button>
          </form>
          @endif
        </td>
      </tr>
      @empty
      <tr><td colspan="5" class="text-center text-slate-500 py-8">No loan cars have been added.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>

<div class="mt-4">{{ $cars->links() }}</div>
@endsection
