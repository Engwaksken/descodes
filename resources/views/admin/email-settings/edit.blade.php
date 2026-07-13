@extends('layouts.admin')

@section('title', 'Email Settings')

@section('content')

@if(session('test_error'))
  <div class="alert alert-error">{{ session('test_error') }}</div>
@endif

@php
  // With App\Casts\SafeEncrypted, a password that can't be decrypted (plain
  // text inserted directly into the DB, or encrypted under a since-rotated
  // APP_KEY) reads back as null instead of throwing. Detect that state here
  // so we can prompt the admin to re-enter it, rather than failing silently.
  $hasStoredPassword = $setting->exists && !empty($setting->getRawOriginal('smtp_password'));
  $passwordUnreadable = $hasStoredPassword && is_null($setting->smtp_password);
@endphp

@if($passwordUnreadable)
  <div class="alert alert-error">
    <strong>The stored SMTP password can't be read.</strong>
    It may have been entered directly into the database (bypassing encryption) or
    encrypted under a different <code>APP_KEY</code>. Please re-enter the password
    below and save to fix this.
  </div>
@endif

<div class="panel">
  <h2>SMTP Configuration</h2>
  <p style="color:var(--muted);font-size:13px;margin-bottom:18px;">
    These settings are stored in the database and take priority over the <code>.env</code> mail
    configuration. Leave "New Password" blank when saving to keep the currently stored password.
  </p>

  <form method="post" action="{{ route('admin.email-settings.update') }}">
    @csrf @method('PUT')

    <div class="form-row">
      <div class="form-group">
        <label>SMTP Host</label>
        <input type="text" name="smtp_host" required value="{{ old('smtp_host', $setting->smtp_host) }}" placeholder="mail.yourdomain.com">
      </div>
      <div class="form-group">
        <label>SMTP Port</label>
        <input type="number" name="smtp_port" required value="{{ old('smtp_port', $setting->smtp_port ?? 587) }}">
      </div>
    </div>

    <div class="form-row">
      <div class="form-group">
        <label>SMTP Username</label>
        <input type="text" name="smtp_user" value="{{ old('smtp_user', $setting->smtp_user) }}">
      </div>
      <div class="form-group">
        <label>
          {{ $hasStoredPassword ? 'New Password (leave blank to keep current)' : 'SMTP Password' }}
          @if($hasStoredPassword && !$passwordUnreadable)
            <span class="tag" style="color:#1a7a53;background:#e4f6ef;">Password set</span>
          @elseif($passwordUnreadable)
            <span class="tag" style="color:#b23838;background:#fdeaea;">Unreadable — re-enter</span>
          @endif
        </label>
        <input type="password" name="smtp_password" autocomplete="new-password" {{ $passwordUnreadable ? 'required' : '' }}>
      </div>
    </div>

    <div class="form-row">
      <div class="form-group">
        <label>Encryption</label>
        <select name="smtp_secure">
          <option value="tls" {{ old('smtp_secure', $setting->smtp_secure ?? 'tls') === 'tls' ? 'selected' : '' }}>TLS (STARTTLS)</option>
          <option value="ssl" {{ old('smtp_secure', $setting->smtp_secure ?? '') === 'ssl' ? 'selected' : '' }}>SSL</option>
          <option value="none" {{ old('smtp_secure', $setting->smtp_secure ?? '') === '' ? 'selected' : '' }}>None</option>
        </select>
      </div>
      <div class="form-group">
        <div class="checkbox-row" style="margin-top:32px;">
          <input type="checkbox" name="is_active" id="es_active" value="1" {{ old('is_active', $setting->is_active ?? true) ? 'checked' : '' }}>
          <label for="es_active" style="margin:0;">Use these settings (instead of .env)</label>
        </div>
      </div>
    </div>

    <div class="form-row">
      <div class="form-group">
        <label>From Email</label>
        <input type="email" name="from_email" required value="{{ old('from_email', $setting->from_email) }}">
      </div>
      <div class="form-group">
        <label>From Name</label>
        <input type="text" name="from_name" value="{{ old('from_name', $setting->from_name) }}">
      </div>
    </div>

    <button type="submit" class="btn-primary">Save Email Settings</button>
  </form>
</div>

@if($setting->exists)
<div class="panel">
  <h2>Send Test Email</h2>
  @if($passwordUnreadable)
    <p style="color:var(--muted);font-size:13px;margin-bottom:14px;">
      Fix the password above and save before sending a test — otherwise this will
      likely fail (or silently fall back to your <code>.env</code> mail credentials, if any).
    </p>
  @endif
  <form method="post" action="{{ route('admin.email-settings.test') }}" style="display:flex;gap:10px;align-items:flex-end;max-width:520px;">
    @csrf
    <div class="form-group" style="flex:1;margin-bottom:0;">
      <label>Send test email to</label>
      <input type="email" name="test_email" required placeholder="you@example.com">
    </div>
    <button type="submit" class="btn-secondary">Send Test</button>
  </form>
</div>
@endif

@endsection