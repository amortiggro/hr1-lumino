@extends('layouts.app')

@php
  use Illuminate\Support\Facades\Storage;
@endphp

@section('title', 'Profile Settings')

@section('styles')
  <style>
    /* Custom tab styling to remove white background */
    .nav-tabs {
      border-bottom: 1px solid #dee2e6;
    }

    .nav-tabs .nav-link {
      background: transparent !important;
      border: none !important;
      color: #6c757d !important;
      padding: 0.75rem 1rem;
      border-radius: 0.375rem 0.375rem 0 0;
      transition: all 0.3s ease;
    }

    .nav-tabs .nav-link:hover {
      background: transparent !important;
      color: #495057 !important;
      border-color: transparent !important;
    }

    .nav-tabs .nav-link.active {
      background: transparent !important;
      color: #007bff !important;
      border-color: transparent !important;
      border-bottom: 2px solid #007bff !important;
    }

    .nav-tabs .nav-link.active:hover {
      background: transparent !important;
      color: #007bff !important;
    }

    /* Remove any default Bootstrap tab backgrounds */
    .nav-tabs .nav-item {
      margin-bottom: -1px;
    }

    .nav-tabs .nav-item.show .nav-link,
    .nav-tabs .nav-link.active {
      background-color: transparent !important;
      border-color: transparent transparent #007bff transparent !important;
    }
  </style>
@endsection

@section('content')
  <!-- Simple Header -->
  <div class="d-flex justify-content-between align-items-center mb-4">
    <div>
      <h2 class="mb-1">Profile Settings</h2>
      <p class="text-muted mb-0">Manage your personal information and account settings</p>
    </div>
  </div>

  <!-- Profile Header Card -->
  <div class="card mb-4">
    <div class="card-body text-center">
      <div class="profile-picture-container mb-3">
        <img
          src="{{ auth()->user()->profile_picture ? Storage::url(auth()->user()->profile_picture) : asset('assets/avatars/face-1.jpg') }}"
          alt="Profile Picture" class="rounded-circle"
          style="width: 120px; height: 120px; object-fit: cover; border: 3px solid #e9ecef;" id="profileImagePreview">
        <div class="mt-2">
          <button type="button" class="btn btn-sm btn-outline-primary"
            onclick="document.getElementById('profilePicture').click()">
            <i class="fe fe-camera mr-1"></i>Change Photo
          </button>
          <input type="file" id="profilePicture" name="profile_picture" style="display: none;" accept="image/*">
        </div>
      </div>
      <h4 class="mb-1">{{ auth()->user()->first_name ?? 'User' }} {{ auth()->user()->last_name ?? '' }}</h4>
      <p class="text-muted mb-0">{{ auth()->user()->email ?? 'user@example.com' }}</p>
    </div>
  </div>

  <!-- Navigation Tabs -->
  <ul class="nav nav-tabs mb-4" id="settingsTabs" role="tablist">
    <li class="nav-item" role="presentation">
      <button class="nav-link active" id="profile-tab" data-bs-toggle="tab" data-bs-target="#profile-content"
        type="button" role="tab" aria-controls="profile-content" aria-selected="true">
        <i class="fe fe-user mr-1"></i>Profile
      </button>
    </li>
    <li class="nav-item" role="presentation">
      <button class="nav-link" id="security-tab" data-bs-toggle="tab" data-bs-target="#security-content" type="button"
        role="tab" aria-controls="security-content" aria-selected="false">
        <i class="fe fe-shield mr-1"></i>Security
      </button>
    </li>
    <li class="nav-item" role="presentation">
      <button class="nav-link" id="notifications-tab" data-bs-toggle="tab" data-bs-target="#notifications-content"
        type="button" role="tab" aria-controls="notifications-content" aria-selected="false">
        <i class="fe fe-bell mr-1"></i>Notifications
      </button>
    </li>
  </ul>

  <!-- Tab Content -->
  <div class="tab-content" id="settingsTabContent">
    <!-- Profile Tab -->
    <div class="tab-pane fade show active" id="profile-content" role="tabpanel" aria-labelledby="profile-tab">
      <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" id="profileForm">
        @csrf
        @method('PUT')

        @if ($errors->any())
          <div class="alert alert-danger">
            <ul class="mb-0">
              @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        @if (session('success'))
          <div class="alert alert-success">
            {{ session('success') }}
          </div>
        @endif

        <!-- Personal Information Card -->
        <div class="card">
          <div class="card-header">
            <h5 class="mb-0">Personal Information</h5>
          </div>
          <div class="card-body">
            <div class="row">
              <div class="col-md-6">
                <div class="form-group">
                  <label for="first_name">First Name</label>
                  <input type="text" class="form-control @error('first_name') is-invalid @enderror" id="first_name"
                    name="first_name" value="{{ auth()->user()->first_name ?? '' }}" placeholder="Enter your first name">
                  @error('first_name')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>
              </div>

              <div class="col-md-6">
                <div class="form-group">
                  <label for="last_name">Last Name</label>
                  <input type="text" class="form-control @error('last_name') is-invalid @enderror" id="last_name"
                    name="last_name" value="{{ auth()->user()->last_name ?? '' }}" placeholder="Enter your last name">
                  @error('last_name')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-md-6">
                <div class="form-group">
                  <label for="email">Email</label>
                  <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email"
                    value="{{ auth()->user()->email ?? '' }}" placeholder="Enter your email">
                  @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>
              </div>

              <div class="col-md-6">
                <div class="form-group">
                  <label for="phone">Phone</label>
                  <input type="tel" class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone"
                    value="{{ auth()->user()->phone ?? '' }}" placeholder="Enter your phone number">
                  @error('phone')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>
              </div>
            </div>

            <div class="form-group">
              <label for="bio">Bio</label>
              <textarea class="form-control @error('bio') is-invalid @enderror" id="bio" name="bio" rows="3"
                placeholder="Tell us about yourself...">{{ auth()->user()->bio ?? '' }}</textarea>
              @error('bio')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
          </div>
        </div>

        <!-- Company Information Card -->
        <div class="card mt-4">
          <div class="card-header">
            <h5 class="mb-0">Company Information</h5>
          </div>
          <div class="card-body">
            <div class="row">
              <div class="col-md-6">
                <div class="form-group">
                  <label for="company">Company</label>
                  <input type="text" class="form-control @error('company') is-invalid @enderror" id="company"
                    name="company" value="{{ auth()->user()->company ?? '' }}" placeholder="Enter your company">
                  @error('company')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>
              </div>

              <div class="col-md-6">
                <div class="form-group">
                  <label for="location">Location</label>
                  <input type="text" class="form-control @error('location') is-invalid @enderror" id="location"
                    name="location" value="{{ auth()->user()->location ?? '' }}" placeholder="Enter your location">
                  @error('location')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-md-6">
                <div class="form-group">
                  <label for="address">Address</label>
                  <input type="text" class="form-control @error('address') is-invalid @enderror" id="address"
                    name="address" value="{{ auth()->user()->address ?? '' }}" placeholder="Enter your address">
                  @error('address')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>
              </div>

              <div class="col-md-3">
                <div class="form-group">
                  <label for="state">State</label>
                  <input type="text" class="form-control @error('state') is-invalid @enderror" id="state" name="state"
                    value="{{ auth()->user()->state ?? '' }}" placeholder="State">
                  @error('state')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>
              </div>

              <div class="col-md-3">
                <div class="form-group">
                  <label for="zip">Zip Code</label>
                  <input type="text" class="form-control @error('zip') is-invalid @enderror" id="zip" name="zip"
                    value="{{ auth()->user()->zip ?? '' }}" placeholder="Zip">
                  @error('zip')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Action Buttons -->
        <div class="d-flex justify-content-end mt-4">
          <button type="button" class="btn btn-secondary mr-2" onclick="resetForm()">
            <i class="fe fe-refresh-cw mr-1"></i>Reset
          </button>
          <button type="submit" class="btn btn-primary" id="saveBtn">
            <i class="fe fe-save mr-1"></i>Save Changes
          </button>
        </div>
      </form>
    </div>

    <!-- Security Tab -->
    <div class="tab-pane fade" id="security-content" role="tabpanel" aria-labelledby="security-tab">
      <div class="card">
        <div class="card-header">
          <h5 class="mb-0">Change Password</h5>
        </div>
        <div class="card-body">
          <p class="text-muted">Update your password to keep your account secure.</p>

          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label for="old_password">Current Password</label>
                <input type="password" class="form-control" id="old_password" name="old_password"
                  placeholder="Enter current password">
              </div>

              <div class="form-group">
                <label for="new_password">New Password</label>
                <input type="password" class="form-control" id="new_password" name="new_password"
                  placeholder="Enter new password">
              </div>

              <div class="form-group">
                <label for="password_confirmation">Confirm New Password</label>
                <input type="password" class="form-control" id="password_confirmation" name="password_confirmation"
                  placeholder="Confirm new password">
              </div>
            </div>

            <div class="col-md-6">
              <div class="card bg-light">
                <div class="card-body">
                  <h6 class="card-title">Password Requirements</h6>
                  <ul class="text-muted small">
                    <li>Minimum 8 characters</li>
                    <li>At least one uppercase letter</li>
                    <li>At least one lowercase letter</li>
                    <li>At least one number</li>
                    <li>At least one special character</li>
                  </ul>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Notifications Tab -->
    <div class="tab-pane fade" id="notifications-content" role="tabpanel" aria-labelledby="notifications-tab">
      <div class="card">
        <div class="card-header">
          <h5 class="mb-0">Notification Preferences</h5>
        </div>
        <div class="card-body">
          <p class="text-muted">Choose how you want to receive notifications.</p>

          <div class="form-group">
            <div class="form-check">
              <input class="form-check-input" type="checkbox" id="email_notifications" checked>
              <label class="form-check-label" for="email_notifications">
                Email Notifications
              </label>
            </div>
          </div>

          <div class="form-group">
            <div class="form-check">
              <input class="form-check-input" type="checkbox" id="sms_notifications">
              <label class="form-check-label" for="sms_notifications">
                SMS Notifications
              </label>
            </div>
          </div>

          <div class="form-group">
            <div class="form-check">
              <input class="form-check-input" type="checkbox" id="push_notifications" checked>
              <label class="form-check-label" for="push_notifications">
                Push Notifications
              </label>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection

@section('scripts')
  <script>
    $(document).ready(function () {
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
      });

      // Alternative click handler for better compatibility
      $('.nav-link').on('click', function (e) {
        e.preventDefault();
        var target = $(this).attr('data-bs-target');

        // Remove active from all
        $('.nav-link').removeClass('active');
        $('.tab-pane').removeClass('show active');

        // Add active to clicked
        $(this).addClass('active');
        $(target).addClass('show active');
      });

      // Profile picture upload preview
      $('#profilePicture').on('change', function (e) {
        const file = e.target.files[0];
        if (file) {
          // Validate file type
          if (!file.type.startsWith('image/')) {
            alert('Please select an image file.');
            return;
          }

          // Validate file size (max 5MB)
          if (file.size > 5 * 1024 * 1024) {
            alert('Image size should be less than 5MB.');
            return;
          }

          // Preview the image
          const reader = new FileReader();
          reader.onload = function (e) {
            $('#profileImagePreview').attr('src', e.target.result);

            // Update header profile picture if it exists
            const headerPic = $('#headerProfilePic');
            if (headerPic.length) {
              headerPic.attr('src', e.target.result);
            }
          };
          reader.readAsDataURL(file);
        }
      });

      // Form submission handling
      $('#profileForm').on('submit', function (e) {
        // Show loading state
        const submitBtn = $('#saveBtn');
        const originalText = submitBtn.html();
        submitBtn.html('<i class="fe fe-loader fe-spin mr-1"></i>Saving...');
        submitBtn.prop('disabled', true);

        // Update header profile picture if it exists
        const headerPic = $('#headerProfilePic');
        if (headerPic.length) {
          headerPic.attr('src', $('#profileImagePreview').attr('src'));
        }

        // Form will submit normally
      });

      // Password validation
      $('#new_password, #password_confirmation').on('input', function () {
        const newPassword = $('#new_password').val();
        const confirmPassword = $('#password_confirmation').val();

        if (confirmPassword && newPassword !== confirmPassword) {
          $('#password_confirmation').addClass('is-invalid');
          if (!$('#password_confirmation').next('.invalid-feedback').length) {
            $('#password_confirmation').after('<div class="invalid-feedback">Passwords do not match</div>');
          }
        } else {
          $('#password_confirmation').removeClass('is-invalid');
          $('#password_confirmation').next('.invalid-feedback').remove();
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