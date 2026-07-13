@extends('layouts.admin')

@section('title', $page->exists ? 'Edit Page' : 'Create Page')

@section('content')

<p style="margin-bottom:18px;"><a href="{{ route('admin.pages.index') }}" class="btn-secondary btn-sm">&larr; Back to Pages</a></p>

<div class="panel">
  <h2>{{ $page->exists ? 'Edit Page: '.$page->title : 'Create New Page' }}</h2>
  <form method="post" action="{{ $page->exists ? route('admin.pages.update', $page) : route('admin.pages.store') }}">
    @csrf
    @if($page->exists) @method('PUT') @endif

    <div class="form-row">
      <div class="form-group">
        <label>Page Title</label>
        <input type="text" name="title" required value="{{ old('title', $page->title) }}">
      </div>
      <div class="form-group">
        <label>URL Slug</label>
        <input type="text" name="slug" required value="{{ old('slug', $page->slug) }}">
      </div>
    </div>

    <div class="form-group">
      <label>Meta Description</label>
      <textarea name="meta_description" rows="2">{{ old('meta_description', $page->meta_description) }}</textarea>
    </div>

    @if($page->exists)
      <div class="form-row">
        <div class="form-group">
          <label>Menu Order</label>
          <input type="number" name="menu_order" value="{{ old('menu_order', $page->menu_order) }}">
        </div>
        <div class="form-group">
          <label>Status</label>
          <div class="checkbox-row" style="margin-top:10px;">
            <input type="checkbox" name="show_in_menu" id="som" {{ $page->show_in_menu ? 'checked' : '' }}>
            <label for="som" style="margin:0;">Show in navigation menu</label>
          </div>
          <div class="checkbox-row" style="margin-top:8px;">
            <input type="checkbox" name="is_published" id="pub" {{ $page->is_published ? 'checked' : '' }}>
            <label for="pub" style="margin:0;">Published (visible on site)</label>
          </div>
        </div>
      </div>
      <button type="submit" class="btn-primary">Save Changes</button>
      <a href="{{ route('admin.pages.index') }}" class="btn-secondary">Cancel</a>
    @else
      <button type="submit" class="btn-primary">Create Page</button>
    @endif
  </form>
</div>

@endsection
