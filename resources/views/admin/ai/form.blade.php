@extends('layouts.admin')

@section('title', $integration->exists ? 'Edit Integration' : 'Add Integration')

@section('content')

<p style="margin-bottom:18px;"><a href="{{ route('admin.ai.index') }}" class="btn-secondary btn-sm">&larr; Back to AI Integrations</a></p>

<div class="panel">
  <h2>{{ $integration->exists ? 'Edit: '.$integration->name : 'Add New AI Integration' }}</h2>
  <form method="post" action="{{ $integration->exists ? route('admin.ai.update', $integration) : route('admin.ai.store') }}" style="max-width:560px;">
    @csrf
    @if($integration->exists) @method('PUT') @endif

    <div class="form-group">
      <label>Label</label>
      <input type="text" name="name" required value="{{ old('name', $integration->name) }}" placeholder="e.g. Production OpenAI">
    </div>

    <div class="form-group">
      <label>Provider</label>
      <select name="provider" id="provider" required onchange="applyPreset()">
        @foreach($presets as $key => $preset)
          <option value="{{ $key }}" data-endpoint="{{ $preset['default_endpoint'] }}" data-model="{{ $preset['default_model'] }}"
            {{ old('provider', $integration->provider) === $key ? 'selected' : '' }}>
            {{ $preset['label'] }}
          </option>
        @endforeach
      </select>
    </div>

    <div class="form-group">
      <label>{{ $integration->exists ? 'New API Key (leave blank to keep current)' : 'API Key' }}</label>
      <input type="password" name="api_key" {{ $integration->exists ? '' : 'required' }} autocomplete="new-password">
    </div>

    <div class="form-row">
      <div class="form-group">
        <label>API Endpoint <span style="color:var(--muted);font-weight:400;">(optional override)</span></label>
        <input type="text" name="api_endpoint" id="api_endpoint" value="{{ old('api_endpoint', $integration->api_endpoint) }}" placeholder="Auto-filled from provider preset">
      </div>
      <div class="form-group">
        <label>Model</label>
        <input type="text" name="model" id="model" value="{{ old('model', $integration->model) }}" placeholder="Auto-filled from provider preset">
      </div>
    </div>

    <div class="form-group">
      <label>Notes</label>
      <textarea name="notes" rows="2">{{ old('notes', $integration->notes) }}</textarea>
    </div>

    <div class="checkbox-row" style="margin-bottom:18px;">
      <input type="checkbox" name="is_active" id="is_active" {{ old('is_active', $integration->is_active) ? 'checked' : '' }}>
      <label for="is_active" style="margin:0;">Make this the active integration (deactivates any other)</label>
    </div>

    <button type="submit" class="btn-primary">{{ $integration->exists ? 'Save Changes' : 'Add Integration' }}</button>
    <a href="{{ route('admin.ai.index') }}" class="btn-secondary">Cancel</a>
  </form>
</div>

<script>
function applyPreset() {
  var select = document.getElementById('provider');
  var opt = select.options[select.selectedIndex];
  var endpointField = document.getElementById('api_endpoint');
  var modelField = document.getElementById('model');
  if (!endpointField.value) endpointField.placeholder = opt.getAttribute('data-endpoint') || 'Auto-filled from provider preset';
  if (!modelField.value) modelField.placeholder = opt.getAttribute('data-model') || 'Auto-filled from provider preset';
}
document.addEventListener('DOMContentLoaded', applyPreset);
</script>

@endsection
