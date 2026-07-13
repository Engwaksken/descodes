@extends('layouts.admin')

@section('title', $cohort->exists ? 'Edit Cohort' : 'New Cohort')

@section('content')

<p style="margin-bottom:18px;"><a href="{{ route('admin.cohorts.index') }}" class="btn-secondary btn-sm">&larr; Back to Cohorts</a></p>

<div class="panel">
  <h2>{{ $cohort->exists ? 'Edit: '.$cohort->name : 'New Cohort' }}</h2>
  <form method="post" action="{{ $cohort->exists ? route('admin.cohorts.update', $cohort) : route('admin.cohorts.store') }}" style="max-width:560px;">
    @csrf
    @if($cohort->exists) @method('PUT') @endif

    <div class="form-group">
      <label>Cohort Name</label>
      <input type="text" name="name" required value="{{ old('name', $cohort->name) }}" placeholder="e.g. Cohort 2026-A">
    </div>

    <div class="form-group">
      <label>Description</label>
      <textarea name="description" rows="3">{{ old('description', $cohort->description) }}</textarea>
    </div>

    <div class="form-row">
      <div class="form-group">
        <label>Start Date</label>
        <input type="date" name="start_date" value="{{ old('start_date', optional($cohort->start_date)->format('Y-m-d')) }}">
      </div>
      <div class="form-group">
        <label>End Date</label>
        <input type="date" name="end_date" value="{{ old('end_date', optional($cohort->end_date)->format('Y-m-d')) }}">
      </div>
    </div>

    <div class="form-group">
      <label>Status</label>
      <select name="status">
        @foreach(\App\Models\Cohort::statuses() as $key => $label)
          <option value="{{ $key }}" {{ old('status', $cohort->status) === $key ? 'selected' : '' }}>{{ $label }}</option>
        @endforeach
      </select>
    </div>

    <button type="submit" class="btn-primary">{{ $cohort->exists ? 'Save Changes' : 'Create Cohort' }}</button>
    <a href="{{ route('admin.cohorts.index') }}" class="btn-secondary">Cancel</a>
  </form>
</div>

@endsection
