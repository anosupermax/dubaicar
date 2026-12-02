@extends('layouts.app')
@section('title','Technicians')
@section('content')
<div class="flex items-center mb-4"><h1 class="text-xl font-black">🔧 Technicians</h1><a href="{{ route('technicians.create') }}" class="btn bg-blue-600 text-white ml-auto">+ Add Technician</a></div>
<div class="grid md:grid-cols-3 gap-3">
@forelse($techs as $t)<div class="card"><p class="font-bold">{{ $t->name }}</p><p class="text-sm text-slate-500">{{ $t->specialization ?? 'General' }} • {{ $t->status }}</p><p class="text-sm">Jobs: <b>{{ $t->assignments_count }}</b></p><div class="flex items-center gap-3"><a href="{{ route('technicians.show',$t) }}" class="text-blue-700 text-sm font-semibold">Profile</a><a href="{{ route('technicians.edit',$t) }}" class="text-amber-700 text-sm font-semibold">Edit</a>@if($t->assignments_count === 0)<form method="POST" action="{{ route('technicians.destroy',$t) }}">@csrf @method('DELETE')<button class="text-red-700 text-sm font-semibold">Delete</button></form>@endif</div></div>
@empty<p class="text-slate-500">No technicians yet.</p>@endforelse
</div><div class="mt-4">{{ $techs->links() }}</div>
@endsection
