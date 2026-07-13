@extends('layouts.admin')

@section('title', 'Pages')

@section('content')

<div class="toolbar">
  <h2 style="margin:0;">All Pages</h2>
  <div style="display:flex;gap:8px;">
    <a href="{{ route('admin.export.company-profile') }}" class="btn-secondary">&#128196; Download Full Company Profile (PDF)</a>
    <a href="{{ route('admin.pages.create') }}" class="btn-primary">+ New Page</a>
  </div>
</div>

<div class="panel">
  <table>
    <thead><tr><th>Title</th><th>Slug</th><th>Menu</th><th>Published</th><th>Sections</th><th></th></tr></thead>
    <tbody>
      @foreach($pages as $p)
      <tr>
        <td><strong>{{ $p->title }}</strong></td>
        <td><code>/{{ $p->slug }}</code></td>
        <td>{!! $p->show_in_menu ? '<span class="badge badge-green">Visible</span>' : '<span class="badge badge-gray">Hidden</span>' !!}</td>
        <td>{!! $p->is_published ? '<span class="badge badge-green">Published</span>' : '<span class="badge badge-gray">Draft</span>' !!}</td>
        <td><span class="tag">{{ $p->sections_count }} sections</span></td>
        <td style="white-space:nowrap;display:flex;gap:6px;">
          <a href="{{ route('admin.pages.sections.index', $p) }}" class="btn-secondary btn-sm">Manage Content</a>
          <a href="{{ route('admin.pages.pdf', $p) }}" class="btn-secondary btn-sm">PDF</a>
          <a href="{{ route('admin.pages.edit', $p) }}" class="btn-secondary btn-sm">Edit</a>
          <form method="post" action="{{ route('admin.pages.destroy', $p) }}" data-confirm="Delete this page and all its content?">
            @csrf @method('DELETE')
            <button type="submit" class="btn-danger btn-sm">Delete</button>
          </form>
        </td>
      </tr>
      @endforeach
    </tbody>
  </table>
</div>

@endsection
