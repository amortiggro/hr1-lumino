@extends('layouts.admin')

@php
    use Illuminate\Support\Facades\Storage;
@endphp

@section('title', 'Profile Settings')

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

                    <form action="{{ route('admin.profile-settings.update') }}" method="POST" enctype="multipart/form-data">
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
                                                    src="{{ auth()->user()->profile_picture ? asset('storage/' . auth()->user()->profile_picture) : asset('assets/images/avatar.png') }}"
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
                                                id="name" name="name" value="{{ old('name', $user->name) }}" required>
                                            @error('name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="email" class="form-label">Email Address</label>
                                            <input type="email" class="form-control @error('email') is-invalid @enderror"
                                                id="email" name="email" value="{{ old('email', $user->email) }}" required>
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
                                                id="phone" name="phone" value="{{ old('phone', $user->phone) }}">
                                            @error('phone')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="role" class="form-label">Role</label>
                                            <input type="text" class="form-control" value="{{ ucfirst($user->role) }}"
                                                readonly>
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
                                    <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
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
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
        }

        .upload-overlay:hover {
            background: #2980b9;
            transform: scale(1.1);
            box-shadow: 0 4px 12px rgba(52, 152, 219, 0.4);
        }

        .upload-icon {
            color: white;
            font-size: 14px;
        }

        .file-input {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            opacity: 0;
            cursor: pointer;
        }

        /* Success animation */
        .profile-upload-success {
            animation: successPulse 0.6s ease-in-out;
        }

        @keyframes successPulse {
            0% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.1);
            }

            100% {
                transform: scale(1);
            }
        }

        /* Loading state */
        .upload-loading {
            opacity: 0.7;
            pointer-events: none;
        }

        .upload-loading .upload-overlay {
            background: #6c757d;
        }

        /* Toast notifications */
        .toast-notification {
            position: fixed;
            top: 20px;
            right: 20px;
            background: #2c3e50;
            color: white;
            border-radius: 8px;
            padding: 12px 20px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            z-index: 9999;
            display: none;
            align-items: center;
            gap: 10px;
            border-left: 4px solid #3498db;
            min-width: 300px;
        }

        .toast-notification.success {
            border-left-color: #28a745;
        }

        .toast-notification.error {
            border-left-color: #dc3545;
        }

        .toast-notification i {
            font-size: 18px;
        }

        .toast-notification.success i {
            color: #28a745;
        }

        .toast-notification.error i {
            color: #dc3545;
        }

        /* Form styling */
        .form-control {
            border-radius: 6px;
            border: 1px solid #dee2e6;
            transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
        }

        .form-control:focus {
            border-color: #3498db;
            box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.25);
        }

        .btn {
            border-radius: 6px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn-primary {
            background: linear-gradient(135deg, #3498db 0%, #2980b9 100%);
            border: none;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #2980b9 0%, #3498db 100%);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(52, 152, 219, 0.3);
        }
    </style>

    <script>
        $(document).ready(function () {
            // Force remove white backgrounds from tabs immediately
            function removeWhiteBackgrounds() {
                $('.nav-tabs .nav-link').each(function () {
                    $(this).css({
                        'background': 'transparent',
                        'background-color': 'transparent',
                        'background-image': 'none'
                    });
                });
            }

            // Remove backgrounds immediately and after a short delay
            removeWhiteBackgrounds();
            setTimeout(removeWhiteBackgrounds, 100);
            setTimeout(removeWhiteBackgrounds, 500);

            // Initialize Bootstrap tabs
            $('#settingsTabs button[data-bs-toggle="tab"]').on('click', function (e) {
                e.preventDefault();
                var target = $(this).attr('data-bs-target');

                // Remove active class from all tabs and panes
                $('#settingsTabs .nav-link').removeClass('active');
                $('.tab-pane').removeClass('show active');

                // Add active class to clicked tab
                $(this).addClass('active');

                // Show corresponding pane
                $(target).addClass('show active');

                // Remove backgrounds again after tab switch
                setTimeout(removeWhiteBackgrounds, 50);
            });

            // Alternative click handler for better compatibility - ONLY for profile settings tabs
            $('#settingsTabs .nav-link').on('click', function (e) {
                e.preventDefault();
                var target = $(this).attr('data-bs-target');

                // Remove active from all
                $('#settingsTabs .nav-link').removeClass('active');
                $('.tab-pane').removeClass('show active');

                // Add active to clicked
                $(this).addClass('active');
                $(target).addClass('show active');
            });

            // Profile picture upload preview
            $('#profile_picture').on('change', function (e) {
                const file = e.target.files[0];
                const uploadOverlay = $('.upload-overlay');

                if (file) {
                    // Add loading state
                    uploadOverlay.addClass('upload-loading');

                    // Validate file type
                    if (!file.type.startsWith('image/')) {
                        alert('Please select an image file.');
                        uploadOverlay.removeClass('upload-loading');
                        return;
                    }

                    // Validate file size (max 2MB)
                    if (file.size > 2 * 1024 * 1024) {
                        alert('Image size should be less than 2MB.');
                        uploadOverlay.removeClass('upload-loading');
                        return;
                    }

                    // Preview the image
                    const reader = new FileReader();
                    reader.onload = function (e) {
                        $('#profileImagePreview').attr('src', e.target.result);

                        // Add success animation
                        $('#profileImagePreview').addClass('profile-upload-success');
                        setTimeout(() => {
                            $('#profileImagePreview').removeClass('profile-upload-success');
                        }, 600);

                        // Update header profile picture if it exists
                        const headerPic = $('#headerProfilePic');
                        if (headerPic.length) {
                            headerPic.attr('src', e.target.result);
                        }

                        // Remove loading state
                        uploadOverlay.removeClass('upload-loading');

                        // Show success message
                        showToast('Profile picture selected successfully!', 'success');
                    };
                    reader.readAsDataURL(file);
                } else {
                    uploadOverlay.removeClass('upload-loading');
                }
            });

            // Toast notification function
            function showToast(message, type = 'info') {
                const toast = $(`
                                                <div class="toast-notification ${type}">
                                                    <i class="fe fe-${type === 'success' ? 'check-circle' : 'info'}"></i>
                                                    <span>${message}</span>
                                                </div>
                                            `);

                $('body').append(toast);
                toast.fadeIn(300);

                setTimeout(() => {
                    toast.fadeOut(300, function () {
                        $(this).remove();
                    });
                }, 3000);
            }

            // Password validation
            $('#new_password, #new_password_confirmation').on('input', function () {
                const newPassword = $('#new_password').val();
                const confirmPassword = $('#new_password_confirmation').val();

                if (confirmPassword && newPassword !== confirmPassword) {
                    $('#new_password_confirmation').addClass('is-invalid');
                    if (!$('#new_password_confirmation').next('.invalid-feedback').length) {
                        $('#new_password_confirmation').after('<div class="invalid-feedback">Passwords do not match</div>');
                    }
                } else {
                    $('#new_password_confirmation').removeClass('is-invalid');
                    $('#new_password_confirmation').next('.invalid-feedback').remove();
                }
            });
        });

        function resetForm() {
            if (confirm('Are you sure you want to reset all changes?')) {
                location.reload();
            }
        }
    </script>
@endsection