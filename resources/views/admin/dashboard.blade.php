@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')

<div class="stat-widgets">
  <div class="widget"><div class="num">{{ $pageCount }}</div><div class="label">Pages</div></div>
  <div class="widget"><div class="num">{{ $sectionCount }}</div><div class="label">Content Sections</div></div>
  <div class="widget"><div class="num">{{ $mediaCount }}</div><div class="label">Media Files</div></div>
  <div class="widget"><div class="num">{{ $unreadCount }} / {{ $messageCount }}</div><div class="label">Unread Messages</div></div>
</div>



<div class="panel">
  <h2>Recent Messages</h2>
  <table>
    <thead><tr><th>Name</th><th>Email</th><th>Subject</th><th>Date</th><th></th></tr></thead>
    <tbody>
      @forelse($recentMessages as $m)
        <tr>
          <td>{{ $m->name }}</td>
          <td>{{ $m->email }}</td>
          <td>{{ $m->subject ?: '—' }}</td>
          <td>{{ $m->created_at->format('M j, Y') }}</td>
          <td><a href="{{ route('admin.messages.index') }}" class="btn-secondary btn-sm">View</a></td>
        </tr>
      @empty
        <tr><td colspan="5" style="color:var(--muted);">No messages yet.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>

@endsection
