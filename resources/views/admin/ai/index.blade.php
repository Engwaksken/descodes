@extends('layouts.admin')

@section('title', 'AI Integrations')

@section('content')

@if(session('test_error'))
  <div class="alert alert-error">{{ session('test_error') }}</div>
@endif

<div class="toolbar">
  <h2 style="margin:0;">AI Integrations</h2>
  <a href="{{ route('admin.ai.create') }}" class="btn-primary">+ Add Integration</a>
</div>

<div class="panel">
  <p style="color:var(--muted);font-size:13px;margin-bottom:18px;">
    Connect any AI provider - OpenAI, Anthropic (Claude), Google Gemini, or a custom
    OpenAI-compatible endpoint. Only one integration can be <strong>active</strong> at a time;
    that's the one will use wherever AI features are enabled.
  </p>

  @forelse($integrations as $i)
    <div class="section-card">
      <div class="section-card-head">
        <div>
          <strong>{{ $i->name }}</strong>
          <span class="tag">{{ $presets[$i->provider]['label'] ?? ucfirst($i->provider) }}</span>
          @if($i->model)<span class="tag">{{ $i->model }}</span>@endif
          @if($i->is_active)<span class="badge badge-green">Active</span>@endif
          @if($i->last_test_result === 'success')<span class="badge badge-green">Last test: OK</span>@endif
          @if($i->last_test_result === 'failed')<span class="badge badge-gray" style="color:#b23838;background:#fdeaea;">Last test: Failed</span>@endif
        </div>
        <div style="display:flex;gap:6px;">
          <form method="post" action="{{ route('admin.ai.test', $i) }}">
            @csrf
            <button type="submit" class="btn-secondary btn-sm">Test Connection</button>
          </form>
          <a href="{{ route('admin.ai.edit', $i) }}" class="btn-secondary btn-sm">Edit</a>
          <form method="post" action="{{ route('admin.ai.destroy', $i) }}" data-confirm="Delete this integration?">
            @csrf @method('DELETE')
            <button type="submit" class="btn-danger btn-sm">Delete</button>
          </form>
        </div>
      </div>
      @if($i->notes)<p style="color:var(--muted);font-size:13.5px;">{{ $i->notes }}</p>@endif
      @if($i->last_tested_at)<p style="color:var(--muted);font-size:12px;">Last tested {{ $i->last_tested_at->diffForHumans() }}</p>@endif
    </div>
  @empty
    <p style="color:var(--muted);">No AI integrations added yet - click "+ Add Integration" above.</p>
  @endforelse
</div>

@endsection
