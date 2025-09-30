@extends('layouts.hr-staff')

@section('title', 'Top Candidates')

@section('content')
    <div class="row justify-content-center">
        <div class="col-12">
            <!-- Page Header -->
            <div class="page-header">
                <div class="row align-items-center">
                    <div class="col">
                        <h3 class="page-title">
                            <i class="fe fe-star mr-2"></i>Top Candidates
                        </h3>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('hr-staff.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('hr-staff.candidate-profiles.index') }}">Candidate
                                    Profiles</a></li>
                            <li class="breadcrumb-item active">Top Candidates</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Top Candidates List -->
            <div class="row">
                <div class="col-12">
                    <div class="card shadow border-0">
                        <div class="card-header">
                            <h4 class="card-title mb-0">
                                <i class="fe fe-star mr-2"></i>Top Candidates (Ranking ≥ 8)
                            </h4>
                        </div>
                        <div class="card-body">
                            @if($topCandidates->count() > 0)
                                <div class="row">
                                    @foreach($topCandidates as $profile)
                                        <div class="col-md-6 col-lg-4 mb-4">
                                            <div class="card border-0 shadow-sm h-100">
                                                <div class="card-body">
                                                    <div class="d-flex align-items-center mb-3">
                                                        <div class="avatar avatar-lg mr-3">
                                                            <img src="{{ asset('assets/avatars/face-1.jpg') }}" alt="Avatar"
                                                                class="avatar-img rounded-circle">
                                                        </div>
                                                        <div>
                                                            <h5 class="mb-0">{{ $profile->user->name ?? 'N/A' }}</h5>
                                                            <small class="text-muted">{{ $profile->user->email ?? 'N/A' }}</small>
                                                        </div>
                                                    </div>

                                                    @if($profile->user->applications->count() > 0)
                                                        <div class="mb-3">
                                                            <span
                                                                class="badge badge-primary">{{ $profile->user->applications->first()->job->title ?? 'N/A' }}</span>
                                                        </div>
                                                    @endif

                                                    <div class="mb-3">
                                                        <h6 class="text-muted">Overall Ranking</h6>
                                                        <div class="progress mb-2" style="height: 8px;">
                                                            <div class="progress-bar bg-success"
                                                                style="width: {{ ($profile->overall_rank / 10) * 100 }}%"></div>
                                                        </div>
                                                        <span
                                                            class="badge badge-success badge-lg">{{ $profile->overall_rank }}/10</span>
                                                    </div>

                                                    <div class="row text-center mb-3">
                                                        <div class="col-4">
                                                            <small class="text-muted">Skills</small>
                                                            <div class="font-weight-bold">{{ $profile->skill_score ?? 0 }}/10</div>
                                                        </div>
                                                        <div class="col-4">
                                                            <small class="text-muted">Experience</small>
                                                            <div class="font-weight-bold">{{ $profile->experience_score ?? 0 }}/10
                                                            </div>
                                                        </div>
                                                        <div class="col-4">
                                                            <small class="text-muted">Education</small>
                                                            <div class="font-weight-bold">{{ $profile->education_score ?? 0 }}/10
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="text-center">
                                                        <a href="{{ route('hr-staff.candidate-profiles.show', $profile) }}"
                                                            class="btn btn-primary btn-sm">
                                                            <i class="fe fe-eye mr-1"></i>View Profile
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="text-center py-4">
                                    <div class="mb-3">
                                        <i class="fe fe-star text-muted" style="font-size: 3rem;"></i>
                                    </div>
                                    <h5 class="text-muted">No Top Candidates Found</h5>
                                    <p class="text-muted">There are no candidates with a ranking of 8 or higher.</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection







