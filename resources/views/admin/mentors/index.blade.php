@extends('layouts.admin')

@section('title', 'Mentors')

@section('content')

<div class="toolbar">
  <h2 style="margin:0;">Mentors</h2>
  <a href="{{ route('admin.mentors.create') }}" class="btn-primary">+ Add Mentor</a>
</div>

<div class="panel">
  <table>
    <thead><tr><th>Name</th><th>Expertise</th><th>Company</th><th>Contact</th><th>Login</th><th>Ventures</th><th>Status</th><th></th></tr></thead>
    <tbody>
      @forelse($mentors as $m)
      <tr>
        <td><strong>{{ $m->name }}</strong></td>
        <td>{{ $m->expertise ?: '—' }}</td>
        <td>{{ $m->company ?: '—' }}</td>
        <td>{{ $m->email }}<br><span style="color:var(--muted);font-size:12px;">{{ $m->phone }}</span></td>
        <td>{!! $m->user_id ? '<span class="badge badge-green">Enabled</span>' : '<span class="badge badge-gray">None</span>' !!}</td>
        <td><span class="tag">{{ $m->ventures_count }} assigned</span></td>
        <td>{!! $m->status === 'active' ? '<span class="badge badge-green">Active</span>' : '<span class="badge badge-gray">Inactive</span>' !!}</td>
        <td style="white-space:nowrap;display:flex;gap:6px;">
          <a href="{{ route('admin.mentors.edit', $m) }}" class="btn-secondary btn-sm">Edit</a>
          <form method="post" action="{{ route('admin.mentors.destroy', $m) }}" data-confirm="Delete this mentor?">@csrf @method('DELETE')<button type="submit" class="btn-danger btn-sm">Delete</button></form>
        </td>
      </tr>
      @empty
        <tr><td colspan="8" style="color:var(--muted);">No mentors added yet.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>

@endsection
