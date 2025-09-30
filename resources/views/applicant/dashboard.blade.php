@extends('layouts.applicant')

@section('title', 'Dashboard - HR1 Applicant Portal')

@section('content')
    <x-page-header title="Applicant Dashboard"
        subtitle="Track your job applications, update your profile, and discover new opportunities."
        :breadcrumb="[['title' => 'Dashboard', 'url' => route('applicant.dashboard')]]" :actions="'<a href=\"' . route('applicant.jobs.index') . '\" class=\"btn btn-primary\"><i class=\"fe fe-search mr-1\"></i>Find Jobs</a>'" />

    <div class="row">
        <x-stat-card title="Total Applications" value="{{ $applicant->applications()->count() }}" icon="fe-file-text"
            color="primary" />

        <x-stat-card title="Pending Review" value="{{ $applicant->applications()->where('status', 'pending')->count() }}"
            icon="fe-clock" color="warning" />

        <x-stat-card title="Interviews" value="{{ $applicant->applications()->where('status', 'interview')->count() }}"
            icon="fe-users" color="info" />

        <x-stat-card title="Hired" value="{{ $applicant->applications()->where('status', 'hired')->count() }}"
            icon="fe-check" color="success" />
    </div>

    <!-- Quick Actions -->
    <div class="row mb-4">
        <div class="col-12">
            <h5 class="header-title">Quick Actions</h5>
        </div>
        <x-action-card title="Browse Jobs" description="Find and apply for new opportunities" icon="fe-search"
            color="primary" :url="route('applicant.jobs.index')" buttonText="Get Started" />
        <x-action-card title="Update Profile" description="Keep your information current" icon="fe-user" color="success"
            :url="route('applicant.profile.edit')" buttonText="Update" />
        <x-action-card title="My Applications" description="Track your application status" icon="fe-file-text" color="info"
            :url="route('applicant.applications.index')" buttonText="View" />
        <x-action-card title="Settings" description="Manage your preferences" icon="fe-settings" color="warning"
            :url="route('applicant.settings.index')" buttonText="Configure" />
    </div>

    <!-- Recent Applications -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fe fe-file-text mr-2"></i>Recent Applications
                    </h5>
                </div>
                <div class="card-body">
                    @if($recentApplications && $recentApplications->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-centered table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>Position</th>
                                        <th>Company</th>
                                        <th>Applied Date</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentApplications->take(5) as $application)
                                        <tr>
                                            <td>{{ $application->job->title ?? 'N/A' }}</td>
                                            <td>{{ $application->job->department ?? 'N/A' }}</td>
                                            <td>{{ $application->created_at->format('M d, Y') }}</td>
                                            <td>
                                                <span
                                                    class="badge badge-{{ $application->status === 'pending' ? 'warning' : ($application->status === 'interview' ? 'info' : ($application->status === 'hired' ? 'success' : 'secondary')) }}">
                                                    {{ ucfirst($application->status) }}
                                                </span>
                                            </td>
                                            <td>
                                                <a href="{{ route('applicant.applications.show', $application) }}"
                                                    class="btn btn-sm btn-outline-primary">
                                                    View Details
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="text-center mt-3">
                            <a href="{{ route('applicant.applications.index') }}" class="btn btn-primary">View All
                                Applications</a>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <div class="avatar-sm mx-auto mb-3">
                                <span class="avatar-title bg-light rounded-circle">
                                    <i class="fe fe-file-text fe-24 text-muted"></i>
                                </span>
                            </div>
                            <h5 class="text-muted">No Applications Yet</h5>
                            <p class="text-muted">Start your job search and apply for positions to see your applications here.
                            </p>
                            <a href="{{ route('applicant.jobs.index') }}" class="btn btn-primary">Browse Jobs</a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Available Jobs -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fe fe-briefcase mr-2"></i>Featured Job Opportunities
                    </h5>
                </div>
                <div class="card-body">
                    @if($availableJobs && $availableJobs->count() > 0)
                        <div class="row">
                            @foreach($availableJobs->take(3) as $job)
                                <div class="col-lg-4 col-md-6 mb-3">
                                    <div class="card border">
                                        <div class="card-body">
                                            <h6 class="card-title">{{ $job->title }}</h6>
                                            <p class="text-muted mb-2">{{ $job->department }}</p>
                                            <p class="card-text small">{{ Str::limit($job->description, 100) }}</p>
                                            <div class="d-flex justify-content-between align-items-center">
                                                <span class="badge badge-light">{{ $job->employment_type }}</span>
                                                <a href="{{ route('applicant.jobs.show', $job) }}"
                                                    class="btn btn-sm btn-outline-primary">View Job</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div class="text-center mt-3">
                            <a href="{{ route('applicant.jobs.index') }}" class="btn btn-primary">View All Jobs</a>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <div class="avatar-sm mx-auto mb-3">
                                <span class="avatar-title bg-light rounded-circle">
                                    <i class="fe fe-briefcase fe-24 text-muted"></i>
                                </span>
                            </div>
                            <h5 class="text-muted">No Jobs Available</h5>
                            <p class="text-muted">Check back later for new job opportunities.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Profile Completion Warning -->
    @if(!$applicant->profile || !$applicant->profile->resume)
        <div class="row mb-4">
            <div class="col-12">
                <div class="card border-warning">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <h5 class="card-title text-warning">
                                    <i class="fe fe-alert-triangle mr-2"></i>Complete Your Profile
                                </h5>
                                <p class="text-muted mb-0">Add your resume and complete your profile to increase your chances of
                                    getting hired.</p>
                            </div>
                            <div class="col-md-4 text-right">
                                <a href="{{ route('applicant.profile.edit') }}" class="btn btn-warning">Complete Profile</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Onboarding Progress -->
    @if($onboardingProgress && $onboardingProgress->count() > 0)
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="fe fe-log-in mr-2"></i>Onboarding Progress
                        </h5>
                    </div>
                    <div class="card-body">
                        @foreach($onboardingProgress->take(3) as $onboarding)
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div>
                                    <h6 class="mb-1">{{ $onboarding->title ?? 'Onboarding Task' }}</h6>
                                    <small class="text-muted">{{ $onboarding->status ?? 'In Progress' }}</small>
                                </div>
                                <div class="text-right">
                                    <span class="badge badge-{{ $onboarding->status === 'completed' ? 'success' : 'warning' }}">
                                        {{ $onboarding->status === 'completed' ? '100%' : '75%' }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Training Progress -->
    @if($trainingProgress && $trainingProgress->count() > 0)
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="fe fe-book mr-2"></i>Training Progress
                        </h5>
                    </div>
                    <div class="card-body">
                        @foreach($trainingProgress->take(3) as $training)
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div>
                                    <h6 class="mb-1">{{ $training->title ?? 'Training Module' }}</h6>
                                    <small class="text-muted">{{ $training->status ?? 'In Progress' }}</small>
                                </div>
                                <div class="text-right">
                                    <span class="badge badge-{{ $training->status === 'completed' ? 'success' : 'info' }}">
                                        {{ $training->status === 'completed' ? '100%' : '60%' }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    @endif
@endsection

@section('scripts')
    <script>
        // Initialize counter animation
        $('[data-plugin="counterup"]').each(function () {
            var $this = $(this);
            $this.text($this.text());
        });
    </script>
@endsection