@extends('layouts.hr-staff')

@section('title', 'Application Details')

@section('content')
    <div class="row justify-content-center">
        <div class="col-12">
            <!-- Page Header -->
            <div class="page-header">
                <div class="row align-items-center">
                    <div class="col">
                        <h3 class="page-title">
                            <i class="fe fe-user mr-2"></i>Application Details
                        </h3>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('hr-staff.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a
                                    href="{{ route('hr-staff.application-intake.index') }}">Application Intake</a></li>
                            <li class="breadcrumb-item active">Application Details</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Application Information -->
            <div class="row">
                <div class="col-md-8">
                    <div class="card shadow border-0">
                        <div class="card-header">
                            <h4 class="card-title mb-0">
                                <i class="fe fe-user mr-2"></i>Applicant Information
                            </h4>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <h6 class="text-muted">Personal Details</h6>
                                    <p><strong>Name:</strong> {{ $application->applicant->name ?? 'N/A' }}</p>
                                    <p><strong>Email:</strong> {{ $application->applicant->email ?? 'N/A' }}</p>
                                    <p><strong>Phone:</strong> {{ $application->applicant->phone ?? 'N/A' }}</p>
                                    <p><strong>Applied Date:</strong>
                                        {{ $application->created_at ? $application->created_at->format('M d, Y h:i A') : 'N/A' }}
                                    </p>
                                </div>
                                <div class="col-md-6">
                                    <h6 class="text-muted">Position Details</h6>
                                    <p><strong>Position:</strong> {{ $application->job->title ?? 'N/A' }}</p>
                                    <p><strong>Department:</strong> {{ $application->job->department ?? 'N/A' }}</p>
                                    <p><strong>Location:</strong> {{ $application->job->location ?? 'N/A' }}</p>
                                    <p><strong>Status:</strong>
                                        @if($application->status === 'pending')
                                            <span class="badge badge-warning">Pending</span>
                                        @elseif($application->status === 'approved')
                                            <span class="badge badge-success">Approved</span>
                                        @elseif($application->status === 'rejected')
                                            <span class="badge badge-danger">Rejected</span>
                                        @elseif($application->status === 'screening_passed')
                                            <span class="badge badge-info">Screening Passed</span>
                                        @elseif($application->status === 'screening_failed')
                                            <span class="badge badge-danger">Screening Failed</span>
                                        @elseif($application->status === 'ready_for_admin_review')
                                            <span class="badge badge-primary">Ready for Admin Review</span>
                                        @else
                                            <span
                                                class="badge badge-secondary">{{ ucfirst(str_replace('_', ' ', $application->status)) }}</span>
                                        @endif
                                    </p>
                                </div>
                            </div>

                            @if($application->cover_letter)
                                <hr>
                                <h6 class="text-muted">Cover Letter</h6>
                                <div class="bg-light p-3 rounded">
                                    <p>{{ $application->cover_letter }}</p>
                                </div>
                            @endif

                            @if($application->resume_path)
                                <hr>
                                <h6 class="text-muted">Resume</h6>
                                <a href="{{ Storage::url($application->resume_path) }}" class="btn btn-outline-primary"
                                    target="_blank">
                                    <i class="fe fe-download mr-2"></i>Download Resume
                                </a>
                            @endif

                            <!-- Interview Information -->
                            @if($application->interviews && $application->interviews->count() > 0)
                                <hr>
                                <h6 class="text-muted">Interview Information</h6>
                                @foreach($application->interviews as $interview)
                                    <div class="border-bottom pb-3 mb-3">
                                        <h6>Interview #{{ $loop->iteration }}</h6>
                                        <p><strong>Date:</strong>
                                            {{ $interview->scheduled_at ? $interview->scheduled_at->format('M d, Y H:i') : 'N/A' }}
                                        </p>
                                        <p><strong>Type:</strong>
                                            {{ ucfirst(str_replace('_', ' ', $interview->interview_type ?? 'N/A')) }}</p>
                                        <p><strong>Status:</strong> {{ ucfirst($interview->status ?? 'N/A') }}</p>
                                        @if($interview->location)
                                            <p><strong>Location:</strong> {{ $interview->location }}</p>
                                        @endif
                                        @if($interview->notes)
                                            <p><strong>Notes:</strong> {{ $interview->notes }}</p>
                                        @endif
                                    </div>
                                @endforeach
                            @endif
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <!-- Quick Actions -->
                    <div class="card shadow border-0 mb-4">
                        <div class="card-header">
                            <h4 class="card-title mb-0">
                                <i class="fe fe-zap mr-2"></i>Quick Actions
                            </h4>
                        </div>
                        <div class="card-body">
                            <!-- Review Profile -->
                            @if($application->status == 'pending' && !$application->profile_reviewed)
                                <div class="mb-3">
                                    <button type="button" class="btn btn-primary btn-block" onclick="openReviewProfileModal()">
                                        <i class="fe fe-user-check mr-1"></i> Review Profile
                                    </button>
                                </div>
                            @endif

                            <!-- Tag Screening Result -->
                            @if($application->status == 'pending' || $application->status == 'screening_passed' || $application->status == 'screening_failed')
                                <div class="mb-3">
                                    <button type="button" class="btn btn-info btn-block" onclick="openScreeningModal()">
                                        <i class="fe fe-check-circle mr-1"></i> Tag Screening Result
                                    </button>
                                </div>
                            @endif

                            <!-- Forward to Admin -->
                            @if($application->status == 'screening_passed')
                                <div class="mb-3">
                                    <button type="button" class="btn btn-success btn-block" onclick="openForwardModal()">
                                        <i class="fe fe-arrow-up mr-1"></i> Forward to Admin
                                    </button>
                                </div>
                            @endif

                            <!-- Upload Interview Feedback -->
                            @if($application->interviews && $application->interviews->count() > 0)
                                <div class="mb-3">
                                    <button type="button" class="btn btn-warning btn-block"
                                        onclick="openInterviewFeedbackModal()">
                                        <i class="fe fe-edit mr-1"></i> Upload Interview Feedback
                                    </button>
                                </div>
                            @endif

                            <!-- Update Training Progress -->
                            @if($application->training && $application->training->count() > 0)
                                <div class="mb-3">
                                    <button type="button" class="btn btn-secondary btn-block"
                                        onclick="openTrainingProgressModal()">
                                        <i class="fe fe-trending-up mr-1"></i> Update Training Progress
                                    </button>
                                </div>
                            @endif

                            <!-- Update Orientation Progress -->
                            @if($application->orientation && $application->orientation->count() > 0)
                                <div class="mb-3">
                                    <button type="button" class="btn btn-dark btn-block"
                                        onclick="openOrientationProgressModal()">
                                        <i class="fe fe-users mr-1"></i> Update Orientation Progress
                                    </button>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Screening Status -->
                    <div class="card shadow border-0">
                        <div class="card-header">
                            <h4 class="card-title mb-0">
                                <i class="fe fe-check-circle mr-2"></i>Screening Status
                            </h4>
                        </div>
                        <div class="card-body">
                            @if($screeningResult)
                                <div class="mb-3">
                                    <h6 class="text-muted">Screening Result</h6>
                                    @if($screeningResult->status === 'pass')
                                        <span class="badge badge-success badge-lg">Passed</span>
                                    @elseif($screeningResult->status === 'fail')
                                        <span class="badge badge-danger badge-lg">Failed</span>
                                    @else
                                        <span class="badge badge-warning badge-lg">Pending</span>
                                    @endif
                                </div>

                                <div class="mb-3">
                                    <h6 class="text-muted">Screened By</h6>
                                    <p>{{ $screeningResult->hrStaff->name ?? 'N/A' }}</p>
                                </div>

                                <div class="mb-3">
                                    <h6 class="text-muted">Screened On</h6>
                                    <p>{{ $screeningResult->screened_at ? $screeningResult->screened_at->format('M d, Y h:i A') : 'N/A' }}
                                    </p>
                                </div>

                                @if($screeningResult->notes)
                                    <div class="mb-3">
                                        <h6 class="text-muted">Notes</h6>
                                        <p>{{ $screeningResult->notes }}</p>
                                    </div>
                                @endif
                            @else
                                <div class="text-center py-4">
                                    <div class="mb-3">
                                        <i class="fe fe-check-circle text-muted" style="font-size: 2rem;"></i>
                                    </div>
                                    <h6 class="text-muted">Not Screened Yet</h6>
                                    <p class="text-muted small">This application hasn't been screened yet.</p>

                                    @if($application->status === 'pending')
                                        <button type="button" class="btn btn-primary btn-sm" onclick="openScreeningModal()">
                                            <i class="fe fe-check mr-1"></i>Screen Application
                                        </button>
                                    @endif
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Review Profile Modal -->
    <div class="modal fade" id="reviewProfileModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Review Profile</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <form action="{{ route('hr-staff.applications.review-profile', $application) }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <label>Profile Rating (1-5) <span class="text-danger">*</span></label>
                            <select name="profile_rating" class="form-control" required>
                                <option value="">Select rating...</option>
                                <option value="1">1 - Poor</option>
                                <option value="2">2 - Below Average</option>
                                <option value="3">3 - Average</option>
                                <option value="4">4 - Above Average</option>
                                <option value="5">5 - Excellent</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Strengths <span class="text-danger">*</span></label>
                            <textarea name="strengths" class="form-control" rows="3" required
                                placeholder="What are the applicant's key strengths?"></textarea>
                        </div>
                        <div class="form-group">
                            <label>Concerns (Optional)</label>
                            <textarea name="concerns" class="form-control" rows="3"
                                placeholder="Any concerns about the applicant..."></textarea>
                        </div>
                        <div class="form-group">
                            <label>Recommendation <span class="text-danger">*</span></label>
                            <select name="recommendation" class="form-control" required>
                                <option value="">Select recommendation...</option>
                                <option value="proceed">Proceed to Next Stage</option>
                                <option value="reject">Reject Application</option>
                                <option value="hold">Hold for Review</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Additional Notes (Optional)</label>
                            <textarea name="notes" class="form-control" rows="3"
                                placeholder="Any additional comments..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Submit Review</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Screening Result Modal -->
    <div class="modal fade" id="screeningModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tag Screening Result</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <form action="{{ route('hr-staff.applications.tag-screening', $application) }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <label>Screening Result <span class="text-danger">*</span></label>
                            <select name="screening_result" class="form-control" required>
                                <option value="">Select result...</option>
                                <option value="pass">Pass</option>
                                <option value="fail">Fail</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Screening Score (0-100) <span class="text-danger">*</span></label>
                            <input type="number" name="screening_score" class="form-control" required min="0" max="100">
                        </div>
                        <div class="form-group">
                            <label>Screening Type <span class="text-danger">*</span></label>
                            <select name="screening_type" class="form-control" required>
                                <option value="">Select type...</option>
                                <option value="technical">Technical Screening</option>
                                <option value="behavioral">Behavioral Screening</option>
                                <option value="background">Background Check</option>
                                <option value="reference">Reference Check</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Screening Notes <span class="text-danger">*</span></label>
                            <textarea name="screening_notes" class="form-control" rows="3" required
                                placeholder="Detailed notes about the screening..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-info">Submit Screening Result</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Forward to Admin Modal -->
    <div class="modal fade" id="forwardModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Forward to Admin</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <form action="{{ route('hr-staff.applications.forward-to-admin', $application) }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <label>Priority Level <span class="text-danger">*</span></label>
                            <select name="priority_level" class="form-control" required>
                                <option value="">Select priority...</option>
                                <option value="low">Low</option>
                                <option value="medium">Medium</option>
                                <option value="high">High</option>
                                <option value="urgent">Urgent</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Forward Notes (Optional)</label>
                            <textarea name="forward_notes" class="form-control" rows="3"
                                placeholder="Any specific notes for the admin..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-success">Forward to Admin</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Interview Feedback Modal -->
    <div class="modal fade" id="interviewFeedbackModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Upload Interview Feedback</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <form action="{{ route('hr-staff.applications.upload-interview-feedback', $application) }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <label>Feedback Type <span class="text-danger">*</span></label>
                            <select name="feedback_type" class="form-control" required>
                                <option value="">Select type...</option>
                                <option value="technical">Technical</option>
                                <option value="behavioral">Behavioral</option>
                                <option value="cultural">Cultural Fit</option>
                                <option value="overall">Overall</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Rating (1-10) <span class="text-danger">*</span></label>
                            <select name="rating" class="form-control" required>
                                <option value="">Select rating...</option>
                                @for($i = 1; $i <= 10; $i++)
                                    <option value="{{ $i }}">{{ $i }}</option>
                                @endfor
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Strengths <span class="text-danger">*</span></label>
                            <textarea name="strengths" class="form-control" rows="3" required
                                placeholder="What were the candidate's strengths?"></textarea>
                        </div>
                        <div class="form-group">
                            <label>Weaknesses <span class="text-danger">*</span></label>
                            <textarea name="weaknesses" class="form-control" rows="3" required
                                placeholder="What were the candidate's weaknesses?"></textarea>
                        </div>
                        <div class="form-group">
                            <label>Recommendation <span class="text-danger">*</span></label>
                            <select name="recommendation" class="form-control" required>
                                <option value="">Select recommendation...</option>
                                <option value="hire">Hire</option>
                                <option value="no_hire">No Hire</option>
                                <option value="maybe">Maybe</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Detailed Feedback (Optional)</label>
                            <textarea name="detailed_feedback" class="form-control" rows="3"
                                placeholder="Any additional detailed feedback..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-warning">Upload Feedback</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Training Progress Modal -->
    <div class="modal fade" id="trainingProgressModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Update Training Progress</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <form action="{{ route('hr-staff.applications.update-training-progress', $application) }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <label>Progress Percentage (0-100) <span class="text-danger">*</span></label>
                            <input type="number" name="progress_percentage" class="form-control" required min="0" max="100">
                        </div>
                        <div class="form-group">
                            <label>Status <span class="text-danger">*</span></label>
                            <select name="status" class="form-control" required>
                                <option value="">Select status...</option>
                                <option value="not_started">Not Started</option>
                                <option value="in_progress">In Progress</option>
                                <option value="completed">Completed</option>
                                <option value="failed">Failed</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Score (0-100) (Optional)</label>
                            <input type="number" name="score" class="form-control" min="0" max="100">
                        </div>
                        <div class="form-group">
                            <label>Completion Notes (Optional)</label>
                            <textarea name="completion_notes" class="form-control" rows="3"
                                placeholder="Any notes about the training completion..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-secondary">Update Progress</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Orientation Progress Modal -->
    <div class="modal fade" id="orientationProgressModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Update Orientation Progress</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <form action="{{ route('hr-staff.applications.update-orientation-progress', $application) }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <label>Orientation Status <span class="text-danger">*</span></label>
                            <select name="orientation_status" class="form-control" required>
                                <option value="">Select status...</option>
                                <option value="not_started">Not Started</option>
                                <option value="in_progress">In Progress</option>
                                <option value="completed">Completed</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Completion Percentage (0-100) <span class="text-danger">*</span></label>
                            <input type="number" name="completion_percentage" class="form-control" required min="0"
                                max="100">
                        </div>
                        <div class="form-group">
                            <label>Completion Notes (Optional)</label>
                            <textarea name="completion_notes" class="form-control" rows="3"
                                placeholder="Any notes about the orientation completion..."></textarea>
                        </div>
                        <div class="form-group">
                            <label>Facilitator Notes (Optional)</label>
                            <textarea name="facilitator_notes" class="form-control" rows="3"
                                placeholder="Any notes from the facilitator..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-dark">Update Progress</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Modal functions
        function openReviewProfileModal() {
            $('#reviewProfileModal').modal('show');
        }

        function openScreeningModal() {
            $('#screeningModal').modal('show');
        }

        function openForwardModal() {
            $('#forwardModal').modal('show');
        }

        function openInterviewFeedbackModal() {
            $('#interviewFeedbackModal').modal('show');
        }

        function openTrainingProgressModal() {
            $('#trainingProgressModal').modal('show');
        }

        function openOrientationProgressModal() {
            $('#orientationProgressModal').modal('show');
        }
    </script>
@endsection