@extends('layouts.admin')

@section('title', 'Edit Interview')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="page-title-box">
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.interviews.index') }}">Interview
                                    Management</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.interviews.show', $interview) }}">Interview
                                    Details</a></li>
                            <li class="breadcrumb-item active">Edit Interview</li>
                        </ol>
                    </div>
                    <h4 class="page-title">Edit Interview</h4>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="fe fe-edit mr-2"></i>
                            Interview Information
                        </h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('admin.interviews.update', $interview) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="interviewer_id">Interviewer <span class="text-danger">*</span></label>
                                        <select name="interviewer_id" id="interviewer_id"
                                            class="form-control @error('interviewer_id') is-invalid @enderror" required>
                                            <option value="">Select Interviewer</option>
                                            @foreach($interviewers as $user)
                                                <option value="{{ $user->id }}" {{ old('interviewer_id', $interview->interviewer_id) == $user->id ? 'selected' : '' }}>
                                                    {{ $user->name }} ({{ ucfirst(str_replace('_', ' ', $user->role)) }})
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('interviewer_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="scheduled_at">Date & Time <span class="text-danger">*</span></label>
                                        <input type="datetime-local" name="scheduled_at" id="scheduled_at"
                                            class="form-control @error('scheduled_at') is-invalid @enderror"
                                            value="{{ old('scheduled_at', $interview->scheduled_at ? $interview->scheduled_at->format('Y-m-d\TH:i') : '') }}"
                                            required>
                                        @error('scheduled_at')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="duration_minutes">Duration (minutes) <span
                                                class="text-danger">*</span></label>
                                        <input type="number" name="duration_minutes" id="duration_minutes"
                                            class="form-control @error('duration_minutes') is-invalid @enderror"
                                            value="{{ old('duration_minutes', $interview->duration_minutes) }}" min="15"
                                            max="480" required>
                                        @error('duration_minutes')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="type">Interview Type <span class="text-danger">*</span></label>
                                        <select name="type" id="type"
                                            class="form-control @error('type') is-invalid @enderror" required>
                                            <option value="">Select Type</option>
                                            <option value="phone" {{ old('type', $interview->type) == 'phone' ? 'selected' : '' }}>Phone</option>
                                            <option value="video" {{ old('type', $interview->type) == 'video' ? 'selected' : '' }}>Video Call</option>
                                            <option value="in-person" {{ old('type', $interview->type) == 'in-person' ? 'selected' : '' }}>In-Person</option>
                                            <option value="panel" {{ old('type', $interview->type) == 'panel' ? 'selected' : '' }}>Panel Interview</option>
                                        </select>
                                        @error('type')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="location">Location</label>
                                        <input type="text" name="location" id="location"
                                            class="form-control @error('location') is-invalid @enderror"
                                            value="{{ old('location', $interview->location) }}"
                                            placeholder="e.g., Conference Room A, Virtual Meeting">
                                        @error('location')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="meeting_link">Meeting Link</label>
                                        <input type="url" name="meeting_link" id="meeting_link"
                                            class="form-control @error('meeting_link') is-invalid @enderror"
                                            value="{{ old('meeting_link', $interview->meeting_link) }}"
                                            placeholder="https://meet.google.com/...">
                                        @error('meeting_link')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="notes">Notes</label>
                                <textarea name="notes" id="notes" rows="3"
                                    class="form-control @error('notes') is-invalid @enderror"
                                    placeholder="Additional notes about the interview...">{{ old('notes', $interview->notes) }}</textarea>
                                @error('notes')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="status">Status <span class="text-danger">*</span></label>
                                <select name="status" id="status" class="form-control @error('status') is-invalid @enderror"
                                    required>
                                    <option value="scheduled" {{ old('status', $interview->status) == 'scheduled' ? 'selected' : '' }}>Scheduled</option>
                                    <option value="completed" {{ old('status', $interview->status) == 'completed' ? 'selected' : '' }}>Completed</option>
                                    <option value="cancelled" {{ old('status', $interview->status) == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                    <option value="rescheduled" {{ old('status', $interview->status) == 'rescheduled' ? 'selected' : '' }}>Rescheduled</option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Interview Results Section (shown when status is completed) -->
                            <div id="results-section" style="display: none;">
                                <hr>
                                <h5 class="text-muted">Interview Results</h5>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="rating">Rating (1-5)</label>
                                            <select name="rating" id="rating"
                                                class="form-control @error('rating') is-invalid @enderror">
                                                <option value="">Select Rating</option>
                                                @for($i = 1; $i <= 5; $i++)
                                                    <option value="{{ $i }}" {{ old('rating', $interview->rating) == $i ? 'selected' : '' }}>
                                                        {{ $i }} Star{{ $i > 1 ? 's' : '' }}
                                                    </option>
                                                @endfor
                                            </select>
                                            @error('rating')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="recommendation">Recommendation</label>
                                            <select name="recommendation" id="recommendation"
                                                class="form-control @error('recommendation') is-invalid @enderror">
                                                <option value="">Select Recommendation</option>
                                                <option value="hire" {{ old('recommendation', $interview->recommendation) == 'hire' ? 'selected' : '' }}>Hire</option>
                                                <option value="no-hire" {{ old('recommendation', $interview->recommendation) == 'no-hire' ? 'selected' : '' }}>No Hire
                                                </option>
                                                <option value="maybe" {{ old('recommendation', $interview->recommendation) == 'maybe' ? 'selected' : '' }}>Maybe</option>
                                            </select>
                                            @error('recommendation')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="feedback">Interview Feedback</label>
                                    <textarea name="feedback" id="feedback" rows="4"
                                        class="form-control @error('feedback') is-invalid @enderror"
                                        placeholder="Detailed feedback about the candidate's performance...">{{ old('feedback', $interview->feedback) }}</textarea>
                                    @error('feedback')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="form-group mt-4">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fe fe-save mr-1"></i> Update Interview
                                </button>
                                <a href="{{ route('admin.interviews.show', $interview) }}" class="btn btn-secondary ml-2">
                                    <i class="fe fe-arrow-left mr-1"></i> Back to Details
                                </a>
                                <a href="{{ route('admin.interviews.index') }}" class="btn btn-outline-secondary ml-2">
                                    <i class="fe fe-list mr-1"></i> All Interviews
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <!-- Candidate Information -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="fe fe-user mr-2"></i>
                            Candidate Information
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="text-center mb-3">
                            <div class="avatar-lg mx-auto mb-3">
                                <div class="avatar-title rounded-circle bg-primary text-white font-size-20">
                                    {{ substr($interview->application->applicant->name ?? 'N/A', 0, 1) }}
                                </div>
                            </div>
                            <h5 class="mb-1">{{ $interview->application->applicant->name ?? 'N/A' }}</h5>
                            <p class="text-muted">{{ $interview->application->applicant->email ?? 'N/A' }}</p>
                        </div>

                        <hr>

                        <h6 class="text-muted">Application Details</h6>
                        <p><strong>Position:</strong> {{ $interview->application->job->title ?? 'N/A' }}</p>
                        <p><strong>Department:</strong> {{ $interview->application->job->department ?? 'N/A' }}</p>
                        <p><strong>Application Date:</strong>
                            {{ $interview->application->created_at ? $interview->application->created_at->format('M d, Y') : 'N/A' }}
                        </p>
                    </div>
                </div>

                <!-- Current Interview Details -->
                <div class="card mt-4">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="fe fe-info mr-2"></i>
                            Current Details
                        </h5>
                    </div>
                    <div class="card-body">
                        <p><strong>Interview Number:</strong> {{ $interview->interview_number ?? 'N/A' }}</p>
                        <p><strong>Current Status:</strong>
                            <span
                                class="badge badge-{{ $interview->status === 'scheduled' ? 'warning' : ($interview->status === 'completed' ? 'success' : 'secondary') }}">
                                {{ ucfirst($interview->status) }}
                            </span>
                        </p>
                        <p><strong>Created:</strong>
                            {{ $interview->created_at ? $interview->created_at->format('M d, Y H:i') : 'N/A' }}</p>
                        <p><strong>Last Updated:</strong>
                            {{ $interview->updated_at ? $interview->updated_at->format('M d, Y H:i') : 'N/A' }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Show/hide results section based on status
        document.getElementById('status').addEventListener('change', function () {
            const resultsSection = document.getElementById('results-section');
            if (this.value === 'completed') {
                resultsSection.style.display = 'block';
            } else {
                resultsSection.style.display = 'none';
            }
        });

        // Initialize results section visibility
        document.addEventListener('DOMContentLoaded', function () {
            const statusSelect = document.getElementById('status');
            const resultsSection = document.getElementById('results-section');
            if (statusSelect.value === 'completed') {
                resultsSection.style.display = 'block';
            }
        });

        // Handle URL hash for direct navigation to sections
        if (window.location.hash === '#results') {
            document.getElementById('status').value = 'completed';
            document.getElementById('results-section').style.display = 'block';
            document.getElementById('results-section').scrollIntoView();
        }

        if (window.location.hash === '#reschedule') {
            document.getElementById('scheduled_at').focus();
        }
    </script>
@endsection


