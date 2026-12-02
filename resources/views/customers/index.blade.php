@extends('layouts.app')
@section('title','Customers')
@section('content')
<div class="flex items-center gap-3 mb-4"><h1 class="text-xl font-black">👥 Customers</h1><a href="{{ route('customers.create') }}" class="btn bg-blue-600 text-white ml-auto">+ Add Customer</a></div>
<form method="GET" class="card mb-4 flex gap-2"><input name="search" value="{{ request('search') }}" class="input" placeholder="Search name, phone, email…"><button class="btn bg-black text-white">Search</button></form>
<div class="card !p-0 overflow-x-auto"><table class="tbl w-full min-w-[700px]">
<tr><th>Name</th><th>Phone</th><th>Vehicles</th><th>Jobs</th><th>Actions</th></tr>
@forelse($customers as $c)<tr><td class="font-semibold">{{ $c->full_name }}</td><td>{{ $c->phone }}</td><td>{{ $c->vehicles_count }}</td><td>{{ $c->job_cards_count }}</td><td class="whitespace-nowrap"><div class="flex items-center gap-3"><a href="{{ route('customers.show',$c) }}" class="text-blue-700 font-semibold">View</a><a href="{{ route('customers.edit',$c) }}" class="text-amber-700 font-semibold">Edit</a><form method="POST" action="{{ route('customers.destroy',$c) }}">@csrf @method('DELETE')<input type="hidden" name="reason" value="Deleted from the customer list by an administrator."><button type="submit" class="text-red-700 font-semibold">Delete</button></form></div></td></tr>
@empty<tr><td colspan="5" class="text-center text-slate-500 py-6">No customers yet. Add your first customer.</td></tr>@endforelse
</table></div><div class="mt-4">{{ $customers->links() }}</div>
@endsection
