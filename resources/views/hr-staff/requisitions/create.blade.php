@extends('layouts.hr-staff')

@section('title', 'Create Requisition to Hire')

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
                            <li class="breadcrumb-item active">Create</li>
                        </ol>
                    </div>
                    <h4 class="page-title">Create Requisition to Hire</h4>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Requisition to Hire Form</h5>
                    </div>
                    <div class="card-body">
                        @if($application)
                            <div class="alert alert-info">
                                <h6 class="alert-heading">Application Information</h6>
                                <p class="mb-0">
                                    <strong>Applicant:</strong> {{ $application->applicant->name ?? 'Unknown' }}<br>
                                    <strong>Position:</strong> {{ $application->job->title ?? 'Unknown' }}<br>
                                    <strong>Email:</strong> {{ $application->applicant->email ?? 'No email' }}
                                </p>
                            </div>

                            @if($feedback)
                                <div class="alert alert-success">
                                    <h6 class="alert-heading">Interview Feedback</h6>
                                    <p class="mb-0">
                                        <strong>Rating:</strong> {{ $feedback->rating }}/10<br>
                                        <strong>Recommendation:</strong>
                                        @if($feedback->recommendation === 'hire')
                                            <span class="badge badge-success">Hire</span>
                                        @elseif($feedback->recommendation === 'no-hire')
                                            <span class="badge badge-danger">No Hire</span>
                                        @else
                                            <span class="badge badge-warning">Maybe</span>
                                        @endif
                                        <br>
                                        <strong>Submitted:</strong> {{ $feedback->submitted_at->format('M d, Y H:i') }}
                                    </p>
                                </div>
                            @else
                                <div class="alert alert-warning">
                                    <h6 class="alert-heading">No Positive Feedback Found</h6>
                                    <p class="mb-0">You need to provide interview feedback with "Hire" recommendation before
                                        submitting a requisition.</p>
                                </div>
                            @endif
                        @endif

                        @if($feedback)
                            <form action="{{ route('hr-staff.requisitions.store') }}" method="POST">
                                @csrf
                                <input type="hidden" name="application_id" value="{{ $application->id }}">

                                <div class="mb-3">
                                    <label for="recommendation" class="form-label">Recommendation <span
                                            class="text-danger">*</span></label>
                                    <select class="form-select @error('recommendation') is-invalid @enderror"
                                        name="recommendation" id="recommendation" required>
                                        <option value="">Select Recommendation</option>
                                        <option value="hire" {{ old('recommendation') == 'hire' ? 'selected' : '' }}>Recommend for
                                            Hire</option>
                                        <option value="do_not_hire" {{ old('recommendation') == 'do_not_hire' ? 'selected' : '' }}>Do Not Hire</option>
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
                                        required>{{ old('justification') }}</textarea>
                                    @error('justification')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="hr_notes" class="form-label">HR Notes</label>
                                    <textarea class="form-control @error('hr_notes') is-invalid @enderror" name="hr_notes"
                                        id="hr_notes" rows="3"
                                        placeholder="Additional notes for admin review...">{{ old('hr_notes') }}</textarea>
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
                                                value="{{ old('salary_recommendation') }}"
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
                                                value="{{ old('proposed_start_date') }}"
                                                min="{{ date('Y-m-d', strtotime('+1 day')) }}">
                                            @error('proposed_start_date')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-end gap-2">
                                    <a href="{{ route('hr-staff.requisitions.index') }}" class="btn btn-secondary">
                                        Cancel
                                    </a>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fe fe-save"></i> Create Requisition
                                    </button>
                                </div>
                            </form>
                        @else
                            <div class="text-center py-4">
                                <div class="mb-3">
                                    <i class="fe fe-alert-triangle text-warning" style="font-size: 3rem;"></i>
                                </div>
                                <h5 class="text-muted">Cannot Create Requisition</h5>
                                <p class="text-muted">You need to provide interview feedback with "Hire" recommendation first.
                                </p>
                                <a href="{{ route('hr-staff.interview-support.index') }}" class="btn btn-primary">
                                    <i class="fe fe-arrow-left"></i> Back to Interviews
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function () {
            // Set default start date to 2 weeks from now
            if (!$('#proposed_start_date').val()) {
                const twoWeeksFromNow = new Date();
                twoWeeksFromNow.setDate(twoWeeksFromNow.getDate() + 14);
                $('#proposed_start_date').val(twoWeeksFromNow.toISOString().split('T')[0]);
            }
        });
    </script>
@endpush