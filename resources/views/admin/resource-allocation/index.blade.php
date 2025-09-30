@extends('layouts.app')

@section('title', 'Resource Allocation - Admin')

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Resource Allocation Management</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <div class="btn-group mr-2">
                <a href="{{ route('admin.resource-allocation.pending') }}" class="btn btn-sm btn-outline-warning">
                    <i class="fe fe-clock"></i> Pending Allocations
                </a>
                <a href="{{ route('admin.resource-allocation.auto-allocate') }}" class="btn btn-sm btn-outline-primary">
                    <i class="fe fe-zap"></i> Auto Allocate
                </a>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-2">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Applications</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['total_applications'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fe fe-file-text fe-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Pending Allocation</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['pending_allocation'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fe fe-clock fe-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Allocated</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['allocated'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fe fe-users fe-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Active Recruiters</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['active_recruiters'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fe fe-user-check fe-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card border-left-secondary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-secondary text-uppercase mb-1">Departments</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['departments'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fe fe-briefcase fe-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Completed</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['completed'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fe fe-check-circle fe-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Quick Actions</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <a href="{{ route('admin.resource-allocation.pending') }}"
                                class="btn btn-outline-warning btn-block">
                                <i class="fe fe-clock"></i> View Pending
                            </a>
                        </div>
                        <div class="col-md-6 mb-3">
                            <a href="{{ route('admin.resource-allocation.recruiter-workload') }}"
                                class="btn btn-outline-info btn-block">
                                <i class="fe fe-users"></i> Recruiter Workload
                            </a>
                        </div>
                        <div class="col-md-6 mb-3">
                            <a href="{{ route('admin.resource-allocation.department-workload') }}"
                                class="btn btn-outline-secondary btn-block">
                                <i class="fe fe-briefcase"></i> Department Workload
                            </a>
                        </div>
                        <div class="col-md-6 mb-3">
                            <a href="{{ route('admin.resource-allocation.history') }}"
                                class="btn btn-outline-primary btn-block">
                                <i class="fe fe-history"></i> Allocation History
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">System Actions</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.resource-allocation.auto-allocate') }}" class="mb-3">
                        @csrf
                        <button type="submit" class="btn btn-primary btn-block">
                            <i class="fe fe-zap"></i> Auto Allocate Pending Applications
                        </button>
                    </form>
                    <p class="text-muted small">Automatically assign pending applications to available recruiters based on
                        workload and skills.</p>

                    <a href="{{ route('admin.resource-allocation.statistics') }}" class="btn btn-info btn-block">
                        <i class="fe fe-bar-chart-2"></i> View Statistics
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Allocations -->
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Recent Allocations</h5>
                </div>
                <div class="card-body">
                    @if($recentAllocations->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-striped table-sm">
                                <thead>
                                    <tr>
                                        <th>Application</th>
                                        <th>Candidate</th>
                                        <th>Assigned To</th>
                                        <th>Type</th>
                                        <th>Status</th>
                                        <th>Date</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentAllocations as $allocation)
                                        <tr>
                                            <td>{{ $allocation->application->application_number }}</td>
                                            <td>{{ $allocation->application->full_name }}</td>
                                            <td>
                                                @if($allocation->recruiter)
                                                    <span class="badge badge-info">{{ $allocation->recruiter->full_name }}</span>
                                                @elseif($allocation->department)
                                                    <span class="badge badge-secondary">{{ $allocation->department->name }}</span>
                                                @else
                                                    <span class="badge badge-warning">Unassigned</span>
                                                @endif
                                            </td>
                                            <td>
                                                <span
                                                    class="badge badge-{{ $allocation->allocation_type == 'recruiter' ? 'info' : 'secondary' }}">
                                                    {{ ucfirst($allocation->allocation_type) }}
                                                </span>
                                            </td>
                                            <td>
                                                @if($allocation->status == 'active')
                                                    <span class="badge badge-success">Active</span>
                                                @elseif($allocation->status == 'completed')
                                                    <span class="badge badge-primary">Completed</span>
                                                @elseif($allocation->status == 'reassigned')
                                                    <span class="badge badge-warning">Reassigned</span>
                                                @endif
                                            </td>
                                            <td>{{ $allocation->allocated_at->format('M d, Y') }}</td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <a href="{{ route('admin.applications.show', $allocation->application) }}"
                                                        class="btn btn-sm btn-outline-primary">
                                                        <i class="fe fe-eye"></i>
                                                    </a>
                                                    @if($allocation->status == 'active')
                                                        <form method="POST"
                                                            action="{{ route('admin.resource-allocation.complete', $allocation) }}"
                                                            style="display: inline;">
                                                            @csrf
                                                            <button type="submit" class="btn btn-sm btn-outline-success"
                                                                title="Mark Complete">
                                                                <i class="fe fe-check"></i>
                                                            </button>
                                                        </form>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fe fe-users fe-3x text-muted"></i>
                            <h5 class="mt-3">No allocations found</h5>
                            <p class="text-muted">No recent allocations to display.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Recruiter Workload</h5>
                </div>
                <div class="card-body">
                    @if($recruiterStats->count() > 0)
                        <div class="list-group list-group-flush">
                            @foreach($recruiterStats->take(5) as $recruiter)
                                <div class="list-group-item d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="mb-1">{{ $recruiter->full_name }}</h6>
                                        <small class="text-muted">{{ $recruiter->allocations_count }} active applications</small>
                                    </div>
                                    <span
                                        class="badge badge-{{ $recruiter->allocations_count > 10 ? 'danger' : ($recruiter->allocations_count > 5 ? 'warning' : 'success') }} badge-pill">
                                        {{ $recruiter->allocations_count }}/{{ $recruiter->max_applications }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                        @if($recruiterStats->count() > 5)
                            <div class="text-center mt-3">
                                <a href="{{ route('admin.resource-allocation.recruiter-workload') }}"
                                    class="btn btn-sm btn-outline-primary">
                                    View All Recruiters
                                </a>
                            </div>
                        @endif
                    @else
                        <div class="text-center py-4">
                            <i class="fe fe-users fe-3x text-muted"></i>
                            <h5 class="mt-3">No recruiters found</h5>
                            <p class="text-muted">No recruiter workload data available.</p>
                        </div>
                    @endif
                </div>
            </div>

            <div class="card mt-3">
                <div class="card-header">
                    <h5 class="mb-0">Department Workload</h5>
                </div>
                <div class="card-body">
                    @if($departmentStats->count() > 0)
                        <div class="list-group list-group-flush">
                            @foreach($departmentStats->take(5) as $department)
                                <div class="list-group-item d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="mb-1">{{ $department->name }}</h6>
                                        <small class="text-muted">{{ $department->allocations_count }} active applications</small>
                                    </div>
                                    <span
                                        class="badge badge-{{ $department->allocations_count > 20 ? 'danger' : ($department->allocations_count > 10 ? 'warning' : 'success') }} badge-pill">
                                        {{ $department->allocations_count }}/{{ $department->max_applications }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                        @if($departmentStats->count() > 5)
                            <div class="text-center mt-3">
                                <a href="{{ route('admin.resource-allocation.department-workload') }}"
                                    class="btn btn-sm btn-outline-primary">
                                    View All Departments
                                </a>
                            </div>
                        @endif
                    @else
                        <div class="text-center py-4">
                            <i class="fe fe-briefcase fe-3x text-muted"></i>
                            <h5 class="mt-3">No departments found</h5>
                            <p class="text-muted">No department workload data available.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection



