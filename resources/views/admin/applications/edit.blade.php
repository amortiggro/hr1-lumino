@extends('layouts.app')

@section('title', 'View Application - Admin')

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">View Application</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <div class="btn-group mr-2">
                <a href="{{ route('admin.applications.index') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="fe fe-arrow-left me-1"></i> Back to Applications
                </a>
                <a href="{{ route('admin.applications.show', $application) }}" class="btn btn-sm btn-outline-primary">
                    <i class="fe fe-eye"></i> View Application
                </a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Application Information</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.applications.update', $application) }}"
                        enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="first_name">First Name</label>
                                    <input type="text" class="form-control" id="first_name" name="first_name"
                                        value="{{ old('first_name', $application->first_name) }}" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="last_name">Last Name</label>
                                    <input type="text" class="form-control" id="last_name" name="last_name"
                                        value="{{ old('last_name', $application->last_name) }}" readonly>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="email">Email</label>
                                    <input type="email" class="form-control" id="email" name="email"
                                        value="{{ old('email', $application->email) }}" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="phone">Phone</label>
                                    <input type="tel" class="form-control" id="phone" name="phone"
                                        value="{{ old('phone', $application->phone) }}" readonly>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="position_applied">Position Applied For</label>
                            <input type="text" class="form-control" id="position_applied" name="position_applied"
                                value="{{ old('position_applied', $application->position_applied) }}" readonly>
                        </div>

                        <div class="form-group">
                            <label for="source">Application Source</label>
                            <input type="text" class="form-control" id="source" name="source"
                                value="{{ ucfirst($application->source) }}" readonly>
                        </div>

                        <div class="form-group">
                            <label for="cover_letter">Cover Letter</label>
                            <textarea class="form-control" id="cover_letter" name="cover_letter" rows="4"
                                readonly>{{ old('cover_letter', $application->cover_letter) }}</textarea>
                        </div>

                        <div class="form-group">
                            <label for="resume">Resume</label>
                            @if($application->resume_path)
                                <div class="mb-2">
                                    <small class="text-muted">Current file: {{ basename($application->resume_path) }}</small>
                                    <a href="{{ Storage::url($application->resume_path) }}" target="_blank"
                                        class="btn btn-sm btn-outline-info ml-2">
                                        <i class="fe fe-download"></i> Download
                                    </a>
                                </div>
                            @else
                                <div class="mb-2">
                                    <small class="text-muted">No resume uploaded</small>
                                </div>
                            @endif
                        </div>

                        <div class="form-group">
                            <label for="status">Status</label>
                            <select class="form-control @error('status') is-invalid @enderror" id="status" name="status">
                                <option value="pending" {{ old('status', $application->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="validated" {{ old('status', $application->status) == 'validated' ? 'selected' : '' }}>Validated</option>
                                <option value="rejected" {{ old('status', $application->status) == 'rejected' ? 'selected' : '' }}>Rejected</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <a href="{{ route('admin.applications.index') }}" class="btn btn-secondary">
                                <i class="fe fe-arrow-left me-1"></i> Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Application Info</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-6">
                            <small class="text-muted">Application #</small>
                            <div class="font-weight-bold">{{ $application->application_number }}</div>
                        </div>
                        <div class="col-6">
                            <small class="text-muted">Created</small>
                            <div class="font-weight-bold">{{ $application->created_at->format('M d, Y') }}</div>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-6">
                            <small class="text-muted">Last Updated</small>
                            <div class="font-weight-bold">{{ $application->updated_at->format('M d, Y') }}</div>
                        </div>
                        <div class="col-6">
                            <small class="text-muted">Status</small>
                            <div>
                                @if($application->status == 'pending')
                                    <span class="badge badge-warning">Pending</span>
                                @elseif($application->status == 'validated')
                                    <span class="badge badge-success">Validated</span>
                                @elseif($application->status == 'rejected')
                                    <span class="badge badge-danger">Rejected</span>
                                @endif
                            </div>
                        </div>
                    </div>

                    @if($application->validation_errors)
                        <div class="mb-3">
                            <small class="text-muted">Validation Errors</small>
                            <div class="alert alert-warning py-2">
                                <ul class="mb-0 pl-3">
                                    @foreach($application->validation_errors as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <div class="card mt-3">
                <div class="card-header">
                    <h5 class="mb-0">Admin Actions</h5>
                </div>
                <div class="card-body">
                    <div class="list-group list-group-flush">
                        @if($application->status == 'pending')
                            <form method="POST" action="{{ route('admin.applications.validate', $application) }}" class="mb-2">
                                @csrf
                                <button type="submit" class="btn btn-success btn-block">
                                    <i class="fe fe-check"></i> Validate Application
                                </button>
                            </form>
                        @endif

                        @if($application->status == 'validated')
                            <span class="badge badge-success badge-pill mb-2">Application Validated</span>
                        @endif

                        @if($application->status == 'rejected')
                            <span class="badge badge-danger badge-pill mb-2">✗ Application Rejected</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // File size validation
            const resumeInput = document.getElementById('resume');
            const maxSize = 5 * 1024 * 1024; // 5MB

            resumeInput.addEventListener('change', function () {
                const file = this.files[0];
                if (file && file.size > maxSize) {
                    alert('File size must be less than 5MB');
                    this.value = '';
                }
            });
        });
    </script>
@endsection