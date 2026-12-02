@extends('layouts.app')
@section('title', 'Edit Tool')
@section('content')
<h1 class="text-xl font-black mb-4">Edit Tool: {{ $tool->tool_id }}</h1>
<form method="POST" action="{{ route('tools.update', $tool) }}" class="card grid md:grid-cols-2 gap-4">
  @csrf
  @method('PUT')
  <div><label class="lbl">Tool ID *</label><input name="tool_id" value="{{ old('tool_id', $tool->tool_id) }}" class="input" required></div>
  <div><label class="lbl">Name *</label><input name="name" value="{{ old('name', $tool->name) }}" class="input" required></div>
  <div><label class="lbl">Condition</label><input name="condition" value="{{ old('condition', $tool->condition) }}" class="input"></div>
  <div><label class="lbl">Assigned to</label><input name="assigned_to" value="{{ old('assigned_to', $tool->assigned_to) }}" class="input"></div>
  <div><label class="lbl">Location</label><input name="location" value="{{ old('location', $tool->location) }}" class="input"></div>
  <div><label class="lbl">Status</label><select name="status" class="input">@foreach(['Available', 'In Use', 'Damaged', 'Missing', 'Under Repair'] as $status)<option value="{{ $status }}" @selected(old('status', $tool->status) === $status)>{{ $status }}</option>@endforeach</select></div>
  <div class="md:col-span-2 flex gap-2"><button class="btn bg-blue-600 text-white">Save Changes</button><a href="{{ route('tools.index') }}" class="btn bg-slate-100">Cancel</a></div>
</form>
@endsection
