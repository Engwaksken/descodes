@extends('layouts.portal')

@section('title', 'Investor / Donor Sign Up')

@section('auth-body')
<div class="portal-auth-wrap">
  <div class="portal-auth-card" style="width:520px;">
    <h1>Register as a Donor / Investor</h1>
    <p class="sub">Join our network of partners supporting Ugandan ventures</p>

    @if($errors->any())
      <div class="alert alert-error">
        <ul style="margin-left:18px;">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
      </div>
    @endif

    <form method="post" action="{{ route('portal.register.investor.store') }}">
      @csrf

      <div class="form-row">
        <div class="form-group">
          <label>Full Name</label>
          <input type="text" name="name" required value="{{ old('name') }}">
        </div>
        <div class="form-group">
          <label>Organization (optional)</label>
          <input type="text" name="organization" value="{{ old('organization') }}">
        </div>
      </div>

      <div class="form-group">
        <label>I am a...</label>
        <select name="investor_type" required>
          @foreach($types as $key => $label)
            <option value="{{ $key }}" {{ old('investor_type') === $key ? 'selected' : '' }}>{{ $label }}</option>
          @endforeach
        </select>
      </div>

      <div class="form-group">
        <label>Email Address</label>
        <input type="email" name="email" required value="{{ old('email') }}">
      </div>

      <div class="form-row">
        <div class="form-group">
          <label>Phone</label>
          <input type="text" name="phone" value="{{ old('phone') }}">
        </div>
        <div class="form-group">
          <label>Website (optional)</label>
          <input type="text" name="website" value="{{ old('website') }}">
        </div>
      </div>

      <div class="form-group">
        <label>Focus Areas / Interests</label>
        <input type="text" name="focus_areas" value="{{ old('focus_areas') }}" placeholder="e.g. FinTech, ClimateTech, women-led ventures">
      </div>

      <div class="form-group">
        <label>Short Bio</label>
        <textarea name="bio" rows="3">{{ old('bio') }}</textarea>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label>Password</label>
          <input type="password" name="password" required minlength="8">
        </div>
        <div class="form-group">
          <label>Confirm Password</label>
          <input type="password" name="password_confirmation" required minlength="8">
        </div>
      </div>

      <button type="submit" class="btn-primary" style="width:100%;">Create Account</button>
    </form>

    <p style="text-align:center;margin-top:18px;font-size:13px;color:var(--muted);">
      Already registered? <a href="{{ route('portal.login') }}" style="color:var(--teal);font-weight:600;">Log in</a> ·
      <a href="{{ route('portal.register.choose') }}" style="color:var(--teal);font-weight:600;">Back</a>
    </p>
  </div>
</div>
@endsection
