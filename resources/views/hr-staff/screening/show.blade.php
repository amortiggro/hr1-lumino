@extends('layouts.hr-staff')

@section('title', 'Screening Result')

@section('content')
<div class="row justify-content-center">
    <div class="col-12">
        <!-- Page Header -->
        <div class="page-header">
            <div class="row align-items-center">
                <div class="col">
                    <h3 class="page-title">
                        <i class="fe fe-check-circle mr-2"></i>Screening Result
                    </h3>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('hr-staff.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('hr-staff.screening.index') }}">Screening & Review</a></li>
                        <li class="breadcrumb-item active">Screening Result</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Screening Result -->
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
                                <p><strong>Name:</strong> {{ $screeningResult->application->applicant->name ?? 'N/A' }}</p>
                                <p><strong>Email:</strong> {{ $screeningResult->application->applicant->email ?? 'N/A' }}</p>
                                <p><strong>Phone:</strong> {{ $screeningResult->application->applicant->phone ?? 'N/A' }}</p>
                                <p><strong>Applied Date:</strong> {{ $screeningResult->application->created_at ? $screeningResult->application->created_at->format('M d, Y h:i A') : 'N/A' }}</p>
                            </div>
                            <div class="col-md-6">
                                <h6 class="text-muted">Position Details</h6>
                                <p><strong>Position:</strong> {{ $screeningResult->application->job->title ?? 'N/A' }}</p>
                                <p><strong>Department:</strong> {{ $screeningResult->application->job->department ?? 'N/A' }}</p>
                                <p><strong>Location:</strong> {{ $screeningResult->application->job->location ?? 'N/A' }}</p>
                                <p><strong>Screening Status:</strong> 
                                    @if($screeningResult->status === 'pass')
                                        <span class="badge badge-success">Passed</span>
                                    @elseif($screeningResult->status === 'fail')
                                        <span class="badge badge-danger">Failed</span>
                                    @else
                                        <span class="badge badge-warning">Pending</span>
                                    @endif
                                </p>
                            </div>
                        </div>
                        
                        @if($screeningResult->application->cover_letter)
                            <hr>
                            <h6 class="text-muted">Cover Letter</h6>
                            <div class="bg-light p-3 rounded">
                                <p>{{ $screeningResult->application->cover_letter }}</p>
                            </div>
                        @endif
                        
                        @if($screeningResult->application->resume_path)
                            <hr>
                            <h6 class="text-muted">Resume</h6>
                            <a href="{{ Storage::url($screeningResult->application->resume_path) }}" class="btn btn-outline-primary" target="_blank">
                                <i class="fe fe-download mr-2"></i>Download Resume
                            </a>
                        @endif
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <!-- Screening Details -->
                <div class="card shadow border-0 mb-4">
                    <div class="card-header">
                        <h4 class="card-title mb-0">
                            <i class="fe fe-check-circle mr-2"></i>Screening Details
                        </h4>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <h6 class="text-muted">Screened By</h6>
                            <p>{{ $screeningResult->hrStaff->name ?? 'N/A' }}</p>
                        </div>
                        
                        <div class="mb-3">
                            <h6 class="text-muted">Screened On</h6>
                            <p>{{ $screeningResult->created_at ? $screeningResult->created_at->format('M d, Y h:i A') : 'N/A' }}</p>
                        </div>
                        
                        <div class="mb-3">
                            <h6 class="text-muted">Skills Rating</h6>
                            <div class="progress mb-2" style="height: 8px;">
                                <div class="progress-bar bg-primary" style="width: {{ ($screeningResult->skills_rating / 10) * 100 }}%"></div>
                            </div>
                            <span class="badge badge-primary">{{ $screeningResult->skills_rating }}/10</span>
                        </div>
                        
                        <div class="mb-3">
                            <h6 class="text-muted">Education Rating</h6>
                            <div class="progress mb-2" style="height: 8px;">
                                <div class="progress-bar bg-success" style="width: {{ ($screeningResult->education_rating / 10) * 100 }}%"></div>
                            </div>
                            <span class="badge badge-success">{{ $screeningResult->education_rating }}/10</span>
                        </div>
                        
                        <div class="mb-3">
                            <h6 class="text-muted">Experience Rating</h6>
                            <div class="progress mb-2" style="height: 8px;">
                                <div class="progress-bar bg-info" style="width: {{ ($screeningResult->experience_rating / 10) * 100 }}%"></div>
                            </div>
                            <span class="badge badge-info">{{ $screeningResult->experience_rating }}/10</span>
                        </div>
                        
                        <div class="mb-3">
                            <h6 class="text-muted">Communication Rating</h6>
                            <div class="progress mb-2" style="height: 8px;">
                                <div class="progress-bar bg-warning" style="width: {{ ($screeningResult->communication_rating / 10) * 100 }}%"></div>
                            </div>
                            <span class="badge badge-warning">{{ $screeningResult->communication_rating }}/10</span>
                        </div>
                        
                        <div class="mb-3">
                            <h6 class="text-muted">Overall Rating</h6>
                            <div class="progress mb-2" style="height: 8px;">
                                <div class="progress-bar bg-{{ $screeningResult->overall_rating >= 8 ? 'success' : ($screeningResult->overall_rating >= 6 ? 'primary' : ($screeningResult->overall_rating >= 4 ? 'warning' : 'danger')) }}" style="width: {{ ($screeningResult->overall_rating / 10) * 100 }}%"></div>
                            </div>
                            <span class="badge badge-{{ $screeningResult->overall_rating >= 8 ? 'success' : ($screeningResult->overall_rating >= 6 ? 'primary' : ($screeningResult->overall_rating >= 4 ? 'warning' : 'danger')) }}">{{ $screeningResult->overall_rating }}/10</span>
                        </div>
                        
                        @if($screeningResult->recommendation)
                            <div class="mb-3">
                                <h6 class="text-muted">Recommendation</h6>
                                @if($screeningResult->recommendation === 'hire')
                                    <span class="badge badge-success">Strong Hire</span>
                                @elseif($screeningResult->recommendation === 'maybe')
                                    <span class="badge badge-warning">Maybe - Consider</span>
                                @elseif($screeningResult->recommendation === 'no-hire')
                                    <span class="badge badge-danger">No Hire</span>
                                @endif
                            </div>
                        @endif
                        
                        <div class="mb-3">
                            <h6 class="text-muted">Overall Rating</h6>
                            <div class="progress mb-2" style="height: 10px;">
                                <div class="progress-bar bg-{{ $screeningResult->overall_rating >= 7 ? 'success' : ($screeningResult->overall_rating >= 5 ? 'warning' : 'danger') }}" 
                                     style="width: {{ ($screeningResult->overall_rating / 10) * 100 }}%"></div>
                            </div>
                            <span class="badge badge-{{ $screeningResult->overall_rating >= 7 ? 'success' : ($screeningResult->overall_rating >= 5 ? 'warning' : 'danger') }} badge-lg">
                                {{ $screeningResult->overall_rating }}/10
                            </span>
                        </div>
                        
                        @if($screeningResult->notes)
                            <div class="mb-3">
                                <h6 class="text-muted">Notes</h6>
                                <div class="bg-light p-3 rounded">
                                    <p>{{ $screeningResult->notes }}</p>
                                </div>
                            </div>
                        @endif
                        
                        @if($screeningResult->forwarded_to_admin)
                            <div class="mb-3">
                                <span class="badge badge-info">Forwarded to Admin</span>
                            </div>
                        @endif
                    </div>
                </div>
                
                <!-- Actions -->
                <div class="card shadow border-0">
                    <div class="card-header">
                        <h4 class="card-title mb-0">
                            <i class="fe fe-settings mr-2"></i>Actions
                        </h4>
                    </div>
                    <div class="card-body">
                        @if(!$screeningResult->forwarded_to_admin && $screeningResult->status === 'pass')
                            <form action="{{ route('hr-staff.screening.forward', $screeningResult) }}" method="POST" class="mb-3">
                                @csrf
                                <button type="submit" class="btn btn-success btn-block">
                                    <i class="fe fe-send mr-2"></i>Forward to Admin
                                </button>
                            </form>
                        @endif
                        
                        <a href="{{ route('hr-staff.screening.index') }}" class="btn btn-outline-secondary btn-block">
                            <i class="fe fe-arrow-left mr-2"></i>Back to Screening
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection


