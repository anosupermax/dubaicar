@extends('layouts.app')
@section('title','Notifications')
@section('content')
<div class="flex items-center mb-4"><h1 class="text-xl font-black">🔔 Notifications</h1><form method="POST" action="{{ route('notifications.read') }}" class="ml-auto">@csrf<button class="btn bg-slate-900 text-white">Mark all read</button></form></div>
<div class="space-y-2">@forelse($notifications as $n)<div class="card {{ $n->read_at?'opacity-60':'' }}"><p class="font-bold text-sm">{{ $n->data['title'] ?? 'Notification' }}</p><p class="text-sm">{{ $n->data['body'] ?? '' }}</p><p class="text-xs text-slate-400">{{ $n->created_at->diffForHumans() }}</p></div>@empty<p class="text-slate-500">No notifications.</p>@endforelse</div>
<div class="mt-4">{{ $notifications->links() }}</div>
@endsection
