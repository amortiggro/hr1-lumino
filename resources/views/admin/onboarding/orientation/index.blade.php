@extends('layouts.app')

@section('title', 'Orientation & Training Tracking - Admin')

@section('content')
    <!-- Simple Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1">Orientation & Training Tracking</h2>
            <p class="text-muted mb-0">Step 10: Manage orientation sessions and training progress</p>
        </div>
        <div>
            <button class="btn btn-primary">
                <i class="fe fe-plus"></i> New Session
            </button>
        </div>
    </div>

    <!-- Simple Stats Row -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body text-center">
                    <h3 class="mb-1">{{ $stats['total_sessions'] ?? 0 }}</h3>
                    <small>Total Sessions</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body text-center">
                    <h3 class="mb-1">{{ $stats['active_sessions'] ?? 0 }}</h3>
                    <small>Active Sessions</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body text-center">
                    <h3 class="mb-1">{{ $stats['completed_sessions'] ?? 0 }}</h3>
                    <small>Completed</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body text-center">
                    <h3 class="mb-1">{{ $stats['total_participants'] ?? 0 }}</h3>
                    <small>Participants</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Tabs -->
    <div class="card">
        <div class="card-header">
            <ul class="nav nav-tabs card-header-tabs">
                <li class="nav-item">
                    <a class="nav-link active" href="#sessions" data-toggle="tab">Orientation Sessions</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#progress" data-toggle="tab">Training Progress</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#actions" data-toggle="tab">Quick Actions</a>
                </li>
            </ul>
        </div>
        <div class="card-body">
            <div class="tab-content">
                <!-- Orientation Sessions Tab -->
                <div class="tab-pane fade show active" id="sessions">
                    <div class="row">
                        <div class="col-md-8">
                            <h5>Recent Orientation Sessions</h5>
                            <div class="list-group">
                                @if(isset($orientationSessions) && count($orientationSessions) > 0)
                                    @foreach(array_slice($orientationSessions, 0, 5) as $session)
                                        <div class="list-group-item d-flex justify-content-between align-items-center">
                                            <div>
                                                <h6 class="mb-1">{{ $session['title'] ?? 'Orientation Session' }}</h6>
                                                <small class="text-muted">{{ $session['date'] ?? 'TBD' }} •
                                                    {{ $session['participants'] ?? 0 }} participants</small>
                                            </div>
                                            <span
                                                class="badge badge-{{ $session['status'] == 'completed' ? 'success' : ($session['status'] == 'active' ? 'warning' : 'secondary') }}">
                                                {{ ucfirst($session['status'] ?? 'scheduled') }}
                                            </span>
                                        </div>
                                    @endforeach
                                @else
                                    <div class="list-group-item text-center text-muted">No orientation sessions found</div>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-4">
                            <h5>Session Overview</h5>
                            <div class="text-center">
                                <div class="mb-3">
                                    <h4 class="text-primary">{{ $stats['total_sessions'] ?? 0 }}</h4>
                                    <small>Total Sessions</small>
                                </div>
                                <div class="mb-3">
                                    <h4 class="text-success">{{ $stats['completed_sessions'] ?? 0 }}</h4>
                                    <small>Completed</small>
                                </div>
                                <div class="mb-3">
                                    <h4 class="text-warning">{{ $stats['active_sessions'] ?? 0 }}</h4>
                                    <small>In Progress</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Training Progress Tab -->
                <div class="tab-pane fade" id="progress">
                    <div class="row">
                        <div class="col-md-6">
                            <h5>Training Modules</h5>
                            <div class="list-group">
                                <div class="list-group-item d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="mb-1">Company Policies</h6>
                                        <small class="text-muted">Required for all new hires</small>
                                    </div>
                                    <span class="badge badge-success">Completed</span>
                                </div>
                                <div class="list-group-item d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="mb-1">Safety Training</h6>
                                        <small class="text-muted">Workplace safety guidelines</small>
                                    </div>
                                    <span class="badge badge-warning">In Progress</span>
                                </div>
                                <div class="list-group-item d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="mb-1">System Access</h6>
                                        <small class="text-muted">IT systems and tools</small>
                                    </div>
                                    <span class="badge badge-secondary">Pending</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <h5>Participant Progress</h5>
                            <div class="list-group">
                                @if(isset($participants) && count($participants) > 0)
                                    @foreach(array_slice($participants, 0, 3) as $participant)
                                        <div class="list-group-item">
                                            <div class="d-flex justify-content-between">
                                                <strong>{{ $participant['first_name'] ?? 'John' }}
                                                    {{ $participant['last_name'] ?? 'Doe' }}</strong>
                                                <span
                                                    class="badge badge-{{ $participant['progress'] >= 80 ? 'success' : ($participant['progress'] >= 50 ? 'warning' : 'danger') }}">
                                                    {{ $participant['progress'] ?? 0 }}%
                                                </span>
                                            </div>
                                            <div class="progress mt-2" style="height: 5px;">
                                                <div class="progress-bar bg-{{ $participant['progress'] >= 80 ? 'success' : ($participant['progress'] >= 50 ? 'warning' : 'danger') }}"
                                                    style="width: {{ $participant['progress'] ?? 0 }}%"></div>
                                            </div>
                                        </div>
                                    @endforeach
                                @else
                                    <div class="list-group-item text-center text-muted">No participants found</div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions Tab -->
                <div class="tab-pane fade" id="actions">
                    <div class="row">
                        <div class="col-md-6">
                            <h5>Session Management</h5>
                            <div class="d-grid gap-2">
                                <button class="btn btn-outline-primary">
                                    <i class="fe fe-calendar"></i> Schedule New Session
                                </button>
                                <button class="btn btn-outline-success">
                                    <i class="fe fe-users"></i> Add Participants
                                </button>
                                <button class="btn btn-outline-warning">
                                    <i class="fe fe-download"></i> Export Progress Report
                                </button>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <h5>Training Integration</h5>
                            <div class="d-grid gap-2">
                                <a href="{{ route('admin.training-management.training-programs') }}"
                                    class="btn btn-outline-info">
                                    <i class="fe fe-book"></i> View Training Programs
                                </a>
                                <a href="{{ route('admin.probation-goals.index') }}" class="btn btn-outline-secondary">
                                    <i class="fe fe-arrow-right"></i> Next: Probation Goals
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection