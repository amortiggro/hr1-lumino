@extends('layouts.hr-staff')

@section('title', 'Candidate Profile Details')

@section('content')
    <div class="row justify-content-center">
        <div class="col-12">
            <!-- Page Header -->
            <div class="page-header">
                <div class="row align-items-center">
                    <div class="col">
                        <h3 class="page-title">
                            <i class="fe fe-user mr-2"></i>Candidate Profile Details
                        </h3>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('hr-staff.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('hr-staff.candidate-profiles.index') }}">Candidate
                                    Profiles</a></li>
                            <li class="breadcrumb-item active">Profile Details</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Candidate Information -->
            <div class="row">
                <div class="col-md-8">
                    <div class="card shadow border-0">
                        <div class="card-header">
                            <h4 class="card-title mb-0">
                                <i class="fe fe-user mr-2"></i>Candidate Information
                            </h4>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <h6 class="text-muted">Personal Details</h6>
                                    <p><strong>Name:</strong> {{ $profile->user->name ?? 'N/A' }}</p>
                                    <p><strong>Email:</strong> {{ $profile->user->email ?? 'N/A' }}</p>
                                    <p><strong>Phone:</strong> {{ $profile->user->phone ?? 'N/A' }}</p>
                                    <p><strong>Profile Created:</strong>
                                        {{ $profile->created_at ? $profile->created_at->format('M d, Y h:i A') : 'N/A' }}
                                    </p>
                                </div>
                                <div class="col-md-6">
                                    <h6 class="text-muted">Profile Status</h6>
                                    <p><strong>Overall Rank:</strong>
                                        <span
                                            class="badge badge-{{ $profile->overall_rank >= 8 ? 'success' : ($profile->overall_rank >= 6 ? 'warning' : 'danger') }} badge-lg">
                                            {{ $profile->overall_rank }}/10
                                        </span>
                                    </p>
                                    <p><strong>Profile Complete:</strong>
                                        @if($profile->profile_complete)
                                            <span class="badge badge-success">Complete</span>
                                        @else
                                            <span class="badge badge-warning">Incomplete</span>
                                        @endif
                                    </p>
                                    <p><strong>Last Updated:</strong>
                                        {{ $profile->last_updated ? $profile->last_updated->format('M d, Y h:i A') : 'N/A' }}
                                    </p>
                                </div>
                            </div>

                            @if($profile->skills)
                                <hr>
                                <h6 class="text-muted">Skills</h6>
                                <div class="mb-3">
                                    @foreach($profile->skills as $skill)
                                        <span class="badge badge-light mr-1">{{ $skill }}</span>
                                    @endforeach
                                </div>
                            @endif

                            @if($profile->experience)
                                <hr>
                                <h6 class="text-muted">Experience</h6>
                                <div class="mb-3">
                                    @foreach($profile->experience as $exp)
                                        <div class="border-left pl-3 mb-2">
                                            <strong>{{ $exp['title'] ?? 'N/A' }}</strong> at {{ $exp['company'] ?? 'N/A' }}
                                            <br>
                                            <small class="text-muted">{{ $exp['duration'] ?? 'N/A' }}</small>
                                        </div>
                                    @endforeach
                                </div>
                            @endif

                            @if($profile->education)
                                <hr>
                                <h6 class="text-muted">Education</h6>
                                <div class="mb-3">
                                    @foreach($profile->education as $edu)
                                        <div class="border-left pl-3 mb-2">
                                            <strong>{{ $edu['degree'] ?? 'N/A' }}</strong> in {{ $edu['field'] ?? 'N/A' }}
                                            <br>
                                            <small class="text-muted">{{ $edu['institution'] ?? 'N/A' }}
                                                ({{ $edu['year'] ?? 'N/A' }})</small>
                                        </div>
                                    @endforeach
                                </div>
                            @endif

                            @if($profile->profile_summary)
                                <hr>
                                <h6 class="text-muted">Profile Summary</h6>
                                <div class="bg-light p-3 rounded">
                                    <p>{{ $profile->profile_summary }}</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <!-- Scoring Section -->
                    <div class="card shadow border-0 mb-4">
                        <div class="card-header">
                            <h4 class="card-title mb-0">
                                <i class="fe fe-bar-chart mr-2"></i>Scoring
                            </h4>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <h6 class="text-muted">Skills Score</h6>
                                <div class="progress mb-2" style="height: 8px;">
                                    <div class="progress-bar bg-primary"
                                        style="width: {{ ($profile->skill_score / 10) * 100 }}%"></div>
                                </div>
                                <span class="badge badge-primary">{{ $profile->skill_score ?? 0 }}/10</span>
                            </div>

                            <div class="mb-3">
                                <h6 class="text-muted">Experience Score</h6>
                                <div class="progress mb-2" style="height: 8px;">
                                    <div class="progress-bar bg-success"
                                        style="width: {{ ($profile->experience_score / 10) * 100 }}%"></div>
                                </div>
                                <span class="badge badge-success">{{ $profile->experience_score ?? 0 }}/10</span>
                            </div>

                            <div class="mb-3">
                                <h6 class="text-muted">Education Score</h6>
                                <div class="progress mb-2" style="height: 8px;">
                                    <div class="progress-bar bg-info"
                                        style="width: {{ ($profile->education_score / 10) * 100 }}%"></div>
                                </div>
                                <span class="badge badge-info">{{ $profile->education_score ?? 0 }}/10</span>
                            </div>

                            <hr>

                            <div class="mb-3">
                                <h6 class="text-muted">Overall Ranking</h6>
                                <div class="progress mb-2" style="height: 10px;">
                                    <div class="progress-bar bg-{{ $profile->overall_rank >= 8 ? 'success' : ($profile->overall_rank >= 6 ? 'warning' : 'danger') }}"
                                        style="width: {{ ($profile->overall_rank / 10) * 100 }}%"></div>
                                </div>
                                <span
                                    class="badge badge-{{ $profile->overall_rank >= 8 ? 'success' : ($profile->overall_rank >= 6 ? 'warning' : 'danger') }} badge-lg">
                                    {{ $profile->overall_rank }}/10
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Applications Section -->
                    <div class="card shadow border-0">
                        <div class="card-header">
                            <h4 class="card-title mb-0">
                                <i class="fe fe-file-text mr-2"></i>Applications
                            </h4>
                        </div>
                        <div class="card-body">
                            @if($applications->count() > 0)
                                @foreach($applications as $application)
                                    <div class="border-bottom pb-2 mb-2">
                                        <h6 class="mb-1">{{ $application->job->title ?? 'N/A' }}</h6>
                                        <small class="text-muted">{{ $application->job->department ?? 'N/A' }}</small>
                                        <br>
                                        <span
                                            class="badge badge-{{ $application->status === 'approved' ? 'success' : ($application->status === 'rejected' ? 'danger' : 'warning') }}">
                                            {{ ucfirst($application->status) }}
                                        </span>
                                        <small
                                            class="text-muted ml-2">{{ $application->created_at ? $application->created_at->format('M d, Y') : 'N/A' }}</small>
                                    </div>
                                @endforeach
                            @else
                                <div class="text-center py-3">
                                    <i class="fe fe-file-text text-muted mb-2" style="font-size: 2rem;"></i>
                                    <p class="text-muted small">No applications found</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection







