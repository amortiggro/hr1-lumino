@extends('layouts.hr-staff')

@section('title', 'Edit Job Requisition - HR Staff Portal')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Edit Job Requisition Request</h3>
                        <div class="card-tools">
                                                    <a href="{{ route('hr-staff.job-requisition.show', $request) }}"
                            class="btn btn-secondary btn-sm">
                            <i class="fe fe-arrow-left"></i> Back to Details
                        </a>
                        </div>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('hr-staff.job-requisition.update', $request) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="title">Job Title *</label>
                                        <input type="text" class="form-control @error('title') is-invalid @enderror"
                                            id="title" name="title" value="{{ old('title', $request->title) }}" required>
                                        @error('title')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="department">Department *</label>
                                        <input type="text" class="form-control @error('department') is-invalid @enderror"
                                            id="department" name="department"
                                            value="{{ old('department', $request->department) }}" required>
                                        @error('department')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="position_type">Position Type *</label>
                                        <select class="form-control @error('position_type') is-invalid @enderror"
                                            id="position_type" name="position_type" required>
                                            <option value="">Select Position Type</option>
                                            <option value="full-time" {{ old('position_type', $request->position_type) == 'full-time' ? 'selected' : '' }}>Full-time
                                            </option>
                                            <option value="part-time" {{ old('position_type', $request->position_type) == 'part-time' ? 'selected' : '' }}>Part-time
                                            </option>
                                            <option value="contract" {{ old('position_type', $request->position_type) == 'contract' ? 'selected' : '' }}>Contract</option>
                                            <option value="internship" {{ old('position_type', $request->position_type) == 'internship' ? 'selected' : '' }}>Internship
                                            </option>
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
                                            <option value="low" {{ old('urgency', $request->urgency) == 'low' ? 'selected' : '' }}>Low</option>
                                            <option value="medium" {{ old('urgency', $request->urgency) == 'medium' ? 'selected' : '' }}>Medium</option>
                                            <option value="high" {{ old('urgency', $request->urgency) == 'high' ? 'selected' : '' }}>High</option>
                                            <option value="critical" {{ old('urgency', $request->urgency) == 'critical' ? 'selected' : '' }}>Critical</option>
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
                                        <label for="budget_range">Budget Range (Optional)</label>
                                        <input type="number"
                                            class="form-control @error('budget_range') is-invalid @enderror"
                                            id="budget_range" name="budget_range"
                                            value="{{ old('budget_range', $request->budget_range) }}"
                                            placeholder="Enter amount">
                                        @error('budget_range')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="justification">Justification *</label>
                                <textarea class="form-control @error('justification') is-invalid @enderror"
                                    id="justification" name="justification" rows="4" required
                                    placeholder="Explain why this position is needed...">{{ old('justification', $request->justification) }}</textarea>
                                @error('justification')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="requirements">Job Requirements *</label>
                                <textarea class="form-control @error('requirements') is-invalid @enderror" id="requirements"
                                    name="requirements" rows="4" required
                                    placeholder="List the essential requirements for this position...">{{ old('requirements', $request->requirements) }}</textarea>
                                @error('requirements')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="preferred_qualifications">Preferred Qualifications (Optional)</label>
                                <textarea class="form-control @error('preferred_qualifications') is-invalid @enderror"
                                    id="preferred_qualifications" name="preferred_qualifications" rows="3"
                                    placeholder="List any preferred qualifications...">{{ old('preferred_qualifications', $request->preferred_qualifications) }}</textarea>
                                @error('preferred_qualifications')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                                            <button type="submit" class="btn btn-primary">
                                <i class="fe fe-save"></i> Update Request
                            </button>
                            <a href="{{ route('hr-staff.job-requisition.show', $request) }}" class="btn btn-secondary">
                                <i class="fe fe-x"></i> Cancel
                            </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        $(document).ready(function () {
            // Form validation
            $('form').on('submit', function () {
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

                if (!isValid) {
                    return false;
                }

                        // Show loading state
        $('button[type="submit"]').prop('disabled', true).html('<i class="fe fe-loader fe-spin"></i> Updating...');
            });
        });
    </script>
@endsection
