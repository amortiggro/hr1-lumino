@extends('layouts.applicant')

@section('title', 'My Applications - HR1 Applicant Portal')

@section('content')
    <!-- Page Title -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('applicant.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active">My Applications</li>
                    </ol>
                </div>
                <h4 class="page-title">My Job Applications</h4>
            </div>
        </div>
    </div>

    <!-- Application Statistics -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col">
                            <h6 class="text-uppercase text-muted mb-1">Total Applications</h6>
                            <h3 class="mb-0">{{ $applications->total() }}</h3>
                        </div>
                        <div class="col-auto">
                            <div class="avatar-sm">
                                <span class="avatar-title bg-primary rounded-circle">
                                    <i class="fe fe-file-text"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col">
                            <h6 class="text-uppercase text-muted mb-1">Pending Review</h6>
                            <h3 class="mb-0">{{ $applications->where('status', 'pending')->count() }}</h3>
                        </div>
                        <div class="col-auto">
                            <div class="avatar-sm">
                                <span class="avatar-title bg-warning rounded-circle">
                                    <i class="fe fe-clock"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col">
                            <h6 class="text-uppercase text-muted mb-1">In Progress</h6>
                            <h3 class="mb-0">{{ $applications->whereIn('status', ['screening', 'interview'])->count() }}
                            </h3>
                        </div>
                        <div class="col-auto">
                            <div class="avatar-sm">
                                <span class="avatar-title bg-info rounded-circle">
                                    <i class="fe fe-activity"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col">
                            <h6 class="text-uppercase text-muted mb-1">Successful</h6>
                            <h3 class="mb-0">{{ $applications->whereIn('status', ['hired', 'approved'])->count() }}</h3>
                        </div>
                        <div class="col-auto">
                            <div class="avatar-sm">
                                <span class="avatar-title bg-success rounded-circle">
                                    <i class="fe fe-check"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Applications List -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">
                        <i class="fe fe-file-text mr-2"></i>Application History
                    </h5>
                    <a href="{{ route('applicant.jobs.index') }}" class="btn btn-primary btn-sm">
                        <i class="fe fe-plus mr-1"></i>Apply for More Jobs
                    </a>
                </div>
                <div class="card-body">
                    @if($applications->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Position</th>
                                        <th>Company</th>
                                        <th>Applied Date</th>
                                        <th>Status</th>
                                        <th>Last Updated</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($applications as $application)
                                        <tr>
                                            <td>
                                                <div>
                                                    <strong>{{ $application->job->title }}</strong>
                                                    <br>
                                                    <small
                                                        class="text-muted">{{ $application->job->department ?? 'General' }}</small>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="text-muted">{{ $application->job->location ?? 'Remote' }}</span>
                                            </td>
                                            <td>
                                                <span class="text-muted">{{ $application->created_at->format('M d, Y') }}</span>
                                            </td>
                                            <td>
                                                @php
                                                    $statusColors = [
                                                        'pending' => 'warning',
                                                        'screening' => 'info',
                                                        'interview' => 'primary',
                                                        'approved' => 'success',
                                                        'denied' => 'danger',
                                                        'hired' => 'success',
                                                        'rejected' => 'danger'
                                                    ];
                                                    $color = $statusColors[$application->status] ?? 'secondary';
                                                @endphp
                                                <span class="badge badge-{{ $color }} status-badge">
                                                    {{ ucfirst(str_replace('_', ' ', $application->status)) }}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="text-muted">{{ $application->updated_at->diffForHumans() }}</span>
                                            </td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <a href="{{ route('applicant.applications.show', $application) }}"
                                                        class="btn btn-sm btn-outline-primary">
                                                        <i class="fe fe-eye mr-1"></i>View
                                                    </a>
                                                    @if($application->status === 'interview')
                                                        <button type="button" class="btn btn-sm btn-outline-success" data-toggle="modal"
                                                            data-target="#interviewModal{{ $application->id }}">
                                                            <i class="fe fe-calendar mr-1"></i>Interview
                                                        </button>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <div class="d-flex justify-content-center mt-4">
                            {{ $applications->links() }}
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fe fe-file-text text-muted" style="font-size: 4rem;"></i>
                            <h4 class="mt-3">No Applications Yet</h4>
                            <p class="text-muted">You haven't applied for any jobs yet. Start your job search to find
                                opportunities that match your skills.</p>
                            <a href="{{ route('applicant.jobs.index') }}" class="btn btn-primary">
                                <i class="fe fe-search mr-1"></i>Browse Jobs
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Application Status Guide -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card border-info">
                <div class="card-body">
                    <h6 class="card-title text-info">
                        <i class="fe fe-info mr-2"></i>Application Status Guide
                    </h6>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <span class="badge badge-warning mr-2">Pending</span>
                                <small class="text-muted">Your application is under review</small>
                            </div>
                            <div class="mb-3">
                                <span class="badge badge-info mr-2">Screening</span>
                                <small class="text-muted">Your application is being screened</small>
                            </div>
                            <div class="mb-3">
                                <span class="badge badge-primary mr-2">Interview</span>
                                <small class="text-muted">You've been invited for an interview</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <span class="badge badge-success mr-2">Approved</span>
                                <small class="text-muted">Your application has been approved</small>
                            </div>
                            <div class="mb-3">
                                <span class="badge badge-success mr-2">Hired</span>
                                <small class="text-muted">Congratulations! You've been hired</small>
                            </div>
                            <div class="mb-3">
                                <span class="badge badge-danger mr-2">Rejected</span>
                                <small class="text-muted">Your application was not selected</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Interview Modals -->
    @foreach($applications->where('status', 'interview') as $application)
        <div class="modal fade" id="interviewModal{{ $application->id }}" tabindex="-1" role="dialog"
            aria-labelledby="interviewModalLabel{{ $application->id }}" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="interviewModalLabel{{ $application->id }}">
                            Interview Details - {{ $application->job->title }}
                        </h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        @if($application->interviews->count() > 0)
                            @foreach($application->interviews as $interview)
                                <div class="card mb-3">
                                    <div class="card-body">
                                        <h6 class="card-title">Interview #{{ $loop->iteration }}</h6>
                                        <p class="text-muted mb-2">
                                            <i class="fe fe-calendar mr-1"></i>
                                            {{ $interview->schedule ? $interview->schedule->format('M d, Y g:i A') : 'TBD' }}
                                        </p>
                                        <p class="text-muted mb-2">
                                            <i class="fe fe-map-pin mr-1"></i>
                                            {{ $interview->location ?? 'To be determined' }}
                                        </p>
                                        @if($interview->notes)
                                            <p class="text-muted mb-0">
                                                <strong>Notes:</strong> {{ $interview->notes }}
                                            </p>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <p class="text-muted">Interview details will be provided soon.</p>
                        @endif
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <a href="{{ route('applicant.applications.show', $application) }}" class="btn btn-primary">
                            View Full Details
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
@endsection

@section('styles')
    <style>
        .status-badge {
            font-size: 0.75rem;
            padding: 0.25rem 0.5rem;
        }

        .table th {
            border-top: none;
            font-weight: 600;
            color: #495057;
        }

        .btn-group .btn {
            margin-right: 0.25rem;
        }

        .btn-group .btn:last-child {
            margin-right: 0;
        }
    </style>
@endsection

@section('scripts')
    <script>
        $(document).ready(function () {
            // Initialize any application-specific functionality
            console.log('Applications page loaded');
        });
    </script>
@endsection