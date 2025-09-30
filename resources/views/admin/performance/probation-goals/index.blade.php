@extends('layouts.app')

@section('title', 'Probation Goal Setting - Admin')

@section('content')
    <!-- Enhanced Header with Breadcrumb -->
    <div class="row mb-5">
        <div class="col-md-8">
            <nav aria-label="breadcrumb" class="mb-3">
                <ol class="breadcrumb bg-transparent p-0">
                    <li class="breadcrumb-item"><a href="{{ route('admin.performance-monitoring.index') }}" class="text-muted">Performance</a></li>
                    <li class="breadcrumb-item active">Probation Goals</li>
                </ol>
            </nav>
            <h2 class="mb-2">Probation Goal Setting</h2>
            <p class="text-muted mb-0">Step 12: Set and track probation goals for new hires</p>
        </div>
        <div class="col-md-4 text-right">
            <div class="btn-group">
                <button class="btn btn-outline-primary">
                    <i class="fe fe-download"></i> Export
                </button>
                <button class="btn btn-primary">
                    <i class="fe fe-plus"></i> New Goal
                </button>
            </div>
        </div>
    </div>

    <!-- Enhanced Stats with Progress -->
    <div class="row mb-5">
        <div class="col-md-3">
            <div class="card border-left-primary">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-2">Total Employees</div>
                            <div class="h5 mb-2 font-weight-bold text-gray-800">{{ $stats['total_employees'] ?? 0 }}</div>
                            <div class="progress mt-3" style="height: 4px;">
                                <div class="progress-bar bg-primary" style="width: 75%"></div>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fe fe-users fe-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-left-success">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-2">Active Goals</div>
                            <div class="h5 mb-2 font-weight-bold text-gray-800">{{ $stats['active_goals'] ?? 0 }}</div>
                            <div class="progress mt-3" style="height: 4px;">
                                <div class="progress-bar bg-success" style="width: 60%"></div>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fe fe-target fe-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-left-warning">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-2">Completed</div>
                            <div class="h5 mb-2 font-weight-bold text-gray-800">{{ $stats['completed_goals'] ?? 0 }}</div>
                            <div class="progress mt-3" style="height: 4px;">
                                <div class="progress-bar bg-warning" style="width: 85%"></div>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fe fe-check-circle fe-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-left-danger">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col">
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-2">Overdue</div>
                            <div class="h5 mb-2 font-weight-bold text-gray-800">{{ $stats['overdue_goals'] ?? 0 }}</div>
                            <div class="progress mt-3" style="height: 4px;">
                                <div class="progress-bar bg-danger" style="width: 25%"></div>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fe fe-alert-triangle fe-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Enhanced Content Layout -->
    <div class="row">
        <!-- Left Column - Enhanced Goals List -->
        <div class="col-md-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-1">Employee Goals</h5>
                        <small class="text-muted">Manage and track probation goals</small>
                    </div>
                    <div class="btn-group btn-group-sm">
                        <button class="btn btn-outline-primary active">All</button>
                        <button class="btn btn-outline-warning">In Progress</button>
                        <button class="btn btn-outline-success">Completed</button>
                        <button class="btn btn-outline-danger">Overdue</button>
                    </div>
                </div>
                <div class="card-body">
                    @if(isset($probationGoals) && count($probationGoals) > 0)
                        @foreach(array_slice($probationGoals, 0, 8) as $goal)
                            <div class="media mb-4 p-4 border rounded bg-light">
                                <div class="media-body">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div class="flex-grow-1">
                                            <div class="d-flex align-items-center mb-3">
                                                <h6 class="mt-0 mb-0 mr-3">{{ $goal['employee_name'] ?? 'Employee Name' }}</h6>
                                                <span
                                                    class="badge badge-{{ $goal['status'] == 'completed' ? 'success' : ($goal['status'] == 'in_progress' ? 'warning' : ($goal['status'] == 'overdue' ? 'danger' : 'secondary')) }}">
                                                    {{ ucfirst($goal['status'] ?? 'pending') }}
                                                </span>
                                            </div>
                                            <p class="mb-2 font-weight-medium">{{ $goal['goal_title'] ?? 'Goal Title' }}</p>
                                            <div class="d-flex align-items-center text-muted mb-3">
                                                <i class="fe fe-calendar mr-2"></i>
                                                <small>Due: {{ $goal['due_date'] ?? 'TBD' }}</small>
                                                <span class="mx-3">•</span>
                                                <i class="fe fe-clock mr-2"></i>
                                                <small>{{ $goal['days_remaining'] ?? '0' }} days remaining</small>
                                            </div>
                                            <!-- Progress Bar for Goal -->
                                            <div class="progress mt-3 mb-2" style="height: 6px;">
                                                <div class="progress-bar bg-{{ $goal['status'] == 'completed' ? 'success' : ($goal['status'] == 'in_progress' ? 'warning' : 'secondary') }}"
                                                    style="width: {{ $goal['progress'] ?? 0 }}%"></div>
                                            </div>
                                            <small class="text-muted">{{ $goal['progress'] ?? 0 }}% complete</small>
                                        </div>
                                        <div class="text-right ml-4">
                                            <div class="btn-group-vertical btn-group-sm">
                                                <button class="btn btn-outline-primary" title="Edit Goal">
                                                    <i class="fe fe-edit"></i>
                                                </button>
                                                <button class="btn btn-outline-success" title="Mark Complete">
                                                    <i class="fe fe-check"></i>
                                                </button>
                                                <button class="btn btn-outline-info" title="View Details">
                                                    <i class="fe fe-eye"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="text-center py-5">
                            <i class="fe fe-target fe-4x text-muted mb-4"></i>
                            <h5 class="text-muted mb-3">No probation goals found</h5>
                            <p class="text-muted mb-4">Create your first probation goal to get started</p>
                            <button class="btn btn-primary">
                                <i class="fe fe-plus"></i> Create First Goal
                            </button>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Right Column - Enhanced Sidebar -->
        <div class="col-md-4">
            <!-- Goal Templates with Categories -->
            <div class="card mb-5">
                <div class="card-header">
                    <h6 class="mb-0">
                        <i class="fe fe-file-text mr-2"></i>Goal Templates
                    </h6>
                </div>
                <div class="card-body">
                    <div class="text-center py-4">
                        <i class="fe fe-file-text fe-3x text-muted mb-3"></i>
                        <h6 class="text-muted mb-2">No templates available</h6>
                        <p class="text-muted mb-3">Create goal templates to streamline probation goal setting</p>
                        <button class="btn btn-outline-primary btn-sm">
                            <i class="fe fe-plus mr-2"></i>Create Template
                        </button>
                    </div>
                </div>
            </div>

            <!-- Quick Actions with Icons -->
            <div class="card mb-5">
                <div class="card-header">
                    <h6 class="mb-0">
                        <i class="fe fe-zap mr-2"></i>Quick Actions
                    </h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-3">
                        <button class="btn btn-outline-primary btn-sm">
                            <i class="fe fe-plus mr-2"></i>Create Goal
                        </button>
                        <button class="btn btn-outline-success btn-sm">
                            <i class="fe fe-download mr-2"></i>Export Goals
                        </button>
                        <button class="btn btn-outline-warning btn-sm">
                            <i class="fe fe-bell mr-2"></i>Send Reminders
                        </button>
                        <button class="btn btn-outline-info btn-sm">
                            <i class="fe fe-bar-chart-2 mr-2"></i>View Reports
                        </button>
                        <button class="btn btn-outline-secondary btn-sm">
                            <i class="fe fe-settings mr-2"></i>Settings
                        </button>
                    </div>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0">
                        <i class="fe fe-activity mr-2"></i>Recent Activity
                    </h6>
                </div>
                <div class="card-body">
                    <div class="timeline">
                        <div class="timeline-item mb-3">
                            <div class="timeline-marker bg-success"></div>
                            <div class="timeline-content">
                                <small class="text-muted">2 hours ago</small>
                                <p class="mb-0">John Doe completed "Core Training"</p>
                            </div>
                        </div>
                        <div class="timeline-item mb-3">
                            <div class="timeline-marker bg-warning"></div>
                            <div class="timeline-content">
                                <small class="text-muted">4 hours ago</small>
                                <p class="mb-0">New goal assigned to Jane Smith</p>
                            </div>
                        </div>
                        <div class="timeline-item mb-3">
                            <div class="timeline-marker bg-info"></div>
                            <div class="timeline-content">
                                <small class="text-muted">1 day ago</small>
                                <p class="mb-0">Goal template "Technical Skills" created</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .timeline {
            position: relative;
            padding-left: 20px;
        }

        .timeline-item {
            position: relative;
            margin-bottom: 1.5rem;
        }

        .timeline-marker {
            position: absolute;
            left: -25px;
            top: 0;
            width: 10px;
            height: 10px;
            border-radius: 50%;
        }

        .timeline-content {
            padding-left: 10px;
        }

        .border-left-primary {
            border-left: 4px solid #007bff !important;
        }

        .border-left-success {
            border-left: 4px solid #28a745 !important;
        }

        .border-left-warning {
            border-left: 4px solid #ffc107 !important;
        }

        .border-left-danger {
            border-left: 4px solid #dc3545 !important;
        }
    </style>
@endsection