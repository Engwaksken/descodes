@extends('layouts.portal')

@section('title', 'Venture Dashboard')

@section('content')

@if(!$venture)
  <div class="alert alert-error">No venture profile found on your account. Please contact support.</div>
@else

  @php
    $statusBadge = ['pending' => 'badge-gold', 'approved' => 'badge-green', 'rejected' => 'badge-gray'][$venture->status] ?? 'badge-gray';
    $statusLabel = \App\Models\Venture::statuses()[$venture->status] ?? ucfirst($venture->status);
  @endphp

  <div class="panel">
    <div class="toolbar" style="margin-bottom:8px;">
      <h2 style="margin:0;">{{ $venture->name }}</h2>
      <span class="badge {{ $statusBadge }}">{{ $statusLabel }}</span>
    </div>
    @if($venture->status === 'pending')
      <p style="color:var(--muted);font-size:13.5px;">Your application is under review by the Descodes Uganda team. We'll notify you once a decision is made.</p>
    @elseif($venture->status === 'approved')
      <p style="color:var(--muted);font-size:13.5px;">
        Cohort: <strong>{{ $venture->cohort->name ?? 'Not yet assigned' }}</strong>
      </p>
    @endif
  </div>

  @if($venture->mentors->count())
  <div class="panel">
    <h2>Your Mentors</h2>
    <div class="card-grid" style="grid-template-columns:repeat(2,1fr);">
      @foreach($venture->mentors as $m)
        <div class="section-card">
          <strong>{{ $m->name }}</strong>
          @if($m->expertise)<div style="color:var(--muted);font-size:13px;">{{ $m->expertise }}</div>@endif
          @if($m->email)<div style="color:var(--muted);font-size:12.5px;">{{ $m->email }}</div>@endif
        </div>
      @endforeach
    </div>
  </div>
  @endif

  <div class="panel">
    <h2>Edit Venture Profile</h2>
    <form method="post" action="{{ route('portal.dashboard.venture.update') }}" style="max-width:640px;">
      @csrf @method('PUT')

      <div class="form-row">
        <div class="form-group">
          <label>Venture Name</label>
          <input type="text" name="name" required value="{{ old('name', $venture->name) }}">
        </div>
        <div class="form-group">
          <label>Founder Name</label>
          <input type="text" name="founder_name" required value="{{ old('founder_name', $venture->founder_name) }}">
        </div>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label>Phone</label>
          <input type="text" name="phone" value="{{ old('phone', $venture->phone) }}">
        </div>
        <div class="form-group">
          <label>Website</label>
          <input type="text" name="website" value="{{ old('website', $venture->website) }}">
        </div>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label>Sector</label>
          <select name="sector">
            <option value="">- Select -</option>
            @foreach($sectors as $s)<option value="{{ $s }}" {{ old('sector', $venture->sector) === $s ? 'selected' : '' }}>{{ $s }}</option>@endforeach
          </select>
        </div>
        <div class="form-group">
          <label>Stage</label>
          <select name="stage">
            <option value="">- Select -</option>
            @foreach($stages as $s)<option value="{{ $s }}" {{ old('stage', $venture->stage) === $s ? 'selected' : '' }}>{{ $s }}</option>@endforeach
          </select>
        </div>
      </div>

      <div class="form-group">
        <label>Description</label>
        <textarea name="description" rows="4">{{ old('description', $venture->description) }}</textarea>
      </div>

      <button type="submit" class="btn-primary">Save Changes</button>
    </form>
  </div>
@endif

@endsection
