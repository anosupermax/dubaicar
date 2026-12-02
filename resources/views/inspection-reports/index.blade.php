@extends('layouts.app')
@section('title','Inspection Reports')
@section('content')
<div class="flex items-center gap-3 mb-4 flex-wrap">
  <div><h1 class="text-xl font-black">🧾 Inspection Reports</h1><p class="text-sm text-slate-500">Create and review pre-purchase vehicle inspection reports.</p></div>
  <a href="{{ route('admin.inspection-reports.create') }}" class="btn bg-blue-600 text-white ml-auto">+ New Inspection Report</a>
</div>
<div class="card !p-0 overflow-x-auto">
  <table class="tbl w-full min-w-[760px]">
    <tr><th>Report</th><th>Inspection date</th><th>Vehicle</th><th>Customer</th><th>Rating</th><th>Recommendation</th><th></th></tr>
    @forelse($reports as $report)
    <tr>
      <td class="font-bold text-xs">{{ $report->reference }}</td>
      <td>{{ $report->inspection_date->format('d M Y, H:i') }}</td>
      <td>{{ $report->vehicle_make }} {{ $report->vehicle_model }}<br><span class="text-xs text-slate-500">{{ $report->plate_number ?: 'No plate entered' }}</span></td>
      <td>{{ $report->customer_name }}</td>
      <td>{{ number_format((float) $report->quality_rating, 1) }}/5 · {{ $report->quality_label }}</td>
      <td>{{ $report->recommendation }}</td>
      <td><div class="flex items-center gap-2">
        <a href="{{ route('admin.inspection-reports.show',$report) }}" class="text-blue-700 font-semibold">Open</a>
        <a href="{{ route('admin.inspection-reports.send-form',$report) }}" class="text-emerald-700 font-semibold">Send report</a>
        <a href="{{ route('admin.inspection-reports.edit',$report) }}" class="text-amber-700 font-semibold">Edit</a>
        <form method="POST" action="{{ route('admin.inspection-reports.destroy',$report) }}">@csrf @method('DELETE')<button class="text-red-700 font-semibold">Delete</button></form>
      </div></td>
    </tr>
    @empty
    <tr><td colspan="7" class="text-center text-slate-500 py-8">No inspection reports have been filed yet.</td></tr>
    @endforelse
  </table>
</div>
<div class="mt-4">{{ $reports->links() }}</div>
@endsection
