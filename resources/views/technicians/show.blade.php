@extends('layouts.app')
@section('title', $technician->name)
@section('content')
<div class="flex items-center gap-3 mb-1"><h1 class="text-xl font-black">{{ $technician->name }}</h1><a href="{{ route('technicians.edit',$technician) }}" class="btn bg-amber-100 text-amber-800 ml-auto">Edit</a></div>
<p class="text-sm text-slate-500 mb-4">{{ $technician->specialization ?? 'General' }} • {{ $technician->phone ?? '' }} • {{ $technician->status }}</p>
<div class="grid grid-cols-3 gap-3 mb-4"><div class="card"><p class="text-xs text-slate-500">Assigned</p><p class="text-xl font-black">{{ $technician->assignments->count() }}</p></div><div class="card"><p class="text-xs text-slate-500">Completed</p><p class="text-xl font-black text-green-700">{{ $completed }}</p></div><div class="card"><p class="text-xs text-slate-500">Return Jobs</p><p class="text-xl font-black {{ $returns>0?'text-red-600':'' }}">{{ $returns }}</p></div></div>
<div class="card"><p class="font-bold mb-2">Assigned Jobs</p>@forelse($technician->assignments as $j)<p class="text-sm py-1 border-t"><a class="text-blue-700 font-semibold" href="{{ route('jobs.show',$j) }}">{{ $j->job_card_number }}</a> {{ $j->plate_number }} — {{ $j->status }}</p>@empty<p class="text-sm text-slate-500">No assignments.</p>@endforelse</div>
@endsection
