@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <!-- Header -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h2 class="page-title mb-1">Create Hiring Decision</h2>
                        <p class="text-muted mb-0">Create hiring approval for a candidate who passed their interview</p>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.approvals.index') }}" class="btn btn-outline-secondary">
                            <i class="fe fe-arrow-left me-2"></i>Back to Hiring Decisions
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Interview Selection -->
        <div class="row">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="fe fe-check-circle text-success me-2"></i>Select Passed Interview
                        </h5>
                    </div>
                    <div class="card-body">
                        @if($passedInterviews->count() > 0)
                            <form action="{{ route('admin.approvals.store') }}" method="POST">
                                @csrf

                                <div class="mb-4">
                                    <label for="interview_id" class="form-label">Select Interview for Hiring Decision *</label>
                                    <select class="form-select @error('interview_id') is-invalid @enderror" id="interview_id"
                                        name="interview_id" required>
                                        <option value="">Choose a passed interview...</option>
                                        @foreach($passedInterviews as $interview)
                                            <option value="{{ $interview->id }}" {{ request('interview_id') == $interview->id ? 'selected' : '' }}>
                                                {{ $interview->candidate->first_name }} {{ $interview->candidate->last_name }}
                                                - {{ $interview->candidate->current_position }}
                                                ({{ ucfirst($interview->interview_type) }} Interview - Score:
                                                {{ $interview->score }}/100)
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('interview_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div class="form-text">
                                        Only interviews with "Pass" outcome are available for hiring decisions.
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="priority" class="form-label">Priority *</label>
                                            <select class="form-select @error('priority') is-invalid @enderror" id="priority"
                                                name="priority" required>
                                                <option value="">Select Priority</option>
                                                @foreach($priorities as $value => $label)
                                                    <option value="{{ $value }}" {{ old('priority') == $value ? 'selected' : '' }}>
                                                        {{ $label }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('priority')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="due_date" class="form-label">Decision Due Date</label>
                                            <input type="date" class="form-control @error('due_date') is-invalid @enderror"
                                                id="due_date" name="due_date"
                                                value="{{ old('due_date', now()->addDays(7)->format('Y-m-d')) }}">
                                            @error('due_date')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fe fe-check me-2"></i>Create Hiring Decision
                                    </button>
                                    <a href="{{ route('admin.approvals.index') }}" class="btn btn-outline-secondary">Cancel</a>
                                </div>
                            </form>
                        @else
                            <div class="text-center py-4">
                                <i class="fe fe-inbox fa-3x text-muted mb-3"></i>
                                <h5 class="text-muted">No Interviews Ready for Hiring Decision</h5>
                                <p class="text-muted">
                                    All candidates who passed interviews already have hiring decisions created,
                                    or there are no completed interviews with "Pass" outcomes yet.
                                </p>
                                <div class="d-flex gap-2 justify-content-center">
                                    <a href="{{ route('admin.interviews.index') }}" class="btn btn-outline-primary">
                                        <i class="fe fe-list me-2"></i>View All Interviews
                                    </a>
                                    <a href="{{ route('admin.approvals.index') }}" class="btn btn-outline-secondary">
                                        <i class="fe fe-arrow-left me-2"></i>Back to Hiring Decisions
                                    </a>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <!-- Workflow Information -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="fe fe-info text-info me-2"></i>Hiring Decision Workflow
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <h6 class="text-success">1. Interview Completed</h6>
                            <p class="text-muted small mb-0">Candidate successfully completes interview with "Pass" outcome
                            </p>
                        </div>
                        <div class="mb-3">
                            <h6 class="text-primary">2. Hiring Decision Created</h6>
                            <p class="text-muted small mb-0">HR/Manager reviews interview results and creates hiring
                                decision</p>
                        </div>
                        <div class="mb-3">
                            <h6 class="text-warning">3. Decision Made</h6>
                            <p class="text-muted small mb-0">Final hiring decision: Hired, Not Hired, or On Hold</p>
                        </div>
                        <div class="mb-0">
                            <h6 class="text-success">4. Process Complete</h6>
                            <p class="text-muted small mb-0">Candidate moves to next phase (onboarding or rejection)</p>
                        </div>
                    </div>
                </div>

                <!-- Guidelines -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="fe fe-book text-warning me-2"></i>Guidelines
                        </h5>
                    </div>
                    <div class="card-body">
                        <ul class="list-unstyled mb-0">
                            <li class="mb-2">
                                <i class="fe fe-check text-success me-2"></i>
                                Only create hiring decisions for candidates who passed interviews
                            </li>
                            <li class="mb-2">
                                <i class="fe fe-check text-success me-2"></i>
                                Review interview scores and feedback before making decisions
                            </li>
                            <li class="mb-2">
                                <i class="fe fe-check text-success me-2"></i>
                                Set appropriate priority based on position urgency
                            </li>
                            <li class="mb-0">
                                <i class="fe fe-check text-success me-2"></i>
                                Ensure due dates allow sufficient review time
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('content')
    <div class="container-fluid">
        <!-- Header -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h2 class="page-title mb-1">Create Hiring Decision</h2>
                        <p class="text-muted mb-0">Create hiring approval for a candidate who passed their interview</p>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.approvals.index') }}" class="btn btn-outline-secondary">
                            <i class="fe fe-arrow-left me-2"></i>Back to Hiring Decisions
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Interview Selection -->
        <div class="row">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="fe fe-check-circle text-success me-2"></i>Select Passed Interview
                        </h5>
                    </div>
                    <div class="card-body">
                        @if($passedInterviews->count() > 0)
                            <form action="{{ route('admin.approvals.store') }}" method="POST">
                                @csrf

                                <div class="mb-4">
                                    <label for="interview_id" class="form-label">Select Interview for Hiring Decision *</label>
                                    <select class="form-select @error('interview_id') is-invalid @enderror" id="interview_id"
                                        name="interview_id" required>
                                        <option value="">Choose a passed interview...</option>
                                        @foreach($passedInterviews as $interview)
                                            <option value="{{ $interview->id }}" {{ request('interview_id') == $interview->id ? 'selected' : '' }}>
                                                {{ $interview->candidate->first_name }} {{ $interview->candidate->last_name }}
                                                - {{ $interview->candidate->current_position }}
                                                ({{ ucfirst($interview->interview_type) }} Interview - Score:
                                                {{ $interview->score }}/100)
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('interview_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div class="form-text">
                                        Only interviews with "Pass" outcome are available for hiring decisions.
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="priority" class="form-label">Priority *</label>
                                            <select class="form-select @error('priority') is-invalid @enderror" id="priority"
                                                name="priority" required>
                                                <option value="">Select Priority</option>
                                                @foreach($priorities as $value => $label)
                                                    <option value="{{ $value }}" {{ old('priority') == $value ? 'selected' : '' }}>
                                                        {{ $label }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('priority')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="due_date" class="form-label">Decision Due Date</label>
                                            <input type="date" class="form-control @error('due_date') is-invalid @enderror"
                                                id="due_date" name="due_date"
                                                value="{{ old('due_date', now()->addDays(7)->format('Y-m-d')) }}">
                                            @error('due_date')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fe fe-check me-2"></i>Create Hiring Decision
                                    </button>
                                    <a href="{{ route('admin.approvals.index') }}" class="btn btn-outline-secondary">Cancel</a>
                                </div>
                            </form>
                        @else
                            <div class="text-center py-4">
                                <i class="fe fe-inbox fa-3x text-muted mb-3"></i>
                                <h5 class="text-muted">No Interviews Ready for Hiring Decision</h5>
                                <p class="text-muted">
                                    All candidates who passed interviews already have hiring decisions created,
                                    or there are no completed interviews with "Pass" outcomes yet.
                                </p>
                                <div class="d-flex gap-2 justify-content-center">
                                    <a href="{{ route('admin.interviews.index') }}" class="btn btn-outline-primary">
                                        <i class="fe fe-list me-2"></i>View All Interviews
                                    </a>
                                    <a href="{{ route('admin.approvals.index') }}" class="btn btn-outline-secondary">
                                        <i class="fe fe-arrow-left me-2"></i>Back to Hiring Decisions
                                    </a>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <!-- Workflow Information -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="fe fe-info text-info me-2"></i>Hiring Decision Workflow
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <h6 class="text-success">1. Interview Completed</h6>
                            <p class="text-muted small mb-0">Candidate successfully completes interview with "Pass" outcome
                            </p>
                        </div>
                        <div class="mb-3">
                            <h6 class="text-primary">2. Hiring Decision Created</h6>
                            <p class="text-muted small mb-0">HR/Manager reviews interview results and creates hiring
                                decision</p>
                        </div>
                        <div class="mb-3">
                            <h6 class="text-warning">3. Decision Made</h6>
                            <p class="text-muted small mb-0">Final hiring decision: Hired, Not Hired, or On Hold</p>
                        </div>
                        <div class="mb-0">
                            <h6 class="text-success">4. Process Complete</h6>
                            <p class="text-muted small mb-0">Candidate moves to next phase (onboarding or rejection)</p>
                        </div>
                    </div>
                </div>

                <!-- Guidelines -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="fe fe-book text-warning me-2"></i>Guidelines
                        </h5>
                    </div>
                    <div class="card-body">
                        <ul class="list-unstyled mb-0">
                            <li class="mb-2">
                                <i class="fe fe-check text-success me-2"></i>
                                Only create hiring decisions for candidates who passed interviews
                            </li>
                            <li class="mb-2">
                                <i class="fe fe-check text-success me-2"></i>
                                Review interview scores and feedback before making decisions
                            </li>
                            <li class="mb-2">
                                <i class="fe fe-check text-success me-2"></i>
                                Set appropriate priority based on position urgency
                            </li>
                            <li class="mb-0">
                                <i class="fe fe-check text-success me-2"></i>
                                Ensure due dates allow sufficient review time
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection