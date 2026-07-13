@extends('layouts.admin')

@section('title', $investor->exists ? 'Edit Investor' : 'Add Investor')

@section('content')

<p style="margin-bottom:18px;"><a href="{{ route('admin.investors.index') }}" class="btn-secondary btn-sm">&larr; Back to Donors / Investors</a></p>

<div class="panel">
  <h2>{{ $investor->exists ? 'Edit: '.$investor->name : 'Add New Donor / Investor' }}</h2>
  <form method="post" action="{{ $investor->exists ? route('admin.investors.update', $investor) : route('admin.investors.store') }}" style="max-width:640px;">
    @csrf
    @if($investor->exists) @method('PUT') @endif

    <div class="form-row">
      <div class="form-group">
        <label>Name</label>
        <input type="text" name="name" required value="{{ old('name', $investor->name) }}">
      </div>
      <div class="form-group">
        <label>Organization</label>
        <input type="text" name="organization" value="{{ old('organization', $investor->organization) }}">
      </div>
    </div>

    <div class="form-row">
      <div class="form-group">
        <label>Type</label>
        <select name="investor_type">
          @foreach($types as $key => $label)
            <option value="{{ $key }}" {{ old('investor_type', $investor->investor_type ?? 'investor') === $key ? 'selected' : '' }}>{{ $label }}</option>
          @endforeach
        </select>
      </div>
      <div class="form-group">
        <label>Status</label>
        <select name="status">
          @foreach($statuses as $key => $label)
            <option value="{{ $key }}" {{ old('status', $investor->status ?? 'pending') === $key ? 'selected' : '' }}>{{ $label }}</option>
          @endforeach
        </select>
      </div>
    </div>

    <div class="form-row">
      <div class="form-group">
        <label>Email</label>
        <input type="email" name="email" value="{{ old('email', $investor->email) }}">
      </div>
      <div class="form-group">
        <label>Phone</label>
        <input type="text" name="phone" value="{{ old('phone', $investor->phone) }}">
      </div>
    </div>

    <div class="form-group">
      <label>Website</label>
      <input type="text" name="website" value="{{ old('website', $investor->website) }}">
    </div>

    <div class="form-group">
      <label>Focus Areas / Interests</label>
      <textarea name="focus_areas" rows="2">{{ old('focus_areas', $investor->focus_areas) }}</textarea>
    </div>

    <div class="form-group">
      <label>Bio</label>
      <textarea name="bio" rows="3">{{ old('bio', $investor->bio) }}</textarea>
    </div>

    <button type="submit" class="btn-primary">{{ $investor->exists ? 'Save Changes' : 'Add' }}</button>
    <a href="{{ route('admin.investors.index') }}" class="btn-secondary">Cancel</a>
  </form>
</div>

@endsection
