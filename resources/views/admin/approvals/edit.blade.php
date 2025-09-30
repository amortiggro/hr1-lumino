@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <!-- Header -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h2 class="page-title mb-1">Make Hiring Decision</h2>
                        <p class="text-muted mb-0">{{ $approval->title }}</p>
                    </div>
                    <a href="{{ route('admin.approvals.index') }}" class="btn btn-outline-secondary">
                        <i class="fe fe-arrow-left me-2"></i>Back to Hiring Decisions
                    </a>
                </div>
            </div>
        </div>

        <!-- Hiring Decision Form -->
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Make Hiring Decision</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('admin.approvals.log-hiring-decision', $approval) }}" method="POST">
                            @csrf

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="hiring_decision" class="form-label">Hiring Decision *</label>
                                        <select class="form-control" id="hiring_decision" name="hiring_decision" required>
                                            <option value="">Select Decision</option>
                                            <option value="hired">Hire Applicant</option>
                                            <option value="rejected">Do Not Hire</option>
                                            <option value="on_hold">Put On Hold</option>
                                        </select>
                                    </div>

                                    <div class="mb-3">
                                        <label for="hiring_notes" class="form-label">Decision Notes</label>
                                        <textarea class="form-control" id="hiring_notes" name="hiring_notes" rows="3"
                                            placeholder="Add notes about the hiring decision..."></textarea>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="start_date" class="form-label">Start Date (if hiring)</label>
                                        <input type="date" class="form-control" id="start_date" name="start_date">
                                    </div>

                                    <div class="mb-3">
                                        <label for="background_check_status" class="form-label">Background Check
                                            Status</label>
                                        <select class="form-control" id="background_check_status"
                                            name="background_check_status">
                                            <option value="">Select Status</option>
                                            <option value="passed">Passed</option>
                                            <option value="failed">Failed</option>
                                            <option value="pending">Pending</option>
                                        </select>
                                    </div>

                                    <div class="mb-3">
                                        <label for="drug_test_status" class="form-label">Drug Test Status</label>
                                        <select class="form-control" id="drug_test_status" name="drug_test_status">
                                            <option value="">Select Status</option>
                                            <option value="passed">Passed</option>
                                            <option value="failed">Failed</option>
                                            <option value="pending">Pending</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fe fe-check me-2"></i>Make Hiring Decision
                                </button>
                                <a href="{{ route('admin.approvals.index') }}" class="btn btn-outline-secondary">Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>


        </div>
    </div>
@endsection
@section('content')
    <div class="container-fluid">
        <!-- Header -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h2 class="page-title mb-1">Make Hiring Decision</h2>
                        <p class="text-muted mb-0">{{ $approval->title }}</p>
                    </div>
                    <a href="{{ route('admin.approvals.index') }}" class="btn btn-outline-secondary">
                        <i class="fe fe-arrow-left me-2"></i>Back to Hiring Decisions
                    </a>
                </div>
            </div>
        </div>

        <!-- Hiring Decision Form -->
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Make Hiring Decision</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('admin.approvals.log-hiring-decision', $approval) }}" method="POST">
                            @csrf

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="hiring_decision" class="form-label">Hiring Decision *</label>
                                        <select class="form-control" id="hiring_decision" name="hiring_decision" required>
                                            <option value="">Select Decision</option>
                                            <option value="hired">Hire Applicant</option>
                                            <option value="rejected">Do Not Hire</option>
                                            <option value="on_hold">Put On Hold</option>
                                        </select>
                                    </div>

                                    <div class="mb-3">
                                        <label for="hiring_notes" class="form-label">Decision Notes</label>
                                        <textarea class="form-control" id="hiring_notes" name="hiring_notes" rows="3"
                                            placeholder="Add notes about the hiring decision..."></textarea>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="start_date" class="form-label">Start Date (if hiring)</label>
                                        <input type="date" class="form-control" id="start_date" name="start_date">
                                    </div>

                                    <div class="mb-3">
                                        <label for="background_check_status" class="form-label">Background Check
                                            Status</label>
                                        <select class="form-control" id="background_check_status"
                                            name="background_check_status">
                                            <option value="">Select Status</option>
                                            <option value="passed">Passed</option>
                                            <option value="failed">Failed</option>
                                            <option value="pending">Pending</option>
                                        </select>
                                    </div>

                                    <div class="mb-3">
                                        <label for="drug_test_status" class="form-label">Drug Test Status</label>
                                        <select class="form-control" id="drug_test_status" name="drug_test_status">
                                            <option value="">Select Status</option>
                                            <option value="passed">Passed</option>
                                            <option value="failed">Failed</option>
                                            <option value="pending">Pending</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fe fe-check me-2"></i>Make Hiring Decision
                                </button>
                                <a href="{{ route('admin.approvals.index') }}" class="btn btn-outline-secondary">Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>


        </div>
    </div>
@endsection