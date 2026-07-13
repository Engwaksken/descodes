@extends('layouts.admin')

@section('title', $mentor->exists ? 'Edit Mentor' : 'Add Mentor')

@section('content')

<p style="margin-bottom:18px;"><a href="{{ route('admin.mentors.index') }}" class="btn-secondary btn-sm">&larr; Back to Mentors</a></p>

<div class="panel">
  <h2>{{ $mentor->exists ? 'Edit: '.$mentor->name : 'Add New Mentor' }}</h2>
  <form method="post" action="{{ $mentor->exists ? route('admin.mentors.update', $mentor) : route('admin.mentors.store') }}" style="max-width:640px;">
    @csrf
    @if($mentor->exists) @method('PUT') @endif

    <div class="form-row">
      <div class="form-group">
        <label>Name</label>
        <input type="text" name="name" required value="{{ old('name', $mentor->name) }}">
      </div>
      <div class="form-group">
        <label>Company</label>
        <input type="text" name="company" value="{{ old('company', $mentor->company) }}">
      </div>
    </div>

    <div class="form-row">
      <div class="form-group">
        <label>Email {{ $mentor->exists ? '' : '(required for login access)' }}</label>
        <input type="email" name="email" value="{{ old('email', $mentor->email) }}">
      </div>
      <div class="form-group">
        <label>Phone</label>
        <input type="text" name="phone" value="{{ old('phone', $mentor->phone) }}">
      </div>
    </div>

    <div class="form-group">
      <label>Area of Expertise</label>
      <input type="text" name="expertise" value="{{ old('expertise', $mentor->expertise) }}" placeholder="e.g. FinTech Product Strategy">
    </div>

    <div class="form-group">
      <label>Bio</label>
      <textarea name="bio" rows="3">{{ old('bio', $mentor->bio) }}</textarea>
    </div>

    <div class="form-group" style="max-width:260px;">
      <label>Status</label>
      <select name="status">
        @foreach(\App\Models\Mentor::statuses() as $key => $label)
          <option value="{{ $key }}" {{ old('status', $mentor->status ?? 'active') === $key ? 'selected' : '' }}>{{ $label }}</option>
        @endforeach
      </select>
    </div>

    <h3>Portal Login</h3>
    @if($mentor->exists && $mentor->user_id)
      <p style="color:var(--muted);font-size:13px;margin-bottom:12px;">
        This mentor has portal login access via <strong>{{ $mentor->email }}</strong>.
      </p>
      <div class="form-group">
        <label>Reset Password (leave blank to keep current)</label>
        <input type="password" name="password" autocomplete="new-password">
      </div>
      <div class="checkbox-row" style="margin-bottom:18px;">
        <input type="checkbox" name="revoke_login" id="revoke_login" value="1">
        <label for="revoke_login" style="margin:0;color:#b23838;">Revoke portal login access</label>
      </div>
    @else
      <div class="checkbox-row" style="margin-bottom:12px;">
        <input type="checkbox" name="create_login" id="create_login" value="1">
        <label for="create_login" style="margin:0;">Grant this mentor portal login access</label>
      </div>
      <div class="form-group">
        <label>Password <span style="color:var(--muted);font-weight:400;">(leave blank to auto-generate)</span></label>
        <input type="password" name="password" autocomplete="new-password">
      </div>
      <p style="color:var(--muted);font-size:12.5px;margin-top:-10px;margin-bottom:18px;">
        Requires an email address above. Mentors log in at <code>/login</code> just like ventures and investors.
      </p>
    @endif

    <h3>Assigned Ventures</h3>
    <p style="color:var(--muted);font-size:13px;margin-bottom:10px;">Select which ventures this mentor is supporting.</p>
    <div style="max-height:220px;overflow-y:auto;border:1px solid var(--border);border-radius:8px;padding:12px;margin-bottom:20px;">
      @forelse($ventures as $v)
        <div class="checkbox-row" style="margin-bottom:8px;">
          <input type="checkbox" name="venture_ids[]" id="v_{{ $v->id }}" value="{{ $v->id }}"
            {{ in_array($v->id, old('venture_ids', $assignedVentureIds)) ? 'checked' : '' }}>
          <label for="v_{{ $v->id }}" style="margin:0;">{{ $v->name }} <span class="tag">{{ $v->sector ?: 'No sector' }}</span></label>
        </div>
      @empty
        <p style="color:var(--muted);font-size:13px;">No ventures yet.</p>
      @endforelse
    </div>

    <button type="submit" class="btn-primary">{{ $mentor->exists ? 'Save Changes' : 'Add Mentor' }}</button>
    <a href="{{ route('admin.mentors.index') }}" class="btn-secondary">Cancel</a>
  </form>
</div>

@endsection
