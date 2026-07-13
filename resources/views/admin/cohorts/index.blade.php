@extends('layouts.admin')

@section('title', 'Cohorts')

@section('content')

<div class="toolbar">
  <h2 style="margin:0;">Cohorts</h2>
  <a href="{{ route('admin.cohorts.create') }}" class="btn-primary">+ New Cohort</a>
</div>

<div class="panel">
  <table>
    <thead><tr><th>Name</th><th>Dates</th><th>Status</th><th>Ventures</th><th></th></tr></thead>
    <tbody>
      @forelse($cohorts as $c)
      <tr>
        <td><strong>{{ $c->name }}</strong></td>
        <td>
          @if($c->start_date || $c->end_date)
            {{ optional($c->start_date)->format('M Y') }} &ndash; {{ optional($c->end_date)->format('M Y') ?: 'Ongoing' }}
          @else
            —
          @endif
        </td>
        <td>
          @php $badge = ['upcoming' => 'badge-gray', 'active' => 'badge-green', 'completed' => 'badge-gold'][$c->status] ?? 'badge-gray'; @endphp
          <span class="badge {{ $badge }}">{{ ucfirst($c->status) }}</span>
        </td>
        <td><span class="tag">{{ $c->ventures_count }} ventures</span></td>
        <td style="white-space:nowrap;display:flex;gap:6px;">
          <a href="{{ route('admin.cohorts.edit', $c) }}" class="btn-secondary btn-sm">Edit</a>
          <form method="post" action="{{ route('admin.cohorts.destroy', $c) }}" data-confirm="Delete this cohort? Ventures in it will be unassigned, not deleted.">
            @csrf @method('DELETE')
            <button type="submit" class="btn-danger btn-sm">Delete</button>
          </form>
        </td>
      </tr>
      @empty
        <tr><td colspan="5" style="color:var(--muted);">No cohorts yet.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>

@endsection
