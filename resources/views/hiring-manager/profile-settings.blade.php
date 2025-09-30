@extends('layouts.hiring-manager')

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

                    <form action="{{ route('hiring-manager.profile-settings.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="row">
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
                                                    <input type="file" class="file-input" id="profile_picture" name="profile_picture" accept="image/*">
                                                    <i class="fe fe-camera upload-icon"></i>
                                                </div>
                                            </div>
                                        </div>
                                        <small class="form-text text-muted">Click the camera icon to upload a new profile picture (max 2MB)</small>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12">
                                <h5 class="mb-3">Personal Information</h5>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="name" class="form-label">Full Name</label>
                                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $user->name) }}" required>
                                            @error('name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="email" class="form-label">Email Address</label>
                                            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $user->email) }}" required>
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
                                            <input type="text" class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" value="{{ old('phone', $user->phone) }}">
                                            @error('phone')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="role" class="form-label">Role</label>
                                            <input type="text" class="form-control" value="Hiring Manager" readonly>
                                        </div>
                                    </div>
                                </div>

                                <hr class="my-4">

                                <h5 class="mb-3">Change Password</h5>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="current_password" class="form-label">Current Password</label>
                                            <input type="password" class="form-control @error('current_password') is-invalid @enderror" id="current_password" name="current_password">
                                            @error('current_password')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="new_password" class="form-label">New Password</label>
                                            <input type="password" class="form-control @error('new_password') is-invalid @enderror" id="new_password" name="new_password">
                                            @error('new_password')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="new_password_confirmation" class="form-label">Confirm New Password</label>
                                            <input type="password" class="form-control" id="new_password_confirmation" name="new_password_confirmation">
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-4">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fe fe-save mr-2"></i>Update Profile
                                    </button>
                                    <a href="{{ route('hiring-manager.dashboard') }}" class="btn btn-secondary">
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
        .profile-picture-container { display:flex; justify-content:center; margin-bottom:1rem; }
        .avatar { position: relative; display:inline-block; }
        .avatar-img { border:3px solid #fff; border-radius:50%; object-fit:cover; box-shadow:0 4px 12px rgba(0,0,0,.15); }
        .upload-overlay { position:absolute; bottom:0; right:0; background:#667eea; border-radius:50%; width:32px; height:32px; display:flex; align-items:center; justify-content:center; cursor:pointer; border:2px solid #fff; }
        .upload-icon { color:#fff; font-size:14px; }
        .file-input { position:absolute; top:0; left:0; width:100%; height:100%; opacity:0; cursor:pointer; }
    </style>
    <script>
        $(function(){
            $('#profile_picture').on('change', function (e) {
                const file = e.target.files[0];
                if (!file) return;
                if (!file.type.startsWith('image/')) { alert('Please select an image file.'); return; }
                if (file.size > 2 * 1024 * 1024) { alert('Image size should be less than 2MB.'); return; }
                const reader = new FileReader();
                reader.onload = function (ev) { $('#profileImagePreview').attr('src', ev.target.result); };
                reader.readAsDataURL(file);
            });
        });
    </script>
@endsection
