@extends('layouts.app')

@section('title', 'Edit Job Requisition')

@section('content')
    <div class="container-fluid">
        <!-- Header -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h2 class="page-title mb-1">Edit Job Requisition</h2>
                        <p class="text-muted mb-0">Update the job requisition details</p>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.job-requisitions.show', $jobRequisition) }}" class="btn btn-secondary">
                            <i class="fe fe-eye me-2"></i>View Requisition
                        </a>
                        <a href="{{ route('admin.job-requisitions.index') }}" class="btn btn-outline-secondary">
                            <i class="fe fe-arrow-left me-2"></i>Back to Job Requisitions
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Edit Job Requisition Form -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="fe fe-edit me-2"></i>Job Requisition Details
                        </h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('admin.job-requisitions.update', $jobRequisition) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <!-- Template Selection -->
                            <div class="row mb-4">
                                <div class="col-md-12">
                                    <label for="job_template_id" class="form-label fw-bold">Job Template (Optional)</label>
                                    <select name="job_template_id" id="job_template_id"
                                        class="form-select @error('job_template_id') is-invalid @enderror">
                                        <option value="">Choose a template (optional)...</option>
                                        @foreach($templates as $template)
                                            <option value="{{ $template->id }}" 
                                                data-title="{{ $template->job_title }}"
                                                data-description="{{ $template->job_description }}"
                                                data-requirements="{{ $template->requirements }}"
                                                data-responsibilities="{{ $template->responsibilities }}"
                                                data-department="{{ $template->department }}"
                                                data-location="{{ $template->location }}"
                                                data-type="{{ $template->employment_type }}"
                                                data-level="{{ $template->experience_level }}"
                                                {{ $jobRequisition->job_template_id == $template->id ? 'selected' : '' }}>
                                                {{ $template->template_name }} - {{ $template->job_title }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('job_template_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">Select a template to pre-fill the form, or leave
                                        empty to create from scratch</small>
                                </div>
                            </div>

                            <!-- Basic Information -->
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="job_title" class="form-label fw-bold">Job Title *</label>
                                        <input type="text" name="job_title" id="job_title"
                                            class="form-control @error('job_title') is-invalid @enderror"
                                            value="{{ old('job_title', $jobRequisition->job_title) }}" required>
                                        @error('job_title')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="department" class="form-label fw-bold">Department *</label>
                                        <input type="text" name="department" id="department"
                                            class="form-control @error('department') is-invalid @enderror"
                                            value="{{ old('department', $jobRequisition->department) }}" required>
                                        @error('department')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="location" class="form-label fw-bold">Location *</label>
                                        <input type="text" name="location" id="location"
                                            class="form-control @error('location') is-invalid @enderror"
                                            value="{{ old('location', $jobRequisition->location) }}" required>
                                        @error('location')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="employment_type" class="form-label fw-bold">Employment Type *</label>
                                        <select name="employment_type" id="employment_type"
                                            class="form-select @error('employment_type') is-invalid @enderror" required>
                                            <option value="">Select employment type...</option>
                                            <option value="full_time" {{ old('employment_type', $jobRequisition->employment_type) == 'full_time' ? 'selected' : '' }}>Full Time</option>
                                            <option value="part_time" {{ old('employment_type', $jobRequisition->employment_type) == 'part_time' ? 'selected' : '' }}>Part Time</option>
                                            <option value="contract" {{ old('employment_type', $jobRequisition->employment_type) == 'contract' ? 'selected' : '' }}>Contract</option>
                                            <option value="internship" {{ old('employment_type', $jobRequisition->employment_type) == 'internship' ? 'selected' : '' }}>Internship</option>
                                        </select>
                                        @error('employment_type')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="experience_level" class="form-label fw-bold">Experience Level *</label>
                                        <select name="experience_level" id="experience_level"
                                            class="form-select @error('experience_level') is-invalid @enderror" required>
                                            <option value="">Select experience level...</option>
                                            <option value="entry" {{ old('experience_level', $jobRequisition->experience_level) == 'entry' ? 'selected' : '' }}>Entry Level</option>
                                            <option value="mid" {{ old('experience_level', $jobRequisition->experience_level) == 'mid' ? 'selected' : '' }}>Mid Level</option>
                                            <option value="senior" {{ old('experience_level', $jobRequisition->experience_level) == 'senior' ? 'selected' : '' }}>Senior Level</option>
                                            <option value="executive" {{ old('experience_level', $jobRequisition->experience_level) == 'executive' ? 'selected' : '' }}>Executive Level</option>
                                        </select>
                                        @error('experience_level')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="headcount" class="form-label fw-bold">Headcount *</label>
                                        <input type="number" name="headcount" id="headcount"
                                            class="form-control @error('headcount') is-invalid @enderror"
                                            value="{{ old('headcount', $jobRequisition->headcount) }}" min="1" required>
                                        @error('headcount')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <!-- Salary Range -->
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="min_salary" class="form-label fw-bold">Minimum Salary</label>
                                        <input type="number" name="min_salary" id="min_salary"
                                            class="form-control @error('min_salary') is-invalid @enderror"
                                            value="{{ old('min_salary', $jobRequisition->min_salary) }}" min="0" step="0.01">
                                        @error('min_salary')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="max_salary" class="form-label fw-bold">Maximum Salary</label>
                                        <input type="number" name="max_salary" id="max_salary"
                                            class="form-control @error('max_salary') is-invalid @enderror"
                                            value="{{ old('max_salary', $jobRequisition->max_salary) }}" min="0" step="0.01">
                                        @error('max_salary')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <!-- Target Dates -->
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="target_start_date" class="form-label fw-bold">Target Start Date</label>
                                        <input type="date" name="target_start_date" id="target_start_date"
                                            class="form-control @error('target_start_date') is-invalid @enderror"
                                            value="{{ old('target_start_date', $jobRequisition->target_start_date ? $jobRequisition->target_start_date->format('Y-m-d') : '') }}">
                                        @error('target_start_date')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="target_end_date" class="form-label fw-bold">Target End Date</label>
                                        <input type="date" name="target_end_date" id="target_end_date"
                                            class="form-control @error('target_end_date') is-invalid @enderror"
                                            value="{{ old('target_end_date', $jobRequisition->target_end_date ? $jobRequisition->target_end_date->format('Y-m-d') : '') }}">
                                        @error('target_end_date')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <!-- Job Description -->
                            <div class="row mb-4">
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label for="job_description" class="form-label fw-bold">Job Description *</label>
                                        <textarea name="job_description" id="job_description" rows="4"
                                            class="form-control @error('job_description') is-invalid @enderror"
                                            placeholder="Describe the role, responsibilities, and what the ideal candidate should expect..."
                                            required>{{ old('job_description', $jobRequisition->job_description) }}</textarea>
                                        @error('job_description')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <!-- Requirements and Responsibilities -->
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="requirements" class="form-label fw-bold">Requirements *</label>
                                        <textarea name="requirements" id="requirements" rows="4"
                                            class="form-control @error('requirements') is-invalid @enderror"
                                            placeholder="List the required qualifications, skills, and experience..."
                                            required>{{ old('requirements', $jobRequisition->requirements) }}</textarea>
                                        @error('requirements')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="responsibilities" class="form-label fw-bold">Responsibilities *</label>
                                        <textarea name="responsibilities" id="responsibilities" rows="4"
                                            class="form-control @error('responsibilities') is-invalid @enderror"
                                            placeholder="List the key responsibilities and duties..."
                                            required>{{ old('responsibilities', $jobRequisition->responsibilities) }}</textarea>
                                        @error('responsibilities')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <!-- Skills -->
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="required_skills" class="form-label fw-bold">Required Skills</label>
                                        <textarea name="required_skills" id="required_skills" rows="3"
                                            class="form-control @error('required_skills') is-invalid @enderror"
                                            placeholder="Enter skills separated by commas (e.g., Python, JavaScript, SQL)">{{ old('required_skills', is_array($jobRequisition->required_skills) ? implode(', ', $jobRequisition->required_skills) : $jobRequisition->required_skills) }}</textarea>
                                        @error('required_skills')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <small class="form-text text-muted">Enter skills separated by commas</small>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="preferred_skills" class="form-label fw-bold">Preferred Skills</label>
                                        <textarea name="preferred_skills" id="preferred_skills" rows="3"
                                            class="form-control @error('preferred_skills') is-invalid @enderror"
                                            placeholder="Enter preferred skills separated by commas">{{ old('preferred_skills', is_array($jobRequisition->preferred_skills) ? implode(', ', $jobRequisition->preferred_skills) : $jobRequisition->preferred_skills) }}</textarea>
                                        @error('preferred_skills')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <small class="form-text text-muted">Enter skills separated by commas</small>
                                    </div>
                                </div>
                            </div>

                            <!-- Benefits -->
                            <div class="row mb-4">
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label for="benefits" class="form-label fw-bold">Benefits & Perks</label>
                                        <textarea name="benefits" id="benefits" rows="3"
                                            class="form-control @error('benefits') is-invalid @enderror"
                                            placeholder="Describe the benefits package, perks, and advantages of working in this role...">{{ old('benefits', $jobRequisition->benefits) }}</textarea>
                                        @error('benefits')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <!-- Submit Buttons -->
                            <div class="row">
                                <div class="col-12">
                                    <hr class="my-4">
                                    <div class="d-flex gap-2">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fe fe-save me-2"></i>Update Job Requisition
                                        </button>
                                        <a href="{{ route('admin.job-requisitions.show', $jobRequisition) }}" class="btn btn-secondary">
                                            <i class="fe fe-x me-2"></i>Cancel
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const templateSelect = document.getElementById('job_template_id');

            templateSelect.addEventListener('change', function () {
                const selectedOption = this.options[this.selectedIndex];

                if (this.value && selectedOption.dataset.title) {
                    // Pre-fill form with template data
                    document.getElementById('job_title').value = selectedOption.dataset.title;
                    document.getElementById('department').value = selectedOption.dataset.department;
                    document.getElementById('location').value = selectedOption.dataset.location;
                    document.getElementById('employment_type').value = selectedOption.dataset.type;
                    document.getElementById('experience_level').value = selectedOption.dataset.level;
                    document.getElementById('job_description').value = selectedOption.dataset.description;
                    document.getElementById('requirements').value = selectedOption.dataset.requirements;
                    document.getElementById('responsibilities').value = selectedOption.dataset.responsibilities;
                }
            });
        });
    </script>
@endsection
