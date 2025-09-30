@extends('layouts.app')

@section('title', 'Early Performance Monitoring - Admin')

@section('content')
    <!-- Simple Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1">Early Performance Monitoring</h2>
        </div>
    </div>

    <!-- Simple Stats -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body text-center">
                    <h3>{{ $stats['total_employees'] ?? 0 }}</h3>
                    <small>Total Employees</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body text-center">
                    <h3>{{ $stats['meeting_targets'] ?? 0 }}</h3>
                    <small>Meeting Targets</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body text-center">
                    <h3>{{ $stats['needs_improvement'] ?? 0 }}</h3>
                    <small>Needs Improvement</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body text-center">
                    <h3>{{ $stats['under_review'] ?? 0 }}</h3>
                    <small>Under Review</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Employee Performance Status</h5>
        </div>
        <div class="card-body">
            @if(isset($employees) && $employees->count() > 0)
                <div class="list-group">
                    @foreach($employees->take(10) as $employee)
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-1">{{ $employee->first_name ?? 'John' }} {{ $employee->last_name ?? 'Doe' }}</h6>
                                <small class="text-muted">{{ $employee->position ?? 'Position' }} •
                                    {{ $employee->performance_score ?? 'N/A' }}% performance</small>
                            </div>
                            <div>
                                <span
                                    class="badge badge-{{ $employee->performance_score >= 80 ? 'success' : ($employee->performance_score >= 60 ? 'warning' : 'danger') }} mr-2">
                                    {{ $employee->performance_score >= 80 ? 'Excellent' : ($employee->performance_score >= 60 ? 'Good' : 'Needs Help') }}
                                </span>
                                <button class="btn btn-sm btn-primary">View Details</button>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-muted text-center">No employees found</p>
            @endif
        </div>
    </div>

    <!-- Performance Metrics -->
    <div class="card mt-4">
        <div class="card-header">
            <h5 class="mb-0">Performance Metrics</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-4">
                    <div class="text-center">
                        <h4 class="text-success">85%</h4>
                        <small>Task Completion</small>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="text-center">
                        <h4 class="text-warning">72%</h4>
                        <small>Quality Score</small>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="text-center">
                        <h4 class="text-info">78%</h4>
                        <small>Team Collaboration</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

