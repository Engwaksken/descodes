@extends('layouts.portal')

@section('title', 'Mentor Dashboard')

@section('content')

@if(!$mentor)
  <div class="alert alert-error">No mentor profile found on your account. Please contact support.</div>
@else

  <div class="panel">
    <h2>Welcome, {{ $mentor->name }}</h2>
    <p style="color:var(--muted);font-size:13.5px;">
      {{ $mentor->expertise ?: 'Mentor' }} @if($mentor->company) &middot; {{ $mentor->company }} @endif
    </p>
  </div>

  <div class="panel">
    <h2>Your Assigned Ventures</h2>
    @forelse($mentor->ventures as $v)
      <div class="section-card">
        <div class="section-card-head">
          <div>
            <strong>{{ $v->name }}</strong>
            <span class="tag">{{ $v->sector ?: 'No sector' }}</span>
            <span class="tag">{{ $v->stage ?: 'No stage' }}</span>
            @if($v->cohort)<span class="tag">{{ $v->cohort->name }}</span>@endif
          </div>
        </div>
        @if($v->description)<p style="color:var(--muted);font-size:13.5px;">{{ $v->description }}</p>@endif

        <details style="margin-top:10px;">
          <summary style="cursor:pointer;color:var(--teal);font-weight:600;font-size:13.5px;">Log a mentorship activity</summary>
          <form method="post" action="{{ route('portal.dashboard.mentor.activities.store') }}" style="margin-top:14px;max-width:520px;">
            @csrf
            <input type="hidden" name="venture_id" value="{{ $v->id }}">
            <div class="form-row">
              <div class="form-group">
                <label>Title</label>
                <input type="text" name="title" required placeholder="e.g. Product strategy session">
              </div>
              <div class="form-group">
                <label>Date</label>
                <input type="date" name="activity_date" required value="{{ date('Y-m-d') }}">
              </div>
            </div>
            <div class="form-group">
              <label>Notes</label>
              <textarea name="notes" rows="2"></textarea>
            </div>
            <button type="submit" class="btn-primary btn-sm">Log Activity</button>
          </form>
        </details>
      </div>
    @empty
      <p style="color:var(--muted);">No ventures assigned to you yet.</p>
    @endforelse
  </div>

  <div class="panel">
    <h2>Recent Activity Log</h2>
    <table>
      <thead><tr><th>Date</th><th>Venture</th><th>Title</th><th>Notes</th></tr></thead>
      <tbody>
        @forelse($mentor->activities as $a)
          <tr>
            <td>{{ $a->activity_date->format('M j, Y') }}</td>
            <td>{{ $a->venture->name ?? '-' }}</td>
            <td>{{ $a->title }}</td>
            <td style="max-width:320px;">{{ $a->notes }}</td>
          </tr>
        @empty
          <tr><td colspan="4" style="color:var(--muted);">No activities logged yet.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
@endif

@endsection
