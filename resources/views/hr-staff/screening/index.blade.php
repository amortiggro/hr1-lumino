@extends('layouts.hr-staff')

@section('title', 'Screening & Review')

@section('content')
    <div class="row justify-content-center">
        <div class="col-12">
            <!-- Page Header -->
            <div class="page-header">
                <div class="row align-items-center">
                    <div class="col">
                        <h3 class="page-title">
                            <i class="fe fe-check-circle mr-2"></i>Screening & Review
                        </h3>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('hr-staff.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item active">Screening & Review</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Statistics Cards -->
            <div class="row">
                <div class="col-md-3">
                    <div class="card shadow border-0">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="circle circle-sm bg-warning">
                                    <i class="fe fe-clock text-white"></i>
                                </div>
                                <div class="ml-3">
                                    <h6 class="mb-0">{{ $stats['pending_screenings'] ?? 0 }}</h6>
                                    <small class="text-muted">Pending Review</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card shadow border-0">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="circle circle-sm bg-success">
                                    <i class="fe fe-check text-white"></i>
                                </div>
                                <div class="ml-3">
                                    <h6 class="mb-0">{{ $stats['screened_today'] ?? 0 }}</h6>
                                    <small class="text-muted">Screened Today</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card shadow border-0">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="circle circle-sm bg-info">
                                    <i class="fe fe-send text-white"></i>
                                </div>
                                <div class="ml-3">
                                    <h6 class="mb-0">{{ $stats['forwarded_to_admin'] ?? 0 }}</h6>
                                    <small class="text-muted">Forwarded to Admin</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card shadow border-0">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="circle circle-sm bg-primary">
                                    <i class="fe fe-user text-white"></i>
                                </div>
                                <div class="ml-3">
                                    <h6 class="mb-0">{{ $myScreenings->count() ?? 0 }}</h6>
                                    <small class="text-muted">My Screenings</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pending Applications -->
            <div class="row mt-4">
                <div class="col-12">
                    <div class="card shadow border-0">
                        <div class="card-header">
                            <h4 class="card-title mb-0">
                                <i class="fe fe-list mr-2"></i>Applications for Screening
                                <small class="text-muted">(Assigned to me + Pending)</small>
                            </h4>
                        </div>
                        <div class="card-body">
                            @if($pendingApplications->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>Applicant</th>
                                                <th>Position</th>
                                                <th>Applied Date</th>
                                                <th>Status</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($pendingApplications as $application)
                                                <tr>
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            <div class="avatar avatar-sm mr-3">
                                                                <img src="{{ asset('assets/avatars/face-1.jpg') }}" alt="Avatar"
                                                                    class="avatar-img rounded-circle">
                                                            </div>
                                                            <div>
                                                                <h6 class="mb-0">{{ $application->applicant->name ?? 'N/A' }}</h6>
                                                                <small
                                                                    class="text-muted">{{ $application->applicant->email ?? 'N/A' }}</small>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span
                                                            class="badge badge-light">{{ $application->job->title ?? 'N/A' }}</span>
                                                    </td>
                                                    <td>
                                                        <div>
                                                            <strong>{{ $application->created_at ? $application->created_at->format('M d, Y') : 'N/A' }}</strong>
                                                            <br>
                                                            <small
                                                                class="text-muted">{{ $application->created_at ? $application->created_at->format('h:i A') : 'N/A' }}</small>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        @if($application->assigned_to == auth()->id())
                                                            <span class="badge badge-success">
                                                                <i class="fe fe-user-check mr-1"></i>Assigned to Me
                                                            </span>
                                                        @else
                                                            <span class="badge badge-warning">Pending</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <a href="{{ route('hr-staff.screening.screen', $application) }}"
                                                            class="btn btn-sm btn-outline-primary">
                                                            <i class="fe fe-check-circle"></i> Screen
                                                        </a>
                                                        <button type="button" class="btn btn-sm btn-outline-secondary ml-1"
                                                            onclick="openProfileModal({{ $application->id }}, '{{ $application->applicant->name ?? 'N/A' }}', '{{ $application->job->title ?? 'N/A' }}')">
                                                            <i class="fe fe-user"></i> View Profile
                                                        </button>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>

                                <!-- Pagination -->
                                <div class="d-flex justify-content-center">
                                    {{ $pendingApplications->links() }}
                                </div>
                            @else
                                <div class="text-center py-4">
                                    <div class="mb-3">
                                        <i class="fe fe-check-circle text-muted" style="font-size: 3rem;"></i>
                                    </div>
                                    <h5 class="text-muted">No Pending Applications</h5>
                                    <p class="text-muted">There are no applications pending screening at the moment.</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- My Recent Screenings -->
            <div class="row mt-4">
                <div class="col-12">
                    <div class="card shadow border-0">
                        <div class="card-header">
                            <h4 class="card-title mb-0">
                                <i class="fe fe-history mr-2"></i>My Recent Screenings
                            </h4>
                        </div>
                        <div class="card-body">
                            @if($myScreenings->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>Applicant</th>
                                                <th>Position</th>
                                                <th>Screening Result</th>
                                                <th>Screened Date</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($myScreenings as $screening)
                                                <tr>
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            <div class="avatar avatar-sm mr-3">
                                                                <img src="{{ asset('assets/avatars/face-1.jpg') }}" alt="Avatar"
                                                                    class="avatar-img rounded-circle">
                                                            </div>
                                                            <div>
                                                                <h6 class="mb-0">
                                                                    {{ $screening->application->applicant->name ?? 'N/A' }}
                                                                </h6>
                                                                <small
                                                                    class="text-muted">{{ $screening->application->applicant->email ?? 'N/A' }}</small>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span
                                                            class="badge badge-light">{{ $screening->application->job->title ?? 'N/A' }}</span>
                                                    </td>
                                                    <td>
                                                        @if($screening->status === 'pass')
                                                            <span class="badge badge-success">Passed</span>
                                                        @elseif($screening->status === 'fail')
                                                            <span class="badge badge-danger">Failed</span>
                                                        @else
                                                            <span class="badge badge-warning">Pending</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <div>
                                                            <strong>{{ $screening->created_at ? $screening->created_at->format('M d, Y') : 'N/A' }}</strong>
                                                            <br>
                                                            <small
                                                                class="text-muted">{{ $screening->created_at ? $screening->created_at->format('h:i A') : 'N/A' }}</small>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <a href="{{ route('hr-staff.screening.show', $screening) }}"
                                                            class="btn btn-sm btn-outline-primary">
                                                            <i class="fe fe-eye"></i> View
                                                        </a>
                                                        <button type="button" class="btn btn-sm btn-outline-secondary ml-1"
                                                            onclick="openProfileModal({{ $screening->application->id }}, '{{ $screening->application->applicant->name ?? 'N/A' }}', '{{ $screening->application->job->title ?? 'N/A' }}')">
                                                            <i class="fe fe-user"></i> View Profile
                                                        </button>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="text-center py-4">
                                    <div class="mb-3">
                                        <i class="fe fe-history text-muted" style="font-size: 3rem;"></i>
                                    </div>
                                    <h5 class="text-muted">No Recent Screenings</h5>
                                    <p class="text-muted">You haven't screened any applications yet.</p>
                                </div>
                            @endif
                        </div>
                    </div>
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
            fetch(`/hr-staff/applications/${applicationId}/profile-data`)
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