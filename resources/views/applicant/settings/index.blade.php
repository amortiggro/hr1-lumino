@extends('layouts.applicant')

@section('title', 'Account Settings - HR1 Applicant Portal')

@section('content')
    <!-- Page Title -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('applicant.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active">Account Settings</li>
                    </ol>
                </div>
                <h4 class="page-title">Account Settings</h4>
            </div>
        </div>
    </div>

    <!-- Settings Form -->
    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fe fe-shield mr-2"></i>Account Preferences
                    </h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('applicant.settings.update') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="form-group mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="email_notifications"
                                    name="email_notifications" value="1" checked>
                                <label class="form-check-label" for="email_notifications">
                                    Email Notifications
                                </label>
                                <small class="form-text text-muted d-block">
                                    Receive email notifications for important updates
                                </small>
                            </div>
                        </div>

                        <div class="form-group mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="job_alerts" name="job_alerts" value="1"
                                    checked>
                                <label class="form-check-label" for="job_alerts">
                                    Job Alerts
                                </label>
                                <small class="form-text text-muted d-block">
                                    Get notified about new job opportunities that match your profile
                                </small>
                            </div>
                        </div>

                        <div class="form-group mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="application_updates"
                                    name="application_updates" value="1" checked>
                                <label class="form-check-label" for="application_updates">
                                    Application Updates
                                </label>
                                <small class="form-text text-muted d-block">
                                    Receive updates about your job applications
                                </small>
                            </div>
                        </div>

                        <div class="form-group mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="marketing_emails"
                                    name="marketing_emails" value="1">
                                <label class="form-check-label" for="marketing_emails">
                                    Marketing Emails
                                </label>
                                <small class="form-text text-muted d-block">
                                    Receive promotional emails and newsletters
                                </small>
                            </div>
                        </div>

                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">
                                <i class="fe fe-save mr-1"></i>Save Settings
                            </button>
                            <a href="{{ route('applicant.dashboard') }}" class="btn btn-secondary ml-2">
                                <i class="fe fe-arrow-left mr-1"></i>Back to Dashboard
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Account Information -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fe fe-user mr-2"></i>Account Information
                    </h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label text-muted">Email Address</label>
                        <p class="form-control-plaintext">{{ $applicant->email }}</p>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted">Member Since</label>
                        <p class="form-control-plaintext">{{ $applicant->created_at->format('M d, Y') }}</p>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted">Last Login</label>
                        <p class="form-control-plaintext">{{ $applicant->updated_at->diffForHumans() }}</p>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fe fe-zap mr-2"></i>Quick Actions
                    </h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('applicant.profile.show') }}" class="btn btn-outline-primary">
                            <i class="fe fe-user mr-1"></i>View Profile
                        </a>
                        <a href="{{ route('applicant.profile.edit') }}" class="btn btn-outline-warning">
                            <i class="fe fe-edit mr-1"></i>Edit Profile
                        </a>
                        <a href="{{ route('applicant.applications.index') }}" class="btn btn-outline-info">
                            <i class="fe fe-file-text mr-1"></i>My Applications
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        $(document).ready(function () {
            // Show success message if settings were updated
            @if(session('success'))
                // You can add toast notification here
                console.log('{{ session('success') }}');
            @endif
                });
    </script>
@endsection