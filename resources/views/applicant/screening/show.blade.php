@extends('layouts.applicant')

@section('title', 'Screening Details')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <h4 class="card-title mb-1">
                                    <i class="fe fe-check-square text-primary me-2"></i>
                                    Screening Details
                                </h4>
                                <p class="card-subtitle text-muted mb-0">Detailed view of your screening result</p>
                            </div>
                            <a href="{{ route('applicant.screening.index') }}" class="btn btn-outline-secondary">
                                <i class="fe fe-arrow-left me-1"></i>Back to Results
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-8">
                                <!-- Screening Information -->
                                <div class="card mb-4">
                                    <div class="card-header bg-light">
                                        <h5 class="mb-0">
                                            <i class="fe fe-info text-info me-2"></i>
                                            Screening Information
                                        </h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="fw-bold text-muted">Job Position:</label>
                                                    <p class="mb-0">{{ $screening->application->job->title ?? 'N/A' }}</p>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="fw-bold text-muted">Screening Type:</label>
                                                    <p class="mb-0">
                                                        <span
                                                            class="badge badge-info">{{ ucfirst($screening->screening_type ?? 'General') }}</span>
                                                    </p>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="fw-bold text-muted">Result:</label>
                                                    <p class="mb-0">
                                                        @if($screening->result === 'pass')
                                                            <span class="badge badge-success">
                                                                <i class="fe fe-check me-1"></i>Pass
                                                            </span>
                                                        @elseif($screening->result === 'fail')
                                                            <span class="badge badge-danger">
                                                                <i class="fe fe-x me-1"></i>Fail
                                                            </span>
                                                        @else
                                                            <span class="badge badge-warning">
                                                                <i class="fe fe-clock me-1"></i>Pending
                                                            </span>
                                                        @endif
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="fw-bold text-muted">Score:</label>
                                                    <p class="mb-0">
                                                        @if($screening->score)
                                                            <span class="h5 text-primary">{{ $screening->score }}/100</span>
                                                        @else
                                                            <span class="text-muted">N/A</span>
                                                        @endif
                                                    </p>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="fw-bold text-muted">Screened At:</label>
                                                    <p class="mb-0">
                                                        {{ $screening->screened_at ? $screening->screened_at->format('M d, Y g:i A') : 'N/A' }}
                                                    </p>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="fw-bold text-muted">Screened By:</label>
                                                    <p class="mb-0">{{ $screening->hrStaff->name ?? 'N/A' }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Detailed Ratings -->
                                @if($screening->skills_rating || $screening->education_rating || $screening->experience_rating || $screening->communication_rating)
                                    <div class="card mb-4">
                                        <div class="card-header bg-light">
                                            <h5 class="mb-0">
                                                <i class="fe fe-star text-warning me-2"></i>
                                                Detailed Ratings
                                            </h5>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                @if($screening->skills_rating)
                                                    <div class="col-md-6 mb-3">
                                                        <label class="fw-bold text-muted">Skills Rating:</label>
                                                        <div class="progress" style="height: 20px;">
                                                            <div class="progress-bar bg-primary" role="progressbar"
                                                                style="width: {{ $screening->skills_rating * 10 }}%">
                                                                {{ $screening->skills_rating }}/10
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endif
                                                @if($screening->education_rating)
                                                    <div class="col-md-6 mb-3">
                                                        <label class="fw-bold text-muted">Education Rating:</label>
                                                        <div class="progress" style="height: 20px;">
                                                            <div class="progress-bar bg-success" role="progressbar"
                                                                style="width: {{ $screening->education_rating * 10 }}%">
                                                                {{ $screening->education_rating }}/10
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endif
                                                @if($screening->experience_rating)
                                                    <div class="col-md-6 mb-3">
                                                        <label class="fw-bold text-muted">Experience Rating:</label>
                                                        <div class="progress" style="height: 20px;">
                                                            <div class="progress-bar bg-info" role="progressbar"
                                                                style="width: {{ $screening->experience_rating * 10 }}%">
                                                                {{ $screening->experience_rating }}/10
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endif
                                                @if($screening->communication_rating)
                                                    <div class="col-md-6 mb-3">
                                                        <label class="fw-bold text-muted">Communication Rating:</label>
                                                        <div class="progress" style="height: 20px;">
                                                            <div class="progress-bar bg-warning" role="progressbar"
                                                                style="width: {{ $screening->communication_rating * 10 }}%">
                                                                {{ $screening->communication_rating }}/10
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                <!-- Notes -->
                                @if($screening->notes)
                                    <div class="card mb-4">
                                        <div class="card-header bg-light">
                                            <h5 class="mb-0">
                                                <i class="fe fe-file-text text-secondary me-2"></i>
                                                Screening Notes
                                            </h5>
                                        </div>
                                        <div class="card-body">
                                            <p class="mb-0">{{ $screening->notes }}</p>
                                        </div>
                                    </div>
                                @endif

                                <!-- Recommendation -->
                                @if($screening->recommendation)
                                    <div class="card mb-4">
                                        <div class="card-header bg-light">
                                            <h5 class="mb-0">
                                                <i class="fe fe-thumbs-up text-success me-2"></i>
                                                Recommendation
                                            </h5>
                                        </div>
                                        <div class="card-body">
                                            <p class="mb-0">
                                                <span
                                                    class="badge badge-{{ $screening->recommendation === 'hire' ? 'success' : ($screening->recommendation === 'no-hire' ? 'danger' : 'warning') }}">
                                                    {{ ucfirst(str_replace('-', ' ', $screening->recommendation)) }}
                                                </span>
                                            </p>
                                        </div>
                                    </div>
                                @endif
                            </div>

                            <div class="col-md-4">
                                <!-- Next Steps -->
                                <div class="card">
                                    <div class="card-header bg-primary text-white">
                                        <h5 class="mb-0 text-white">
                                            <i class="fe fe-arrow-right me-2"></i>
                                            Next Steps
                                        </h5>
                                    </div>
                                    <div class="card-body">
                                        @if($screening->result === 'pass')
                                            <div class="alert alert-success">
                                                <i class="fe fe-check-circle me-2"></i>
                                                <strong>Congratulations!</strong> You have passed the screening process.
                                            </div>
                                            <p class="mb-3">You may be contacted for the next stage of the recruitment process,
                                                which could include:</p>
                                            <ul class="list-unstyled">
                                                <li><i class="fe fe-arrow-right text-success me-2"></i>Interview scheduling</li>
                                                <li><i class="fe fe-arrow-right text-success me-2"></i>Additional assessments
                                                </li>
                                                <li><i class="fe fe-arrow-right text-success me-2"></i>Reference checks</li>
                                            </ul>
                                        @elseif($screening->result === 'fail')
                                            <div class="alert alert-danger">
                                                <i class="fe fe-x-circle me-2"></i>
                                                <strong>Unfortunately,</strong> you did not pass this screening.
                                            </div>
                                            <p class="mb-3">Don't be discouraged! Consider:</p>
                                            <ul class="list-unstyled">
                                                <li><i class="fe fe-arrow-right text-info me-2"></i>Applying for other positions
                                                </li>
                                                <li><i class="fe fe-arrow-right text-info me-2"></i>Improving your skills</li>
                                                <li><i class="fe fe-arrow-right text-info me-2"></i>Seeking feedback</li>
                                            </ul>
                                        @else
                                            <div class="alert alert-warning">
                                                <i class="fe fe-clock me-2"></i>
                                                <strong>Pending Review</strong> Your screening is still being reviewed.
                                            </div>
                                            <p class="mb-3">Please wait for the results. You will be notified once the review is
                                                complete.</p>
                                        @endif

                                        <hr>
                                        <div class="text-center">
                                            <a href="{{ route('applicant.jobs.index') }}" class="btn btn-primary">
                                                <i class="fe fe-briefcase me-1"></i>Browse More Jobs
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection