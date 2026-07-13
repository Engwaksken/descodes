@extends('layouts.portal')

@section('title', 'Join Descodes Uganda')

@section('auth-body')
<div class="portal-auth-wrap">
  <div class="portal-auth-card" style="width:560px;">
    <h1>Join Descodes Uganda Holdings</h1>
    <p class="sub">Choose the account type that fits you best</p>

    <div class="role-choice-grid">
      <a href="{{ route('portal.register.venture') }}" class="role-choice-card">
        <div class="icon"><i class="fas fa-rocket"></i></div>
        <h3>Venture / Startup</h3>
        <p>Apply for incubation, acceleration, and mentorship support.</p>
        <span class="btn-primary btn-sm">Sign Up as a Venture</span>
      </a>
      <a href="{{ route('portal.register.investor') }}" class="role-choice-card">
        <div class="icon"><i class="fas fa-sack-dollar"></i></div>
        <h3>Donor / Investor</h3>
        <p>Discover investable ventures and support our mission.</p>
        <span class="btn-primary btn-sm">Sign Up as a Donor/Investor</span>
      </a>
    </div>

    <p style="text-align:center;margin-top:22px;font-size:13px;color:var(--muted);">
      Already have an account? <a href="{{ route('portal.login') }}" style="color:var(--teal);font-weight:600;">Log in</a>
    </p>
  </div>
</div>
@endsection