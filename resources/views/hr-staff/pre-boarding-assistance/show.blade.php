@extends('layouts.hr-staff')

@section('title', 'Pre-Boarding Details')

@section('content')
    <div class="row justify-content-center">
        <div class="col-12">
            <!-- Page Header -->
            <div class="page-header">
                <div class="row align-items-center">
                    <div class="col">
                        <h3 class="page-title">
                            <i class="fe fe-check-circle mr-2"></i>Pre-Boarding Details
                        </h3>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('hr-staff.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a
                                    href="{{ route('hr-staff.pre-boarding-assistance.index') }}">Pre-Boarding Assistance</a>
                            </li>
                            <li class="breadcrumb-item active">Pre-Boarding Details</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Application Information -->
            <div class="row">
                <div class="col-md-8">
                    <div class="card shadow border-0">
                        <div class="card-header">
                            <h4 class="card-title mb-0">
                                <i class="fe fe-user mr-2"></i>Applicant Information
                            </h4>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <h6 class="text-muted">Personal Details</h6>
                                    <p><strong>Name:</strong> {{ $application->applicant->name ?? 'N/A' }}</p>
                                    <p><strong>Email:</strong> {{ $application->applicant->email ?? 'N/A' }}</p>
                                    <p><strong>Phone:</strong> {{ $application->applicant->phone ?? 'N/A' }}</p>
                                    <p><strong>Applied Date:</strong>
                                        {{ $application->created_at ? $application->created_at->format('M d, Y h:i A') : 'N/A' }}
                                    </p>
                                </div>
                                <div class="col-md-6">
                                    <h6 class="text-muted">Position Details</h6>
                                    <p><strong>Position:</strong> {{ $application->job->title ?? 'N/A' }}</p>
                                    <p><strong>Department:</strong> {{ $application->job->department ?? 'N/A' }}</p>
                                    <p><strong>Location:</strong> {{ $application->job->location ?? 'N/A' }}</p>
                                    <p><strong>Status:</strong>
                                        <span class="badge badge-success">Approved</span>
                                    </p>
                                </div>
                            </div>

                            @if($application->cover_letter)
                                <hr>
                                <h6 class="text-muted">Cover Letter</h6>
                                <div class="bg-light p-3 rounded">
                                    <p>{{ $application->cover_letter }}</p>
                                </div>
                            @endif

                            @if($application->resume_path)
                                <hr>
                                <h6 class="text-muted">Resume</h6>
                                <a href="{{ Storage::url($application->resume_path) }}" class="btn btn-outline-primary"
                                    target="_blank">
                                    <i class="fe fe-download mr-2"></i>Download Resume
                                </a>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <!-- Pre-Boarding Status -->
                    <div class="card shadow border-0">
                        <div class="card-header">
                            <h4 class="card-title mb-0">
                                <i class="fe fe-check-circle mr-2"></i>Pre-Boarding Status
                            </h4>
                        </div>
                        <div class="card-body">
                            <div class="text-center py-4">
                                <div class="mb-3">
                                    <i class="fe fe-check-circle text-success" style="font-size: 2rem;"></i>
                                </div>
                                <h6 class="text-success">Ready for Pre-Boarding</h6>
                                <p class="text-muted small">This application has been approved and is ready for pre-boarding
                                    tasks.</p>

                                <div class="mt-3">
                                    <a href="#" class="btn btn-primary btn-sm">
                                        <i class="fe fe-flag mr-1"></i>Flag Issue
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection







