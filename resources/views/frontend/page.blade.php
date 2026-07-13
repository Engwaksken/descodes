@extends('layouts.frontend')

@section('title', $page->title)

@section('content')
  @forelse($sections as $section)
    @includeIf('frontend.sections.'.$section->section_type, ['section' => $section])
  @empty
    <section class="section">
      <div class="container">
        <div class="section-header">
          <h2 class="section-title">{{ $page->title }}</h2>
          <p class="section-sub">This page has no content yet. Add sections from the admin dashboard.</p>
        </div>
      </div>
    </section>
  @endforelse
@endsection
