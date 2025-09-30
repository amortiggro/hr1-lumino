@extends('layouts.hr-staff')

@section('title', 'Requisition Details')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="page-title-box">
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="{{ route('hr-staff.dashboard') }}">HR Staff</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('hr-staff.requisitions.index') }}">Requisitions to
                                    Hire</a></li>
                            <li class="breadcrumb-item active">Details</li>
                        </ol>
                    </div>
                    <h4 class="page-title">Requisition Details</h4>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <div class="row align-items-center">
                            <div class="col">
                                <h5 class="card-title mb-0">Requisition #{{ $requisition->requisition_number }}</h5>
                            </div>
                            <div class="col-auto">
                                @if($requisition->status === 'pending')
                                    <a href="{{ route('hr-staff.requisitions.edit', $requisition) }}"
                                        class="btn btn-warning me-2">
                                        <i class="fe fe-edit"></i> Edit
                                    </a>
                                    <form action="{{ route('hr-staff.requisitions.submit', $requisition) }}" method="POST"
                                        class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-success"
                                            onclick="return confirm('Are you sure you want to submit this requisition for admin review?')">
                                            <i class="fe fe-send"></i> Submit for Review
                                        </button>
                                    </form>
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
                                    <label class="form-label fw-bold">Created By</label>
                                    <p class="mb-0">{{ $requisition->hrStaff->name ?? 'Unknown' }}</p>
                                </div>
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

                        <hr class="my-4">

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Created At</label>
                                    <p class="mb-0">{{ $requisition->created_at->format('M d, Y H:i') }}</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Last Updated</label>
                                    <p class="mb-0">{{ $requisition->updated_at->format('M d, Y H:i') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection