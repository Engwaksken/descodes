@extends('layouts.admin')

@section('title', 'Manage Items: '.($section->title ?: $section->section_key))

@section('content')

@php
  $editItem = request('edit') ? $items->firstWhere('id', (int) request('edit')) : null;
@endphp

<p style="margin-bottom:18px;">
  <a href="{{ route('admin.pages.sections.index', $section->page) }}" class="btn-secondary btn-sm">&larr; Back to {{ $section->page->title }} Sections</a>
</p>

<div class="panel">
  <h2>{{ $editItem ? 'Edit Item' : 'Add New Item' }}</h2>
  <form method="post" action="{{ $editItem ? route('admin.sections.items.update', [$section, $editItem]) : route('admin.sections.items.store', $section) }}">
    @csrf
    @if($editItem) @method('PUT') @endif

    <div class="form-row">
      <div class="form-group">
        <label>Title</label>
        <input type="text" name="title" value="{{ old('title', $editItem->title ?? '') }}">
      </div>
      <div class="form-group">
        <label>Subtitle / Badge (optional)</label>
        <input type="text" name="subtitle" value="{{ old('subtitle', $editItem->subtitle ?? '') }}">
      </div>
    </div>

    <div class="form-group">
      <label>Description</label>
      <textarea name="description" rows="3">{{ old('description', $editItem->description ?? '') }}</textarea>
    </div>

    <div class="form-row">
      <div class="form-group">
        <label>Icon</label>
        <select name="icon">
          @foreach($iconOptions as $ic)
            <option value="{{ $ic }}" {{ (old('icon', $editItem->icon ?? '') === $ic) ? 'selected' : '' }}>{{ ucfirst($ic) }}</option>
          @endforeach
        </select>
      </div>
      <div class="form-group">
        <label>Icon Background Color</label>
        <input type="color" name="color" value="{{ old('color', $editItem->color ?? '#1E8A8A') }}">
      </div>
    </div>

    <div class="form-row">
      <div class="form-group">
        <label>Image (optional — pick from Media Library)</label>
        <input type="text" name="image" placeholder="storage/uploads/filename.jpg" value="{{ old('image', $editItem->image ?? '') }}">
      </div>
      <div class="form-group">
        <label>Sort Order</label>
        <input type="number" name="sort_order" value="{{ old('sort_order', $editItem->sort_order ?? 10) }}">
      </div>
    </div>

    @if($editItem)
      <div class="checkbox-row" style="margin-bottom:16px;">
        <input type="checkbox" name="is_active" id="itemact" {{ $editItem->is_active ? 'checked' : '' }}>
        <label for="itemact" style="margin:0;">Active (shown on site)</label>
      </div>
      <button type="submit" class="btn-primary">Save Item</button>
      <a href="{{ route('admin.sections.items.index', $section) }}" class="btn-secondary">Cancel</a>
    @else
      <button type="submit" class="btn-primary">Add Item</button>
    @endif
  </form>
</div>

<div class="panel">
  <h2>Items in "{{ $section->title ?: $section->section_key }}"</h2>
  @forelse($items as $it)
    <div class="item-row">
      <div>
        @if($it->color)<span class="color-swatch" style="background:{{ $it->color }};"></span>@endif
        <strong>{{ $it->title }}</strong>
        @if($it->subtitle)<span class="tag">{{ $it->subtitle }}</span>@endif
        @if(!$it->is_active)<span class="badge badge-gray">Hidden</span>@endif
        <div style="color:var(--muted);font-size:13px;margin-top:4px;max-width:520px;">{{ \Illuminate\Support\Str::limit($it->description, 130) }}</div>
      </div>
      <div style="display:flex;gap:6px;">
        <a href="{{ route('admin.sections.items.index', $section) }}?edit={{ $it->id }}" class="btn-secondary btn-sm">Edit</a>
        <form method="post" action="{{ route('admin.sections.items.destroy', [$section, $it]) }}" data-confirm="Delete this item?">
          @csrf @method('DELETE')
          <button type="submit" class="btn-danger btn-sm">Delete</button>
        </form>
      </div>
    </div>
  @empty
    <p style="color:var(--muted);">No items yet — add one above.</p>
  @endforelse
</div>

@endsection
