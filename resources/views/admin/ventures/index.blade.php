@extends('layouts.admin')

@section('title', 'Ventures')

@section('content')

<div class="toolbar">
  <h2 style="margin:0;">Ventures</h2>
  <div style="display:flex;gap:8px;">
    <a href="{{ route('admin.ventures.index') }}" class="btn-secondary btn-sm {{ !request('status') ? 'active' : '' }}">All</a>
    @foreach($statuses as $key => $label)
      <a href="{{ route('admin.ventures.index', ['status' => $key]) }}" class="btn-secondary btn-sm">{{ $label }}</a>
    @endforeach
    <a href="{{ route('admin.ventures.create') }}" class="btn-primary">+ Add Venture</a>
  </div>
</div>

<div class="panel">
  <table>
    <thead><tr><th>Venture</th><th>Founder</th><th>Sector</th><th>Cohort</th><th>Mentors</th><th>Status</th><th></th></tr></thead>
    <tbody>
      @forelse($ventures as $v)
      <tr>
        <td><strong>{{ $v->name }}</strong></td>
        <td>{{ $v->founder_name }}<br><span style="color:var(--muted);font-size:12px;">{{ $v->email }}</span></td>
        <td>{{ $v->sector ?: '—' }}</td>
        <td>{{ $v->cohort->name ?? '—' }}</td>
        <td><span class="tag">{{ $v->mentors_count }}</span></td>
        <td>
          @php $badge = ['pending' => 'badge-gold', 'approved' => 'badge-green', 'rejected' => 'badge-gray'][$v->status] ?? 'badge-gray'; @endphp
          <span class="badge {{ $badge }}">{{ $statuses[$v->status] ?? ucfirst($v->status) }}</span>
        </td>
        <td style="white-space:nowrap;display:flex;gap:6px;">
          @if($v->status !== 'approved')
          <form method="post" action="{{ route('admin.ventures.approve', $v) }}">@csrf<button type="submit" class="btn-secondary btn-sm">Approve</button></form>
          @endif
          @if($v->status !== 'rejected')
          <form method="post" action="{{ route('admin.ventures.reject', $v) }}">@csrf<button type="submit" class="btn-secondary btn-sm">Reject</button></form>
          @endif
          <a href="{{ route('admin.ventures.edit', $v) }}" class="btn-secondary btn-sm">Edit</a>
          <form method="post" action="{{ route('admin.ventures.destroy', $v) }}" data-confirm="Delete this venture?">@csrf @method('DELETE')<button type="submit" class="btn-danger btn-sm">Delete</button></form>
        </td>
      </tr>
      @empty
        <tr><td colspan="7" style="color:var(--muted);">No ventures found.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>

@endsection
