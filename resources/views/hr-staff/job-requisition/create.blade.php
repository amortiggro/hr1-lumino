@extends('layouts.hr-staff')

@section('title', 'Create Job Requisition - HR Staff Portal')

@section('content')
    <div class="container-fluid">
        <!-- Header -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card bg-gradient-primary text-white">
                    <div class="card-body py-4">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <h2 class="mb-2">
                                    <i class="fe fe-briefcase mr-3"></i>
                                    Create Job Requisition
                                </h2>
                                <p class="mb-0 opacity-75">Submit a detailed job requisition request for admin approval</p>
                            </div>
                            <div class="col-md-4 text-right">
                                <a href="{{ route('hr-staff.job-requisition.index') }}" class="btn btn-light btn-sm">
                                    <i class="fe fe-arrow-left mr-2"></i>Back to List
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0">
                        <h5 class="mb-0">
                            <i class="fe fe-file-text mr-2 text-primary"></i>
                            Job Requisition Details
                        </h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('hr-staff.job-requisition.store') }}" method="POST" id="requisitionForm">
                            @csrf

                            <!-- Basic Information -->
                            <div class="form-section mb-4">
                                <h6 class="section-title">
                                    <i class="fe fe-info mr-2"></i>Basic Information
                                </h6>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="title">Job Title *</label>
                                            <input type="text" class="form-control @error('title') is-invalid @enderror"
                                                id="title" name="title" value="{{ old('title') }}" required
                                                placeholder="e.g., Senior Software Developer">
                                            @error('title')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="department">Department *</label>
                                            <select class="form-control @error('department') is-invalid @enderror"
                                                id="department" name="department" required>
                                                <option value="">Select Department</option>
                                                <option value="IT" {{ old('department') == 'IT' ? 'selected' : '' }}>IT</option>
                                                <option value="HR" {{ old('department') == 'HR' ? 'selected' : '' }}>HR</option>
                                                <option value="Finance" {{ old('department') == 'Finance' ? 'selected' : '' }}>Finance</option>
                                                <option value="Marketing" {{ old('department') == 'Marketing' ? 'selected' : '' }}>Marketing</option>
                                                <option value="Sales" {{ old('department') == 'Sales' ? 'selected' : '' }}>Sales</option>
                                                <option value="Operations" {{ old('department') == 'Operations' ? 'selected' : '' }}>Operations</option>
                                                <option value="Engineering" {{ old('department') == 'Engineering' ? 'selected' : '' }}>Engineering</option>
                                                <option value="Customer Service" {{ old('department') == 'Customer Service' ? 'selected' : '' }}>Customer Service</option>
                                            </select>
                                            @error('department')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="location">Location *</label>
                                            <input type="text" class="form-control @error('location') is-invalid @enderror"
                                                id="location" name="location" value="{{ old('location') }}" required
                                                placeholder="e.g., Quezon City">
                                            @error('location')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="number_of_positions">Number of Positions *</label>
                                            <input type="number" class="form-control @error('number_of_positions') is-invalid @enderror"
                                                id="number_of_positions" name="number_of_positions" value="{{ old('number_of_positions', 1) }}" 
                                                min="1" max="10" required>
                                            @error('number_of_positions')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Position Details -->
                            <div class="form-section mb-4">
                                <h6 class="section-title">
                                    <i class="fe fe-briefcase mr-2"></i>Position Details
                                </h6>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="position_type">Position Type *</label>
                                            <select class="form-control @error('position_type') is-invalid @enderror"
                                                id="position_type" name="position_type" required>
                                                <option value="">Select Position Type</option>
                                                <option value="full-time" {{ old('position_type') == 'full-time' ? 'selected' : '' }}>Full-time</option>
                                                <option value="part-time" {{ old('position_type') == 'part-time' ? 'selected' : '' }}>Part-time</option>
                                                <option value="contract" {{ old('position_type') == 'contract' ? 'selected' : '' }}>Contract</option>
                                                <option value="internship" {{ old('position_type') == 'internship' ? 'selected' : '' }}>Internship</option>
                                                <option value="temporary" {{ old('position_type') == 'temporary' ? 'selected' : '' }}>Temporary</option>
                                            </select>
                                            @error('position_type')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="urgency">Urgency Level *</label>
                                            <select class="form-control @error('urgency') is-invalid @enderror" id="urgency"
                                                name="urgency" required>
                                                <option value="">Select Urgency</option>
                                                <option value="low" {{ old('urgency') == 'low' ? 'selected' : '' }}>Low</option>
                                                <option value="medium" {{ old('urgency') == 'medium' ? 'selected' : '' }}>Medium</option>
                                                <option value="high" {{ old('urgency') == 'high' ? 'selected' : '' }}>High</option>
                                                <option value="critical" {{ old('urgency') == 'critical' ? 'selected' : '' }}>Critical</option>
                                            </select>
                                            @error('urgency')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="deadline">Application Deadline *</label>
                                            <input type="date" class="form-control @error('deadline') is-invalid @enderror"
                                                id="deadline" name="deadline" value="{{ old('deadline') }}" required>
                                            @error('deadline')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Job Description -->
                            <div class="form-section mb-4">
                                <h6 class="section-title">
                                    <i class="fe fe-file-text mr-2"></i>Job Description
                                </h6>
                                <div class="form-group">
                                    <label for="job_description">Job Description *</label>
                                    <textarea class="form-control @error('job_description') is-invalid @enderror"
                                        id="job_description" name="job_description" rows="6" required
                                        placeholder="Provide a detailed description of the role, responsibilities, and what the ideal candidate will be doing...">{{ old('job_description') }}</textarea>
                                    @error('job_description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Requirements -->
                            <div class="form-section mb-4">
                                <h6 class="section-title">
                                    <i class="fe fe-check-square mr-2"></i>Requirements & Qualifications
                                </h6>
                                <div class="form-group">
                                    <label for="requirements">Job Requirements *</label>
                                    <textarea class="form-control @error('requirements') is-invalid @enderror" id="requirements"
                                        name="requirements" rows="4" required
                                        placeholder="List the essential requirements for this position (e.g., 5+ years experience, JavaScript, React, Node.js, Bachelor's Degree)...">{{ old('requirements') }}</textarea>
                                    @error('requirements')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="preferred_qualifications">Preferred Qualifications (Optional)</label>
                                    <textarea class="form-control @error('preferred_qualifications') is-invalid @enderror"
                                        id="preferred_qualifications" name="preferred_qualifications" rows="3"
                                        placeholder="List any preferred qualifications or nice-to-have skills...">{{ old('preferred_qualifications') }}</textarea>
                                    @error('preferred_qualifications')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="skills_required">Skills Required (Optional)</label>
                                    <textarea class="form-control @error('skills_required') is-invalid @enderror"
                                        id="skills_required" name="skills_required" rows="3"
                                        placeholder="List specific technical skills, tools, or technologies required...">{{ old('skills_required') }}</textarea>
                                    @error('skills_required')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Justification -->
                            <div class="form-section mb-4">
                                <h6 class="section-title">
                                    <i class="fe fe-message-square mr-2"></i>Justification
                                </h6>
                                <div class="form-group">
                                    <label for="justification">Justification for Requisition *</label>
                                    <textarea class="form-control @error('justification') is-invalid @enderror"
                                        id="justification" name="justification" rows="4" required
                                        placeholder="Explain why this position is needed, business impact, and any additional context for approval...">{{ old('justification') }}</textarea>
                                    @error('justification')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Additional Information -->
                            <div class="form-section mb-4">
                                <h6 class="section-title">
                                    <i class="fe fe-plus-circle mr-2"></i>Additional Information
                                </h6>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="experience_level">Experience Level</label>
                                            <select class="form-control @error('experience_level') is-invalid @enderror"
                                                id="experience_level" name="experience_level">
                                                <option value="">Select Experience Level</option>
                                                <option value="entry" {{ old('experience_level') == 'entry' ? 'selected' : '' }}>Entry Level</option>
                                                <option value="mid" {{ old('experience_level') == 'mid' ? 'selected' : '' }}>Mid Level</option>
                                                <option value="senior" {{ old('experience_level') == 'senior' ? 'selected' : '' }}>Senior Level</option>
                                                <option value="lead" {{ old('experience_level') == 'lead' ? 'selected' : '' }}>Lead Level</option>
                                                <option value="manager" {{ old('experience_level') == 'manager' ? 'selected' : '' }}>Manager Level</option>
                                            </select>
                                            @error('experience_level')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="remote_allowed">Remote Work Allowed</label>
                                            <select class="form-control @error('remote_allowed') is-invalid @enderror"
                                                id="remote_allowed" name="remote_allowed">
                                                <option value="0" {{ old('remote_allowed') == '0' ? 'selected' : '' }}>No</option>
                                                <option value="1" {{ old('remote_allowed') == '1' ? 'selected' : '' }}>Yes</option>
                                                <option value="2" {{ old('remote_allowed') == '2' ? 'selected' : '' }}>Hybrid</option>
                                            </select>
                                            @error('remote_allowed')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="benefits">Benefits & Perks (Optional)</label>
                                    <textarea class="form-control @error('benefits') is-invalid @enderror"
                                        id="benefits" name="benefits" rows="3"
                                        placeholder="List any benefits, perks, or additional compensation details...">{{ old('benefits') }}</textarea>
                                    @error('benefits')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Form Actions -->
                            <div class="form-actions">
                                <div class="row">
                                    <div class="col-md-6">
                                        <button type="submit" class="btn btn-primary btn-lg btn-block" id="submitBtn">
                                            <i class="fe fe-send mr-2"></i>Submit Requisition Request
                                        </button>
                                    </div>
                                    <div class="col-md-6">
                                        <a href="{{ route('hr-staff.job-requisition.index') }}" class="btn btn-secondary btn-lg btn-block">
                                            <i class="fe fe-x mr-2"></i>Cancel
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
@endsection

@push('scripts')
    <script>
        $(document).ready(function () {
            // Form validation
            $('#requisitionForm').on('submit', function (e) {
                var isValid = true;

                // Check required fields
                $('input[required], select[required], textarea[required]').each(function () {
                    if (!$(this).val()) {
                        $(this).addClass('is-invalid');
                        isValid = false;
                    } else {
                        $(this).removeClass('is-invalid');
                    }
                });


                // Validate deadline
                var deadline = new Date($('#deadline').val());
                var today = new Date();
                if (deadline <= today) {
                    $('#deadline').addClass('is-invalid');
                    $('#deadline').next('.invalid-feedback').text('Deadline must be in the future');
                    isValid = false;
                }

                if (!isValid) {
                    e.preventDefault();
                    return false;
                }

                // Show loading state
                $('#submitBtn').prop('disabled', true).html('<i class="fe fe-loader fe-spin mr-2"></i>Submitting...');
            });

            // Real-time validation
            $('input, select, textarea').on('blur', function () {
                if ($(this).prop('required') && !$(this).val()) {
                    $(this).addClass('is-invalid');
                } else {
                    $(this).removeClass('is-invalid');
                }
            });

        });
    </script>
@endpush

@push('styles')
    <style>
        .bg-gradient-primary {
            background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
        }

        .form-section {
            background: #f8f9fa;
            padding: 1.5rem;
            border-radius: 0.5rem;
            border-left: 4px solid #007bff;
        }

        .section-title {
            color: #495057;
            font-weight: 600;
            margin-bottom: 1rem;
            font-size: 1rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            font-weight: 500;
            color: #495057;
            margin-bottom: 0.5rem;
        }

        .form-control {
            border-radius: 0.375rem;
            border: 1px solid #ced4da;
            transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
        }

        .form-control:focus {
            border-color: #007bff;
            box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
        }

        .form-control.is-invalid {
            border-color: #dc3545;
        }

        .invalid-feedback {
            display: block;
            width: 100%;
            margin-top: 0.25rem;
            font-size: 0.875rem;
            color: #dc3545;
        }

        .form-actions {
            background: #f8f9fa;
            padding: 2rem;
            border-radius: 0.5rem;
            margin-top: 2rem;
        }

        .btn-lg {
            padding: 0.75rem 1.5rem;
            font-size: 1rem;
        }

        .opacity-75 {
            opacity: 0.75;
        }

        .card {
            border: none;
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
        }

        .card-header {
            background-color: #fff;
            border-bottom: 1px solid #dee2e6;
        }
    </style>
@endpush
