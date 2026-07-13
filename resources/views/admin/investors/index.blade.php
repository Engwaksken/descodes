@extends('layouts.admin')

@section('title', 'Donors / Investors')

@section('content')

<div class="toolbar">
  <h2 style="margin:0;">Donors / Investors</h2>
  <div style="display:flex;gap:8px;">
    <a href="{{ route('admin.investors.index') }}" class="btn-secondary btn-sm">All</a>
    @foreach($statuses as $key => $label)
      <a href="{{ route('admin.investors.index', ['status' => $key]) }}" class="btn-secondary btn-sm">{{ $label }}</a>
    @endforeach
    <a href="{{ route('admin.investors.create') }}" class="btn-primary">+ Add</a>
  </div>
</div>

<div class="panel">
  <table>
    <thead><tr><th>Name</th><th>Type</th><th>Organization</th><th>Contact</th><th>Status</th><th></th></tr></thead>
    <tbody>
      @forelse($investors as $inv)
      <tr>
        <td><strong>{{ $inv->name }}</strong></td>
        <td><span class="tag">{{ ucfirst($inv->investor_type) }}</span></td>
        <td>{{ $inv->organization ?: '—' }}</td>
        <td>{{ $inv->email }}<br><span style="color:var(--muted);font-size:12px;">{{ $inv->phone }}</span></td>
        <td>
          @php $badge = ['pending' => 'badge-gold', 'approved' => 'badge-green', 'rejected' => 'badge-gray'][$inv->status] ?? 'badge-gray'; @endphp
          <span class="badge {{ $badge }}">{{ $statuses[$inv->status] ?? ucfirst($inv->status) }}</span>
        </td>
        <td style="white-space:nowrap;display:flex;gap:6px;">
          @if($inv->status !== 'approved')
          <form method="post" action="{{ route('admin.investors.approve', $inv) }}">@csrf<button type="submit" class="btn-secondary btn-sm">Approve</button></form>
          @endif
          @if($inv->status !== 'rejected')
          <form method="post" action="{{ route('admin.investors.reject', $inv) }}">@csrf<button type="submit" class="btn-secondary btn-sm">Reject</button></form>
          @endif
          <a href="{{ route('admin.investors.edit', $inv) }}" class="btn-secondary btn-sm">Edit</a>
          <form method="post" action="{{ route('admin.investors.destroy', $inv) }}" data-confirm="Delete this record?">@csrf @method('DELETE')<button type="submit" class="btn-danger btn-sm">Delete</button></form>
        </td>
      </tr>
      @empty
        <tr><td colspan="6" style="color:var(--muted);">No donors/investors found.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>

@endsection
