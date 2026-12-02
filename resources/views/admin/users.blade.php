@extends('layouts.app')
@section('title','Staff Users')
@section('content')
<div class="flex items-center mb-4"><h1 class="text-xl font-black">👤 Staff & Roles</h1><a href="{{ route('admin.user-create') }}" class="btn bg-blue-600 text-white ml-auto">+ Add Staff</a></div>
<div class="card !p-0 overflow-x-auto"><table class="tbl w-full min-w-[640px]">
<tr><th>Name</th><th>Email</th><th>Role</th><th>Active</th><th></th></tr>
@foreach($users as $u)
<tr>
  <td class="font-semibold">{{ $u->name }}</td>
  <td>{{ $u->email }}</td>
  <td><span class="badge bg-blue-100 text-blue-700">{{ str_replace('_',' ',$u->role) }}</span></td>
  <td>{{ $u->is_active?'✅':'⛔' }}</td>
  <td class="whitespace-nowrap">
    <div class="flex items-center gap-3">
      <a href="{{ route('admin.user-edit',$u) }}" class="text-blue-700 font-semibold">Edit →</a>
      @if(!auth()->user()->is($u) && (! $u->is_active || $u->role !== 'owner' || $activeOwnerCount > 1))
        <form method="POST" action="{{ route('admin.user-destroy',$u) }}">
          @csrf
          @method('DELETE')
          <button type="submit" class="text-red-700 font-semibold">Delete</button>
        </form>
      @endif
    </div>
  </td>
</tr>
@endforeach
</table></div><div class="mt-4">{{ $users->links() }}</div>
@endsection
