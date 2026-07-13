@extends('layouts.admin')

@section('title', $venture->exists ? 'Edit Venture' : 'Add Venture')

@section('content')

<p style="margin-bottom:18px;"><a href="{{ route('admin.ventures.index') }}" class="btn-secondary btn-sm">&larr; Back to Ventures</a></p>

<div class="panel">
  <h2>{{ $venture->exists ? 'Edit: '.$venture->name : 'Add New Venture' }}</h2>
  <form method="post" action="{{ $venture->exists ? route('admin.ventures.update', $venture) : route('admin.ventures.store') }}" style="max-width:640px;">
    @csrf
    @if($venture->exists) @method('PUT') @endif

    <div class="form-row">
      <div class="form-group">
        <label>Venture Name</label>
        <input type="text" name="name" required value="{{ old('name', $venture->name) }}">
      </div>
      <div class="form-group">
        <label>Founder Name</label>
        <input type="text" name="founder_name" value="{{ old('founder_name', $venture->founder_name) }}">
      </div>
    </div>

    <div class="form-row">
      <div class="form-group">
        <label>Email</label>
        <input type="email" name="email" value="{{ old('email', $venture->email) }}">
      </div>
      <div class="form-group">
        <label>Phone</label>
        <input type="text" name="phone" value="{{ old('phone', $venture->phone) }}">
      </div>
    </div>

    <div class="form-row">
      <div class="form-group">
        <label>Sector</label>
        <select name="sector">
          <option value="">— Select —</option>
          @foreach($sectors as $s)
            <option value="{{ $s }}" {{ old('sector', $venture->sector) === $s ? 'selected' : '' }}>{{ $s }}</option>
          @endforeach
        </select>
      </div>
      <div class="form-group">
        <label>Stage</label>
        <select name="stage">
          <option value="">— Select —</option>
          @foreach($stages as $s)
            <option value="{{ $s }}" {{ old('stage', $venture->stage) === $s ? 'selected' : '' }}>{{ $s }}</option>
          @endforeach
        </select>
      </div>
    </div>

    <div class="form-row">
      <div class="form-group">
        <label>Website</label>
        <input type="text" name="website" value="{{ old('website', $venture->website) }}">
      </div>
      <div class="form-group">
        <label>Cohort</label>
        <select name="cohort_id">
          <option value="">— Unassigned —</option>
          @foreach($cohorts as $c)
            <option value="{{ $c->id }}" {{ (int) old('cohort_id', $venture->cohort_id) === $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
          @endforeach
        </select>
      </div>
    </div>

    <div class="form-group">
      <label>Description</label>
      <textarea name="description" rows="4">{{ old('description', $venture->description) }}</textarea>
    </div>

    <div class="form-group" style="max-width:260px;">
      <label>Status</label>
      <select name="status">
        @foreach($statuses as $key => $label)
          <option value="{{ $key }}" {{ old('status', $venture->status ?? 'pending') === $key ? 'selected' : '' }}>{{ $label }}</option>
        @endforeach
      </select>
    </div>

    <button type="submit" class="btn-primary">{{ $venture->exists ? 'Save Changes' : 'Add Venture' }}</button>
    <a href="{{ route('admin.ventures.index') }}" class="btn-secondary">Cancel</a>
  </form>
</div>

@endsection
