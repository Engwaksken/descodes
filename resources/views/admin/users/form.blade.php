@extends('layouts.admin')

@section('title', $user->exists ? 'Edit User' : 'Create User')

@section('content')

<p style="margin-bottom:18px;"><a href="{{ route('admin.users.index') }}" class="btn-secondary btn-sm">&larr; Back to Users</a></p>

<div class="panel">
  <h2>{{ $user->exists ? 'Edit User: '.$user->name : 'Create New User' }}</h2>
  <form method="post" action="{{ $user->exists ? route('admin.users.update', $user) : route('admin.users.store') }}" style="max-width:460px;">
    @csrf
    @if($user->exists) @method('PUT') @endif

    <div class="form-group">
      <label>Full Name</label>
      <input type="text" name="name" required value="{{ old('name', $user->name) }}">
    </div>

    <div class="form-group">
      <label>Email Address</label>
      <input type="email" name="email" required value="{{ old('email', $user->email) }}">
    </div>

    <div class="form-group">
      <label>{{ $user->exists ? 'New Password (leave blank to keep current)' : 'Password' }}</label>
      <input type="password" name="password" {{ $user->exists ? '' : 'required' }} minlength="8">
    </div>

    <div class="form-group">
      <label>Confirm Password</label>
      <input type="password" name="password_confirmation" {{ $user->exists ? '' : 'required' }} minlength="8">
    </div>

    <div class="checkbox-row" style="margin-bottom:18px;">
      <input type="checkbox" name="is_admin" id="is_admin" value="1" {{ old('is_admin', $user->is_admin) ? 'checked' : '' }}
        {{ ($user->exists && $user->id === auth()->id()) ? 'disabled' : '' }}>
      <label for="is_admin" style="margin:0;">Grant admin dashboard access</label>
    </div>
    @if($user->exists && $user->id === auth()->id())
      <input type="hidden" name="is_admin" value="1">
      <p style="color:var(--muted);font-size:12.5px;margin-top:-12px;margin-bottom:18px;">You can't remove your own admin access.</p>
    @endif

    <button type="submit" class="btn-primary">{{ $user->exists ? 'Save Changes' : 'Create User' }}</button>
    <a href="{{ route('admin.users.index') }}" class="btn-secondary">Cancel</a>
  </form>
</div>

@endsection
