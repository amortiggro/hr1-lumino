@extends('layouts.hr-staff')

@section('title', 'Edit Requisition')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="page-title-box">
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="{{ route('hr-staff.dashboard') }}">HR Staff</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('hr-staff.requisitions.index') }}">Requisitions to
                                    Hire</a></li>
                            <li class="breadcrumb-item active">Edit</li>
                        </ol>
                    </div>
                    <h4 class="page-title">Edit Requisition #{{ $requisition->requisition_number }}</h4>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Edit Requisition Form</h5>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-info">
                            <h6 class="alert-heading">Requisition Information</h6>
                            <p class="mb-0">
                                <strong>Applicant:</strong>
                                {{ $requisition->application->applicant->name ?? 'Unknown' }}<br>
                                <strong>Position:</strong> {{ $requisition->application->job->title ?? 'Unknown' }}<br>
                                <strong>Requisition #:</strong> {{ $requisition->requisition_number }}
                            </p>
                        </div>

                        <form action="{{ route('hr-staff.requisitions.update', $requisition) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                <label for="recommendation" class="form-label">Recommendation <span
                                        class="text-danger">*</span></label>
                                <select class="form-select @error('recommendation') is-invalid @enderror"
                                    name="recommendation" id="recommendation" required>
                                    <option value="">Select Recommendation</option>
                                    <option value="hire" {{ old('recommendation', $requisition->recommendation) == 'hire' ? 'selected' : '' }}>Recommend for Hire</option>
                                    <option value="do_not_hire" {{ old('recommendation', $requisition->recommendation) == 'do_not_hire' ? 'selected' : '' }}>Do Not Hire
                                    </option>
                                </select>
                                @error('recommendation')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="justification" class="form-label">Justification <span
                                        class="text-danger">*</span></label>
                                <textarea class="form-control @error('justification') is-invalid @enderror"
                                    name="justification" id="justification" rows="4"
                                    placeholder="Provide detailed justification for your recommendation..."
                                    required>{{ old('justification', $requisition->justification) }}</textarea>
                                @error('justification')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="hr_notes" class="form-label">HR Notes</label>
                                <textarea class="form-control @error('hr_notes') is-invalid @enderror" name="hr_notes"
                                    id="hr_notes" rows="3"
                                    placeholder="Additional notes for admin review...">{{ old('hr_notes', $requisition->hr_notes) }}</textarea>
                                @error('hr_notes')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="salary_recommendation" class="form-label">Salary Recommendation</label>
                                        <input type="text"
                                            class="form-control @error('salary_recommendation') is-invalid @enderror"
                                            name="salary_recommendation" id="salary_recommendation"
                                            value="{{ old('salary_recommendation', $requisition->salary_recommendation) }}"
                                            placeholder="e.g., $50,000 - $60,000">
                                        @error('salary_recommendation')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="proposed_start_date" class="form-label">Proposed Start Date</label>
                                        <input type="date"
                                            class="form-control @error('proposed_start_date') is-invalid @enderror"
                                            name="proposed_start_date" id="proposed_start_date"
                                            value="{{ old('proposed_start_date', $requisition->proposed_start_date?->format('Y-m-d')) }}"
                                            min="{{ date('Y-m-d', strtotime('+1 day')) }}">
                                        @error('proposed_start_date')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex justify-content-end gap-2">
                                <a href="{{ route('hr-staff.requisitions.show', $requisition) }}" class="btn btn-secondary">
                                    Cancel
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fe fe-save"></i> Update Requisition
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection