@extends('layouts.admin')

@section('title', 'Media Library')

@section('content')

<div class="panel">
  <h2>Upload New Image</h2>
  <form method="post" action="{{ route('admin.media.store') }}" enctype="multipart/form-data">
    @csrf
    <div class="form-row">
      <div class="form-group">
        <label>Choose Image File</label>
        <input type="file" name="file" accept=".jpg,.jpeg,.png,.gif,.webp,.svg" required>
      </div>
      <div class="form-group" style="display:flex;align-items:flex-end;">
        <button type="submit" class="btn-primary">Upload</button>
      </div>
    </div>
  </form>
  <p style="color:var(--muted);font-size:13px;">After uploading, copy the file path shown under each image and paste it into any "Image" field when editing sections/items, or use it as your Logo path in Settings.</p>
</div>

<div class="panel">
  <h2>Media Library</h2>
  <div class="media-grid">
    @forelse($files as $f)
      <div class="media-item">
        <img src="{{ asset($f->path) }}" alt="{{ $f->original_name }}" onerror="this.style.opacity=.2">
        <div class="media-name">{{ $f->path }}</div>
        <div style="padding:0 8px 10px;">
          <form method="post" action="{{ route('admin.media.destroy', $f) }}" data-confirm="Delete this file permanently?">
            @csrf @method('DELETE')
            <button type="submit" class="btn-danger btn-sm" style="width:100%;">Delete</button>
          </form>
        </div>
      </div>
    @empty
      <p style="color:var(--muted);">No files uploaded yet.</p>
    @endforelse
  </div>
</div>

@endsection
