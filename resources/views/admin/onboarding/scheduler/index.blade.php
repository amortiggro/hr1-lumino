@extends('layouts.app')

@section('title', 'AI-based Onboarding Scheduler - Admin')

@section('content')
    <!-- Simple Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1">AI-based Onboarding Scheduler</h2>
        </div>
        <div>
            <button class="btn btn-primary">
                <i class="fe fe-plus"></i> Generate Schedule
            </button>
        </div>
    </div>

    <!-- Simple Stats -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body text-center">
                    <h3>{{ $stats['total_schedules'] ?? 0 }}</h3>
                    <small>Total Schedules</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body text-center">
                    <h3>{{ $stats['pending_schedules'] ?? 0 }}</h3>
                    <small>Pending Schedules</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body text-center">
                    <h3>{{ $stats['active_schedules'] ?? 0 }}</h3>
                    <small>Active Schedules</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body text-center">
                    <h3>{{ $stats['ai_generated'] ?? 0 }}</h3>
                    <small>AI Generated</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Onboarding Schedules</h5>
        </div>
        <div class="card-body">
            @if(isset($schedules) && $schedules->count() > 0)
                <div class="list-group">
                    @foreach($schedules->take(10) as $schedule)
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-1">{{ $schedule->employee_name ?? 'Employee Name' }}</h6>
                                <small class="text-muted">{{ $schedule->start_date ?? 'TBD' }} • {{ $schedule->duration ?? '0' }}
                                    days</small>
                            </div>
                            <div>
                                <span
                                    class="badge badge-{{ $schedule->status == 'active' ? 'success' : ($schedule->status == 'pending' ? 'warning' : 'secondary') }} mr-2">
                                    {{ ucfirst($schedule->status ?? 'pending') }}
                                </span>
                                <button class="btn btn-sm btn-primary">View Schedule</button>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-muted text-center">No schedules found</p>
            @endif
        </div>
    </div>

    <!-- Conflicts & Notifications -->
    <div class="card mt-4">
        <div class="card-header">
            <h5 class="mb-0">Conflicts & Notifications</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h6>Detected Conflicts</h6>
                    <div class="list-group">
                        <div class="list-group-item">
                            <strong>Training Room Overlap</strong>
                            <br>
                            <small class="text-muted">Room A - 2:00 PM today</small>
                        </div>
                        <div class="list-group-item">
                            <strong>Instructor Conflict</strong>
                            <br>
                            <small class="text-muted">John Smith - Multiple sessions</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <h6>Recent Notifications</h6>
                    <div class="list-group">
                        <div class="list-group-item">
                            <strong>Schedule Generated</strong>
                            <br>
                            <small class="text-muted">Jane Doe - Orientation schedule created</small>
                        </div>
                        <div class="list-group-item">
                            <strong>Reminder Sent</strong>
                            <br>
                            <small class="text-muted">Mike Johnson - Training starts tomorrow</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection