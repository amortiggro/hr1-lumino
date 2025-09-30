@extends('layouts.hr-staff')

@section('title', 'Edit Interview Evaluation')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="page-title-box">
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="{{ route('hr-staff.dashboard') }}">HR Staff</a></li>
                            <li class="breadcrumb-item"><a
                                    href="{{ route('hr-staff.interview-evaluations.index') }}">Interview Evaluations</a>
                            </li>
                            <li class="breadcrumb-item active">Edit</li>
                        </ol>
                    </div>
                    <h4 class="page-title">Edit Interview Evaluation</h4>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Edit Interview Evaluation Form</h5>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-info">
                            <h6 class="alert-heading">Application Information</h6>
                            <p class="mb-0">
                                <strong>Applicant:</strong>
                                {{ $interviewEvaluation->application->applicant->name ?? 'Unknown' }}<br>
                                <strong>Position:</strong>
                                {{ $interviewEvaluation->application->job->title ?? 'Unknown' }}<br>
                                <strong>Email:</strong>
                                {{ $interviewEvaluation->application->applicant->email ?? 'No email' }}
                            </p>
                        </div>

                        <form action="{{ route('hr-staff.interview-evaluations.update', $interviewEvaluation) }}"
                            method="POST">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="interview_type" class="form-label">Interview Type <span
                                                class="text-danger">*</span></label>
                                        <select class="form-select @error('interview_type') is-invalid @enderror"
                                            name="interview_type" id="interview_type" required>
                                            <option value="">Select Interview Type</option>
                                            <option value="video" {{ old('interview_type', $interviewEvaluation->interview_type) == 'video' ? 'selected' : '' }}>Video
                                            </option>
                                            <option value="phone" {{ old('interview_type', $interviewEvaluation->interview_type) == 'phone' ? 'selected' : '' }}>Phone
                                            </option>
                                            <option value="in-person" {{ old('interview_type', $interviewEvaluation->interview_type) == 'in-person' ? 'selected' : '' }}>
                                                In-Person</option>
                                            <option value="panel" {{ old('interview_type', $interviewEvaluation->interview_type) == 'panel' ? 'selected' : '' }}>Panel
                                            </option>
                                            <option value="technical" {{ old('interview_type', $interviewEvaluation->interview_type) == 'technical' ? 'selected' : '' }}>
                                                Technical</option>
                                            <option value="behavioral" {{ old('interview_type', $interviewEvaluation->interview_type) == 'behavioral' ? 'selected' : '' }}>
                                                Behavioral</option>
                                        </select>
                                        @error('interview_type')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="interview_date" class="form-label">Interview Date & Time <span
                                                class="text-danger">*</span></label>
                                        <input type="datetime-local"
                                            class="form-control @error('interview_date') is-invalid @enderror"
                                            name="interview_date" id="interview_date"
                                            value="{{ old('interview_date', $interviewEvaluation->interview_date?->format('Y-m-d\TH:i')) }}"
                                            required>
                                        @error('interview_date')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="duration_minutes" class="form-label">Duration (minutes) <span
                                                class="text-danger">*</span></label>
                                        <input type="number"
                                            class="form-control @error('duration_minutes') is-invalid @enderror"
                                            name="duration_minutes" id="duration_minutes"
                                            value="{{ old('duration_minutes', $interviewEvaluation->duration_minutes) }}"
                                            min="15" max="480" required>
                                        @error('duration_minutes')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="location" class="form-label">Location</label>
                                        <input type="text" class="form-control @error('location') is-invalid @enderror"
                                            name="location" id="location"
                                            value="{{ old('location', $interviewEvaluation->location) }}"
                                            placeholder="e.g., Conference Room A, Zoom Meeting">
                                        @error('location')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <hr class="my-4">
                            <h6 class="mb-3">Evaluation Scores (1-10 scale)</h6>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="technical_skills" class="form-label">Technical Skills</label>
                                        <input type="range"
                                            class="form-range @error('technical_skills') is-invalid @enderror"
                                            name="technical_skills" id="technical_skills" min="1" max="10"
                                            value="{{ old('technical_skills', $interviewEvaluation->technical_skills ?? 5) }}"
                                            oninput="document.getElementById('technical_skills_value').textContent = this.value">
                                        <div class="d-flex justify-content-between">
                                            <small class="text-muted">1 (Poor)</small>
                                            <span id="technical_skills_value"
                                                class="fw-bold">{{ old('technical_skills', $interviewEvaluation->technical_skills ?? 5) }}</span>
                                            <small class="text-muted">10 (Excellent)</small>
                                        </div>
                                        @error('technical_skills')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="communication_skills" class="form-label">Communication Skills</label>
                                        <input type="range"
                                            class="form-range @error('communication_skills') is-invalid @enderror"
                                            name="communication_skills" id="communication_skills" min="1" max="10"
                                            value="{{ old('communication_skills', $interviewEvaluation->communication_skills ?? 5) }}"
                                            oninput="document.getElementById('communication_skills_value').textContent = this.value">
                                        <div class="d-flex justify-content-between">
                                            <small class="text-muted">1 (Poor)</small>
                                            <span id="communication_skills_value"
                                                class="fw-bold">{{ old('communication_skills', $interviewEvaluation->communication_skills ?? 5) }}</span>
                                            <small class="text-muted">10 (Excellent)</small>
                                        </div>
                                        @error('communication_skills')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="problem_solving" class="form-label">Problem Solving</label>
                                        <input type="range"
                                            class="form-range @error('problem_solving') is-invalid @enderror"
                                            name="problem_solving" id="problem_solving" min="1" max="10"
                                            value="{{ old('problem_solving', $interviewEvaluation->problem_solving ?? 5) }}"
                                            oninput="document.getElementById('problem_solving_value').textContent = this.value">
                                        <div class="d-flex justify-content-between">
                                            <small class="text-muted">1 (Poor)</small>
                                            <span id="problem_solving_value"
                                                class="fw-bold">{{ old('problem_solving', $interviewEvaluation->problem_solving ?? 5) }}</span>
                                            <small class="text-muted">10 (Excellent)</small>
                                        </div>
                                        @error('problem_solving')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="cultural_fit" class="form-label">Cultural Fit</label>
                                        <input type="range" class="form-range @error('cultural_fit') is-invalid @enderror"
                                            name="cultural_fit" id="cultural_fit" min="1" max="10"
                                            value="{{ old('cultural_fit', $interviewEvaluation->cultural_fit ?? 5) }}"
                                            oninput="document.getElementById('cultural_fit_value').textContent = this.value">
                                        <div class="d-flex justify-content-between">
                                            <small class="text-muted">1 (Poor)</small>
                                            <span id="cultural_fit_value"
                                                class="fw-bold">{{ old('cultural_fit', $interviewEvaluation->cultural_fit ?? 5) }}</span>
                                            <small class="text-muted">10 (Excellent)</small>
                                        </div>
                                        @error('cultural_fit')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="experience_relevance" class="form-label">Experience Relevance</label>
                                        <input type="range"
                                            class="form-range @error('experience_relevance') is-invalid @enderror"
                                            name="experience_relevance" id="experience_relevance" min="1" max="10"
                                            value="{{ old('experience_relevance', $interviewEvaluation->experience_relevance ?? 5) }}"
                                            oninput="document.getElementById('experience_relevance_value').textContent = this.value">
                                        <div class="d-flex justify-content-between">
                                            <small class="text-muted">1 (Poor)</small>
                                            <span id="experience_relevance_value"
                                                class="fw-bold">{{ old('experience_relevance', $interviewEvaluation->experience_relevance ?? 5) }}</span>
                                            <small class="text-muted">10 (Excellent)</small>
                                        </div>
                                        @error('experience_relevance')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="overall_rating" class="form-label">Overall Rating</label>
                                        <input type="range" class="form-range @error('overall_rating') is-invalid @enderror"
                                            name="overall_rating" id="overall_rating" min="1" max="10"
                                            value="{{ old('overall_rating', $interviewEvaluation->overall_rating ?? 5) }}"
                                            oninput="document.getElementById('overall_rating_value').textContent = this.value">
                                        <div class="d-flex justify-content-between">
                                            <small class="text-muted">1 (Poor)</small>
                                            <span id="overall_rating_value"
                                                class="fw-bold">{{ old('overall_rating', $interviewEvaluation->overall_rating ?? 5) }}</span>
                                            <small class="text-muted">10 (Excellent)</small>
                                        </div>
                                        @error('overall_rating')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <hr class="my-4">
                            <h6 class="mb-3">Recommendation</h6>

                            <div class="mb-3">
                                <label for="recommendation" class="form-label">Recommendation <span
                                        class="text-danger">*</span></label>
                                <select class="form-select @error('recommendation') is-invalid @enderror"
                                    name="recommendation" id="recommendation" required>
                                    <option value="">Select Recommendation</option>
                                    <option value="pass" {{ old('recommendation', $interviewEvaluation->recommendation) == 'pass' ? 'selected' : '' }}>Pass</option>
                                    <option value="fail" {{ old('recommendation', $interviewEvaluation->recommendation) == 'fail' ? 'selected' : '' }}>Fail</option>
                                    <option value="conditional" {{ old('recommendation', $interviewEvaluation->recommendation) == 'conditional' ? 'selected' : '' }}>
                                        Conditional Pass</option>
                                </select>
                                @error('recommendation')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="strengths" class="form-label">Strengths</label>
                                <textarea class="form-control @error('strengths') is-invalid @enderror" name="strengths"
                                    id="strengths" rows="3"
                                    placeholder="List the candidate's key strengths...">{{ old('strengths', $interviewEvaluation->strengths) }}</textarea>
                                @error('strengths')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="weaknesses" class="form-label">Weaknesses</label>
                                <textarea class="form-control @error('weaknesses') is-invalid @enderror" name="weaknesses"
                                    id="weaknesses" rows="3"
                                    placeholder="List areas for improvement...">{{ old('weaknesses', $interviewEvaluation->weaknesses) }}</textarea>
                                @error('weaknesses')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="notes" class="form-label">Additional Notes</label>
                                <textarea class="form-control @error('notes') is-invalid @enderror" name="notes" id="notes"
                                    rows="3"
                                    placeholder="Any additional observations or comments...">{{ old('notes', $interviewEvaluation->notes) }}</textarea>
                                @error('notes')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="recommendations" class="form-label">Recommendations</label>
                                <textarea class="form-control @error('recommendations') is-invalid @enderror"
                                    name="recommendations" id="recommendations" rows="3"
                                    placeholder="Recommendations for next steps...">{{ old('recommendations', $interviewEvaluation->recommendations) }}</textarea>
                                @error('recommendations')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="d-flex justify-content-end gap-2">
                                <a href="{{ route('hr-staff.interview-evaluations.show', $interviewEvaluation) }}"
                                    class="btn btn-secondary">
                                    Cancel
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fe fe-save"></i> Update Evaluation
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection