@extends('layouts.admin')

@section('title', 'Review Requisition')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="page-title-box">
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.requisition-reviews.index') }}">Requisition
                                    Reviews</a></li>
                            <li class="breadcrumb-item active">Review</li>
                        </ol>
                    </div>
                    <h4 class="page-title">Review Requisition #{{ $requisition->requisition_number }}</h4>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <div class="row align-items-center">
                            <div class="col">
                                <h5 class="card-title mb-0">Requisition Details</h5>
                            </div>
                            <div class="col-auto">
                                @if($requisition->status === 'under_review' || $requisition->status === 'pending')
                                    <button type="button" class="btn btn-success me-2" data-toggle="modal"
                                        data-target="#approveModal">
                                        <i class="fe fe-check"></i> Approve
                                    </button>
                                    <button type="button" class="btn btn-danger" data-toggle="modal"
                                        data-target="#declineModal">
                                        <i class="fe fe-x"></i> Decline
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <h6 class="text-muted mb-3">Applicant Information</h6>
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Name</label>
                                    <p class="mb-0">{{ $requisition->application->applicant->name ?? 'Unknown' }}</p>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Email</label>
                                    <p class="mb-0">{{ $requisition->application->applicant->email ?? 'No email' }}</p>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Position Applied</label>
                                    <p class="mb-0">{{ $requisition->application->job->title ?? 'Unknown' }}</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h6 class="text-muted mb-3">Requisition Details</h6>
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Requisition Number</label>
                                    <p class="mb-0">{{ $requisition->requisition_number }}</p>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-bold">HR Recommendation</label>
                                    <p class="mb-0">
                                        @if($requisition->recommendation === 'hire')
                                            <span class="badge badge-success">Recommend for Hire</span>
                                        @else
                                            <span class="badge badge-danger">Do Not Hire</span>
                                        @endif
                                    </p>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Status</label>
                                    <p class="mb-0">
                                        <span class="badge badge-{{ $requisition->status_color }}">
                                            {{ $requisition->status_text }}
                                        </span>
                                    </p>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Submitted By</label>
                                    <p class="mb-0">{{ $requisition->hrStaff->name ?? 'Unknown' }}</p>
                                </div>
                            </div>
                        </div>

                        <hr class="my-4">

                        <div class="row">
                            <div class="col-12">
                                <h6 class="text-muted mb-3">Interview Evaluation Summary</h6>
                                @if($requisition->interviewEvaluation)
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label fw-bold">Interview Type</label>
                                                <p class="mb-0">{{ ucfirst($requisition->interviewEvaluation->interview_type) }}
                                                </p>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label fw-bold">Interview Date</label>
                                                <p class="mb-0">
                                                    {{ $requisition->interviewEvaluation->interview_date->format('M d, Y H:i') }}
                                                </p>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label fw-bold">Overall Rating</label>
                                                <div class="d-flex align-items-center">
                                                    <div class="progress flex-grow-1 me-3" style="height: 8px;">
                                                        <div class="progress-bar bg-{{ $requisition->interviewEvaluation->overall_rating >= 7 ? 'success' : ($requisition->interviewEvaluation->overall_rating >= 5 ? 'warning' : 'danger') }}"
                                                            style="width: {{ ($requisition->interviewEvaluation->overall_rating / 10) * 100 }}%">
                                                        </div>
                                                    </div>
                                                    <span
                                                        class="fw-bold">{{ $requisition->interviewEvaluation->overall_rating ?? 'N/A' }}/10</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label fw-bold">Technical Skills</label>
                                                <p class="mb-0">
                                                    {{ $requisition->interviewEvaluation->technical_skills ?? 'N/A' }}/10</p>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label fw-bold">Communication Skills</label>
                                                <p class="mb-0">
                                                    {{ $requisition->interviewEvaluation->communication_skills ?? 'N/A' }}/10
                                                </p>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label fw-bold">Cultural Fit</label>
                                                <p class="mb-0">
                                                    {{ $requisition->interviewEvaluation->cultural_fit ?? 'N/A' }}/10</p>
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <div class="alert alert-warning">
                                        <p class="mb-0">No interview evaluation found for this requisition.</p>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <hr class="my-4">

                        <div class="row">
                            <div class="col-12">
                                <h6 class="text-muted mb-3">HR Justification</h6>
                                <div class="border rounded p-3 bg-light">
                                    <p class="mb-0">{{ $requisition->justification }}</p>
                                </div>
                            </div>
                        </div>

                        @if($requisition->hr_notes)
                            <div class="row mt-3">
                                <div class="col-12">
                                    <h6 class="text-muted mb-3">HR Notes</h6>
                                    <div class="border rounded p-3 bg-light">
                                        <p class="mb-0">{{ $requisition->hr_notes }}</p>
                                    </div>
                                </div>
                            </div>
                        @endif

                        @if($requisition->salary_recommendation)
                            <div class="row mt-3">
                                <div class="col-md-6">
                                    <h6 class="text-muted mb-3">Salary Recommendation</h6>
                                    <div class="border rounded p-3 bg-light">
                                        <p class="mb-0">{{ $requisition->salary_recommendation }}</p>
                                    </div>
                                </div>
                            </div>
                        @endif

                        @if($requisition->proposed_start_date)
                            <div class="row mt-3">
                                <div class="col-md-6">
                                    <h6 class="text-muted mb-3">Proposed Start Date</h6>
                                    <div class="border rounded p-3 bg-light">
                                        <p class="mb-0">{{ $requisition->proposed_start_date->format('M d, Y') }}</p>
                                    </div>
                                </div>
                            </div>
                        @endif

                        @if($requisition->admin_decision !== 'pending')
                            <hr class="my-4">
                            <div class="row">
                                <div class="col-12">
                                    <h6 class="text-muted mb-3">Admin Decision</h6>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label fw-bold">Decision</label>
                                                <p class="mb-0">
                                                    @if($requisition->admin_decision === 'approved')
                                                        <span class="badge badge-success">Approved</span>
                                                    @else
                                                        <span class="badge badge-danger">Declined</span>
                                                    @endif
                                                </p>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label fw-bold">Reviewed By</label>
                                                <p class="mb-0">{{ $requisition->reviewedBy->name ?? 'Unknown' }}</p>
                                            </div>
                                        </div>
                                    </div>
                                    @if($requisition->admin_notes)
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Admin Notes</label>
                                            <div class="border rounded p-3 bg-light">
                                                <p class="mb-0">{{ $requisition->admin_notes }}</p>
                                            </div>
                                        </div>
                                    @endif
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Reviewed At</label>
                                        <p class="mb-0">{{ $requisition->reviewed_at->format('M d, Y H:i') }}</p>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Approve Modal -->
    <div class="modal fade" id="approveModal" tabindex="-1" role="dialog" aria-labelledby="approveModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="approveModalLabel">Approve Requisition</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                            aria-hidden="true">&times;</span></button>
                </div>
                <form action="{{ route('admin.requisition-reviews.approve', $requisition) }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="alert alert-success">
                            <h6 class="alert-heading">Confirm Approval</h6>
                            <p class="mb-0">Are you sure you want to approve this requisition? This will hire the applicant
                                and trigger the onboarding process.</p>
                        </div>
                        <div class="mb-3">
                            <label for="approve_notes" class="form-label">Admin Notes (Optional)</label>
                            <textarea class="form-control" name="admin_notes" id="approve_notes" rows="3"
                                placeholder="Add any notes about this approval..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-success">Approve & Hire</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Decline Modal -->
    <div class="modal fade" id="declineModal" tabindex="-1" role="dialog" aria-labelledby="declineModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="declineModalLabel">Decline Requisition</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                            aria-hidden="true">&times;</span></button>
                </div>
                <form action="{{ route('admin.requisition-reviews.decline', $requisition) }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="alert alert-danger">
                            <h6 class="alert-heading">Confirm Decline</h6>
                            <p class="mb-0">Are you sure you want to decline this requisition? This will mark the applicant
                                as not hired.</p>
                        </div>
                        <div class="mb-3">
                            <label for="decline_notes" class="form-label">Admin Notes <span
                                    class="text-danger">*</span></label>
                            <textarea class="form-control" name="admin_notes" id="decline_notes" rows="3"
                                placeholder="Please provide reason for declining this requisition..." required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-danger">Decline</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection