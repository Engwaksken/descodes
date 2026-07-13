@extends('layouts.admin')

@section('title', 'Admin Users')

@section('content')

<div class="toolbar">
  <h2 style="margin:0;">Admin Users</h2>
  <a href="{{ route('admin.users.create') }}" class="btn-primary">+ New User</a>
</div>

<div class="panel">
  <table>
    <thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Last Login</th><th></th></tr></thead>
    <tbody>
      @foreach($users as $u)
      <tr>
        <td>
          <strong>{{ $u->name }}</strong>
          @if($u->id === auth()->id())<span class="tag">You</span>@endif
        </td>
        <td>{{ $u->email }}</td>
        <td>
          {!! $u->is_admin ? '<span class="badge badge-green">Admin</span>' : '<span class="badge badge-gray">No Access</span>' !!}
        </td>
        <td>{{ $u->last_login_at ? $u->last_login_at->diffForHumans() : '—' }}</td>
        <td style="white-space:nowrap;display:flex;gap:6px;">
          <a href="{{ route('admin.users.edit', $u) }}" class="btn-secondary btn-sm">Edit</a>
          @if($u->id !== auth()->id())
          <form method="post" action="{{ route('admin.users.destroy', $u) }}" data-confirm="Delete this user permanently?">
            @csrf @method('DELETE')
            <button type="submit" class="btn-danger btn-sm">Delete</button>
          </form>
          @endif
        </td>
      </tr>
      @endforeach
    </tbody>
  </table>
</div>

@endsection
