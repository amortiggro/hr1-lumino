@extends('layouts.app')

@section('title', 'Recruitment Management - Admin')

    @section('content')
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="h2">Recruitment Management Dashboard</h1>
        </div>

        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card border-left-primary shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Job Requisitions</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['requisitions'] }}</div>
                            </div>
                            <div class="col-auto">
                                <i class="fe fe-briefcase fe-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card border-left-warning shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Interviews</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['interviews'] }}</div>
                            </div>
                            <div class="col-auto">
                                <i class="fe fe-users fe-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-left-danger shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Approval Requests</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['offers'] }}</div>
                            </div>
                            <div class="col-auto">
                                <i class="fe fe-award fe-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="row mb-4">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Quick Actions</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4">
                                <a href="{{ route('admin.job-requisitions.create') }}" class="btn btn-primary btn-block">
                                    <i class="fe fe-plus"></i> Create Job Requisition
                                </a>
                            </div>
                            <div class="col-md-4">
                                <a href="{{ route('admin.interviews.create') }}" class="btn btn-warning btn-block">
                                    <i class="fe fe-plus"></i> Schedule Interview
                                </a>
                            </div>
                            <div class="col-md-4">
                                <a href="{{ route('admin.approvals.create') }}" class="btn btn-danger btn-block">
                                    <i class="fe fe-plus me-2"></i>Create Hiring Approval
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Module Overview -->
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fe fe-briefcase text-primary"></i>
                            Job Requisition & Posting
                        </h5>
                    </div>
                    <div class="card-body">
                        <p class="card-text">Manage job requisitions and create job postings for approved positions.</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <small class="text-muted">{{ $stats['pending_approvals'] }} pending approvals</small>
                            <a href="{{ route('admin.job-requisitions.index') }}" class="btn btn-sm btn-outline-primary">View
                                All</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fe fe-users text-warning"></i>
                            Interview Management & Scheduling
                        </h5>
                    </div>
                    <div class="card-body">
                        <p class="card-text">Schedule and manage interviews for candidates across different rounds.</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <small class="text-muted">{{ $stats['scheduled_interviews'] }} scheduled interviews</small>
                            <a href="{{ route('admin.interviews.index') }}" class="btn btn-sm btn-outline-warning">View All</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fe fe-award text-danger"></i>
                            Hiring Decisions
                        </h5>
                        <p class="card-text">Review and approve hiring decisions for candidates who passed interviews.</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <small class="text-muted">{{ $stats['offers'] }} total hiring decisions</small>
                            <a href="{{ route('admin.approvals.index') }}" class="btn btn-sm btn-outline-danger">View All</a>
                        </div>
                        <a href="{{ route('admin.approvals.create') }}" class="btn btn-danger btn-block">
                            <i class="fe fe-plus me-2"></i>Create Hiring Decision
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Recent Job Requisitions</h5>
                    </div>
                    <div class="card-body">
                        @if($recentRequisitions->count() > 0)
                            <div class="list-group list-group-flush">
                                @foreach($recentRequisitions as $requisition)
                                    <div class="list-group-item">
                                        <div class="d-flex w-100 justify-content-between">
                                            <h6 class="mb-1">{{ $requisition->job_title }}</h6>
                                            <small class="text-muted">{{ $requisition->created_at->diffForHumans() }}</small>
                                        </div>
                                        <p class="mb-1">{{ $requisition->department }} - {{ $requisition->location }}</p>
                                        <small class="text-muted">Status: {{ ucfirst($requisition->status) }}</small>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-muted">No recent job requisitions.</p>
                        @endif
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Upcoming Interviews</h5>
                    </div>
                    <div class="card-body">
                        @if($upcomingInterviews->count() > 0)
                            <div class="list-group list-group-flush">
                                @foreach($upcomingInterviews as $interview)
                                    <div class="list-group-item">
                                        <div class="d-flex w-100 justify-content-between">
                                            <h6 class="mb-1">{{ $interview->candidate->full_name }}</h6>
                                            <small class="text-muted">{{ $interview->scheduled_at->format('M d, H:i') }}</small>
                                        </div>
                                        <p class="mb-1">{{ $interview->round->round_name }}</p>
                                        <small class="text-muted">{{ $interview->interview_type }}</small>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-muted">No upcoming interviews.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endsection
@endsection