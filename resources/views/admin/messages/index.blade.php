@extends('layouts.admin')

@section('title', 'Contact Messages')

@section('content')

<div class="panel">
  <div class="toolbar">
    <h2 style="margin:0;">Visitor Enquiries</h2>
    <a href="{{ route('admin.messages.export') }}" class="btn-secondary"><i class="fas fa-excel"></i> Export to Excel</a>
  </div>
  <table>
    <thead><tr><th>Status</th><th>Name</th><th>Email</th><th>Subject</th><th>Message</th><th>Date</th><th></th></tr></thead>
    <tbody>
      @forelse($messages as $m)
        <tr>
          <td>{!! $m->is_read ? '<span class="badge badge-gray">Read</span>' : '<span class="badge badge-gold">New</span>' !!}</td>
          <td>{{ $m->name }}</td>
          <td><a href="mailto:{{ $m->email }}">{{ $m->email }}</a></td>
          <td>{{ $m->subject ?: '—' }}</td>
          <td style="max-width:280px;">{{ \Illuminate\Support\Str::limit($m->message, 100) }}</td>
          <td>{{ $m->created_at->format('M j, Y g:ia') }}</td>
          <td style="white-space:nowrap;display:flex;gap:6px;">
            @if(!$m->is_read)
            <form method="post" action="{{ route('admin.messages.read', $m) }}">
              @csrf
              <button type="submit" class="btn-secondary btn-sm">Mark Read</button>
            </form>
            @endif
            <form method="post" action="{{ route('admin.messages.destroy', $m) }}" data-confirm="Delete this message?">
              @csrf @method('DELETE')
              <button type="submit" class="btn-danger btn-sm">Delete</button>
            </form>
          </td>
        </tr>
      @empty
        <tr><td colspan="7" style="color:var(--muted);">No messages yet.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>

@endsection
