@extends('layouts.app')

@section('title', 'Application Intake - Admin')

@section('content')
    <!-- Simple Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1">Application Intake</h2>
        </div>
        <div class="btn-toolbar">
            <a href="{{ route('admin.settings.index') }}" class="btn btn-outline-secondary btn-sm mr-2">
                <i class="fe fe-settings mr-1"></i> System Settings
            </a>
            <a href="{{ route('admin.profile-settings') }}" class="btn btn-outline-secondary btn-sm">
                <i class="fe fe-user mr-1"></i> Profile Settings
            </a>
        </div>
    </div>

    <!-- Simple Stats -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body text-center">
                    <h3>{{ $stats['total_applications'] ?? 0 }}</h3>
                    <small>Total Applications</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body text-center">
                    <h3>{{ $stats['pending_review'] ?? 0 }}</h3>
                    <small>Pending Review</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body text-center">
                    <h3>{{ $stats['assigned'] ?? 0 }}</h3>
                    <small>Assigned</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body text-center">
                    <h3>{{ $stats['today_applications'] ?? 0 }}</h3>
                    <small>Today</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Recent Applications</h5>
        </div>
        <div class="card-body">
            @if(isset($applications) && count($applications) > 0)
                <div class="list-group">
                    @foreach($applications->take(10) as $application)
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-1">
                                    <a href="{{ route('admin.applications.show', $application->id) }}" class="text-decoration-none">
                                        {{ $application->applicant->name ?? 'Unknown Applicant' }}
                                    </a>
                                </h6>
                                <small class="text-muted">{{ $application->position_applied ?? 'Position' }} •
                                    {{ $application->created_at ?? 'Recently' }}</small>
                            </div>
                            <div>
                                <span
                                    class="badge badge-{{ $application->status == 'under_review' ? 'success' : ($application->status == 'pending' ? 'warning' : 'secondary') }} mr-2">
                                    {{ ucfirst($application->status ?? 'pending') }}
                                </span>
                                @if($application->status !== 'under_review')
                                    <button class="btn btn-sm btn-primary"
                                        onclick="openAssignModal({{ $application->id }}, '{{ $application->applicant->name ?? 'Unknown Applicant' }}', '{{ $application->job->title ?? 'Position' }}')">Assign</button>
                                @else
                                    <div class="text-muted small">
                                        <i class="fe fe-user-check mr-1"></i>
                                        Assigned
                                        @if($application->notes)
                                            <br><small class="text-info">{{ Str::limit($application->notes, 50) }}</small>
                                        @endif
                                        <br>
                                        <button class="btn btn-sm btn-outline-warning mt-1"
                                            onclick="openAssignModal({{ $application->id }}, '{{ $application->applicant->name ?? 'Unknown Applicant' }}', '{{ $application->job->title ?? 'Position' }}')">
                                            <i class="fe fe-refresh-cw mr-1"></i> Reassign
                                        </button>
                                    </div>
                                @endif
                                <button class="btn btn-sm btn-info ml-1"
                                    onclick="openDocumentsModal({{ $application->id }}, '{{ $application->applicant->name ?? 'Unknown Applicant' }}', '{{ $application->job->title ?? 'Position' }}')">
                                    <i class="fe fe-file-text mr-1"></i> View Documents
                                </button>

                                <button class="btn btn-sm btn-outline-secondary ml-1"
                                    onclick="openProfileModal({{ $application->id }}, '{{ $application->applicant->name ?? 'Unknown Applicant' }}', '{{ $application->job->title ?? 'Position' }}')">
                                    <i class="fe fe-user mr-1"></i> View Profile
                                </button>

                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-muted text-center">No applications found</p>
            @endif
        </div>
    </div>

    <!-- Resource Allocation -->
    <div class="card mt-4">
        <div class="card-header">
            <h5 class="mb-0">Recruiter Workload</h5>
        </div>
        <div class="card-body">
            @if(isset($recruiters) && count($recruiters) > 0)
                <div class="list-group">
                    @foreach($recruiters as $recruiter)
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-1">{{ $recruiter->first_name ?? 'Recruiter' }} {{ $recruiter->last_name ?? 'Name' }}
                                </h6>
                                <small class="text-muted">{{ $recruiter->position ?? 'Position' }}</small>
                            </div>
                            <div>
                                <span
                                    class="badge badge-{{ $recruiter->queue_size <= 5 ? 'success' : ($recruiter->queue_size <= 10 ? 'warning' : 'danger') }}">
                                    {{ $recruiter->queue_size ?? 0 }} applications
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-muted text-center">No recruiters found</p>
            @endif
        </div>
    </div>

    <!-- Assignment Modal -->
    <div class="modal fade" id="assignModal" tabindex="-1" role="dialog" aria-labelledby="assignModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="assignModalLabel">Assign Application</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="assignForm" method="POST" action="">
                    @csrf
                    <div class="modal-body">
                        <input type="hidden" id="application_id" name="application_id">

                        <div class="form-group">
                            <label for="applicant_name">Applicant</label>
                            <input type="text" class="form-control" id="applicant_name" readonly>
                        </div>

                        <div class="form-group">
                            <label for="position">Position</label>
                            <input type="text" class="form-control" id="position" readonly>
                        </div>

                        <div class="form-group">
                            <label for="recruiter_id">Assign to HR Staff</label>
                            <select class="form-control" id="recruiter_id" name="recruiter_id" required>
                                <option value="">Select HR staff member...</option>
                                @if(isset($hrStaff) && count($hrStaff) > 0)
                                    @foreach($hrStaff as $staff)
                                        <option value="{{ $staff->id }}">{{ $staff->name ?? $staff->first_name }}
                                            {{ $staff->last_name ?? '' }}
                                        </option>
                                    @endforeach
                                @endif
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="notes">Assignment Notes (Optional)</label>
                            <textarea class="form-control" id="notes" name="notes" rows="3"
                                placeholder="Any specific instructions or notes for the recruiter..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Assign Application</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Documents Modal -->
    <div class="modal fade" id="documentsModal" tabindex="-1" role="dialog" aria-labelledby="documentsModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="documentsModalLabel">View Application Documents</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6><i class="fe fe-file-text mr-2"></i>Cover Letter</h6>
                            <div id="coverLetterContent" class="border p-3 bg-light"
                                style="min-height: 200px; max-height: 400px; overflow-y: auto;">
                                <p class="text-muted">Loading cover letter...</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <h6><i class="fe fe-download mr-2"></i>Resume/CV</h6>
                            <div id="resumeContent" class="border p-3 bg-light"
                                style="min-height: 200px; max-height: 400px; overflow-y: auto;">
                                <p class="text-muted">Loading resume...</p>
                            </div>
                            <div class="mt-2">
                                <a id="downloadResumeBtn" href="#" class="btn btn-sm btn-primary" target="_blank">
                                    <i class="fe fe-download mr-1"></i>Download Resume
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="row mt-4">
                        <div class="col-12">
                            <h6><i class="fe fe-info mr-2"></i>Application Details</h6>
                            <div class="table-responsive">
                                <table class="table table-sm table-bordered">
                                    <tbody>
                                        <tr>
                                            <th width="30%">Application Number</th>
                                            <td id="applicationNumber">-</td>
                                        </tr>
                                        <tr>
                                            <th>Applicant Name</th>
                                            <td id="applicantName">-</td>
                                        </tr>
                                        <tr>
                                            <th>Position Applied</th>
                                            <td id="positionApplied">-</td>
                                        </tr>
                                        <tr>
                                            <th>Email</th>
                                            <td id="applicantEmail">-</td>
                                        </tr>
                                        <tr>
                                            <th>Phone</th>
                                            <td id="applicantPhone">-</td>
                                        </tr>
                                        <tr>
                                            <th>Applied Date</th>
                                            <td id="appliedDate">-</td>
                                        </tr>
                                        <tr>
                                            <th>Status</th>
                                            <td id="applicationStatus">-</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Profile Modal -->
    <div class="modal fade" id="profileModal" tabindex="-1" role="dialog" aria-labelledby="profileModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="profileModalLabel">View Profile</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div id="profileContent">
                        <div class="text-center">
                            <div class="spinner-border text-primary" role="status">
                                <span class="sr-only">Loading...</span>
                            </div>
                            <p class="mt-2 text-muted">Loading profile information...</p>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- JavaScript for Assignment Modal -->
    <script>
        function openAssignModal(applicationId, applicantName, position) {
            console.log('Opening modal for:', applicationId, applicantName, position);

            // Set form action with the application ID
            const form = document.getElementById('assignForm');
            form.action = '{{ route("admin.applications.assign", ":id") }}'.replace(':id', applicationId);

            // Set form values
            document.getElementById('application_id').value = applicationId;
            document.getElementById('applicant_name').value = applicantName;
            document.getElementById('position').value = position;

            // Update modal title based on application status
            updateModalTitle(applicationId);

            // Show modal using Bootstrap
            $('#assignModal').modal('show');
        }

        // Open documents modal and load application documents
        function openDocumentsModal(applicationId, applicantName, position) {
            // Set initial state
            document.getElementById('applicationNumber').textContent = '-';
            document.getElementById('applicantName').textContent = applicantName || '-';
            document.getElementById('positionApplied').textContent = position || '-';
            document.getElementById('applicantEmail').textContent = '-';
            document.getElementById('applicantPhone').textContent = '-';
            document.getElementById('appliedDate').textContent = '-';
            document.getElementById('applicationStatus').textContent = '-';
            document.getElementById('coverLetterContent').innerHTML = '<p class="text-muted">Loading cover letter...</p>';
            document.getElementById('resumeContent').innerHTML = '<p class="text-muted">Loading resume...</p>';

            // Show modal
            $('#documentsModal').modal('show');

            // Build endpoint URL
            const url = '{{ route('admin.applications.documents', ':id') }}'.replace(':id', applicationId);

            fetch(url)
                .then(r => r.json())
                .then(data => {
                    if (!data.success) throw new Error(data.message || 'Failed to load documents');
                    const app = data.application;

                    // Fill meta
                    document.getElementById('applicationNumber').textContent = app.application_number || '-';
                    document.getElementById('applicantName').textContent = `${app.first_name ?? ''} ${app.last_name ?? ''}`.trim() || applicantName || '-';
                    document.getElementById('positionApplied').textContent = app.position_applied || position || '-';
                    document.getElementById('applicantEmail').textContent = app.email || '-';
                    document.getElementById('applicantPhone').textContent = app.phone || '-';
                    document.getElementById('appliedDate').textContent = app.applied_at ? new Date(app.applied_at).toLocaleString() : '-';
                    document.getElementById('applicationStatus').textContent = app.status ? app.status.replace(/_/g, ' ') : '-';

                    // Cover letter
                    if (app.cover_letter) {
                        document.getElementById('coverLetterContent').innerHTML = `<div class="p-2 bg-white rounded">${app.cover_letter.replace(/\n/g,'<br>')}</div>`;
                    } else {
                        document.getElementById('coverLetterContent').innerHTML = '<p class="text-muted">No cover letter provided.</p>';
                    }

                    // Resume download
                    const downloadBtn = document.getElementById('downloadResumeBtn');
                    if (app.resume_path) {
                        // Point to storage URL
                        downloadBtn.href = `/storage/${app.resume_path}`.replace(/\/+/, '/');
                        downloadBtn.classList.remove('disabled');
                        document.getElementById('resumeContent').innerHTML = '<p class="text-success mb-0">Resume available for download.</p>';
                    } else {
                        downloadBtn.href = 'javascript:void(0)';
                        downloadBtn.classList.add('disabled');
                        document.getElementById('resumeContent').innerHTML = '<p class="text-muted mb-0">No resume uploaded.</p>';
                    }
                })
                .catch(err => {
                    console.error('Documents load error:', err);
                    document.getElementById('coverLetterContent').innerHTML = '<p class="text-danger">Failed to load documents.</p>';
                    document.getElementById('resumeContent').innerHTML = '<p class="text-danger">Failed to load resume.</p>';
                });
        }

        // Update modal title based on application status
        function updateModalTitle(applicationId) {
            // Check if application is already assigned
            const statusElement = document.querySelector(`[onclick*="${applicationId}"]`).closest('.list-group-item').querySelector('.badge');
            const isAssigned = statusElement && statusElement.textContent.toLowerCase().includes('under_review');

            const modalTitle = document.getElementById('assignModalLabel');
            if (isAssigned) {
                modalTitle.textContent = 'Reassign Application';
            } else {
                modalTitle.textContent = 'Assign Application';
            }
        }

        // Handle form submission
        document.getElementById('assignForm').addEventListener('submit', function (e) {
            e.preventDefault();

            const formData = new FormData(this);
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.textContent;

            // Show loading state
            submitBtn.textContent = 'Assigning...';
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
                        // Show success message
                        alert('Application assigned successfully!');
                        $('#assignModal').modal('hide');
                        // Reload page to show updated status
                        location.reload();
                    } else {
                        alert('Error: ' + (data.message || 'Failed to assign application'));
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error: Failed to assign application');
                })
                .finally(() => {
                    // Reset button state
                    submitBtn.textContent = originalText;
                    submitBtn.disabled = false;
                });
        });

        // Ensure modal closes properly
        $(document).ready(function () {
            // Close modal when clicking outside
            $('#assignModal').on('click', function (e) {
                if (e.target === this) {
                    $(this).modal('hide');
                }
            });

            // Close modal with escape key
            $(document).on('keydown', function (e) {
                if (e.key === 'Escape' && $('#assignModal').hasClass('show')) {
                    $('#assignModal').modal('hide');
                }
            });

            // Close documents modal when clicking outside
            $('#documentsModal').on('click', function (e) {
                if (e.target === this) {
                    $(this).modal('hide');
                }
            });

            // Close documents modal with escape key
            $(document).on('keydown', function (e) {
                if (e.key === 'Escape' && $('#documentsModal').hasClass('show')) {
                    $('#documentsModal').modal('hide');
                }
            });

            // Close profile modal when clicking outside
            $('#profileModal').on('click', function (e) {
                if (e.target === this) {
                    $(this).modal('hide');
                }
            });

            // Close profile modal with escape key
            $(document).on('keydown', function (e) {
                if (e.key === 'Escape' && $('#profileModal').hasClass('show')) {
                    $('#profileModal').modal('hide');
                }
            });
        });

        // Function to open profile modal
        function openProfileModal(applicationId, applicantName, position) {
            console.log('Opening profile modal for:', applicationId, applicantName, position);

            // Set modal title
            document.getElementById('profileModalLabel').textContent = `View Profile - ${applicantName}`;

            // Show loading state
            document.getElementById('profileContent').innerHTML = `
                            <div class="text-center">
                                <div class="spinner-border text-primary" role="status">
                                    <span class="sr-only">Loading...</span>
                                </div>
                                <p class="mt-2 text-muted">Loading profile information...</p>
                            </div>
                        `;

            // Show modal first
            $('#profileModal').modal('show');

            // Fetch profile data
            fetch(`/admin/applications/${applicationId}/profile-data`)
                .then(response => {
                    console.log('Response status:', response.status);
                    return response.json();
                })
                .then(data => {
                    console.log('Profile data:', data);
                    if (data.success) {
                        const applicant = data.applicant;
                        const profile = data.profile;

                        // Build profile HTML
                        let profileHTML = `
                                            <div class="row">
                                                <div class="col-12">
                                                    <!-- Personal Information -->
                                                    <div class="card mb-4">
                                                        <div class="card-header">
                                                            <h5 class="card-title mb-0">
                                                                <i class="fe fe-user mr-2"></i>Personal Information
                                                            </h5>
                                                        </div>
                                                        <div class="card-body">
                                                            <div class="row">
                                                                <div class="col-md-6">
                                                                    <div class="mb-3">
                                                                        <label class="form-label text-muted">Full Name</label>
                                                                        <p class="form-control-plaintext">${applicant.name}</p>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <div class="mb-3">
                                                                        <label class="form-label text-muted">Email Address</label>
                                                                        <p class="form-control-plaintext">${applicant.email}</p>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-md-6">
                                                                    <div class="mb-3">
                                                                        <label class="form-label text-muted">Phone Number</label>
                                                                        <p class="form-control-plaintext">${applicant.phone || 'Not provided'}</p>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <div class="mb-3">
                                                                        <label class="form-label text-muted">Status</label>
                                                                        <span class="badge bg-success">${applicant.status ? applicant.status.charAt(0).toUpperCase() + applicant.status.slice(1) : 'Active'}</span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-12">
                                                                    <div class="mb-3">
                                                                        <label class="form-label text-muted">Address</label>
                                                                        <p class="form-control-plaintext">${applicant.address || 'Not provided'}</p>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                        `;

                        // Add Professional Information if available
                        if (profile) {
                            profileHTML += `
                                                <!-- Professional Information -->
                                                <div class="card mb-4">
                                                    <div class="card-header">
                                                        <h5 class="card-title mb-0">
                                                            <i class="fe fe-briefcase mr-2"></i>Professional Information
                                                        </h5>
                                                    </div>
                                                    <div class="card-body">
                                            `;

                            if (profile.summary) {
                                profileHTML += `
                                                    <div class="mb-4">
                                                        <label class="form-label text-muted">Professional Summary</label>
                                                        <p class="form-control-plaintext">${profile.summary}</p>
                                                    </div>
                                                `;
                            }

                            if (profile.skills) {
                                profileHTML += `
                                                    <div class="mb-4">
                                                        <label class="form-label text-muted">Skills</label>
                                                        <p class="form-control-plaintext">${profile.skills}</p>
                                                    </div>
                                                `;
                            }

                            if (profile.education) {
                                profileHTML += `
                                                    <div class="mb-4">
                                                        <label class="form-label text-muted">Education</label>
                                                        <p class="form-control-plaintext">${profile.education}</p>
                                                    </div>
                                                `;
                            }

                            if (profile.experience) {
                                profileHTML += `
                                                    <div class="mb-4">
                                                        <label class="form-label text-muted">Work Experience</label>
                                                        <p class="form-control-plaintext">${profile.experience}</p>
                                                    </div>
                                                `;
                            }

                            if (profile.linkedin_url || profile.portfolio_url) {
                                profileHTML += `<div class="row">`;
                                if (profile.linkedin_url) {
                                    profileHTML += `
                                                        <div class="col-md-6">
                                                            <div class="mb-3">
                                                                <label class="form-label text-muted">LinkedIn Profile</label>
                                                                <p class="form-control-plaintext">
                                                                    <a href="${profile.linkedin_url}" target="_blank" class="text-primary">
                                                                        ${profile.linkedin_url}
                                                                    </a>
                                                                </p>
                                                            </div>
                                                        </div>
                                                    `;
                                }
                                if (profile.portfolio_url) {
                                    profileHTML += `
                                                        <div class="col-md-6">
                                                            <div class="mb-3">
                                                                <label class="form-label text-muted">Portfolio</label>
                                                                <p class="form-control-plaintext">
                                                                    <a href="${profile.portfolio_url}" target="_blank" class="text-primary">
                                                                        ${profile.portfolio_url}
                                                                    </a>
                                                                </p>
                                                            </div>
                                                        </div>
                                                    `;
                                }
                                profileHTML += `</div>`;
                            }

                            profileHTML += `
                                                    </div>
                                                </div>
                                            `;

                            // Add Documents section if available
                            if (profile.resume || profile.cover_letter) {
                                profileHTML += `
                                                    <!-- Documents -->
                                                    <div class="card mb-4">
                                                        <div class="card-header">
                                                            <h5 class="card-title mb-0">
                                                                <i class="fe fe-file mr-2"></i>Documents
                                                            </h5>
                                                        </div>
                                                        <div class="card-body">
                                                            <div class="row">
                                                `;
                                if (profile.resume) {
                                    profileHTML += `
                                                        <div class="col-md-6">
                                                            <div class="mb-3">
                                                                <label class="form-label text-muted">Resume/CV</label>
                                                                <div class="d-flex align-items-center">
                                                                    <i class="fe fe-file-text text-primary mr-2"></i>
                                                                    <a href="/storage/${profile.resume}" target="_blank" class="text-primary">
                                                                        View Resume
                                                                    </a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    `;
                                }
                                if (profile.cover_letter) {
                                    profileHTML += `
                                                        <div class="col-md-6">
                                                            <div class="mb-3">
                                                                <label class="form-label text-muted">Cover Letter</label>
                                                                <div class="d-flex align-items-center">
                                                                    <i class="fe fe-file-text text-primary mr-2"></i>
                                                                    <a href="/storage/${profile.cover_letter}" target="_blank" class="text-primary">
                                                                        View Cover Letter
                                                                    </a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    `;
                                }
                                profileHTML += `
                                                            </div>
                                                        </div>
                                                    </div>
                                                `;
                            }
                        } else {
                            profileHTML += `
                                                <div class="card mb-4">
                                                    <div class="card-body text-center">
                                                        <i class="fe fe-user-plus text-muted" style="font-size: 3rem;"></i>
                                                        <h5 class="mt-3">No Profile Information</h5>
                                                        <p class="text-muted">This applicant has not completed their profile yet.</p>
                                                    </div>
                                                </div>
                                            `;
                        }

                        profileHTML += `
                                                </div>
                                            </div>
                                        `;

                        document.getElementById('profileContent').innerHTML = profileHTML;
                    } else {
                        document.getElementById('profileContent').innerHTML = '<p class="text-danger">Error loading profile information</p>';
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    document.getElementById('profileContent').innerHTML = '<p class="text-danger">Error loading profile information</p>';
                });

            // Show modal
            $('#profileModal').modal('show');
        }

        // Function to open documents modal
        function openDocumentsModal(applicationId, applicantName, position) {
            console.log('Opening documents modal for:', applicationId, applicantName, position);

            // Set modal title
            document.getElementById('documentsModalLabel').textContent = `View Documents - ${applicantName}`;

            // Show loading state
            document.getElementById('coverLetterContent').innerHTML = '<p class="text-muted">Loading cover letter...</p>';
            document.getElementById('resumeContent').innerHTML = '<p class="text-muted">Loading resume...</p>';

            // Fetch application data
            fetch(`/admin/applications/${applicationId}/documents`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const application = data.application;

                        // Update application details
                        document.getElementById('applicationNumber').textContent = application.application_number || '-';
                        document.getElementById('applicantName').textContent = application.applicant ? application.applicant.name : 'Unknown Applicant';
                        document.getElementById('positionApplied').textContent = application.position_applied || '-';
                        document.getElementById('applicantEmail').textContent = application.email || '-';
                        document.getElementById('applicantPhone').textContent = application.phone || '-';
                        document.getElementById('appliedDate').textContent = application.applied_at ? new Date(application.applied_at).toLocaleDateString() : '-';
                        document.getElementById('applicationStatus').textContent = application.status ? application.status.charAt(0).toUpperCase() + application.status.slice(1) : '-';

                        // Update cover letter
                        if (application.cover_letter) {
                            document.getElementById('coverLetterContent').innerHTML = `<div class="text-justify">${application.cover_letter.replace(/\n/g, '<br>')}</div>`;
                        } else {
                            document.getElementById('coverLetterContent').innerHTML = '<p class="text-muted">No cover letter provided</p>';
                        }

                        // Update resume
                        if (application.resume_path) {
                            document.getElementById('resumeContent').innerHTML = `
                                                <div class="text-center">
                                                    <i class="fe fe-file-text fe-48 text-muted mb-2"></i>
                                                    <p class="text-muted">Resume file uploaded</p>
                                                    <p class="small text-muted">${application.resume_path.split('/').pop()}</p>
                                                </div>
                                            `;
                            document.getElementById('downloadResumeBtn').href = `/storage/${application.resume_path}`;
                            document.getElementById('downloadResumeBtn').style.display = 'inline-block';
                        } else {
                            document.getElementById('resumeContent').innerHTML = '<p class="text-muted">No resume uploaded</p>';
                            document.getElementById('downloadResumeBtn').style.display = 'none';
                        }
                    } else {
                        document.getElementById('coverLetterContent').innerHTML = '<p class="text-danger">Error loading documents</p>';
                        document.getElementById('resumeContent').innerHTML = '<p class="text-danger">Error loading documents</p>';
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    document.getElementById('coverLetterContent').innerHTML = '<p class="text-danger">Error loading documents</p>';
                    document.getElementById('resumeContent').innerHTML = '<p class="text-danger">Error loading documents</p>';
                });

            // Show modal
            $('#documentsModal').modal('show');
        }
    </script>
@endsection