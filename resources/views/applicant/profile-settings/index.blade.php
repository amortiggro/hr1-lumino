@extends('layouts.applicant')

@section('title', 'Profile Settings - HR1 Applicant Portal')

@section('content')
    <div class="row justify-content-center">
        <div class="col-12">
            <div class="card shadow border-0">
                <div class="card-header">
                    <h4 class="card-title mb-0">
                        <i class="fe fe-user mr-2"></i>Profile Settings
                    </h4>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible" role="alert">
                            <div class="d-flex">
                                <div>
                                    <i class="fe fe-check-circle"></i>
                                </div>
                                <div>
                                    {{ session('success') }}
                                </div>
                            </div>
                            <a href="#" class="btn-close" data-bs-dismiss="alert" aria-label="close"></a>
                        </div>
                    @endif

                    <form action="{{ route('applicant.profile-settings.update') }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <!-- Profile Picture Section - Centered -->
                            <div class="col-12 mb-4">
                                <div class="text-center">
                                    <div class="form-group">
                                        <label class="form-label">Profile Picture</label>
                                        <div class="profile-picture-container">
                                            <div class="avatar">
                                                                                                 <img id="profileImagePreview"
                                                     src="{{ $applicant->profile_picture ? asset('storage/' . $applicant->profile_picture) : 'https://ui-avatars.com/api/?name=' . urlencode($applicant->name) . '&color=7F9CF5&background=EBF4FF&size=100' }}"
                                                     alt="Profile Picture" class="avatar-img" width="100" height="100">
                                                <div class="upload-overlay">
                                                    <input type="file" class="file-input" id="profile_picture"
                                                        name="profile_picture" accept="image/*">
                                                    <i class="fe fe-camera upload-icon"></i>
                                                </div>
                                            </div>
                                        </div>
                                        <small class="form-text text-muted">Click the camera icon to upload a new profile
                                            picture (max 2MB)</small>
                                    </div>
                                </div>
                            </div>

                            <!-- Personal Information Section -->
                            <div class="col-12">
                                <h5 class="mb-3">Personal Information</h5>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="name" class="form-label">Full Name</label>
                                            <input type="text" class="form-control @error('name') is-invalid @enderror"
                                                id="name" name="name" value="{{ old('name', $applicant->name) }}" required>
                                            @error('name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="email" class="form-label">Email Address</label>
                                            <input type="email" class="form-control @error('email') is-invalid @enderror"
                                                id="email" name="email" value="{{ old('email', $applicant->email) }}"
                                                required>
                                            @error('email')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="phone" class="form-label">Phone Number</label>
                                            <input type="text" class="form-control @error('phone') is-invalid @enderror"
                                                id="phone" name="phone" value="{{ old('phone', $applicant->phone) }}">
                                            @error('phone')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="role" class="form-label">Account Type</label>
                                            <input type="text" class="form-control" value="Applicant" readonly>
                                        </div>
                                    </div>
                                </div>

                                <hr class="my-4">

                                <!-- Change Password Section -->
                                <h5 class="mb-3">Change Password</h5>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="current_password" class="form-label">Current Password</label>
                                            <input type="password"
                                                class="form-control @error('current_password') is-invalid @enderror"
                                                id="current_password" name="current_password">
                                            @error('current_password')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="new_password" class="form-label">New Password</label>
                                            <input type="password"
                                                class="form-control @error('new_password') is-invalid @enderror"
                                                id="new_password" name="new_password">
                                            @error('new_password')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="new_password_confirmation" class="form-label">Confirm New
                                                Password</label>
                                            <input type="password" class="form-control" id="new_password_confirmation"
                                                name="new_password_confirmation">
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-4">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fe fe-save mr-2"></i>Update Profile
                                    </button>
                                    <a href="{{ route('applicant.dashboard') }}" class="btn btn-secondary">
                                        <i class="fe fe-arrow-left mr-2"></i>Back to Dashboard
                                    </a>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <style>
        /* Profile Picture Upload Styling */
        .profile-picture-container {
            display: flex;
            justify-content: center;
            margin-bottom: 1rem;
        }

        .avatar {
            position: relative;
            display: inline-block;
            transition: all 0.3s ease;
        }

        .avatar:hover {
            transform: scale(1.05);
        }

        .avatar-img {
            border: 3px solid #fff;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            transition: all 0.3s ease;
            border-radius: 50%;
            object-fit: cover;
        }

        .avatar-img:hover {
            border-color: #3498db;
            box-shadow: 0 6px 20px rgba(52, 152, 219, 0.3);
        }

        .upload-overlay {
            position: absolute;
            bottom: 0;
            right: 0;
            background: #3498db;
            border-radius: 50%;
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
            border: 2px solid #fff;
        }

        .upload-overlay:hover {
            background: #2980b9;
            transform: scale(1.1);
        }

        .upload-icon {
            color: white;
            font-size: 14px;
        }

        .file-input {
            position: absolute;
            opacity: 0;
            width: 100%;
            height: 100%;
            cursor: pointer;
        }
    </style>

    <script>
        $(document).ready(function () {
            // Profile picture preview
            $('#profile_picture').change(function () {
                const file = this.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function (e) {
                        $('#profileImagePreview').attr('src', e.target.result);
                    };
                    reader.readAsDataURL(file);
                }
            });

            // Password confirmation validation
            $('#new_password_confirmation').on('input', function () {
                const newPassword = $('#new_password').val();
                const confirmPassword = $(this).val();

                if (newPassword && confirmPassword && newPassword !== confirmPassword) {
                    $(this).addClass('is-invalid');
                } else {
                    $(this).removeClass('is-invalid');
                }
            });

            // Auto-refresh page after successful profile picture upload
            @if(session('profile_updated'))
                // Refresh the page after a short delay to show the new image
                setTimeout(function() {
                    window.location.reload();
                }, 1500);
            @endif
        });
    </script>
@endsection
