@extends('layouts.portal')

@section('title', 'Log In')

@section('auth-body')
<div class="portal-auth-wrap">
  <div class="portal-auth-card">
    <h1>Partner Portal Login</h1>
    <p class="sub">For registered ventures and donors/investors</p>

    @if($errors->any())
      <div class="alert alert-error">{{ $errors->first() }}</div>
    @endif

    <form method="post" action="{{ route('portal.login.attempt') }}">
      @csrf
      <div class="form-group">
        <label>Email</label>
        <input type="email" name="email" required autofocus value="{{ old('email') }}">
      </div>
      <div class="form-group">
        <label>Password</label>
        <input type="password" name="password" required>
      </div>
      <div class="checkbox-row" style="margin-bottom:16px;">
        <input type="checkbox" name="remember" id="remember">
        <label for="remember" style="margin:0;">Remember me</label>
      </div>
      <button type="submit" class="btn-primary" style="width:100%;">Log In</button>
    </form>

    <p style="text-align:center;margin-top:18px;font-size:13px;color:var(--muted);">
      Don't have an account? <a href="{{ route('portal.register.choose') }}" style="color:var(--teal);font-weight:600;">Sign up</a>
    </p>
    <a href="{{ route('home') }}" style="display:block;text-align:center;margin-top:10px;font-size:13px;color:var(--muted);">&larr; Back to website</a>
  </div>
</div>
@endsection
