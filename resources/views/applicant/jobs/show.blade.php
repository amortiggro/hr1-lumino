@extends(auth('applicant')->check() ? 'layouts.applicant' : 'layouts.minimal')

@section('styles')
    <style>
    </style>
@endsection

@section('title', 'Job Details - Applicant Portal')

@section('content')
    @if(auth('applicant')->check())
        <div class="container-fluid">
    @else
            <div class="container">
                <!-- Public Header for Non-Authenticated Users -->
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="bg-primary text-white p-4 rounded">
                            <div class="row align-items-center">
                                <div class="col-md-8">
                                    <h1 class="h2 mb-1">HR1 Recruitment System</h1>
                                    <p class="mb-0 opacity-75">Find your next career opportunity</p>
                                </div>
                                <div class="col-md-4 text-md-end">
                                    <a href="{{ route('login') }}" class="btn btn-outline-light me-2">Login</a>
                                    <a href="{{ route('register') }}" class="btn btn-light">Register</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
        @endif
            <!-- Page Header -->
            <div class="row mb-3">
                <div class="col-12">
                    <div class="d-sm-flex align-items-center justify-content-between">
                        <div>
                            <h1 class="h3 mb-0">{{ $job->title ?? 'Job Title' }}</h1>
                            <p class="text-muted mb-0">{{ $job->department ?? 'Department' }} • Posted
                                {{ $job->created_at ? $job->created_at->diffForHumans() : 'Recently' }}
                            </p>
                        </div>
                        <div class="btn-toolbar mb-2 mb-md-0">
                            <a href="{{ route('jobs.public') }}" class="btn btn-outline-secondary btn-sm me-2">
                                <i class="fe fe-arrow-left fe-12 me-1"></i>Back to Jobs
                            </a>
                            @auth('applicant')
                                <a href="{{ route('applicant.jobs.index') }}" class="btn btn-primary btn-sm">
                                    <i class="fe fe-briefcase fe-12 me-1"></i>My Job Search
                                </a>
                            @endauth
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-8">
                    <!-- Job Overview -->
                    <div class="card shadow mb-4">
                        <div class="card-header">
                            <h5 class="card-title mb-0">
                                <i class="fe fe-info text-primary me-2"></i>Job Overview
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="fw-bold text-muted">Location:</label>
                                        <p class="mb-0">{{ $job->location ?? 'Not specified' }}</p>
                                    </div>
                                    <div class="mb-3">
                                        <label class="fw-bold text-muted">Employment Type:</label>
                                        <p class="mb-0">{{ $job->employment_type ?? 'Not specified' }}</p>
                                    </div>
                                    <div class="mb-3">
                                        <label class="fw-bold text-muted">Experience Level:</label>
                                        <p class="mb-0">{{ $job->experience_level ?? 'Not specified' }}</p>
                                    </div>
                                    <div class="mb-3">
                                        <label class="fw-bold text-muted">Remote Work:</label>
                                        <p class="mb-0">{{ $job->remote_allowed ? 'Yes' : 'No' }}</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="fw-bold text-muted">Application Deadline:</label>
                                        <p class="mb-0">
                                            {{ $job->deadline ? $job->deadline->format('M d, Y') : 'Open until filled' }}
                                        </p>
                                    </div>
                                    <div class="mb-3">
                                        <label class="fw-bold text-muted">Department:</label>
                                        <p class="mb-0">{{ $job->department ?? 'Not specified' }}</p>
                                    </div>
                                    <div class="mb-3">
                                        <label class="fw-bold text-muted">Status:</label>
                                        <span class="badge bg-success">{{ ucfirst($job->status ?? 'Active') }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Job Description -->
                    <div class="card shadow mb-4">
                        <div class="card-header">
                            <h5 class="card-title mb-0">
                                <i class="fe fe-file-text text-primary me-2"></i>Job Description
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="job-description">
                                {!! $job->description ?? $job->job_description ?? '<p class="text-muted">Job description not available.</p>' !!}
                            </div>
                        </div>
                    </div>

                    <!-- Requirements -->
                    @if($job->requirements)
                        <div class="card shadow mb-4">
                            <div class="card-header">
                                <h5 class="card-title mb-0">
                                    <i class="fe fe-check-square text-success me-2"></i>Requirements
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="requirements">
                                    {!! $job->requirements !!}
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Skills Required -->
                    @if($job->skills_required)
                        <div class="card shadow mb-4">
                            <div class="card-header">
                                <h5 class="card-title mb-0">
                                    <i class="fe fe-star text-warning me-2"></i>Skills Required
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="skills-required">
                                    {!! $job->skills_required !!}
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Benefits -->
                    @if($job->benefits)
                        <div class="card shadow mb-4">
                            <div class="card-header">
                                <h5 class="card-title mb-0">
                                    <i class="fe fe-gift text-warning me-2"></i>Benefits & Perks
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="benefits">
                                    {!! $job->benefits !!}
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Additional Information from Requisition -->
                    @if($job->requisition)
                        @if($job->requisition->preferred_qualifications)
                            <div class="card shadow mb-4">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">
                                        <i class="fe fe-plus-circle text-info me-2"></i>Preferred Qualifications
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <div class="preferred-qualifications">
                                        {!! $job->requisition->preferred_qualifications !!}
                                    </div>
                                </div>
                            </div>
                        @endif

                        @if($job->requisition->justification)
                            <div class="card shadow mb-4">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">
                                        <i class="fe fe-info text-secondary me-2"></i>Why This Role Matters
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <div class="justification">
                                        {!! $job->requisition->justification !!}
                                    </div>
                                </div>
                            </div>
                        @endif
                    @endif
                </div>

                <div class="col-lg-4">
                    <!-- Quick Actions Card -->
                    <div class="card shadow mb-4">
                        <div class="card-header bg-primary text-white">
                            <h5 class="card-title mb-0 text-white">
                                <i class="fe fe-zap me-2"></i>Quick Actions
                            </h5>
                        </div>
                        <div class="card-body">
                            <!-- Debug Info (remove in production) -->
                            @if(config('app.debug'))
                                <div class="alert alert-info small mb-3">
                                    <strong>Debug:</strong>
                                    Auth: {{ auth('applicant')->check() ? 'Yes' : 'No' }},
                                    Has Applied: {{ $hasApplied ? 'Yes' : 'No' }}
                                </div>
                            @endif

                            @if($hasApplied)
                                <div class="alert alert-success border-0 mb-3">
                                    <div class="d-flex align-items-center">
                                        <div>
                                            <i class="fe fe-check-circle"></i>
                                        </div>
                                        <div class="ms-2">
                                            <strong>Application Submitted!</strong>
                                            <p class="mb-0 small">Your application is under review.</p>
                                        </div>
                                    </div>
                                </div>
                                @auth('applicant')
                                    <a href="{{ route('applicant.applications.index') }}"
                                        class="btn btn-outline-primary w-100 mb-3">
                                        <i class="fe fe-eye me-2"></i>Track Application
                                    </a>
                                @endauth
                            @else
                                @auth('applicant')
                                    <button type="button" class="btn btn-primary w-100 mb-3" onclick="openApplyModal()">
                                        <i class="fe fe-send me-2"></i>Apply Now
                                    </button>
                                @else
                                    <a href="{{ route('login') }}" class="btn btn-primary w-100 mb-3">
                                        <i class="fe fe-log-in me-2"></i>Login to Apply
                                    </a>
                                    <a href="{{ route('register') }}" class="btn btn-outline-primary w-100 mb-3">
                                        <i class="fe fe-user-plus me-2"></i>Create Account
                                    </a>
                                @endauth
                            @endif

                            <div class="row">
                                <div class="col-6">
                                    <button class="btn btn-outline-secondary w-100" onclick="printJob()">
                                        <i class="fe fe-printer"></i>
                                        <span class="d-none d-sm-inline ms-1">Print</span>
                                    </button>
                                </div>
                                <div class="col-6">
                                    <button class="btn btn-outline-secondary w-100" onclick="shareJob()">
                                        <i class="fe fe-share-2"></i>
                                        <span class="d-none d-sm-inline ms-1">Share</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Job Details Summary -->
                    <div class="card shadow mb-4">
                        <div class="card-header">
                            <h5 class="card-title mb-0">
                                <i class="fe fe-list text-info me-2"></i>Job Details
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="job-details-list">
                                <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                                    <span class="text-muted">Location:</span>
                                    <span class="fw-medium">{{ $job->location ?? 'Not specified' }}</span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                                    <span class="text-muted">Type:</span>
                                    <span class="fw-medium">{{ $job->employment_type ?? 'Not specified' }}</span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                                    <span class="text-muted">Experience:</span>
                                    <span class="fw-medium">{{ $job->experience_level ?? 'Not specified' }}</span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                                    <span class="text-muted">Remote:</span>
                                    <span class="fw-medium">{{ $job->remote_allowed ? 'Yes' : 'No' }}</span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                                    <span class="text-muted">Department:</span>
                                    <span class="fw-medium">{{ $job->department ?? 'Not specified' }}</span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center py-2">
                                    <span class="text-muted">Posted:</span>
                                    <span
                                        class="fw-medium">{{ $job->created_at ? $job->created_at->diffForHumans() : 'Recently' }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Company Info Card -->
                    <div class="card shadow">
                        <div class="card-header">
                            <h5 class="card-title mb-0">
                                <i class="fe fe-building text-info me-2"></i>Company Information
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="text-center mb-4">
                                <div class="avatar avatar-lg mx-auto mb-3 bg-primary">
                                    <span class="avatar-title bg-primary text-white">
                                        <i class="fe fe-briefcase fe-24"></i>
                                    </span>
                                </div>
                                <h6 class="mb-1">HR1 System</h6>
                                <p class="text-muted mb-0">Human Resources Management</p>
                            </div>

                            <div class="company-details">
                                <div class="d-flex align-items-center mb-3">
                                    <i class="fe fe-map-pin text-warning me-3"></i>
                                    <div>
                                        <small class="text-muted d-block">Location</small>
                                        <span>{{ $job->location ?? 'Multiple Locations' }}</span>
                                    </div>
                                </div>

                                <div class="d-flex align-items-center mb-3">
                                    <i class="fe fe-users text-success me-3"></i>
                                    <div>
                                        <small class="text-muted d-block">Department</small>
                                        <span>{{ $job->department ?? 'Various Departments' }}</span>
                                    </div>
                                </div>

                                @if($job->requisition && $job->requisition->number_of_positions)
                                    <div class="d-flex align-items-center">
                                        <i class="fe fe-hash text-info me-3"></i>
                                        <div>
                                            <small class="text-muted d-block">Positions Available</small>
                                            <span>{{ $job->requisition->number_of_positions }}</span>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Application Status Alert -->
            @if($hasApplied)
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="alert alert-info border-0">
                            <div class="d-flex align-items-center">
                                <div>
                                    <i class="fe fe-info"></i>
                                </div>
                                <div class="ms-2">
                                    <strong>Application Submitted!</strong>
                                    You have already applied for this position.
                                    @auth('applicant')
                                        <a href="{{ route('applicant.applications.index') }}" class="alert-link">
                                            View your application status
                                        </a>
                                    @endauth
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Enhanced Apply Modal -->
            @if(!$hasApplied && auth('applicant')->check())
                <div class="modal fade" id="applyModal" tabindex="-1" aria-labelledby="applyModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content border-0">
                            <form action="{{ route('applicant.jobs.apply', $job) }}" method="POST"
                                enctype="multipart/form-data">
                                @csrf
                                <div class="modal-header bg-primary text-white">
                                    <h5 class="modal-title text-white" id="applyModalLabel">
                                        <i class="fe fe-briefcase me-2"></i>Apply for {{ $job->title }}
                                    </h5>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="alert alert-info border-0 mb-4">
                                        <div class="d-flex">
                                            <div>
                                                <i class="fe fe-info"></i>
                                            </div>
                                            <div class="ms-2">
                                                <h6 class="alert-heading mb-1">Application Tips</h6>
                                                <p class="mb-0 small">Make sure your cover letter is tailored to this specific
                                                    role
                                                    and highlights your relevant experience.</p>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mb-4">
                                        <label for="cover_letter" class="form-label fw-bold">
                                            <i class="fe fe-edit-3 text-primary me-2"></i>Cover Letter
                                            <span class="text-danger">*</span>
                                        </label>
                                        <textarea class="form-control" id="cover_letter" name="cover_letter" rows="8" required
                                            placeholder="Dear Hiring Manager,&#10;&#10;I am writing to express my strong interest in the {{ $job->title }} position...&#10;&#10;Best regards,&#10;[Your Name]"></textarea>
                                        <div class="form-text">
                                            <i class="fe fe-help-circle me-1"></i>
                                            Aim for 200-400 words. Be specific about why you're interested in this role.
                                        </div>
                                    </div>

                                    <div class="mb-4">
                                        <div class="alert alert-success border-0">
                                            <div class="d-flex align-items-center">
                                                <div>
                                                    <i class="fe fe-check-circle text-success"></i>
                                                </div>
                                                <div class="ms-2">
                                                    <h6 class="mb-1">Resume & CV Ready</h6>
                                                    <p class="mb-0 small text-muted">We'll use the resume/CV from your profile
                                                        for this application. You can update it anytime in your profile menu.
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>


                                    <div class="alert alert-light border-0">
                                        <div class="d-flex align-items-center">
                                            <div>
                                                <i class="fe fe-shield text-success"></i>
                                            </div>
                                            <div class="ms-2">
                                                <h6 class="mb-1">Your Privacy Matters</h6>
                                                <p class="mb-0 small text-muted">Your application will only be shared with the
                                                    hiring team for this position.</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                                        <i class="fe fe-x me-1"></i>Cancel
                                    </button>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fe fe-send me-2"></i>Submit Application
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            @endif
        </div>
@endsection

    @section('scripts')
        <script>
            function openApplyModal() {
                console.log('Opening apply modal');
                $('#applyModal').modal('show');
            }

            function printJob() {
                console.log('Printing job details');

                // Create a print-friendly version
                const printContent = `
                                                <div style="font-family: Arial, sans-serif; max-width: 800px; margin: 0 auto; padding: 20px;">
                                                    <h1 style="color: #333; border-bottom: 2px solid #007bff; padding-bottom: 10px;">
                                                        ${document.querySelector('.job-title h1').textContent}
                                                    </h1>

                                                    <div style="margin: 20px 0;">
                                                        <h3>Job Details</h3>
                                                        <p><strong>Department:</strong> ${document.querySelector('[data-department]').getAttribute('data-department')}</p>
                                                        <p><strong>Location:</strong> ${document.querySelector('[data-location]').getAttribute('data-location')}</p>
                                                        <p><strong>Employment Type:</strong> ${document.querySelector('[data-employment-type]').getAttribute('data-employment-type')}</p>
                                                        <p><strong>Experience Level:</strong> ${document.querySelector('[data-experience]').getAttribute('data-experience')}</p>
                                                    </div>

                                                    <div style="margin: 20px 0;">
                                                        <h3>Job Description</h3>
                                                        <div style="line-height: 1.6;">
                                                            ${document.querySelector('.job-description').innerHTML}
                                                        </div>
                                                    </div>

                                                    <div style="margin: 20px 0;">
                                                        <h3>Requirements</h3>
                                                        <div style="line-height: 1.6;">
                                                            ${document.querySelector('.job-requirements').innerHTML}
                                                        </div>
                                                    </div>

                                                    <div style="margin: 20px 0; padding: 15px; background: #f8f9fa; border-radius: 5px;">
                                                        <p style="margin: 0; font-size: 14px; color: #666;">
                                                            <strong>Application Deadline:</strong> ${document.querySelector('.deadline-info').textContent}<br>
                                                            <strong>Posted Date:</strong> ${document.querySelector('.posted-date').textContent}
                                                        </p>
                                                    </div>
                                                </div>
                                            `;

                const printWindow = window.open('', '_blank');
                printWindow.document.write(`
                                                <html>
                                                    <head>
                                                        <title>Job Details - ${document.querySelector('.job-title h1').textContent}</title>
                                                        <style>
                                                            body { margin: 0; padding: 20px; }
                                                            @media print {
                                                                body { padding: 0; }
                                                            }
                                                        </style>
                                                    </head>
                                                    <body>
                                                        ${printContent}
                                                    </body>
                                                </html>
                                            `);
                printWindow.document.close();
                printWindow.print();
            }

            function shareJob() {
                console.log('Sharing job details');

                const jobTitle = document.querySelector('.job-title h1').textContent;
                const jobUrl = window.location.href;

                // Check if Web Share API is available
                if (navigator.share) {
                    navigator.share({
                        title: jobTitle,
                        text: `Check out this job opportunity: ${jobTitle}`,
                        url: jobUrl
                    }).catch(error => {
                        console.log('Error sharing:', error);
                        fallbackShare();
                    });
                } else {
                    fallbackShare();
                }
            }

            function fallbackShare() {
                const jobTitle = document.querySelector('.job-title h1').textContent;
                const jobUrl = window.location.href;

                // Create share text
                const shareText = `Check out this job opportunity: ${jobTitle}\n\n${jobUrl}`;

                // Show share options
                const shareOptions = `
                                                <div class="share-options" style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%); background: white; padding: 20px; border-radius: 10px; box-shadow: 0 4px 20px rgba(0,0,0,0.3); z-index: 9999;">
                                                    <h5>Share Job</h5>
                                                    <div style="margin: 15px 0;">
                                                        <button onclick="copyToClipboard('${shareText}')" class="btn btn-primary btn-sm mr-2">
                                                            <i class="fe fe-copy"></i> Copy Link
                                                        </button>
                                                        <button onclick="shareViaEmail('${jobTitle}', '${jobUrl}')" class="btn btn-info btn-sm mr-2">
                                                            <i class="fe fe-mail"></i> Email
                                                        </button>
                                                        <button onclick="shareViaLinkedIn('${jobTitle}', '${jobUrl}')" class="btn btn-secondary btn-sm">
                                                            <i class="fe fe-linkedin"></i> LinkedIn
                                                        </button>
                                                    </div>
                                                    <button onclick="closeShareOptions()" class="btn btn-outline-secondary btn-sm">
                                                        Close
                                                    </button>
                                                </div>
                                            `;

                document.body.insertAdjacentHTML('beforeend', shareOptions);
            }

            function copyToClipboard(text) {
                navigator.clipboard.writeText(text).then(() => {
                    showAlert('Link copied to clipboard!', 'success');
                    closeShareOptions();
                }).catch(err => {
                    console.error('Failed to copy: ', err);
                    showAlert('Failed to copy link', 'error');
                });
            }

            function shareViaEmail(title, url) {
                const subject = encodeURIComponent(`Job Opportunity: ${title}`);
                const body = encodeURIComponent(`Check out this job opportunity:\n\n${title}\n${url}`);
                window.open(`mailto:?subject=${subject}&body=${body}`);
                closeShareOptions();
            }

            function shareViaLinkedIn(title, url) {
                const linkedInUrl = `https://www.linkedin.com/sharing/share-offsite/?url=${encodeURIComponent(url)}&title=${encodeURIComponent(title)}`;
                window.open(linkedInUrl, '_blank');
                closeShareOptions();
            }

            function closeShareOptions() {
                const shareOptions = document.querySelector('.share-options');
                if (shareOptions) {
                    shareOptions.remove();
                }
            }

            function showAlert(message, type) {
                const alertDiv = document.createElement('div');
                alertDiv.className = `alert alert-${type === 'success' ? 'success' : 'danger'} alert-dismissible fade show`;
                alertDiv.style.position = 'fixed';
                alertDiv.style.top = '20px';
                alertDiv.style.right = '20px';
                alertDiv.style.zIndex = '10000';
                alertDiv.innerHTML = `
                                                ${message}
                                                <button type="button" class="close" onclick="this.parentElement.remove()">
                                                    <span>&times;</span>
                                                </button>
                                            `;
                document.body.appendChild(alertDiv);

                setTimeout(() => {
                    if (alertDiv.parentElement) {
                        alertDiv.remove();
                    }
                }, 3000);
            }


            // Form validation
            document.getElementById('applicationForm').addEventListener('submit', function (e) {
                e.preventDefault();

                const formData = new FormData(this);
                const submitBtn = this.querySelector('button[type="submit"]');
                const originalText = submitBtn.textContent;

                submitBtn.textContent = 'Submitting...';
                submitBtn.disabled = true;

                fetch(this.action, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                    }
                })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            showAlert('Application submitted successfully!', 'success');
                            $('#applyModal').modal('hide');
                            setTimeout(() => {
                                window.location.href = '/applicant/applications';
                            }, 2000);
                        } else {
                            showAlert('Error: ' + (data.message || 'Failed to submit application'), 'error');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        showAlert('Error submitting application', 'error');
                    })
                    .finally(() => {
                        submitBtn.textContent = originalText;
                        submitBtn.disabled = false;
                    });
            });
        </script>
    @endsection