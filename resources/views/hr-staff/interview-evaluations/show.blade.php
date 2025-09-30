@extends('layouts.hr-staff')

@section('title', 'Interview Evaluation Details')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('hr-staff.dashboard') }}">HR Staff</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('hr-staff.interview-evaluations.index') }}">Interview Evaluations</a></li>
                        <li class="breadcrumb-item active">Details</li>
                    </ol>
                </div>
                <h4 class="page-title">Interview Evaluation Details</h4>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="row align-items-center">
                        <div class="col">
                            <h5 class="card-title mb-0">Evaluation #{{ $interviewEvaluation->id }}</h5>
                        </div>
                        <div class="col-auto">
                            @if($interviewEvaluation->status === 'draft')
                                <a href="{{ route('hr-staff.interview-evaluations.edit', $interviewEvaluation) }}" 
                                   class="btn btn-warning me-2">
                                    <i class="fe fe-edit"></i> Edit
                                </a>
                                <form action="{{ route('hr-staff.interview-evaluations.submit', $interviewEvaluation) }}" 
                                      method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-success">
                                        <i class="fe fe-send"></i> Submit
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="text-muted mb-3">Application Information</h6>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Applicant Name</label>
                                <p class="mb-0">{{ $interviewEvaluation->application->applicant->name ?? 'Unknown' }}</p>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Email</label>
                                <p class="mb-0">{{ $interviewEvaluation->application->applicant->email ?? 'No email' }}</p>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Position Applied</label>
                                <p class="mb-0">{{ $interviewEvaluation->application->job->title ?? 'Unknown' }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-muted mb-3">Interview Details</h6>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Interview Type</label>
                                <p class="mb-0">
                                    <span class="badge badge-info">{{ ucfirst($interviewEvaluation->interview_type) }}</span>
                                </p>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Interview Date</label>
                                <p class="mb-0">{{ $interviewEvaluation->interview_date->format('M d, Y H:i') }}</p>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Duration</label>
                                <p class="mb-0">{{ $interviewEvaluation->duration_minutes }} minutes</p>
                            </div>
                            @if($interviewEvaluation->location)
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Location</label>
                                    <p class="mb-0">{{ $interviewEvaluation->location }}</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    <hr class="my-4">

                    <div class="row">
                        <div class="col-12">
                            <h6 class="text-muted mb-3">Evaluation Scores</h6>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Technical Skills</label>
                                        <div class="d-flex align-items-center">
                                            <div class="progress flex-grow-1 me-3" style="height: 8px;">
                                                <div class="progress-bar bg-{{ $interviewEvaluation->technical_skills >= 7 ? 'success' : ($interviewEvaluation->technical_skills >= 5 ? 'warning' : 'danger') }}" 
                                                     style="width: {{ ($interviewEvaluation->technical_skills / 10) * 100 }}%"></div>
                                            </div>
                                            <span class="fw-bold">{{ $interviewEvaluation->technical_skills ?? 'N/A' }}/10</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Communication Skills</label>
                                        <div class="d-flex align-items-center">
                                            <div class="progress flex-grow-1 me-3" style="height: 8px;">
                                                <div class="progress-bar bg-{{ $interviewEvaluation->communication_skills >= 7 ? 'success' : ($interviewEvaluation->communication_skills >= 5 ? 'warning' : 'danger') }}" 
                                                     style="width: {{ ($interviewEvaluation->communication_skills / 10) * 100 }}%"></div>
                                            </div>
                                            <span class="fw-bold">{{ $interviewEvaluation->communication_skills ?? 'N/A' }}/10</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Problem Solving</label>
                                        <div class="d-flex align-items-center">
                                            <div class="progress flex-grow-1 me-3" style="height: 8px;">
                                                <div class="progress-bar bg-{{ $interviewEvaluation->problem_solving >= 7 ? 'success' : ($interviewEvaluation->problem_solving >= 5 ? 'warning' : 'danger') }}" 
                                                     style="width: {{ ($interviewEvaluation->problem_solving / 10) * 100 }}%"></div>
                                            </div>
                                            <span class="fw-bold">{{ $interviewEvaluation->problem_solving ?? 'N/A' }}/10</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Cultural Fit</label>
                                        <div class="d-flex align-items-center">
                                            <div class="progress flex-grow-1 me-3" style="height: 8px;">
                                                <div class="progress-bar bg-{{ $interviewEvaluation->cultural_fit >= 7 ? 'success' : ($interviewEvaluation->cultural_fit >= 5 ? 'warning' : 'danger') }}" 
                                                     style="width: {{ ($interviewEvaluation->cultural_fit / 10) * 100 }}%"></div>
                                            </div>
                                            <span class="fw-bold">{{ $interviewEvaluation->cultural_fit ?? 'N/A' }}/10</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Experience Relevance</label>
                                        <div class="d-flex align-items-center">
                                            <div class="progress flex-grow-1 me-3" style="height: 8px;">
                                                <div class="progress-bar bg-{{ $interviewEvaluation->experience_relevance >= 7 ? 'success' : ($interviewEvaluation->experience_relevance >= 5 ? 'warning' : 'danger') }}" 
                                                     style="width: {{ ($interviewEvaluation->experience_relevance / 10) * 100 }}%"></div>
                                            </div>
                                            <span class="fw-bold">{{ $interviewEvaluation->experience_relevance ?? 'N/A' }}/10</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Overall Rating</label>
                                        <div class="d-flex align-items-center">
                                            <div class="progress flex-grow-1 me-3" style="height: 8px;">
                                                <div class="progress-bar bg-{{ $interviewEvaluation->overall_rating >= 7 ? 'success' : ($interviewEvaluation->overall_rating >= 5 ? 'warning' : 'danger') }}" 
                                                     style="width: {{ ($interviewEvaluation->overall_rating / 10) * 100 }}%"></div>
                                            </div>
                                            <span class="fw-bold">{{ $interviewEvaluation->overall_rating ?? 'N/A' }}/10</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">

                    <div class="row">
                        <div class="col-12">
                            <h6 class="text-muted mb-3">Recommendation & Feedback</h6>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Recommendation</label>
                                        <p class="mb-0">
                                            @if($interviewEvaluation->recommendation === 'pass')
                                                <span class="badge badge-success">Pass</span>
                                            @elseif($interviewEvaluation->recommendation === 'fail')
                                                <span class="badge badge-danger">Fail</span>
                                            @else
                                                <span class="badge badge-warning">Conditional Pass</span>
                                            @endif
                                        </p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Status</label>
                                        <p class="mb-0">
                                            @if($interviewEvaluation->status === 'draft')
                                                <span class="badge badge-secondary">Draft</span>
                                            @elseif($interviewEvaluation->status === 'submitted')
                                                <span class="badge badge-primary">Submitted</span>
                                            @else
                                                <span class="badge badge-success">Reviewed</span>
                                            @endif
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    @if($interviewEvaluation->strengths)
                        <div class="mb-3">
                            <label class="form-label fw-bold">Strengths</label>
                            <div class="border rounded p-3 bg-light">
                                <p class="mb-0">{{ $interviewEvaluation->strengths }}</p>
                            </div>
                        </div>
                    @endif

                    @if($interviewEvaluation->weaknesses)
                        <div class="mb-3">
                            <label class="form-label fw-bold">Weaknesses</label>
                            <div class="border rounded p-3 bg-light">
                                <p class="mb-0">{{ $interviewEvaluation->weaknesses }}</p>
                            </div>
                        </div>
                    @endif

                    @if($interviewEvaluation->notes)
                        <div class="mb-3">
                            <label class="form-label fw-bold">Additional Notes</label>
                            <div class="border rounded p-3 bg-light">
                                <p class="mb-0">{{ $interviewEvaluation->notes }}</p>
                            </div>
                        </div>
                    @endif

                    @if($interviewEvaluation->recommendations)
                        <div class="mb-3">
                            <label class="form-label fw-bold">Recommendations</label>
                            <div class="border rounded p-3 bg-light">
                                <p class="mb-0">{{ $interviewEvaluation->recommendations }}</p>
                            </div>
                        </div>
                    @endif

                    <hr class="my-4">

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Evaluated By</label>
                                <p class="mb-0">{{ $interviewEvaluation->hrStaff->name ?? 'Unknown' }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Created At</label>
                                <p class="mb-0">{{ $interviewEvaluation->created_at->format('M d, Y H:i') }}</p>
                            </div>
                        </div>
                    </div>

                    @if($interviewEvaluation->status === 'submitted' && $interviewEvaluation->recommendation === 'pass')
                        <div class="alert alert-info">
                            <h6 class="alert-heading">Next Steps</h6>
                            <p class="mb-2">This evaluation has been submitted with a "Pass" recommendation.</p>
                            <a href="{{ route('hr-staff.requisitions.create', ['evaluation_id' => $interviewEvaluation->id]) }}" 
                               class="btn btn-primary">
                                <i class="fe fe-file-text"></i> Create Requisition to Hire
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
