@extends('layouts.applicant')

@section('title', auth('applicant')->check() ? 'Profile - HR1 Applicant Portal' : 'Applicant Profile - HR1 Admin')

@section('content')
    <div class="row mb-4">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        @if(auth('applicant')->check())
                            <li class="breadcrumb-item"><a href="{{ route('applicant.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item active">Profile</li>
                        @else
                            <li class="breadcrumb-item"><a href="{{ url()->previous() }}">Back</a></li>
                            <li class="breadcrumb-item active">Applicant Profile</li>
                        @endif
                    </ol>
                </div>
                <h4 class="page-title">{{ auth('applicant')->check() ? 'My Profile' : 'Applicant Profile' }}</h4>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Profile Information -->
        <div class="{{ auth('applicant')->check() ? 'col-lg-8' : 'col-12' }}">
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
                                <p class="form-control-plaintext">{{ $applicant->name }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label text-muted">Email Address</label>
                                <p class="form-control-plaintext">{{ $applicant->email }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label text-muted">Phone Number</label>
                                <p class="form-control-plaintext">{{ $applicant->phone ?? 'Not provided' }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label text-muted">Status</label>
                                <span class="badge bg-success">{{ ucfirst($applicant->status) }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <div class="mb-3">
                                <label class="form-label text-muted">Address</label>
                                <p class="form-control-plaintext">{{ $applicant->address ?? 'Not provided' }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="text-end">
                        @if(auth('applicant')->check())
                            <a href="{{ route('applicant.profile.edit') }}" class="btn btn-primary">
                                <i class="fe fe-edit mr-1"></i>Edit Profile
                            </a>
                        @else
                            <div class="text-muted small">
                                <i class="fe fe-eye mr-1"></i>Viewing as Admin/HR Staff
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            @if($profile)
                <!-- Professional Information -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="fe fe-briefcase mr-2"></i>Professional Information
                        </h5>
                    </div>
                    <div class="card-body">
                        @if($profile->summary)
                            <div class="mb-4">
                                <label class="form-label text-muted">Professional Summary</label>
                                <p class="form-control-plaintext">{{ $profile->summary }}</p>
                            </div>
                        @endif

                        @if($profile->skills)
                            <div class="mb-4">
                                <label class="form-label text-muted">Skills</label>
                                <p class="form-control-plaintext">{{ $profile->skills }}</p>
                            </div>
                        @endif

                        @if($profile->education)
                            <div class="mb-4">
                                <label class="form-label text-muted">Education</label>
                                <p class="form-control-plaintext">{{ $profile->education }}</p>
                            </div>
                        @endif

                        @if($profile->experience)
                            <div class="mb-4">
                                <label class="form-label text-muted">Work Experience</label>
                                <p class="form-control-plaintext">{{ $profile->experience }}</p>
                            </div>
                        @endif

                        <div class="row">
                            @if($profile->linkedin_url)
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label text-muted">LinkedIn Profile</label>
                                        <p class="form-control-plaintext">
                                            <a href="{{ $profile->linkedin_url }}" target="_blank" class="text-primary">
                                                {{ $profile->linkedin_url }}
                                            </a>
                                        </p>
                                    </div>
                                </div>
                            @endif
                            @if($profile->portfolio_url)
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label text-muted">Portfolio</label>
                                        <p class="form-control-plaintext">
                                            <a href="{{ $profile->portfolio_url }}" target="_blank" class="text-primary">
                                                {{ $profile->portfolio_url }}
                                            </a>
                                        </p>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Documents -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="fe fe-file mr-2"></i>Documents
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            @if($profile->resume)
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label text-muted">Resume/CV</label>
                                        <div class="d-flex align-items-center">
                                            <i class="fe fe-file-text text-primary mr-2"></i>
                                            <a href="{{ Storage::url($profile->resume) }}" target="_blank" class="text-primary">
                                                View Resume
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endif
                            @if($profile->cover_letter)
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label text-muted">Cover Letter</label>
                                        <div class="d-flex align-items-center">
                                            <i class="fe fe-file-text text-primary mr-2"></i>
                                            <a href="{{ Storage::url($profile->cover_letter) }}" target="_blank"
                                                class="text-primary">
                                                View Cover Letter
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                        @if(!$profile->resume && !$profile->cover_letter)
                            <p class="text-muted mb-0">No documents uploaded yet.</p>
                        @endif
                    </div>
                </div>
            @else
                <div class="card mb-4">
                    <div class="card-body text-center">
                        <i class="fe fe-user-plus text-muted" style="font-size: 3rem;"></i>
                        <h5 class="mt-3">Complete Your Profile</h5>
                        <p class="text-muted">Add your professional information, skills, and upload your resume to increase your
                            chances of getting hired.</p>
                        <a href="{{ route('applicant.profile.edit') }}" class="btn btn-primary">
                            <i class="fe fe-plus mr-1"></i>Create Profile
                        </a>
                    </div>
                </div>
            @endif
        </div>

        @if(auth('applicant')->check())
            <!-- Sidebar - Only show for applicants -->
            <div class="col-lg-4">
                <!-- Profile Stats -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Profile Statistics</h5>
                    </div>
                    <div class="card-body">
                        <div class="row text-center">
                            <div class="col-6">
                                <div class="mb-3">
                                    <h4 class="text-primary mb-1">{{ $applicant->applications()->count() }}</h4>
                                    <p class="text-muted mb-0">Applications</p>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="mb-3">
                                    <h4 class="text-success mb-1">
                                        {{ $applicant->applications()->where('status', 'hired')->count() }}
                                    </h4>
                                    <p class="text-muted mb-0">Hired</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Quick Actions</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <a href="{{ route('applicant.jobs.index') }}" class="btn btn-outline-primary">
                                <i class="fe fe-search mr-1"></i>Browse Jobs
                            </a>
                            <a href="{{ route('applicant.applications.index') }}" class="btn btn-outline-info">
                                <i class="fe fe-file-text mr-1"></i>My Applications
                            </a>
                            <a href="{{ route('applicant.profile.edit') }}" class="btn btn-outline-warning">
                                <i class="fe fe-edit mr-1"></i>Edit Profile
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Change Password -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Account Security</h5>
                    </div>
                    <div class="card-body">
                        <button type="button" class="btn btn-outline-secondary w-100" data-toggle="modal"
                            data-target="#changePasswordModal">
                            <i class="fe fe-lock mr-1"></i>Change Password
                        </button>
                    </div>
                </div>
            </div>
        @endif
    </div>

    @if(auth('applicant')->check())
        <!-- Change Password Modal - Only show for applicants -->
        <div class="modal fade" id="changePasswordModal" tabindex="-1" role="dialog" aria-labelledby="changePasswordModalLabel"
            aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="changePasswordModalLabel">Change Password</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <form action="{{ route('applicant.profile.password') }}" method="POST">
                        @csrf
                        <div class="modal-body">
                            <div class="form-group">
                                <label for="current_password">Current Password</label>
                                <input type="password" class="form-control @error('current_password') is-invalid @enderror"
                                    id="current_password" name="current_password" required>
                                @error('current_password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="password">New Password</label>
                                <input type="password" class="form-control @error('password') is-invalid @enderror"
                                    id="password" name="password" required>
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="password_confirmation">Confirm New Password</label>
                                <input type="password" class="form-control" id="password_confirmation"
                                    name="password_confirmation" required>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary">Change Password</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
@endsection

@section('scripts')
    <script>
        $(document).ready(function () {
            // Show success message if password was changed
            @if(session('success'))
                // You can add toast notification here
                console.log('{{ session('success') }}');
            @endif
            });
    </script>
@endsection