@extends('layouts.hr-staff')

@section('title', 'Job Details')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1">Job Details</h2>
            <p class="text-muted mb-0">View job posting information</p>
        </div>
        <div>
            <a href="{{ route('hr-staff.jobs.index') }}" class="btn btn-secondary">
                <i class="fe fe-arrow-left me-1"></i>Back to Jobs
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Job Information</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Position Title:</strong>
                            <p>{{ $job->job_title }}</p>
                        </div>
                        <div class="col-md-6">
                            <strong>Department:</strong>
                            <p>{{ $job->department }}</p>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Location:</strong>
                            <p>{{ $job->location }}</p>
                        </div>
                        <div class="col-md-6">
                            <strong>Employment Type:</strong>
                            <p>{{ ucfirst(str_replace('_', ' ', $job->employment_type)) }}</p>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Experience Level:</strong>
                            <p>{{ $job->experience_level }}</p>
                        </div>
                        <div class="col-md-6">
                            <strong>Status:</strong>
                            <span
                                class="badge bg-{{ $job->status === 'approved' ? 'success' : ($job->status === 'pending_approval' ? 'warning' : 'secondary') }}">
                                {{ ucfirst(str_replace('_', ' ', $job->status)) }}
                            </span>
                        </div>
                    </div>

                    <div class="mb-3">
                        <strong>Job Description:</strong>
                        <p>{{ $job->job_description }}</p>
                    </div>

                    @if($job->requirements)
                        <div class="mb-3">
                            <strong>Requirements:</strong>
                            <p>{{ $job->requirements }}</p>
                        </div>
                    @endif

                    @if($job->responsibilities)
                        <div class="mb-3">
                            <strong>Responsibilities:</strong>
                            <p>{{ $job->responsibilities }}</p>
                        </div>
                    @endif

                    @if($job->benefits)
                        <div class="mb-3">
                            <strong>Benefits & Perks:</strong>
                            <p>{{ $job->benefits }}</p>
                        </div>
                    @endif

                    @if($job->target_end_date)
                        <div class="mb-3">
                            <strong>Application Deadline:</strong>
                            <p>{{ $job->target_end_date->format('M d, Y') }}</p>
                        </div>
                    @endif

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Created:</strong>
                            <p>{{ $job->created_at->format('M d, Y') }}</p>
                        </div>
                        <div class="col-md-6">
                            <strong>Requisition Number:</strong>
                            <p>{{ $job->requisition_number }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Quick Actions</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('hr-staff.jobs.edit', $job) }}" class="btn btn-primary w-100">
                            <i class="fe fe-edit me-2"></i>Edit Job
                        </a>

                        @if($job->status === 'draft')
                            <form action="{{ route('hr-staff.jobs.submit-for-approval', $job) }}" method="POST"
                                class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-warning w-100">
                                    <i class="fe fe-send me-2"></i>Submit for Approval
                                </button>
                            </form>
                        @endif

                        @if($job->status === 'approved')
                            <button class="btn btn-success w-100" disabled>
                                <i class="fe fe-check me-2"></i>Approved
                            </button>
                        @endif

                        <form action="{{ route('hr-staff.jobs.archive', $job) }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-outline-danger w-100"
                                onclick="return confirm('Are you sure you want to archive this job?')">
                                <i class="fe fe-archive me-2"></i>Archive Job
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="card mt-3">
                <div class="card-header">
                    <h5 class="mb-0">Job Statistics</h5>
                </div>
                <div class="card-body">
                    <div class="text-center">
                        <h3 class="text-primary mb-1">{{ $applicants->count() }}</h3>
                        <p class="text-muted mb-0">Total Applicants</p>
                    </div>

                    @if($applicants->count() > 0)
                        <hr>
                        <div class="small">
                            @foreach($applicantsByStatus as $status => $statusApplicants)
                                <div class="d-flex justify-content-between mb-1">
                                    <span>{{ ucfirst($status) }}</span>
                                    <span class="badge bg-secondary">{{ $statusApplicants->count() }}</span>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <hr>
                        <p class="text-muted small mb-0">No applicants yet</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection