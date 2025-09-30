@extends('layouts.app')

@section('title', 'Application Details - Admin')

@section('content')
    <div class="container-fluid">
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="mb-1">Application Details</h2>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('admin.applications.index') }}">Applications</a></li>
                        <li class="breadcrumb-item active">{{ $application->applicant->name ?? 'Applicant' }}</li>
                    </ol>
                </nav>
            </div>
            <div>
                <a href="{{ route('admin.applications.index') }}" class="btn btn-secondary">
                    <i class="fe fe-arrow-left mr-1"></i> Back to Applications
                </a>
            </div>
        </div>

        <!-- Application Status Badge -->
        <div class="row mb-4">
            <div class="col-12">
                <div
                    class="alert alert-{{ $application->status == 'approved' ? 'success' : ($application->status == 'denied' ? 'danger' : 'info') }}">
                    <strong>Status:</strong> {{ ucfirst(str_replace('_', ' ', $application->status)) }}
                    @if($application->reviewed_at)
                        <br><small>Reviewed: {{ $application->reviewed_at->format('M d, Y H:i') }}</small>
                    @endif
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Application Details -->
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Application Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <h6>Applicant Details</h6>
                                <p><strong>Name:</strong> {{ $application->applicant->name ?? 'N/A' }}</p>
                                <p><strong>Email:</strong> {{ $application->applicant->email ?? 'N/A' }}</p>
                                <p><strong>Phone:</strong> {{ $application->applicant->phone ?? 'N/A' }}</p>
                                <p><strong>Applied Date:</strong>
                                    {{ $application->applied_at ? $application->applied_at->format('M d, Y') : 'N/A' }}</p>
                            </div>
                            <div class="col-md-6">
                                <h6>Job Details</h6>
                                <p><strong>Position:</strong> {{ $application->job->title ?? 'N/A' }}</p>
                                <p><strong>Department:</strong> {{ $application->job->department ?? 'N/A' }}</p>
                                <p><strong>Location:</strong> {{ $application->job->location ?? 'N/A' }}</p>
                                <p><strong>Employment Type:</strong>
                                    {{ ucfirst(str_replace('_', ' ', $application->job->employment_type ?? 'N/A')) }}</p>
                            </div>
                        </div>

                        @if($application->resume_path)
                            <div class="mt-3">
                                <h6>Resume</h6>
                                <a href="{{ Storage::url($application->resume_path) }}" target="_blank"
                                    class="btn btn-sm btn-outline-primary">
                                    <i class="fe fe-download mr-1"></i> View Resume
                                </a>
                            </div>
                        @endif

                        @if($application->notes)
                            <div class="mt-3">
                                <h6>Notes</h6>
                                <p class="text-muted">{{ $application->notes }}</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Interview Information -->
                @if($application->interviews && $application->interviews->count() > 0)
                    <div class="card mt-4">
                        <div class="card-header">
                            <h5 class="mb-0">Interview Information</h5>
                        </div>
                        <div class="card-body">
                            @foreach($application->interviews as $interview)
                                <div class="border-bottom pb-3 mb-3">
                                    <h6>Interview #{{ $loop->iteration }}</h6>
                                    <p><strong>Date:</strong>
                                        {{ $interview->scheduled_at ? $interview->scheduled_at->format('M d, Y H:i') : 'N/A' }}</p>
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
                        </div>
                    </div>
                @endif

                <!-- Onboarding Information -->
                @if($application->onboarding)
                    <div class="card mt-4">
                        <div class="card-header">
                            <h5 class="mb-0">Onboarding Information</h5>
                        </div>
                        <div class="card-body">
                            <p><strong>Start Date:</strong>
                                {{ $application->onboarding->start_date ? $application->onboarding->start_date->format('M d, Y') : 'N/A' }}
                            </p>
                            <p><strong>Status:</strong> {{ ucfirst($application->onboarding->status ?? 'N/A') }}</p>
                            <p><strong>Documents Verified:</strong>
                                {{ $application->onboarding->documents_verified ? 'Yes' : 'No' }}</p>
                            <p><strong>Contract Signed:</strong> {{ $application->onboarding->contract_signed ? 'Yes' : 'No' }}
                            </p>
                            @if($application->onboarding->notes)
                                <p><strong>Notes:</strong> {{ $application->onboarding->notes }}</p>
                            @endif
                        </div>
                    </div>
                @endif
            </div>

            <!-- Action Buttons -->
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Quick Actions</h5>
                    </div>
                    <div class="card-body">
                        <!-- Approve/Deny Buttons -->
                        @if($application->status == 'pending' || $application->status == 'screening_passed')
                            <div class="mb-3">
                                <button type="button" class="btn btn-success btn-block mb-2" onclick="openApproveModal()">
                                    <i class="fe fe-check mr-1"></i> Approve Applicant
                                </button>
                                <button type="button" class="btn btn-danger btn-block" onclick="openDenyModal()">
                                    <i class="fe fe-x mr-1"></i> Deny Applicant
                                </button>
                            </div>
                        @endif

                        <!-- Forward to Pre-Boarding -->
                        @if($application->status == 'approved')
                            <div class="mb-3">
                                <button type="button" class="btn btn-info btn-block" onclick="openForwardModal()">
                                    <i class="fe fe-arrow-right mr-1"></i> Forward to Pre-Boarding
                                </button>
                            </div>
                        @endif

                        <!-- Verify Documents -->
                        @if($application->status == 'pre_boarding' && $application->onboarding)
                            <div class="mb-3">
                                <button type="button" class="btn btn-warning btn-block" onclick="openVerifyModal()">
                                    <i class="fe fe-file-text mr-1"></i> Verify Documents
                                </button>
                            </div>
                        @endif

                        <!-- Assign Interview -->
                        @if($application->status == 'screening_passed' || $application->status == 'ready_for_admin_review')
                            <div class="mb-3">
                                <button type="button" class="btn btn-primary btn-block" onclick="openInterviewModal()">
                                    <i class="fe fe-calendar mr-1"></i> Assign Interview
                                </button>
                            </div>
                        @endif

                        <!-- Assign Onboarding -->
                        @if($application->status == 'approved')
                            <div class="mb-3">
                                <button type="button" class="btn btn-secondary btn-block" onclick="openOnboardingModal()">
                                    <i class="fe fe-users mr-1"></i> Assign Onboarding
                                </button>
                            </div>
                        @endif

                        <!-- Set Probation Goals -->
                        @if($application->status == 'onboarding_scheduled' || $application->status == 'onboarding_completed')
                            <div class="mb-3">
                                <button type="button" class="btn btn-dark btn-block" onclick="openProbationGoalsModal()">
                                    <i class="fe fe-target mr-1"></i> Set Probation Goals
                                </button>
                            </div>
                        @endif

                        <!-- Save Probation Feedback -->
                        @if($application->status == 'probation_started' || $application->status == 'probation_in_progress')
                            <div class="mb-3">
                                <button type="button" class="btn btn-info btn-block" onclick="openProbationFeedbackModal()">
                                    <i class="fe fe-edit mr-1"></i> Save Probation Feedback
                                </button>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Approve Modal -->
    <div class="modal fade" id="approveModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Approve Applicant</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <form action="{{ route('admin.applications.approve', $application) }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <label>Decision Notes (Optional)</label>
                            <textarea name="decision_notes" class="form-control" rows="3"
                                placeholder="Any notes about the approval decision..."></textarea>
                        </div>
                        <div class="form-group">
                            <label>Start Date <span class="text-danger">*</span></label>
                            <input type="date" name="start_date" class="form-control" required
                                min="{{ date('Y-m-d', strtotime('+1 day')) }}">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-success">Approve Applicant</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Deny Modal -->
    <div class="modal fade" id="denyModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Deny Applicant</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <form action="{{ route('admin.applications.deny', $application) }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <label>Rejection Reason <span class="text-danger">*</span></label>
                            <textarea name="rejection_reason" class="form-control" rows="3" required
                                placeholder="Please provide a reason for rejection..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-danger">Deny Applicant</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Forward to Pre-Boarding Modal -->
    <div class="modal fade" id="forwardModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Forward to Pre-Boarding</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <form action="{{ route('admin.applications.forward-pre-boarding', $application) }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <label>Pre-Boarding Date <span class="text-danger">*</span></label>
                            <input type="date" name="pre_boarding_date" class="form-control" required
                                min="{{ date('Y-m-d', strtotime('+1 day')) }}">
                        </div>
                        <div class="form-group">
                            <label>Notes (Optional)</label>
                            <textarea name="notes" class="form-control" rows="3"
                                placeholder="Any specific instructions for pre-boarding..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-info">Forward to Pre-Boarding</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Verify Documents Modal -->
    <div class="modal fade" id="verifyModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Verify Documents</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <form action="{{ route('admin.applications.verify-documents', $application) }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <label>Documents Verified <span class="text-danger">*</span></label>
                            <select name="documents_verified" class="form-control" required>
                                <option value="">Select...</option>
                                <option value="1">Yes - All documents verified</option>
                                <option value="0">No - Documents need review</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Contract Signed</label>
                            <select name="contract_signed" class="form-control">
                                <option value="0">No - Contract not signed</option>
                                <option value="1">Yes - Contract signed</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Verification Notes (Optional)</label>
                            <textarea name="verification_notes" class="form-control" rows="3"
                                placeholder="Any notes about document verification..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-warning">Update Verification Status</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Assign Interview Modal -->
    <div class="modal fade" id="interviewModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Assign Interview</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <form action="{{ route('admin.applications.assign-interview', $application) }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <label>Interviewer <span class="text-danger">*</span></label>
                            <select name="interviewer_id" class="form-control" required>
                                <option value="">Select interviewer...</option>
                                @foreach($users ?? [] as $user)
                                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Interview Date <span class="text-danger">*</span></label>
                            <input type="date" name="interview_date" class="form-control" required
                                min="{{ date('Y-m-d', strtotime('+1 day')) }}">
                        </div>
                        <div class="form-group">
                            <label>Interview Time <span class="text-danger">*</span></label>
                            <input type="time" name="interview_time" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Interview Type <span class="text-danger">*</span></label>
                            <select name="interview_type" class="form-control" required>
                                <option value="">Select type...</option>
                                <option value="phone">Phone Interview</option>
                                <option value="video">Video Interview</option>
                                <option value="in_person">In-Person Interview</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Location (Optional)</label>
                            <input type="text" name="location" class="form-control"
                                placeholder="Interview location or meeting link">
                        </div>
                        <div class="form-group">
                            <label>Notes (Optional)</label>
                            <textarea name="notes" class="form-control" rows="3"
                                placeholder="Any specific instructions for the interview..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Schedule Interview</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Assign Onboarding Modal -->
    <div class="modal fade" id="onboardingModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Assign Onboarding</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <form action="{{ route('admin.applications.assign-onboarding', $application) }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <label>Onboarding Date <span class="text-danger">*</span></label>
                            <input type="date" name="onboarding_date" class="form-control" required
                                min="{{ date('Y-m-d', strtotime('+1 day')) }}">
                        </div>
                        <div class="form-group">
                            <label>Onboarding Type <span class="text-danger">*</span></label>
                            <select name="onboarding_type" class="form-control" required>
                                <option value="">Select type...</option>
                                <option value="orientation">Orientation</option>
                                <option value="training">Training</option>
                                <option value="probation">Probation</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Duration (Days) <span class="text-danger">*</span></label>
                            <input type="number" name="duration_days" class="form-control" required min="1" max="30"
                                value="5">
                        </div>
                        <div class="form-group">
                            <label>Notes (Optional)</label>
                            <textarea name="notes" class="form-control" rows="3"
                                placeholder="Any specific instructions for onboarding..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-secondary">Schedule Onboarding</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Set Probation Goals Modal -->
    <div class="modal fade" id="probationGoalsModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Set Probation Goals</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <form action="{{ route('admin.applications.set-probation-goals', $application) }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div id="goals-container">
                            <div class="goal-item border p-3 mb-3">
                                <h6>Goal #1</h6>
                                <div class="form-group">
                                    <label>Goal Title <span class="text-danger">*</span></label>
                                    <input type="text" name="goals[0][title]" class="form-control" required>
                                </div>
                                <div class="form-group">
                                    <label>Description <span class="text-danger">*</span></label>
                                    <textarea name="goals[0][description]" class="form-control" rows="2"
                                        required></textarea>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Target Date <span class="text-danger">*</span></label>
                                            <input type="date" name="goals[0][target_date]" class="form-control" required
                                                min="{{ date('Y-m-d', strtotime('+1 day')) }}">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Priority <span class="text-danger">*</span></label>
                                            <select name="goals[0][priority]" class="form-control" required>
                                                <option value="">Select priority...</option>
                                                <option value="low">Low</option>
                                                <option value="medium">Medium</option>
                                                <option value="high">High</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <button type="button" class="btn btn-outline-primary btn-sm" onclick="addGoal()">
                            <i class="fe fe-plus mr-1"></i> Add Another Goal
                        </button>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-dark">Set Probation Goals</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Save Probation Feedback Modal -->
    <div class="modal fade" id="probationFeedbackModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Save Probation Feedback</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <form action="{{ route('admin.applications.save-probation-feedback', $application) }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <label>Feedback Type <span class="text-danger">*</span></label>
                            <select name="feedback_type" class="form-control" required>
                                <option value="">Select type...</option>
                                <option value="mid_probation">Mid-Probation Review</option>
                                <option value="final">Final Review</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Performance Rating (1-5) <span class="text-danger">*</span></label>
                            <select name="performance_rating" class="form-control" required>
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
                                placeholder="What are the employee's key strengths?"></textarea>
                        </div>
                        <div class="form-group">
                            <label>Areas for Improvement <span class="text-danger">*</span></label>
                            <textarea name="areas_for_improvement" class="form-control" rows="3" required
                                placeholder="What areas need improvement?"></textarea>
                        </div>
                        <div class="form-group">
                            <label>Recommendation <span class="text-danger">*</span></label>
                            <select name="recommendation" class="form-control" required>
                                <option value="">Select recommendation...</option>
                                <option value="continue">Continue Employment</option>
                                <option value="extend">Extend Probation</option>
                                <option value="terminate">Terminate Employment</option>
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
                        <button type="submit" class="btn btn-info">Save Feedback</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Modal functions
        function openApproveModal() {
            $('#approveModal').modal('show');
        }

        function openDenyModal() {
            $('#denyModal').modal('show');
        }

        function openForwardModal() {
            $('#forwardModal').modal('show');
        }

        function openVerifyModal() {
            $('#verifyModal').modal('show');
        }

        function openInterviewModal() {
            $('#interviewModal').modal('show');
        }

        function openOnboardingModal() {
            $('#onboardingModal').modal('show');
        }

        function openProbationGoalsModal() {
            $('#probationGoalsModal').modal('show');
        }

        function openProbationFeedbackModal() {
            $('#probationFeedbackModal').modal('show');
        }

        // Add goal function
        let goalCount = 1;
        function addGoal() {
            const container = document.getElementById('goals-container');
            const newGoal = document.createElement('div');
            newGoal.className = 'goal-item border p-3 mb-3';
            newGoal.innerHTML = `
            <h6>Goal #${goalCount + 1}</h6>
            <div class="form-group">
                <label>Goal Title <span class="text-danger">*</span></label>
                <input type="text" name="goals[${goalCount}][title]" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Description <span class="text-danger">*</span></label>
                <textarea name="goals[${goalCount}][description]" class="form-control" rows="2" required></textarea>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Target Date <span class="text-danger">*</span></label>
                        <input type="date" name="goals[${goalCount}][target_date]" class="form-control" required min="{{ date('Y-m-d', strtotime('+1 day')) }}">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Priority <span class="text-danger">*</span></label>
                        <select name="goals[${goalCount}][priority]" class="form-control" required>
                            <option value="">Select priority...</option>
                            <option value="low">Low</option>
                            <option value="medium">Medium</option>
                            <option value="high">High</option>
                        </select>
                    </div>
                </div>
            </div>
            <button type="button" class="btn btn-outline-danger btn-sm" onclick="this.parentElement.remove()">
                <i class="fe fe-trash-2 mr-1"></i> Remove Goal
            </button>
        `;
            container.appendChild(newGoal);
            goalCount++;
        }
    </script>
@endsection






