@extends('layouts.applicant')

@section('title', 'Application Details - Applicant Portal')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <a href="{{ route('applicant.applications.index') }}" class="btn btn-outline-secondary">
                        <i class="fe fe-arrow-left mr-1"></i> Back to Applications
                    </a>
                </div>
                <h4 class="page-title">Application Details</h4>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <!-- Application Details Card -->
            <div class="card">
                <div class="card-header">
                    <h4 class="header-title">Application Information</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label text-muted">Position Applied</label>
                                <p class="mb-0"><strong>{{ $application->position_applied ?? 'N/A' }}</strong></p>
                            </div>
                            <div class="mb-3">
                                <label class="form-label text-muted">Application Number</label>
                                <p class="mb-0">{{ $application->application_number ?? 'N/A' }}</p>
                            </div>
                            <div class="mb-3">
                                <label class="form-label text-muted">Company</label>
                                <p class="mb-0">{{ $application->company_name ?? 'HR1 System' }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label text-muted">Current Status</label>
                                <div>
                                    <span class="badge badge-{{ $application->status_color ?? 'secondary' }} badge-lg">
                                        {{ $application->status_text ?? 'Application Submitted' }}
                                    </span>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label text-muted">Applied Date</label>
                                <p class="mb-0">
                                    {{ $application->created_at ? $application->created_at->format('M d, Y') : 'N/A' }}</p>
                            </div>
                            @if($application->interview_scheduled_at)
                                <div class="mb-3">
                                    <label class="form-label text-muted">Interview Scheduled</label>
                                    <p class="mb-0">{{ $application->interview_scheduled_at->format('M d, Y H:i') }}</p>
                                </div>
                            @endif
                            @if($application->interview_completed_at)
                                <div class="mb-3">
                                    <label class="form-label text-muted">Interview Completed</label>
                                    <p class="mb-0">{{ $application->interview_completed_at->format('M d, Y') }}</p>
                                </div>
                            @endif
                            @if($application->final_decision_at)
                                <div class="mb-3">
                                    <label class="form-label text-muted">Final Decision</label>
                                    <p class="mb-0">{{ $application->final_decision_at->format('M d, Y') }}</p>
                                </div>
                            @endif
                            <div class="mb-3">
                                <label class="form-label text-muted">Last Updated</label>
                                <p class="mb-0">
                                    {{ $application->updated_at ? $application->updated_at->format('M d, Y H:i') : 'N/A' }}</p>
                            </div>
                        </div>
                    </div>

                    @if($application->cover_letter)
                        <div class="mb-4">
                            <label class="form-label text-muted">Cover Letter</label>
                            <div class="border rounded p-3 bg-light">
                                {!! nl2br(e($application->cover_letter)) !!}
                            </div>
                        </div>
                    @endif

                    @if($application->resume_path)
                        <div class="mb-4">
                            <label class="form-label text-muted">Resume</label>
                            <div class="d-flex align-items-center">
                                <i class="fe fe-file-text text-primary mr-2"></i>
                                <span class="mr-3">Resume uploaded</span>
                                <a href="{{ route('applicant.applications.resume.download', $application) }}"
                                    class="btn btn-sm btn-outline-primary">
                                    <i class="fe fe-download mr-1"></i> Download
                                </a>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Application Timeline Card -->
            <div class="card">
                <div class="card-header">
                    <h5 class="header-title">Application Timeline</h5>
                </div>
                <div class="card-body">
                    <div class="timeline">
                        <!-- Application Submitted -->
                        <div class="timeline-item">
                            <div class="timeline-marker bg-success">
                                <i class="fe fe-check text-white"></i>
                            </div>
                            <div class="timeline-content">
                                <h6 class="timeline-title">Application Submitted</h6>
                                <p class="text-muted">Your application has been submitted successfully</p>
                                <div class="timeline-meta">
                                    <small class="text-muted">{{ $application->created_at ? $application->created_at->format('M d, Y g:i A') : 'N/A' }}</small>
                                </div>
                            </div>
                        </div>

                        <!-- Under Review -->
                        @if(in_array($application->status, ['under_review', 'under_review_hr', 'under_review_admin']))
                            <div class="timeline-item">
                                <div class="timeline-marker bg-info">
                                    <i class="fe fe-eye text-white"></i>
                                </div>
                                <div class="timeline-content">
                                    <h6 class="timeline-title">Under Review</h6>
                                    <p class="text-muted">
                                        @if($application->status === 'under_review_hr')
                                            Your application is being reviewed by HR staff
                                        @elseif($application->status === 'under_review_admin')
                                            Your application is under final admin review
                                        @else
                                            Your application is being reviewed by our team
                                        @endif
                                    </p>
                                    <div class="timeline-meta">
                                        <small class="text-muted">{{ $application->updated_at ? $application->updated_at->format('M d, Y g:i A') : 'N/A' }}</small>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <!-- Interview Scheduled -->
                        @if(in_array($application->status, ['interview_scheduled', 'interview_completed', 'requisition_submitted', 'under_review_admin', 'hired', 'not_hired']))
                            <div class="timeline-item">
                                <div class="timeline-marker bg-warning">
                                    <i class="fe fe-calendar text-white"></i>
                                </div>
                                <div class="timeline-content">
                                    <h6 class="timeline-title">Interview Scheduled</h6>
                                    <p class="text-muted">You have been scheduled for an interview</p>
                                    <div class="timeline-meta">
                                        <small class="text-muted">{{ $application->interview_scheduled_at ? $application->interview_scheduled_at->format('M d, Y g:i A') : 'N/A' }}</small>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <!-- Interview Completed -->
                        @if(in_array($application->status, ['interview_completed', 'requisition_submitted', 'under_review_admin', 'hired', 'not_hired']))
                            <div class="timeline-item">
                                <div class="timeline-marker bg-primary">
                                    <i class="fe fe-users text-white"></i>
                                </div>
                                <div class="timeline-content">
                                    <h6 class="timeline-title">Interview Completed</h6>
                                    <p class="text-muted">Your interview has been completed and is being evaluated</p>
                                    <div class="timeline-meta">
                                        <small class="text-muted">{{ $application->interview_completed_at ? $application->interview_completed_at->format('M d, Y g:i A') : 'N/A' }}</small>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <!-- Requisition Submitted -->
                        @if(in_array($application->status, ['requisition_submitted', 'under_review_admin', 'hired', 'not_hired']))
                            <div class="timeline-item">
                                <div class="timeline-marker bg-dark">
                                    <i class="fe fe-file-text text-white"></i>
                                </div>
                                <div class="timeline-content">
                                    <h6 class="timeline-title">Requisition Submitted</h6>
                                    <p class="text-muted">HR has submitted a requisition to hire you for admin approval</p>
                                    <div class="timeline-meta">
                                        <small class="text-muted">{{ $application->requisition_submitted_at ? $application->requisition_submitted_at->format('M d, Y g:i A') : 'N/A' }}</small>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <!-- Final Decision -->
                        @if(in_array($application->status, ['hired', 'not_hired']))
                            <div class="timeline-item">
                                <div class="timeline-marker bg-{{ $application->status === 'hired' ? 'success' : 'danger' }}">
                                    <i class="fe fe-{{ $application->status === 'hired' ? 'check-circle' : 'x-circle' }} text-white"></i>
                                </div>
                                <div class="timeline-content">
                                    <h6 class="timeline-title">
                                        @if($application->status === 'hired')
                                            Congratulations! You've Been Hired
                                        @else
                                            Application Not Selected
                                        @endif
                                    </h6>
                                    <p class="text-muted">
                                        @if($application->status === 'hired')
                                            Welcome to the team! You will receive onboarding information shortly.
                                        @else
                                            Thank you for your interest. We encourage you to apply for other positions.
                                        @endif
                                    </p>
                                    <div class="timeline-meta">
                                        <small class="text-muted">{{ $application->final_decision_at ? $application->final_decision_at->format('M d, Y g:i A') : 'N/A' }}</small>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <!-- Legacy statuses for backward compatibility -->
                        @if($application->status === 'reviewed' && !in_array($application->status, ['under_review', 'under_review_hr', 'under_review_admin']))
                            <div class="timeline-item">
                                <div class="timeline-marker bg-info">
                                    <i class="fe fe-eye text-white"></i>
                                </div>
                                <div class="timeline-content">
                                    <h6 class="timeline-title">Under Review</h6>
                                    <p class="text-muted">Your application is being reviewed by our team</p>
                                    <div class="timeline-meta">
                                        <small class="text-muted">{{ $application->updated_at ? $application->updated_at->format('M d, Y g:i A') : 'N/A' }}</small>
                                    </div>
                                </div>
                            </div>
                        @endif

                        @if($application->status === 'shortlisted')
                            <div class="timeline-item">
                                <div class="timeline-marker bg-warning">
                                    <i class="fe fe-star text-white"></i>
                                </div>
                                <div class="timeline-content">
                                    <h6 class="timeline-title">Shortlisted</h6>
                                    <p class="text-muted">Congratulations! You've been shortlisted for this position</p>
                                    <div class="timeline-meta">
                                        <small class="text-muted">{{ $application->updated_at ? $application->updated_at->format('M d, Y g:i A') : 'N/A' }}</small>
                                    </div>
                                </div>
                            </div>
                        @endif

                        @if($application->status === 'rejected')
                            <div class="timeline-item">
                                <div class="timeline-marker bg-danger">
                                    <i class="fe fe-x text-white"></i>
                                </div>
                                <div class="timeline-content">
                                    <h6 class="timeline-title">Application Status</h6>
                                    <p class="text-muted">We regret to inform you that your application was not selected</p>
                                    <div class="timeline-meta">
                                        <small class="text-muted">{{ $application->updated_at ? $application->updated_at->format('M d, Y g:i A') : 'N/A' }}</small>
                                    </div>
                                </div>
                            </div>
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
                        @if($application->status === 'pending' || $application->status === 'reviewed')
                            <a href="#" class="btn btn-outline-primary" data-toggle="modal"
                                data-target="#updateApplicationModal">
                                <i class="fe fe-edit mr-2"></i> Update Application
                            </a>
                        @endif

                        @if($application->status === 'pending')
                            <form action="{{ route('applicant.applications.withdraw', $application) }}" method="POST"
                                class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-outline-danger w-100"
                                    onclick="return confirm('Are you sure you want to withdraw this application?')">
                                    <i class="fe fe-x mr-2"></i> Withdraw Application
                                </button>
                            </form>
                        @endif

                        <a href="#" class="btn btn-outline-secondary" onclick="window.print()">
                            <i class="fe fe-printer mr-2"></i> Print Application
                        </a>
                    </div>
                </div>
            </div>

            <!-- Status Information Card -->
            <div class="card">
                <div class="card-header">
                    <h5 class="header-title">Status Information</h5>
                </div>
                <div class="card-body">
                    <div class="status-info">
                        <div class="mb-3">
                            <label class="form-label text-muted">Current Status</label>
                            <div>
                                <span class="status-badge {{ $application->status ?? 'pending' }}">
                                    {{ ucfirst($application->status ?? 'Pending') }}
                                </span>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-muted">Next Steps</label>
                            <p class="text-muted small">
                                @if($application->status === 'pending')
                                    Your application is being processed. We'll review it and get back to you soon.
                                @elseif($application->status === 'reviewed')
                                    Your application is under review. We'll contact you with the next steps.
                                @elseif($application->status === 'shortlisted')
                                    Great news! You're shortlisted. We'll schedule an interview soon.
                                @elseif($application->status === 'rejected')
                                    Thank you for your interest. We encourage you to apply for other positions.
                                @else
                                    Your application is being processed.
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
                        If you have any questions about your application, please don't hesitate to contact us.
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

    <!-- Update Application Modal -->
    <div class="modal fade" id="updateApplicationModal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Update Application</h5>
                    <button type="button" class="close" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <form action="{{ route('applicant.applications.update', $application) }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="cover_letter">Cover Letter</label>
                            <textarea class="form-control" id="cover_letter" name="cover_letter" rows="6"
                                placeholder="Update your cover letter...">{{ $application->cover_letter }}</textarea>
                        </div>
                        <div class="form-group">
                            <label for="resume">Update Resume (Optional)</label>
                            <div class="custom-file-upload" id="fileUploadContainer">
                                <div class="file-upload-area" id="fileUploadArea">
                                    <div class="file-upload-content">
                                        <i class="fe fe-upload file-upload-icon"></i>
                                        <h6 class="file-upload-title">Drop new resume here</h6>
                                        <p class="file-upload-subtitle">or click to browse files</p>
                                        <div class="file-upload-formats">
                                            <span class="format-badge">PDF</span>
                                            <span class="format-badge">DOC</span>
                                            <span class="format-badge">DOCX</span>
                                        </div>
                                        <p class="file-upload-size">Max file size: 5MB</p>
                                    </div>
                                    <input type="file" class="file-input" id="resume" name="resume" accept=".pdf,.doc,.docx">
                                </div>
                                <div class="file-preview" id="filePreview" style="display: none;">
                                    <div class="file-info">
                                        <i class="fe fe-file-text file-icon"></i>
                                        <div class="file-details">
                                            <span class="file-name" id="fileName"></span>
                                            <span class="file-size" id="fileSize"></span>
                                        </div>
                                        <button type="button" class="file-remove" id="fileRemove">
                                            <i class="fe fe-x"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <small class="form-text text-muted">Leave empty to keep current resume</small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Update Application</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('styles')
    <style>
        .timeline {
            position: relative;
            padding-left: 30px;
        }

        .timeline::before {
            content: '';
            position: absolute;
            left: 15px;
            top: 0;
            bottom: 0;
            width: 2px;
            background: #e9ecef;
        }

        .timeline-item {
            position: relative;
            margin-bottom: 30px;
        }

        .timeline-marker {
            position: absolute;
            left: -22px;
            top: 0;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .timeline-content {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            border-left: 4px solid #007bff;
        }

        .timeline-title {
            margin-bottom: 10px;
            color: #495057;
        }

        .timeline-meta {
            margin-top: 15px;
        }

        .status-badge {
            padding: 0.375rem 0.75rem;
            border-radius: 0.25rem;
            font-size: 0.875rem;
            font-weight: 500;
        }

        .status-badge.pending {
            background-color: #fff3cd;
            color: #856404;
        }

        .status-badge.reviewed {
            background-color: #d1ecf1;
            color: #0c5460;
        }

        .status-badge.shortlisted {
            background-color: #d4edda;
            color: #155724;
        }

        .status-badge.rejected {
            background-color: #f8d7da;
            color: #721c24;
        }
    </style>
@endsection
