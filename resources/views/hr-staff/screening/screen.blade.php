@extends('layouts.hr-staff')

@section('title', 'Screen Application')

@section('content')
    <div class="row justify-content-center">
        <div class="col-12">
            <!-- Page Header -->
            <div class="page-header">
                <div class="row align-items-center">
                    <div class="col">
                        <h3 class="page-title">
                            <i class="fe fe-check-circle mr-2"></i>Screen Application
                        </h3>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('hr-staff.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('hr-staff.screening.index') }}">Screening &
                                    Review</a></li>
                            <li class="breadcrumb-item active">Screen Application</li>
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
                            <div class="card-actions">
                                <button type="button" class="btn btn-sm btn-outline-primary"
                                    onclick="openProfileModal({{ $application->id }}, '{{ $application->applicant->name ?? 'N/A' }}', '{{ $application->job->title ?? 'N/A' }}')">
                                    <i class="fe fe-user mr-1"></i>View Full Profile
                                </button>
                            </div>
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
                                        @if($application->assigned_to == auth()->id())
                                            <span class="badge badge-success">
                                                <i class="fe fe-user-check mr-1"></i>Assigned to Me
                                            </span>
                                        @else
                                            <span class="badge badge-warning">Pending</span>
                                        @endif
                                    </p>
                                </div>
                            </div>

                            @if($application->cover_letter)
                                <hr>
                                <h6 class="text-muted">Cover Letter</h6>
                                <div class="dark-content-box p-3 rounded">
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

                            <!-- Professional Information Section -->
                            @if($application->applicant->profile)
                                <hr>
                                <h6 class="text-muted">Professional Information</h6>
                                <div class="row professional-info">
                                    @if($application->applicant->profile->summary)
                                        <div class="col-12 mb-3">
                                            <label class="form-label text-muted">Professional Summary</label>
                                            <div class="dark-content-box p-3 rounded">
                                                <p class="mb-0">{{ $application->applicant->profile->summary }}</p>
                                            </div>
                                        </div>
                                    @endif

                                    @if($application->applicant->profile->skills)
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label text-muted">Skills</label>
                                            <div class="dark-content-box p-3 rounded">
                                                <p class="mb-0">{{ $application->applicant->profile->skills }}</p>
                                            </div>
                                        </div>
                                    @endif

                                    @if($application->applicant->profile->education)
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label text-muted">Education</label>
                                            <div class="dark-content-box p-3 rounded">
                                                <p class="mb-0">{{ $application->applicant->profile->education }}</p>
                                            </div>
                                        </div>
                                    @endif

                                    @if($application->applicant->profile->experience)
                                        <div class="col-12 mb-3">
                                            <label class="form-label text-muted">Work Experience</label>
                                            <div class="dark-content-box p-3 rounded">
                                                <p class="mb-0">{{ $application->applicant->profile->experience }}</p>
                                            </div>
                                        </div>
                                    @endif

                                    @if($application->applicant->profile->linkedin_url || $application->applicant->profile->portfolio_url)
                                        <div class="col-12 mb-3">
                                            <label class="form-label text-muted">Professional Links</label>
                                            <div class="d-flex flex-wrap gap-2">
                                                @if($application->applicant->profile->linkedin_url)
                                                    <a href="{{ $application->applicant->profile->linkedin_url }}" target="_blank"
                                                        class="btn btn-sm btn-outline-primary">
                                                        <i class="fe fe-linkedin mr-1"></i>LinkedIn
                                                    </a>
                                                @endif
                                                @if($application->applicant->profile->portfolio_url)
                                                    <a href="{{ $application->applicant->profile->portfolio_url }}" target="_blank"
                                                        class="btn btn-sm btn-outline-info">
                                                        <i class="fe fe-globe mr-1"></i>Portfolio
                                                    </a>
                                                @endif
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            @else
                                <hr>
                                <div class="alert alert-info">
                                    <i class="fe fe-info mr-2"></i>
                                    <strong>No Professional Information Available</strong>
                                    <p class="mb-0 mt-1">This applicant has not completed their professional profile yet. Click
                                        "View Full Profile" for more details.</p>
                                </div>
                            @endif

                            <!-- Quick Assessment Section -->
                            <hr>
                            <h6 class="text-muted">Quick Assessment</h6>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Communication Skills</label>
                                        <div class="rating-stars">
                                            <input type="radio" name="communication_rating" value="1" id="comm1"><label
                                                for="comm1">☆</label>
                                            <input type="radio" name="communication_rating" value="2" id="comm2"><label
                                                for="comm2">☆</label>
                                            <input type="radio" name="communication_rating" value="3" id="comm3"><label
                                                for="comm3">☆</label>
                                            <input type="radio" name="communication_rating" value="4" id="comm4"><label
                                                for="comm4">☆</label>
                                            <input type="radio" name="communication_rating" value="5" id="comm5"><label
                                                for="comm5">☆</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Cultural Fit</label>
                                        <div class="rating-stars">
                                            <input type="radio" name="cultural_fit_rating" value="1" id="cult1"><label
                                                for="cult1">☆</label>
                                            <input type="radio" name="cultural_fit_rating" value="2" id="cult2"><label
                                                for="cult2">☆</label>
                                            <input type="radio" name="cultural_fit_rating" value="3" id="cult3"><label
                                                for="cult3">☆</label>
                                            <input type="radio" name="cultural_fit_rating" value="4" id="cult4"><label
                                                for="cult4">☆</label>
                                            <input type="radio" name="cultural_fit_rating" value="5" id="cult5"><label
                                                for="cult5">☆</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <!-- Screening Form -->
                    <div class="card shadow border-0">
                        <div class="card-header">
                            <h4 class="card-title mb-0">
                                <i class="fe fe-check-circle mr-2"></i>Screening Evaluation
                            </h4>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('hr-staff.screening.store', $application) }}" method="POST">
                                @csrf

                                <!-- Technical Skills -->
                                <div class="form-group">
                                    <label for="skills_rating">Technical Skills (1-10)</label>
                                    <div class="d-flex align-items-center">
                                        <input type="range" class="form-control-range flex-grow-1 mr-2" id="skills_rating"
                                            name="skills_rating" min="1" max="10" value="5"
                                            oninput="updateRatingDisplay('skills_rating', 'skills_display')">
                                        <span id="skills_display" class="badge badge-primary">5</span>
                                    </div>
                                    <small class="form-text text-muted">Rate technical skills and competencies</small>
                                </div>

                                <!-- Education -->
                                <div class="form-group">
                                    <label for="education_rating">Education & Qualifications (1-10)</label>
                                    <div class="d-flex align-items-center">
                                        <input type="range" class="form-control-range flex-grow-1 mr-2"
                                            id="education_rating" name="education_rating" min="1" max="10" value="5"
                                            oninput="updateRatingDisplay('education_rating', 'education_display')">
                                        <span id="education_display" class="badge badge-primary">5</span>
                                    </div>
                                    <small class="form-text text-muted">Rate educational background and
                                        certifications</small>
                                </div>

                                <!-- Experience -->
                                <div class="form-group">
                                    <label for="experience_rating">Work Experience (1-10)</label>
                                    <div class="d-flex align-items-center">
                                        <input type="range" class="form-control-range flex-grow-1 mr-2"
                                            id="experience_rating" name="experience_rating" min="1" max="10" value="5"
                                            oninput="updateRatingDisplay('experience_rating', 'experience_display')">
                                        <span id="experience_display" class="badge badge-primary">5</span>
                                    </div>
                                    <small class="form-text text-muted">Rate relevant work experience</small>
                                </div>

                                <!-- Communication -->
                                <div class="form-group">
                                    <label for="communication_rating">Communication Skills (1-10)</label>
                                    <div class="d-flex align-items-center">
                                        <input type="range" class="form-control-range flex-grow-1 mr-2"
                                            id="communication_rating" name="communication_rating" min="1" max="10" value="5"
                                            oninput="updateRatingDisplay('communication_rating', 'communication_display')">
                                        <span id="communication_display" class="badge badge-primary">5</span>
                                    </div>
                                    <small class="form-text text-muted">Rate written and verbal communication</small>
                                </div>

                                <!-- Overall Rating -->
                                <div class="form-group">
                                    <label for="overall_rating">Overall Assessment (1-10)</label>
                                    <div class="d-flex align-items-center">
                                        <input type="range" class="form-control-range flex-grow-1 mr-2" id="overall_rating"
                                            name="overall_rating" min="1" max="10" value="5"
                                            oninput="updateRatingDisplay('overall_rating', 'overall_display')">
                                        <span id="overall_display" class="badge badge-primary">5</span>
                                    </div>
                                    <small class="form-text text-muted">Overall candidate assessment</small>
                                </div>

                                <hr>

                                <!-- Screening Result -->
                                <div class="form-group">
                                    <label for="status">Screening Result</label>
                                    <select class="form-control" id="status" name="status" required
                                        onchange="toggleForwardOption()">
                                        <option value="">Select Result</option>
                                        <option value="pass">✅ Pass - Recommend for Interview</option>
                                        <option value="fail">❌ Fail - Do Not Proceed</option>
                                    </select>
                                </div>

                                <!-- Recommendation -->
                                <div class="form-group">
                                    <label for="recommendation">Recommendation</label>
                                    <select class="form-control" id="recommendation" name="recommendation">
                                        <option value="">Select Recommendation</option>
                                        <option value="hire">Strong Hire</option>
                                        <option value="maybe">Maybe - Consider</option>
                                        <option value="no-hire">No Hire</option>
                                    </select>
                                </div>

                                <!-- Forward to Admin -->
                                <div class="form-group" id="forward_section" style="display: none;">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="forward_to_admin"
                                            name="forward_to_admin" value="1">
                                        <label class="custom-control-label" for="forward_to_admin">
                                            <i class="fe fe-arrow-up mr-1"></i>Forward to Admin for Interview Management
                                        </label>
                                    </div>
                                    <small class="form-text text-muted">Automatically forward passed candidates to
                                        admin</small>
                                </div>

                                <!-- Notes -->
                                <div class="form-group">
                                    <label for="notes">Detailed Notes</label>
                                    <textarea class="form-control" id="notes" name="notes" rows="4"
                                        placeholder="Provide detailed screening notes, strengths, concerns, and recommendations..."></textarea>
                                </div>

                                <div class="form-group mb-0">
                                    <button type="submit" class="btn btn-primary btn-block">
                                        <i class="fe fe-save mr-2"></i>Submit Screening Evaluation
                                    </button>
                                </div>
                            </form>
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

    <style>
        .rating-stars {
            display: inline-block;
        }

        .rating-stars input[type="radio"] {
            display: none;
        }

        .rating-stars label {
            font-size: 20px;
            color: #ddd;
            cursor: pointer;
        }

        .rating-stars input[type="radio"]:checked~label {
            color: #ffc107;
        }

        .rating-stars label:hover,
        .rating-stars label:hover~label {
            color: #ffc107;
        }

        /* Professional Information Styling - Theme Aware */
        .professional-info .bg-light {
            background-color: #f8f9fa !important;
            border: 1px solid #e9ecef;
            color: #333333;
            transition: all 0.3s ease;
        }

        .professional-info .form-label {
            font-weight: 600;
            color: #6c757d;
            margin-bottom: 0.5rem;
        }

        .professional-info .btn-sm {
            font-size: 0.875rem;
            padding: 0.25rem 0.5rem;
        }

        .gap-2 {
            gap: 0.5rem;
        }

        /* Light theme overrides for professional info */
        .professional-info .bg-light p {
            color: #333333 !important;
        }

        .professional-info .bg-light .mb-0 {
            color: #333333 !important;
        }

        /* Dark theme overrides for professional info */
        body.dark .professional-info .bg-light,
        html.dark .professional-info .bg-light,
        .dark .professional-info .bg-light {
            background-color: #3a3f4b !important;
            border: 1px solid #4a4f5b;
            color: #e9ecef;
        }

        body.dark .professional-info .form-label,
        html.dark .professional-info .form-label,
        .dark .professional-info .form-label {
            color: #adb5bd;
        }

        body.dark .professional-info .bg-light p,
        html.dark .professional-info .bg-light p,
        .dark .professional-info .bg-light p {
            color: #e9ecef !important;
        }

        body.dark .professional-info .bg-light .mb-0,
        html.dark .professional-info .bg-light .mb-0,
        .dark .professional-info .bg-light .mb-0 {
            color: #e9ecef !important;
        }

        /* Theme-aware content boxes */
        .dark-content-box {
            background-color: #f8f9fa !important;
            border: 1px solid #e9ecef !important;
            color: #333333 !important;
            transition: all 0.3s ease;
        }

        .dark-content-box p {
            color: #333333 !important;
        }

        .dark-content-box .mb-0 {
            color: #333333 !important;
        }

        /* Dark mode overrides */
        body.dark .dark-content-box,
        html.dark .dark-content-box,
        .dark .dark-content-box {
            background-color: #3a3f4b !important;
            border: 1px solid #4a4f5b !important;
            color: #e9ecef !important;
        }

        body.dark .dark-content-box p,
        html.dark .dark-content-box p,
        .dark .dark-content-box p {
            color: #e9ecef !important;
        }

        body.dark .dark-content-box .mb-0,
        html.dark .dark-content-box .mb-0,
        .dark .dark-content-box .mb-0 {
            color: #e9ecef !important;
        }
    </style>

    <script>
        function updateRatingDisplay(rangeId, displayId) {
            const range = document.getElementById(rangeId);
            const display = document.getElementById(displayId);
            display.textContent = range.value;

            // Update badge color based on rating
            const value = parseInt(range.value);
            display.className = 'badge ';
            if (value >= 8) display.className += 'badge-success';
            else if (value >= 6) display.className += 'badge-primary';
            else if (value >= 4) display.className += 'badge-warning';
            else display.className += 'badge-danger';
        }

        function toggleForwardOption() {
            const status = document.getElementById('status').value;
            const forwardSection = document.getElementById('forward_section');

            if (status === 'pass') {
                forwardSection.style.display = 'block';
                document.getElementById('forward_to_admin').checked = true;
            } else {
                forwardSection.style.display = 'none';
                document.getElementById('forward_to_admin').checked = false;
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