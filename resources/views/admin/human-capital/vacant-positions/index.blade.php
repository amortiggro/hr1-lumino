@extends('layouts.app')

@section('title', 'Vacant Positions - HR3 Integration')

@section('content')
    <!-- HR1 Step 1: The HR1 module looks at the vacant position from Core Human Capital (HR3) -->
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Vacant Positions (HR3 Integration)</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <button type="button" class="btn btn-primary" onclick="createJobRequisition()">
                <i class="fe fe-plus"></i> Create Job Requisition
            </button>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card border-primary">
                <div class="card-body text-center">
                    <h4 class="text-primary">{{ $totalVacant }}</h4>
                    <small class="text-muted">Total Vacant</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-danger">
                <div class="card-body text-center">
                    <h4 class="text-danger">{{ $urgentPositions }}</h4>
                    <small class="text-muted">Urgent Positions</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-info">
                <div class="card-body text-center">
                    <h4 class="text-info">{{ $recentlyAdded }}</h4>
                    <small class="text-muted">Recently Added</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-success">
                <div class="card-body text-center">
                    <h4 class="text-success">{{ $filledThisMonth }}</h4>
                    <small class="text-muted">Filled This Month</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Vacant Positions Overview -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">
                <i class="fe fe-briefcase"></i> Vacant Positions Overview
            </h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Position Title</th>
                            <th>Department</th>
                            <th>Location</th>
                            <th>Experience Level</th>
                            <th>Salary Range</th>
                            <th>Priority</th>
                            <th>Vacant Since</th>
                            <th>Applications</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($vacantPositions as $position)
                            <tr>
                                <td>
                                    <strong>{{ $position['position_title'] }}</strong><br>
                                    <small class="text-muted">{{ $position['employment_type'] }}</small>
                                </td>
                                <td>{{ $position['department'] }}</td>
                                <td>{{ $position['location'] }}</td>
                                <td>{{ $position['experience_level'] }}</td>
                                <td>{{ $position['salary_range'] }}</td>
                                <td>
                                    @if($position['priority'] == 'high')
                                        <span class="badge badge-danger">High</span>
                                    @elseif($position['priority'] == 'medium')
                                        <span class="badge badge-warning">Medium</span>
                                    @else
                                        <span class="badge badge-info">Low</span>
                                    @endif
                                </td>
                                <td>
                                    {{ $position['vacant_since'] }}<br>
                                    <small class="text-muted">
                                        @php
                                            $daysVacant = \Carbon\Carbon::parse($position['vacant_since'])->diffInDays(now());
                                        @endphp
                                        {{ $daysVacant }} days
                                    </small>
                                </td>
                                <td>
                                    <span class="badge badge-info">{{ $position['applications_received'] }}</span>
                                </td>
                                <td>
                                    @if($position['status'] == 'active')
                                        <span class="badge badge-success">Active</span>
                                    @else
                                        <span class="badge badge-secondary">{{ ucfirst($position['status']) }}</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('admin.human-capital.vacant-positions.show', $position['id']) }}"
                                            class="btn btn-outline-primary">
                                            <i class="fe fe-eye"></i>
                                        </a>
                                        <button class="btn btn-outline-success"
                                            onclick="createRequisition({{ $position['id'] }})">
                                            <i class="fe fe-file-text"></i>
                                        </button>
                                        <button class="btn btn-outline-info" onclick="viewApplications({{ $position['id'] }})">
                                            <i class="fe fe-users"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- HR1 Process Flow Integration -->
    <div class="card mt-4">
        <div class="card-header">
            <h5 class="mb-0">
                <i class="fe fe-arrow-right"></i> HR1 Process Flow Integration
            </h5>
        </div>
        <div class="card-body">
            <p class="text-muted mb-3">Vacant positions from HR3 flow into the HR1 recruitment process.</p>

            <div class="row">
                <div class="col-md-8">
                    <h6>Process Flow</h6>
                    <div class="timeline">
                        <div class="timeline-item">
                            <div class="timeline-marker bg-primary"></div>
                            <div class="timeline-content">
                                <h6 class="timeline-title">1. Vacant Position Identified (HR3)</h6>
                                <p class="timeline-text">Position becomes vacant and is listed in Core Human Capital system.
                                </p>
                            </div>
                        </div>
                        <div class="timeline-item">
                            <div class="timeline-marker bg-info"></div>
                            <div class="timeline-content">
                                <h6 class="timeline-title">2. Job Requisition Created (HR1)</h6>
                                <p class="timeline-text">HR1 creates job requisition based on vacant position requirements.
                                </p>
                            </div>
                        </div>
                        <div class="timeline-item">
                            <div class="timeline-marker bg-warning"></div>
                            <div class="timeline-content">
                                <h6 class="timeline-title">3. Job Posting Published</h6>
                                <p class="timeline-text">Job posting is created and published to attract candidates.</p>
                            </div>
                        </div>
                        <div class="timeline-item">
                            <div class="timeline-marker bg-success"></div>
                            <div class="timeline-content">
                                <h6 class="timeline-title">4. Applicant Intake Begins</h6>
                                <p class="timeline-text">Applications start coming in through the Applicant Portal.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <h6>Quick Actions</h6>
                    <div class="list-group">
                        <a href="{{ route('admin.job-requisitions.index') }}"
                            class="list-group-item list-group-item-action">
                            <i class="fe fe-file-text"></i> Job Requisitions
                        </a>
                        <a href="{{ route('admin.applications.index') }}" class="list-group-item list-group-item-action">
                            <i class="fe fe-file-text me-2"></i> View Applications
                        </a>
                        <a href="{{ route('admin.candidates.index') }}" class="list-group-item list-group-item-action">
                            <i class="fe fe-users me-2"></i> Manage Candidates
                        </a>
                        <a href="{{ route('admin.compliance.index') }}" class="list-group-item list-group-item-action">
                            <i class="fe fe-shield"></i> Compliance & Screening
                        </a>
                    </div>

                    <h6 class="mt-4">Recent Activity</h6>
                    <div class="list-group">
                        <div class="list-group-item">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <strong>New Vacant Position</strong><br>
                                    <small class="text-muted">Senior Software Engineer</small>
                                </div>
                                <small class="text-muted">2 hours ago</small>
                            </div>
                        </div>
                        <div class="list-group-item">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <strong>Requisition Created</strong><br>
                                    <small class="text-muted">Product Manager position</small>
                                </div>
                                <small class="text-muted">1 day ago</small>
                            </div>
                        </div>
                        <div class="list-group-item">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <strong>Position Filled</strong><br>
                                    <small class="text-muted">UI/UX Designer</small>
                                </div>
                                <small class="text-muted">3 days ago</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Department Breakdown -->
    <div class="card mt-4">
        <div class="card-header">
            <h5 class="mb-0">
                <i class="fe fe-pie-chart"></i> Vacant Positions by Department
            </h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h6>Department Distribution</h6>
                    <div class="list-group">
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            Engineering
                            <span class="badge badge-primary badge-pill">5</span>
                        </div>
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            Product
                            <span class="badge badge-info badge-pill">2</span>
                        </div>
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            Design
                            <span class="badge badge-warning badge-pill">2</span>
                        </div>
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            Marketing
                            <span class="badge badge-success badge-pill">3</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <h6>Priority Distribution</h6>
                    <div class="list-group">
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            High Priority
                            <span class="badge badge-danger badge-pill">{{ $urgentPositions }}</span>
                        </div>
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            Medium Priority
                            <span class="badge badge-warning badge-pill">5</span>
                        </div>
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            Low Priority
                            <span class="badge badge-info badge-pill">3</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        function createJobRequisition() {
            // This would navigate to job requisition creation
            window.location.href = '{{ route("admin.job-requisitions.create") }}';
        }

        function createRequisition(positionId) {
            // This would create a job requisition for the specific position
            window.location.href = '{{ route("admin.job-requisitions.create") }}?position_id=' + positionId;
        }

        function viewApplications(positionId) {
            // This would navigate to applications for this position
            window.location.href = '{{ route("admin.applications.index") }}?position_id=' + positionId;
        }
    </script>

    <style>
        .timeline {
            position: relative;
            padding-left: 30px;
        }

        .timeline-item {
            position: relative;
            margin-bottom: 20px;
        }

        .timeline-marker {
            position: absolute;
            left: -35px;
            top: 5px;
            width: 12px;
            height: 12px;
            border-radius: 50%;
        }

        .timeline-content {
            padding-left: 20px;
            border-left: 2px solid #e9ecef;
            padding-bottom: 20px;
        }

        .timeline-title {
            margin-bottom: 5px;
            font-weight: 600;
        }

        .timeline-text {
            color: #6c757d;
            margin-bottom: 0;
        }
    </style>
@endsection