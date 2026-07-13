@extends('layouts.portal')

@section('title', 'Venture Sign Up')

@section('auth-body')
<div class="portal-auth-wrap">
  <div class="portal-auth-card" style="width:520px;">
    <h1>Register Your Venture</h1>
    <p class="sub">Tell us about your startup to begin the application process</p>

    @if($errors->any())
      <div class="alert alert-error">
        <ul style="margin-left:18px;">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
      </div>
    @endif

    <form method="post" action="{{ route('portal.register.venture.store') }}">
      @csrf

      <div class="form-row">
        <div class="form-group">
          <label>Venture Name</label>
          <input type="text" name="venture_name" required value="{{ old('venture_name') }}">
        </div>
        <div class="form-group">
          <label>Founder Name</label>
          <input type="text" name="founder_name" required value="{{ old('founder_name') }}">
        </div>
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

      <div class="form-row">
        <div class="form-group">
          <label>Sector</label>
          <select name="sector">
            <option value="">Select Sector</option>
            @foreach($sectors as $s)<option value="{{ $s }}" {{ old('sector') === $s ? 'selected' : '' }}>{{ $s }}</option>@endforeach
          </select>
        </div>
        <div class="form-group">
          <label>Stage</label>
          <select name="stage">
            <option value="">Select Stage</option>
            @foreach($stages as $s)<option value="{{ $s }}" {{ old('stage') === $s ? 'selected' : '' }}>{{ $s }}</option>@endforeach
          </select>
        </div>
      </div>

      <div class="form-group">
        <label>Brief Description</label>
        <textarea name="description" rows="3">{{ old('description') }}</textarea>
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

      <button type="submit" class="btn-primary" style="width:100%;">Submit Application</button>
    </form>

    <p style="text-align:center;margin-top:18px;font-size:13px;color:var(--muted);">
      Already registered? <a href="{{ route('portal.login') }}" style="color:var(--teal);font-weight:600;">Log in</a> ·
      <a href="{{ route('portal.register.choose') }}" style="color:var(--teal);font-weight:600;">Back</a>
    </p>
  </div>
</div>
@endsection
