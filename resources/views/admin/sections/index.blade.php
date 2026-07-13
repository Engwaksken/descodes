@extends('layouts.admin')

@section('title', 'Manage Content: '.$page->title)

@section('content')

@php
  $editSection = request('edit') ? $sections->firstWhere('id', (int) request('edit')) : null;
@endphp

<p style="margin-bottom:18px;"><a href="{{ route('admin.pages.index') }}" class="btn-secondary btn-sm">&larr; Back to Pages</a></p>

<div class="panel">
  <h2>{{ $editSection ? 'Edit Section' : 'Add New Section' }}</h2>
  <form method="post" action="{{ $editSection ? route('admin.pages.sections.update', [$page, $editSection]) : route('admin.pages.sections.store', $page) }}">
    @csrf
    @if($editSection) @method('PUT') @endif

    <div class="form-row">
      @if(!$editSection)
      <div class="form-group">
        <label>Section Key (unique, e.g. "hero")</label>
        <input type="text" name="section_key" required>
      </div>
      <div class="form-group">
        <label>Section Layout Type</label>
        <select name="section_type" required>
          @foreach($sectionTypes as $val => $label)
            <option value="{{ $val }}">{{ $label }}</option>
          @endforeach
        </select>
      </div>
      @else
      <div class="form-group">
        <label>Section Key</label>
        <input type="text" value="{{ $editSection->section_key }}" disabled>
      </div>
      <div class="form-group">
        <label>Layout Type</label>
        <input type="text" value="{{ $sectionTypes[$editSection->section_type] ?? $editSection->section_type }}" disabled>
      </div>
      @endif
    </div>

    <div class="form-row">
      <div class="form-group">
        <label>Title / Heading</label>
        <input type="text" name="title" value="{{ old('title', $editSection->title ?? '') }}">
      </div>
      <div class="form-group">
        <label>Subtitle / Label</label>
        <input type="text" name="subtitle" value="{{ old('subtitle', $editSection->subtitle ?? '') }}">
      </div>
    </div>

    <div class="form-group">
      <label>Content / Body Text</label>
      <textarea name="content" rows="4">{{ old('content', $editSection->content ?? '') }}</textarea>
    </div>

    <div class="form-row">
      <div class="form-group">
        <label>Sort Order</label>
        <input type="number" name="sort_order" value="{{ old('sort_order', $editSection->sort_order ?? 10) }}">
      </div>
      @if($editSection)
      <div class="form-group">
        <label>Visibility</label>
        <div class="checkbox-row" style="margin-top:10px;">
          <input type="checkbox" name="is_active" id="isact" {{ $editSection->is_active ? 'checked' : '' }}>
          <label for="isact" style="margin:0;">Active (shown on site)</label>
        </div>
      </div>
      @endif
    </div>

    @if($editSection)
      <button type="submit" class="btn-primary">Save Section</button>
      <a href="{{ route('admin.pages.sections.index', $page) }}" class="btn-secondary">Cancel</a>
    @else
      <button type="submit" class="btn-primary">Add Section</button>
    @endif
  </form>
</div>

<div class="panel">
  <h2>Sections on this Page</h2>
  @forelse($sections as $s)
    <div class="section-card">
      <div class="section-card-head">
        <div>
          <strong>{{ $s->title ?: $s->section_key }}</strong>
          <span class="tag">{{ $sectionTypes[$s->section_type] ?? $s->section_type }}</span>
          @if(!$s->is_active)<span class="badge badge-gray">Hidden</span>@endif
          <span class="tag">{{ $s->items_count }} items</span>
        </div>
        <div style="display:flex;gap:6px;">
          <a href="{{ route('admin.sections.items.index', $s) }}" class="btn-secondary btn-sm">Manage Items</a>
          <a href="{{ route('admin.pages.sections.index', $page) }}?edit={{ $s->id }}" class="btn-secondary btn-sm">Edit</a>
          <form method="post" action="{{ route('admin.pages.sections.destroy', [$page, $s]) }}" data-confirm="Delete this section and all its items?">
            @csrf @method('DELETE')
            <button type="submit" class="btn-danger btn-sm">Delete</button>
          </form>
        </div>
      </div>
      @if($s->subtitle)<p style="color:var(--muted);font-size:13.5px;">{{ $s->subtitle }}</p>@endif
    </div>
  @empty
    <p style="color:var(--muted);">No sections yet — add one above.</p>
  @endforelse
</div>

@endsection
