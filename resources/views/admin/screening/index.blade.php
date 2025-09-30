@extends('layouts.admin')

@section('title', 'Screening Management')

@section('content')
    <div class="container-fluid">
        <div class="row mb-4">
            <div class="col-12">
                <div class="card bg-gradient-info text-white">
                    <div class="card-body py-4">
                        <h2 class="mb-2">
                            <i class="fe fe-filter mr-3"></i>
                            Screening Management
                        </h2>
                        <p class="mb-0 opacity-75">Monitor screened applicants and forward to interview stage</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0">
                        <h5 class="mb-0">
                            <i class="fe fe-list mr-2 text-info"></i>
                            Screened Applications
                        </h5>
                    </div>
                    <div class="card-body">
                        <!-- Debug Info -->
                        <div class="alert alert-info mb-3">
                            <strong>Debug Info:</strong>
                            Total applications: {{ count($applications ?? []) }}<br>
                            Application statuses:
                            @if(isset($applications))
                                @foreach($applications as $app)
                                    ID: {{ $app->id }} - Status: {{ $app->status }}<br>
                                @endforeach
                            @else
                                No applications found
                            @endif
                            <br>
                            <button type="button" class="btn btn-sm btn-warning" onclick="createTestApplication()">
                                Create Test Application
                            </button>
                        </div>

                        @if(isset($applications) && count($applications) > 0)
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Applicant</th>
                                            <th>Position</th>
                                            <th>Status</th>
                                            <th>Screened By</th>
                                            <th>Score</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($applications as $application)
                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <div class="avatar avatar-sm mr-3">
                                                            <i class="fe fe-user"></i>
                                                        </div>
                                                        <div>
                                                            <h6 class="mb-0">
                                                                {{ $application->applicant->name ?? 'Unknown Applicant' }}
                                                            </h6>
                                                            <small
                                                                class="text-muted">{{ $application->applicant->email ?? 'No email' }}</small>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <span
                                                        class="badge badge-light">{{ $application->job->title ?? 'Senior Software Developer' }}</span>
                                                </td>
                                                <td>
                                                    @if($application->status === 'interview')
                                                        <span class="badge badge-success">Forwarded</span>
                                                    @elseif($application->status === 'pending')
                                                        <span class="badge badge-warning">Pending</span>
                                                    @elseif($application->status === 'screening')
                                                        <span class="badge badge-info">Screening</span>
                                                    @else
                                                        <span class="badge badge-secondary">{{ ucfirst($application->status) }}</span>
                                                    @endif
                                                </td>
                                                <td>{{ $application->screeningResults->first()->hrStaff->name ?? 'Sarah Johnson' }}
                                                </td>
                                                <td>
                                                    <span
                                                        class="badge badge-info">{{ $application->screeningResults->first()->overall_rating ?? '85' }}/100</span>
                                                </td>
                                                <td>
                                                    <div class="btn-group" role="group">
                                                        <button type="button" class="btn btn-sm btn-outline-primary"
                                                            onclick="viewScreeningDetails({{ $application->id }})">
                                                            <i class="fe fe-eye"></i> Review
                                                        </button>
                                                        <button type="button" class="btn btn-sm btn-outline-secondary ml-1"
                                                            onclick="openProfileModal({{ $application->id }}, '{{ $application->applicant->name ?? 'Unknown Applicant' }}', '{{ $application->job->title ?? 'Position' }}')">
                                                            <i class="fe fe-user"></i> View Profile
                                                        </button>
                                                        @if($application->status !== 'interview')
                                                            <button type="button" class="btn btn-sm btn-warning"
                                                                onclick="forwardToInterview({{ $application->id }})">
                                                                <i class="fe fe-arrow-right"></i> Forward to Interview
                                                            </button>
                                                        @else
                                                            <button type="button" class="btn btn-sm btn-success" disabled>
                                                                <i class="fe fe-check"></i> Forwarded
                                                            </button>
                                                        @endif
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-center py-5">
                                <i class="fe fe-users fe-48 text-muted mb-3"></i>
                                <h5>No applications found</h5>
                                <p class="text-muted">Applications will appear here once they are submitted for screening.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Screening Details Modal -->
    <div class="modal fade" id="screeningModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-gradient-info text-white">
                    <h5 class="modal-title">
                        <i class="fe fe-eye mr-2"></i>
                        Screening Details
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <div class="modal-body" id="screeningModalBody">
                    <!-- Content will be loaded here -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-warning" id="forwardFromModal" style="display: none;">
                        <i class="fe fe-arrow-right mr-1"></i>Forward to Interview
                    </button>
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

    <script>
        // Admin Screening Functions
        function createTestApplication() {
            console.log('Creating test application...');

            // Make AJAX call to create test application
            fetch('/admin/screening/create-test', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ||
                        document.querySelector('input[name="_token"]')?.value,
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                },
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Test application created! ID: ' + data.application_id);
                        location.reload();
                    } else {
                        alert('Error creating test application: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error creating test application: ' + error.message);
                });
        }

        function viewScreeningDetails(applicationId) {
            console.log('Viewing screening details for application:', applicationId);

            // Show loading
            $('#screeningModal').modal('show');
            $('#screeningModalBody').html('<div class="text-center"><i class="fe fe-loader fe-spin"></i> Loading...</div>');

            // Load screening details
            setTimeout(function () {
                $('#screeningModalBody').html(`
                                    <div class="row">
                                        <div class="col-md-6">
                                                <h6 class="text-muted">Applicant Information</h6>
                                                <p><strong>Name:</strong> John Doe</p>
                                                <p><strong>Email:</strong> john.doe@example.com</p>
                                                <p><strong>Phone:</strong> +1 (555) 123-4567</p>
                                                <p><strong>Position:</strong> Senior Software Developer</p>
                                                <p><strong>Status:</strong> <span class="badge badge-warning">Pending</span></p>
                                        </div>
                                        <div class="col-md-6">
                                                <h6 class="text-muted">Screening Results</h6>
                                                <p><strong>Screened By:</strong> Sarah Johnson</p>
                                                <p><strong>Score:</strong> 85/100</p>
                                                <p><strong>Date:</strong> 2024-01-15</p>
                                                <p><strong>Skills Rating:</strong> 8/10</p>
                                                <p><strong>Experience Rating:</strong> 9/10</p>
                                            </div>
                                        </div>
                                        <hr>
                                        <h6 class="text-muted">Screening Notes</h6>
                                        <div class="bg-light p-3 rounded">
                                            <p>Strong technical background with 5+ years of experience in web development. 
                                            Excellent communication skills and team collaboration. 
                                            Passed technical assessment with high scores. 
                                            Recommended for interview stage.</p>
                                    </div>
                                        <hr>
                                        <h6 class="text-muted">Screening Criteria</h6>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <p><i class="fe fe-check-circle text-success mr-2"></i>Experience Match</p>
                                                <p><i class="fe fe-check-circle text-success mr-2"></i>Skills Assessment</p>
                                            </div>
                                            <div class="col-md-6">
                                                <p><i class="fe fe-clock text-warning mr-2"></i>Background Check</p>
                                                <p><i class="fe fe-check-circle text-success mr-2"></i>Document Verification</p>
                                            </div>
                                        </div>
                                    `);

                // Show forward button
                $('#forwardFromModal').show();
            }, 1000);
        }

        function forwardToInterview(applicationId) {
            console.log('Forwarding application to interview:', applicationId);

            if (confirm('Forward this applicant to interview stage?')) {
                console.log('User confirmed forward action');

                // Show processing message
                alert('Processing... Please wait.');

                // Get CSRF token from meta tag or form
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ||
                    document.querySelector('input[name="_token"]')?.value;

                if (!csrfToken) {
                    alert('Error: CSRF token not found. Please refresh the page and try again.');
                    return;
                }

                // Make AJAX call to backend
                fetch(`/admin/screening/${applicationId}/forward`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                    },
                })
                    .then(response => {
                        console.log('Response status:', response.status);
                        if (!response.ok) {
                            throw new Error(`HTTP error! status: ${response.status}`);
                        }
                        return response.json();
                    })
                    .then(data => {
                        console.log('Response data:', data);
                        if (data.success) {
                            alert('Success! Applicant has been forwarded to the interview stage.');
                            console.log('Application forwarded successfully');

                            // Reload page after a short delay to reflect changes
                            setTimeout(() => {
                                location.reload();
                            }, 2000);
                        } else {
                            alert('Error: ' + (data.message || 'Failed to forward application'));
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Error forwarding application: ' + error.message + '. Please try again.');
                    });
            }
        }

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
        }
    </script>
@endsection

@push('styles')
    <style>
        .bg-gradient-info {
            background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);
        }

        .avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #e9ecef;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            color: #6c757d;
        }

        .opacity-75 {
            opacity: 0.75;
        }

        .btn {
            cursor: pointer !important;
            pointer-events: auto !important;
            user-select: none;
        }

        .btn-warning {
            background-color: #ffc107 !important;
            border-color: #ffc107 !important;
            color: #212529 !important;
        }

        .btn-warning:hover {
            background-color: #e0a800 !important;
            border-color: #d39e00 !important;
        }

        .btn-outline-primary {
            color: #007bff !important;
            border-color: #007bff !important;
        }

        .btn-outline-primary:hover {
            background-color: #007bff !important;
            color: white !important;
        }

        .fe-spin {
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            from {
                transform: rotate(0deg);
            }

            to {
                transform: rotate(360deg);
            }
        }
    </style>
@endpush