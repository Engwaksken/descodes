@extends('layouts.portal')

@section('title', 'Investor Dashboard')

@section('content')

@if(!$investor)
  <div class="alert alert-error">No investor profile found on your account. Please contact support.</div>
@else

  @php
    $statusBadge = ['pending' => 'badge-gold', 'approved' => 'badge-green', 'rejected' => 'badge-gray'][$investor->status] ?? 'badge-gray';
    $statusLabel = \App\Models\Investor::statuses()[$investor->status] ?? ucfirst($investor->status);
  @endphp

  <div class="panel">
    <div class="toolbar" style="margin-bottom:8px;">
      <h2 style="margin:0;">Welcome, {{ $investor->name }}</h2>
      <span class="badge {{ $statusBadge }}">{{ $statusLabel }}</span>
    </div>
    @if($investor->status === 'pending')
      <p style="color:var(--muted);font-size:13.5px;">Your account is pending review by the Descodes Uganda team.</p>
    @endif
  </div>

  <div class="panel">
    <h2>Approved Venture Pipeline</h2>
    <p style="color:var(--muted);font-size:13px;margin-bottom:16px;">Ventures that have been reviewed and approved by our team.</p>
    <table>
      <thead><tr><th>Venture</th><th>Sector</th><th>Stage</th><th>Cohort</th></tr></thead>
      <tbody>
        @forelse($ventures as $v)
          <tr>
            <td><strong>{{ $v->name }}</strong>@if($v->website)<br><a href="{{ $v->website }}" target="_blank" style="font-size:12px;color:var(--teal);">{{ $v->website }}</a>@endif</td>
            <td>{{ $v->sector ?: '-' }}</td>
            <td>{{ $v->stage ?: '-' }}</td>
            <td>{{ $v->cohort->name ?? '-' }}</td>
          </tr>
        @empty
          <tr><td colspan="4" style="color:var(--muted);">No approved ventures yet - check back soon.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div class="panel">
    <h2>Edit Your Profile</h2>
    <form method="post" action="{{ route('portal.dashboard.investor.update') }}" style="max-width:640px;">
      @csrf @method('PUT')

      <div class="form-row">
        <div class="form-group">
          <label>Name</label>
          <input type="text" name="name" required value="{{ old('name', $investor->name) }}">
        </div>
        <div class="form-group">
          <label>Organization</label>
          <input type="text" name="organization" value="{{ old('organization', $investor->organization) }}">
        </div>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label>Type</label>
          <select name="investor_type">
            @foreach($types as $key => $label)
              <option value="{{ $key }}" {{ old('investor_type', $investor->investor_type) === $key ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
          </select>
        </div>
        <div class="form-group">
          <label>Phone</label>
          <input type="text" name="phone" value="{{ old('phone', $investor->phone) }}">
        </div>
      </div>

      <div class="form-group">
        <label>Website</label>
        <input type="text" name="website" value="{{ old('website', $investor->website) }}">
      </div>

      <div class="form-group">
        <label>Focus Areas / Interests</label>
        <input type="text" name="focus_areas" value="{{ old('focus_areas', $investor->focus_areas) }}">
      </div>

      <div class="form-group">
        <label>Bio</label>
        <textarea name="bio" rows="3">{{ old('bio', $investor->bio) }}</textarea>
      </div>

      <button type="submit" class="btn-primary">Save Changes</button>
    </form>
  </div>
@endif

@endsection
