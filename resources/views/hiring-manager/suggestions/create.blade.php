@extends('layouts.hiring-manager')

@section('content')
<div class="container-fluid">
  <div class="row mb-3">
    <div class="col-12 d-flex justify-content-between align-items-center">
      <div>
        <a href="{{ route('hiring-manager.suggestions.index') }}" class="btn btn-sm btn-secondary mr-2">&larr; Back</a>
        <h2 class="h4 d-inline">Suggest a New Job Posting</h2>
      </div>
    </div>
  </div>

  <div class="card">
    <div class="card-body">
      <form method="POST" action="{{ route('hiring-manager.suggestions.store') }}">
        @csrf
        <div class="form-group">
          <label for="title">Job Title</label>
          <input id="title" name="title" type="text" class="form-control @error('title') is-invalid @enderror" value="{{ old('title') }}" required>
          @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="form-group">
          <label for="description">Description</label>
          <textarea id="description" name="description" rows="5" class="form-control @error('description') is-invalid @enderror">{{ old('description') }}</textarea>
          @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="form-group">
          <label for="requirements">Requirements</label>
          <textarea id="requirements" name="requirements" rows="5" class="form-control @error('requirements') is-invalid @enderror">{{ old('requirements') }}</textarea>
          @error('requirements')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <button class="btn btn-primary">Save Suggestion</button>
      </form>
    </div>
  </div>
</div>
@endsection
