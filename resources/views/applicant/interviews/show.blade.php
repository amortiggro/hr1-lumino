@extends('layouts.applicant')

@section('title', 'Interview Details - Applicant Portal')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <a href="{{ route('applicant.interviews.index') }}" class="btn btn-outline-secondary">
                        <i class="fe fe-arrow-left mr-1"></i> Back to Interviews
                    </a>
                </div>
                <h4 class="page-title">Interview Details</h4>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <!-- Interview Details Card -->
            <div class="card">
                <div class="card-header">
                    <h4 class="header-title">Interview Information</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label text-muted">Position</label>
                                <p class="mb-0"><strong>{{ $interview->jobRequisition->job_title ?? 'N/A' }}</strong></p>
                            </div>
                            <div class="mb-3">
                                <label class="form-label text-muted">Department</label>
                                <p class="mb-0">{{ $interview->jobRequisition->department ?? 'N/A' }}</p>
                            </div>
                            <div class="mb-3">
                                <label class="form-label text-muted">Interview Type</label>
                                <p class="mb-0">
                                    <span class="badge badge-info">
                                        {{ ucfirst($interview->interview_type ?? 'Interview') }}
                                    </span>
                                </p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label text-muted">Status</label>
                                <div>
                                    <span class="status-badge {{ $interview->status ?? 'scheduled' }}">
                                        {{ ucfirst($interview->status ?? 'Scheduled') }}
                                    </span>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label text-muted">Location</label>
                                <p class="mb-0">{{ $interview->location ?? 'TBD' }}</p>
                            </div>
                            <div class="mb-3">
                                <label class="form-label text-muted">Duration</label>
                                <p class="mb-0">{{ $interview->duration ?? 'TBD' }}</p>
                            </div>
                        </div>
                    </div>

                    @if($interview->interview_date)
                        <div class="mb-4">
                            <label class="form-label text-muted">Date & Time</label>
                            <div class="d-flex align-items-center">
                                <i class="fe fe-calendar text-primary mr-2"></i>
                                <div>
                                    <strong>{{ $interview->interview_date->format('l, F d, Y') }}</strong><br>
                                    <span class="text-muted">{{ $interview->interview_date->format('g:i A') }}</span>
                                </div>
                            </div>
                        </div>
                    @endif

                    @if($interview->notes)
                        <div class="mb-4">
                            <label class="form-label text-muted">Interview Notes</label>
                            <div class="border rounded p-3 bg-light">
                                {!! nl2br(e($interview->notes)) !!}
                            </div>
                        </div>
                    @endif

                    @if($interview->requirements)
                        <div class="mb-4">
                            <label class="form-label text-muted">What to Bring</label>
                            <div class="requirements">
                                {!! $interview->requirements !!}
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Interview Preparation Card -->
            <div class="card">
                <div class="card-header">
                    <h5 class="header-title">Interview Preparation</h5>
                </div>
                <div class="card-body">
                    <div class="preparation-tips">
                        <h6>General Tips:</h6>
                        <ul class="list-unstyled">
                            <li class="mb-2"><i class="fe fe-check text-success mr-2"></i>Research the company thoroughly
                            </li>
                            <li class="mb-2"><i class="fe fe-check text-success mr-2"></i>Review the job description</li>
                            <li class="mb-2"><i class="fe fe-check text-success mr-2"></i>Prepare questions to ask</li>
                            <li class="mb-2"><i class="fe fe-check text-success mr-2"></i>Dress professionally</li>
                            <li class="mb-2"><i class="fe fe-check text-success mr-2"></i>Arrive 10-15 minutes early</li>
                        </ul>

                        @if($interview->interview_type === 'video')
                            <hr>
                            <h6>Video Interview Tips:</h6>
                            <ul class="list-unstyled">
                                <li class="mb-2"><i class="fe fe-check text-success mr-2"></i>Test your camera and microphone
                                </li>
                                <li class="mb-2"><i class="fe fe-check text-success mr-2"></i>Ensure stable internet connection
                                </li>
                                <li class="mb-2"><i class="fe fe-check text-success mr-2"></i>Choose a quiet, well-lit
                                    environment</li>
                                <li class="mb-2"><i class="fe fe-check text-success mr-2"></i>Have a backup phone number ready
                                </li>
                            </ul>
                        @endif

                        @if($interview->interview_type === 'onsite')
                            <hr>
                            <h6>On-site Interview Tips:</h6>
                            <ul class="list-unstyled">
                                <li class="mb-2"><i class="fe fe-check text-success mr-2"></i>Bring copies of your resume</li>
                                <li class="mb-2"><i class="fe fe-check text-success mr-2"></i>Bring a valid ID</li>
                                <li class="mb-2"><i class="fe fe-check text-success mr-2"></i>Check parking information</li>
                                <li class="mb-2"><i class="fe fe-check text-success mr-2"></i>Plan your route in advance</li>
                            </ul>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <!-- Quick Actions Card -->
            <div class="card">
                <div class="card-header">
                    <h5 class="header-title">Quick Actions</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        @if($interview->status === 'scheduled')
                            <form action="{{ route('applicant.interviews.confirm', $interview) }}" method="POST"
                                class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-success btn-lg">
                                    <i class="fe fe-check mr-2"></i> Confirm Attendance
                                </button>
                            </form>

                            <button class="btn btn-outline-warning btn-lg" data-toggle="modal" data-target="#rescheduleModal">
                                <i class="fe fe-clock mr-2"></i> Request Reschedule
                            </button>

                            <form action="{{ route('applicant.interviews.decline', $interview) }}" method="POST"
                                class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-outline-danger"
                                    onclick="return confirm('Are you sure you want to decline this interview?')">
                                    <i class="fe fe-x mr-2"></i> Decline Interview
                                </button>
                            </form>
                        @endif

                        @if($interview->status === 'completed')
                            <button class="btn btn-outline-primary" data-toggle="modal" data-target="#feedbackModal">
                                <i class="fe fe-message-square mr-2"></i> Add Feedback
                            </button>
                        @endif

                        <button class="btn btn-outline-secondary" onclick="window.print()">
                            <i class="fe fe-printer mr-2"></i> Print Details
                        </button>
                    </div>
                </div>
            </div>

            <!-- Interview Status Card -->
            <div class="card">
                <div class="card-header">
                    <h5 class="header-title">Interview Status</h5>
                </div>
                <div class="card-body">
                    <div class="status-info">
                        <div class="mb-3">
                            <label class="form-label text-muted">Current Status</label>
                            <div>
                                <span class="status-badge {{ $interview->status ?? 'scheduled' }}">
                                    {{ ucfirst($interview->status ?? 'Scheduled') }}
                                </span>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-muted">Next Steps</label>
                            <p class="text-muted small">
                                @if($interview->status === 'scheduled')
                                    Please confirm your attendance or request reschedule if needed.
                                @elseif($interview->status === 'confirmed')
                                    Great! We'll see you at the interview. Good luck!
                                @elseif($interview->status === 'reschedule_requested')
                                    We've received your reschedule request. We'll get back to you soon.
                                @elseif($interview->status === 'completed')
                                    Thank you for attending the interview. We'll contact you with the results.
                                @else
                                    Interview details are being finalized.
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contact Information Card -->
            <div class="card">
                <div class="card-header">
                    <h5 class="header-title">Need Help?</h5>
                </div>
                <div class="card-body">
                    <p class="text-muted small mb-3">
                        If you have any questions about this interview, please contact us immediately.
                    </p>
                    <div class="contact-info">
                        <div class="d-flex align-items-center mb-2">
                            <i class="fe fe-mail text-muted mr-2"></i>
                            <span class="small">hr@company.com</span>
                        </div>
                        <div class="d-flex align-items-center mb-2">
                            <i class="fe fe-phone text-muted mr-2"></i>
                            <span class="small">+1 (555) 123-4567</span>
                        </div>
                        <div class="d-flex align-items-center">
                            <i class="fe fe-clock text-muted mr-2"></i>
                            <span class="small">Mon-Fri 9AM-6PM</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Reschedule Modal -->
    <div class="modal fade" id="rescheduleModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Request Reschedule</h5>
                    <button type="button" class="close" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <form action="{{ route('applicant.interviews.reschedule', $interview) }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="reason">Reason for Reschedule</label>
                            <textarea class="form-control" id="reason" name="reason" rows="3"
                                placeholder="Please provide a reason for requesting reschedule..." required></textarea>
                        </div>
                        <div class="form-group">
                            <label for="preferred_date">Preferred Date</label>
                            <input type="date" class="form-control" id="preferred_date" name="preferred_date"
                                min="{{ date('Y-m-d', strtotime('+1 day')) }}" required>
                        </div>
                        <div class="form-group">
                            <label for="preferred_time">Preferred Time</label>
                            <input type="time" class="form-control" id="preferred_time" name="preferred_time" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-warning">Submit Request</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Feedback Modal -->
    <div class="modal fade" id="feedbackModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Interview Feedback</h5>
                    <button type="button" class="close" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <form action="{{ route('applicant.interviews.feedback', $interview) }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="feedback">Your Feedback</label>
                            <textarea class="form-control" id="feedback" name="feedback" rows="4"
                                placeholder="Please share your experience and feedback about the interview..."
                                required></textarea>
                        </div>
                        <div class="form-group">
                            <label for="rating">Interview Rating</label>
                            <select class="form-control" id="rating" name="rating">
                                <option value="">Select rating</option>
                                <option value="5">5 - Excellent</option>
                                <option value="4">4 - Very Good</option>
                                <option value="3">3 - Good</option>
                                <option value="2">2 - Fair</option>
                                <option value="1">1 - Poor</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Submit Feedback</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('styles')
    <style>
        .status-badge {
            padding: 0.375rem 0.75rem;
            border-radius: 0.25rem;
            font-size: 0.875rem;
            font-weight: 500;
        }

        .status-badge.scheduled {
            background-color: #d1ecf1;
            color: #0c5460;
        }

        .status-badge.confirmed {
            background-color: #d4edda;
            color: #155724;
        }

        .status-badge.reschedule_requested {
            background-color: #fff3cd;
            color: #856404;
        }

        .status-badge.completed {
            background-color: #cce5ff;
            color: #004085;
        }

        .status-badge.cancelled {
            background-color: #f8d7da;
            color: #721c24;
        }

        .preparation-tips ul li {
            padding: 0.25rem 0;
        }
    </style>
@endsection