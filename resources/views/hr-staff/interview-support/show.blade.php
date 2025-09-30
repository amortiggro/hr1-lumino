@extends('layouts.hr-staff')

@section('title', 'Interview Details')

@section('content')
    <div class="row justify-content-center">
        <div class="col-12">
            <!-- Page Header -->
            <div class="page-header">
                <div class="row align-items-center">
                    <div class="col">
                        <h3 class="page-title">
                            <i class="fe fe-calendar mr-2"></i>Interview Details
                        </h3>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('hr-staff.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('hr-staff.interview-support.index') }}">Interview
                                    Support</a></li>
                            <li class="breadcrumb-item active">Interview Details</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Interview Information -->
            <div class="row">
                <div class="col-md-8">
                    <div class="card shadow border-0">
                        <div class="card-header">
                            <h4 class="card-title mb-0">
                                <i class="fe fe-user mr-2"></i>Interview Information
                            </h4>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <h6 class="text-muted">Applicant</h6>
                                    <div class="d-flex align-items-center mb-3">
                                        <div class="avatar avatar-lg mr-3">
                                            <img src="{{ asset('assets/avatars/face-1.jpg') }}" alt="Applicant"
                                                class="avatar-img rounded-circle">
                                        </div>
                                        <div>
                                            <h5 class="mb-0">{{ $interview->application->applicant->name ?? 'N/A' }}</h5>
                                            <p class="text-muted mb-0">
                                                {{ $interview->application->applicant->email ?? 'N/A' }}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <h6 class="text-muted">Position</h6>
                                    <h5 class="mb-2">{{ $interview->application->job->title ?? 'N/A' }}</h5>
                                    <p class="text-muted">{{ $interview->application->job->department ?? 'N/A' }}</p>
                                </div>
                            </div>

                            <hr>

                            <div class="row">
                                <div class="col-md-6">
                                    <h6 class="text-muted">Interview Details</h6>
                                    <p><strong>Date:</strong>
                                        {{ $interview->scheduled_at ? $interview->scheduled_at->format('M d, Y') : 'N/A' }}
                                    </p>
                                    <p><strong>Time:</strong>
                                        {{ $interview->scheduled_at ? $interview->scheduled_at->format('h:i A') : 'N/A' }}
                                    </p>
                                    <p><strong>Duration:</strong> {{ $interview->duration_minutes ?? 'N/A' }} minutes</p>
                                    <p><strong>Type:</strong> {{ ucfirst($interview->type ?? 'N/A') }}</p>
                                </div>
                                <div class="col-md-6">
                                    <h6 class="text-muted">Status</h6>
                                    @if($interview->status === 'scheduled')
                                        <span class="badge badge-warning badge-lg">Scheduled</span>
                                    @elseif($interview->status === 'confirmed')
                                        <span class="badge badge-success badge-lg">Confirmed</span>
                                    @elseif($interview->status === 'completed')
                                        <span class="badge badge-info badge-lg">Completed</span>
                                    @else
                                        <span class="badge badge-secondary badge-lg">{{ ucfirst($interview->status) }}</span>
                                    @endif

                                    @if($interview->status === 'scheduled')
                                        <div class="mt-3">
                                            <form action="{{ route('hr-staff.interview-support.complete', $interview) }}"
                                                method="POST">
                                                @csrf
                                                <button type="submit" class="btn btn-success">
                                                    <i class="fe fe-play mr-2"></i>Mark as Completed
                                                </button>
                                            </form>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            @if($interview->notes)
                                <hr>
                                <h6 class="text-muted">Notes</h6>
                                <p>{{ $interview->notes }}</p>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <!-- My Feedback Section -->
                    <div class="card shadow border-0">
                        <div class="card-header">
                            <h4 class="card-title mb-0">
                                <i class="fe fe-message-square mr-2"></i>My Feedback
                            </h4>
                        </div>
                        <div class="card-body">
                            @if($myFeedback)
                                <div class="mb-3">
                                    <h6 class="text-muted">Rating</h6>
                                    <div class="d-flex align-items-center">
                                        @for($i = 1; $i <= 10; $i++)
                                            <i
                                                class="fe fe-star {{ $i <= $myFeedback->rating ? 'text-warning' : 'text-muted' }} mr-1"></i>
                                        @endfor
                                        <span class="ml-2">({{ $myFeedback->rating }}/10)</span>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <h6 class="text-muted">Recommendation</h6>
                                    @if($myFeedback->recommendation === 'hire')
                                        <span class="badge badge-success">Hire</span>
                                    @elseif($myFeedback->recommendation === 'no-hire')
                                        <span class="badge badge-danger">No Hire</span>
                                    @else
                                        <span class="badge badge-warning">Maybe</span>
                                    @endif
                                </div>

                                @if($myFeedback->recommendation === 'hire')
                                    <div class="mb-3">
                                        <h6 class="text-muted">Requisition Status</h6>
                                        @php
                                            $hasRequisition = $interview->application->requisitions()
                                                ->where('hr_staff_id', auth()->id())
                                                ->exists();
                                        @endphp
                                        @if($hasRequisition)
                                            <span class="badge badge-info">Requisition Submitted</span>
                                            <div class="mt-2">
                                                <a href="{{ route('hr-staff.requisitions.index') }}"
                                                    class="btn btn-sm btn-outline-primary">
                                                    <i class="fe fe-eye"></i> View Requisition
                                                </a>
                                            </div>
                                        @else
                                            <span class="badge badge-warning">No Requisition</span>
                                            <div class="mt-2">
                                                <a href="{{ route('hr-staff.requisitions.create', ['application_id' => $interview->application_id]) }}"
                                                    class="btn btn-sm btn-warning">
                                                    <i class="fe fe-file-text"></i> Submit Requisition
                                                </a>
                                            </div>
                                        @endif
                                    </div>
                                @endif

                                <div class="mb-3">
                                    <h6 class="text-muted">Strengths</h6>
                                    <p class="text-success">{{ $myFeedback->strengths }}</p>
                                </div>

                                <div class="mb-3">
                                    <h6 class="text-muted">Areas for Improvement</h6>
                                    <p class="text-warning">{{ $myFeedback->weaknesses }}</p>
                                </div>

                                @if($myFeedback->notes)
                                    <div class="mb-3">
                                        <h6 class="text-muted">Additional Notes</h6>
                                        <p>{{ $myFeedback->notes }}</p>
                                    </div>
                                @endif

                                <div class="text-muted">
                                    <small>Submitted:
                                        {{ $myFeedback->submitted_at ? $myFeedback->submitted_at->format('M d, Y h:i A') : 'N/A' }}</small>
                                </div>
                            @else
                                <div class="text-center py-4">
                                    <div class="mb-3">
                                        <i class="fe fe-message-square text-muted" style="font-size: 2rem;"></i>
                                    </div>
                                    <h6 class="text-muted">No Feedback Submitted</h6>
                                    <p class="text-muted small">You haven't submitted feedback for this interview yet.</p>

                                    @if($interview->status === 'scheduled' || $interview->status === 'completed')
                                        <a href="#" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#feedbackModal">
                                            <i class="fe fe-plus mr-1"></i>Submit Feedback
                                        </a>
                                    @endif
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Feedback Modal -->
    @if(!$myFeedback && ($interview->status === 'scheduled' || $interview->status === 'completed'))
        <div class="modal fade" id="feedbackModal" tabindex="-1" role="dialog" aria-labelledby="feedbackModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="feedbackModalLabel">
                            <i class="fe fe-message-square mr-2"></i>Submit Interview Feedback
                        </h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <form action="{{ route('hr-staff.interview-support.feedback', $interview) }}" method="POST">
                        @csrf
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="feedback_type">Feedback Type</label>
                                        <select class="form-control" id="feedback_type" name="feedback_type" required>
                                            <option value="">Select Type</option>
                                            <option value="technical">Technical</option>
                                            <option value="behavioral">Behavioral</option>
                                            <option value="cultural">Cultural</option>
                                            <option value="overall">Overall</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="rating">Rating (1-10)</label>
                                        <input type="number" class="form-control" id="rating" name="rating" min="1" max="10"
                                            required>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="strengths">Strengths</label>
                                <textarea class="form-control" id="strengths" name="strengths" rows="3" required
                                    placeholder="What did the candidate do well?"></textarea>
                            </div>

                            <div class="form-group">
                                <label for="weaknesses">Areas for Improvement</label>
                                <textarea class="form-control" id="weaknesses" name="weaknesses" rows="3" required
                                    placeholder="What could the candidate improve?"></textarea>
                            </div>

                            <div class="form-group">
                                <label for="recommendation">Recommendation</label>
                                <select class="form-control" id="recommendation" name="recommendation" required>
                                    <option value="">Select Recommendation</option>
                                    <option value="hire">Hire</option>
                                    <option value="no-hire">No Hire</option>
                                    <option value="maybe">Maybe</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="notes">Additional Notes</label>
                                <textarea class="form-control" id="notes" name="notes" rows="3"
                                    placeholder="Any additional comments..."></textarea>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary">
                                <i class="fe fe-save mr-2"></i>Submit Feedback
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
@endsection