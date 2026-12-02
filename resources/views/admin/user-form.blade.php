@extends('layouts.app')
@section('title','Staff Form')
@section('content')
<h1 class="text-xl font-black mb-4">Staff Account</h1>
@php
  $menuOptions = \App\Models\User::menuPermissionOptions();
  $defaultMenuPermissions = $u->exists
      ? ($u->role === 'owner' ? array_keys($menuOptions) : ($u->menu_permissions ?? array_keys($menuOptions)))
      : [];
  $selectedMenuPermissions = old('_menu_permissions_present')
      ? (array) old('menu_permissions', [])
      : (array) old('menu_permissions', $defaultMenuPermissions);
@endphp
<form method="POST" action="{{ $u->exists ? route('admin.user-update',$u) : route('admin.user-store') }}" class="card grid md:grid-cols-2 gap-4">
@csrf @if($u->exists) @method('PUT') @endif
<div><label class="lbl">Name *</label><input name="name" value="{{ old('name',$u->name) }}" class="input" required></div>
<div><label class="lbl">Username (optional)</label><input name="username" value="{{ old('username',$u->username) }}" class="input" autocomplete="username"><p class="text-xs text-slate-500 mt-1">Admins can sign in with this username or their email address.</p></div>
<div><label class="lbl">Email *</label><input name="email" type="email" value="{{ old('email',$u->email) }}" class="input" {{ $u->exists?'disabled':'' }} required></div>
<div><label class="lbl">Role *</label><select name="role" class="input" required>@foreach(\App\Models\Role::allRoles() as $k=>$v)<option value="{{ $k }}" {{ $u->role==$k?'selected':'' }}>{{ $v }}</option>@endforeach</select></div>
<div><label class="lbl">Phone</label><input name="phone" value="{{ old('phone',$u->phone) }}" class="input"></div>
<div><label class="lbl">{{ $u->exists?'New Password (leave blank to keep)':'Password * (min 8)' }}</label><input type="password" name="password" class="input" {{ $u->exists?'':'required' }} minlength="8"></div>
<div><label class="text-sm flex items-center gap-2"><input type="checkbox" name="is_active" value="1" {{ $u->is_active??true?'checked':'' }}> Active account</label></div>
<div class="md:col-span-2 border-t border-slate-200 pt-4">
  <input type="hidden" name="_menu_permissions_present" value="1">
  <h2 class="font-bold text-lg">Menu visibility</h2>
  <p class="text-sm text-slate-600 mt-1 mb-4">Select the sidebar menus this user should see. Existing role restrictions still control whether a section can be opened directly. Admin menus are available only to Owner / Super Admin accounts.</p>
  <div class="space-y-4">
    @foreach(\App\Models\User::MENU_GROUPS as $group)
    <section class="rounded-lg border border-slate-200 p-4">
      <h3 class="font-semibold text-sm mb-3">{{ $group['label'] ?? 'General' }}{{ !empty($group['owner_only']) ? ' (Owner role only)' : '' }}</h3>
      <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-3">
        @foreach($group['items'] as $menuItem)
        <label class="flex items-center gap-2 text-sm">
          <input type="checkbox" name="menu_permissions[]" value="{{ $menuItem['key'] }}" {{ in_array($menuItem['key'], $selectedMenuPermissions, true) ? 'checked' : '' }}>
          <span>{{ $menuItem['label'] }}</span>
        </label>
        @endforeach
      </div>
    </section>
    @endforeach
  </div>
</div>
<div class="md:col-span-2"><button class="btn bg-blue-600 text-white">Save Staff</button></div>
</form>
@endsection
