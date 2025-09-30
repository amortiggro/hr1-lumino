@extends('layouts.app')

@section('title', 'Create Application - Admin')

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Create New Application</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <div class="btn-group mr-2">
                <a href="{{ route('admin.applications.index') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="fe fe-arrow-left me-1"></i> Back to Applications
                </a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Application Details</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.applications.store') }}" enctype="multipart/form-data">
                        @csrf

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="first_name">First Name *</label>
                                    <input type="text" class="form-control @error('first_name') is-invalid @enderror"
                                        id="first_name" name="first_name" value="{{ old('first_name') }}" required>
                                    @error('first_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="last_name">Last Name *</label>
                                    <input type="text" class="form-control @error('last_name') is-invalid @enderror"
                                        id="last_name" name="last_name" value="{{ old('last_name') }}" required>
                                    @error('last_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="email">Email *</label>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror" id="email"
                                        name="email" value="{{ old('email') }}" required>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="phone">Phone</label>
                                    <input type="tel" class="form-control @error('phone') is-invalid @enderror" id="phone"
                                        name="phone" value="{{ old('phone') }}">
                                    @error('phone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="position_applied">Position Applied For *</label>
                            <input type="text" class="form-control @error('position_applied') is-invalid @enderror"
                                id="position_applied" name="position_applied" value="{{ old('position_applied') }}"
                                required>
                            @error('position_applied')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="source">Application Source *</label>
                            <select class="form-control @error('source') is-invalid @enderror" id="source" name="source"
                                required>
                                <option value="">Select Source</option>
                                <option value="manual" {{ old('source') == 'manual' ? 'selected' : '' }}>Manual Entry</option>
                                <option value="website" {{ old('source') == 'website' ? 'selected' : '' }}>Company Website
                                </option>
                                <option value="job_board" {{ old('source') == 'job_board' ? 'selected' : '' }}>Job Board
                                </option>
                                <option value="referral" {{ old('source') == 'referral' ? 'selected' : '' }}>Employee Referral
                                </option>
                                <option value="social_media" {{ old('source') == 'social_media' ? 'selected' : '' }}>Social
                                    Media</option>
                                <option value="other" {{ old('source') == 'other' ? 'selected' : '' }}>Other</option>
                            </select>
                            @error('source')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="cover_letter">Cover Letter</label>
                            <textarea class="form-control @error('cover_letter') is-invalid @enderror" id="cover_letter"
                                name="cover_letter" rows="4">{{ old('cover_letter') }}</textarea>
                            @error('cover_letter')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="resume">Resume (PDF/DOC/DOCX)</label>
                            <input type="file" class="form-control-file @error('resume') is-invalid @enderror" id="resume"
                                name="resume" accept=".pdf,.doc,.docx">
                            <small class="form-text text-muted">Maximum file size: 5MB. Supported formats: PDF, DOC,
                                DOCX</small>
                            @error('resume')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="status">Initial Status</label>
                            <select class="form-control @error('status') is-invalid @enderror" id="status" name="status">
                                <option value="pending" {{ old('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="validated" {{ old('status') == 'validated' ? 'selected' : '' }}>Validated
                                </option>
                                <option value="rejected" {{ old('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" class="custom-control-input" id="auto_validate" name="auto_validate"
                                    value="1" {{ old('auto_validate') ? 'checked' : '' }}>
                                <label class="custom-control-label" for="auto_validate">
                                    Auto-validate this application
                                </label>
                            </div>
                            <small class="form-text text-muted">If checked, the application will be automatically validated
                                upon creation.</small>
                        </div>

                        <div class="form-group">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" class="custom-control-input" id="create_candidate"
                                    name="create_candidate" value="1" {{ old('create_candidate') ? 'checked' : '' }}>
                                <label class="custom-control-label" for="create_candidate">
                                    Create candidate profile automatically
                                </label>
                            </div>
                            <small class="form-text text-muted">If checked, a candidate profile will be created from this
                                application.</small>
                        </div>

                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">
                                <i class="fe fe-save"></i> Create Application
                            </button>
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
                    <h5 class="mb-0">Quick Actions</h5>
                </div>
                <div class="card-body">
                    <div class="list-group list-group-flush">
                        <a href="{{ route('admin.applications.csv-upload') }}"
                            class="list-group-item list-group-item-action">
                            <i class="fe fe-upload"></i> Bulk Upload via CSV
                        </a>
                        <a href="{{ route('admin.applications.ingestion-channels') }}"
                            class="list-group-item list-group-item-action">
                            <i class="fe fe-settings"></i> Configure Ingestion Channels
                        </a>
                        <a href="{{ route('admin.resource-allocation.index') }}"
                            class="list-group-item list-group-item-action">
                            <i class="fe fe-users"></i> Resource Allocation
                        </a>
                    </div>
                </div>
            </div>

            <div class="card mt-3">
                <div class="card-header">
                    <h5 class="mb-0">Help</h5>
                </div>
                <div class="card-body">
                    <h6>Required Fields</h6>
                    <ul class="list-unstyled">
                        <li><i class="fe fe-check text-success"></i> First Name</li>
                        <li><i class="fe fe-check text-success"></i> Last Name</li>
                        <li><i class="fe fe-check text-success"></i> Email</li>
                        <li><i class="fe fe-check text-success"></i> Position Applied</li>
                        <li><i class="fe fe-check text-success"></i> Application Source</li>
                    </ul>

                    <h6>Optional Features</h6>
                    <ul class="list-unstyled">
                        <li><i class="fe fe-info text-info"></i> Resume upload for parsing</li>
                        <li><i class="fe fe-info text-info"></i> Auto-validation</li>
                        <li><i class="fe fe-info text-info"></i> Automatic candidate profile creation</li>
                    </ul>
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

            // Auto-validate checkbox behavior
            const autoValidateCheckbox = document.getElementById('auto_validate');
            const statusSelect = document.getElementById('status');

            autoValidateCheckbox.addEventListener('change', function () {
                if (this.checked) {
                    statusSelect.value = 'validated';
                } else {
                    statusSelect.value = 'pending';
                }
            });
        });
    </script>
@endsection