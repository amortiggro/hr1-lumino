@extends('layouts.app')

@section('title', 'Pre-boarding Tasks - Admin')

@section('content')
    <!-- Simple Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1">Pre-boarding Tasks</h2>
        </div>
    </div>

    <!-- Simple Stats Row -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body text-center">
                    <h3 class="mb-1">{{ $stats['total_new_hires'] ?? 0 }}</h3>
                    <small>Total New Hires</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body text-center">
                    <h3 class="mb-1">{{ $stats['pending_verification'] ?? 0 }}</h3>
                    <small>Pending Verification</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body text-center">
                    <h3 class="mb-1">{{ $stats['completed_tasks'] ?? 0 }}</h3>
                    <small>Completed Tasks</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body text-center">
                    <h3 class="mb-1">{{ $stats['equipment_requests'] ?? 0 }}</h3>
                    <small>Equipment Requests</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Tabs -->
    <div class="card">
        <div class="card-header">
            <ul class="nav nav-tabs card-header-tabs">
                <li class="nav-item">
                    <a class="nav-link active" href="#verification" data-toggle="tab">Document Verification</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#equipment" data-toggle="tab">Equipment Requests</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#actions" data-toggle="tab">Quick Actions</a>
                </li>
            </ul>
        </div>
        <div class="card-body">
            <div class="tab-content">
                <!-- Document Verification Tab -->
                <div class="tab-pane fade show active" id="verification">
                    <div class="row">
                        <div class="col-md-8">
                            <h5>Pending Document Verification</h5>
                            <div class="list-group">
                                @if(isset($newHires) && $newHires->count() > 0)
                                    @foreach($newHires->take(5) as $hire)
                                        <div class="list-group-item d-flex justify-content-between align-items-center">
                                            <div>
                                                <h6 class="mb-1">{{ $hire->first_name ?? 'John' }} {{ $hire->last_name ?? 'Doe' }}
                                                </h6>
                                                <small class="text-muted">{{ $hire->position ?? 'Position' }} •
                                                    {{ $hire->start_date ?? 'TBD' }}</small>
                                            </div>
                                            <div class="d-flex align-items-center">
                                                <span class="badge badge-warning mr-2">Pending</span>
                                                <button class="btn btn-sm btn-success mr-1" title="Verify">
                                                    <i class="fe fe-check"></i>
                                                </button>
                                                <button class="btn btn-sm btn-info" title="View Documents">
                                                    <i class="fe fe-eye"></i>
                                                </button>
                                            </div>
                                        </div>
                                    @endforeach
                                @else
                                    <div class="list-group-item text-center text-muted">No pending verifications</div>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-4">
                            <h5>Verification Overview</h5>
                            <div class="text-center">
                                <div class="mb-3">
                                    <h4 class="text-primary">{{ $stats['total_documents'] ?? 0 }}</h4>
                                    <small>Total Documents</small>
                                </div>
                                <div class="mb-3">
                                    <h4 class="text-success">{{ $stats['verified_documents'] ?? 0 }}</h4>
                                    <small>Verified</small>
                                </div>
                                <div class="mb-3">
                                    <h4 class="text-warning">{{ $stats['pending_verification'] ?? 0 }}</h4>
                                    <small>Pending</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Equipment Requests Tab -->
                <div class="tab-pane fade" id="equipment">
                    <div class="row">
                        <div class="col-md-6">
                            <h5>Equipment Requests</h5>
                            <div class="list-group">
                                @if(isset($equipmentRequests) && $equipmentRequests->count() > 0)
                                    @foreach($equipmentRequests->take(3) as $request)
                                        <div class="list-group-item">
                                            <div class="d-flex justify-content-between">
                                                <strong>{{ $request->employee_name ?? 'Employee Name' }}</strong>
                                                <span
                                                    class="badge badge-{{ $request->status == 'approved' ? 'success' : ($request->status == 'pending' ? 'warning' : 'secondary') }}">
                                                    {{ ucfirst($request->status ?? 'pending') }}
                                                </span>
                                            </div>
                                            <small class="text-muted">{{ $request->equipment_type ?? 'Equipment' }} •
                                                {{ $request->requested_at ?? 'Recently' }}</small>
                                        </div>
                                    @endforeach
                                @else
                                    <div class="list-group-item text-center text-muted">No equipment requests</div>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-6">
                            <h5>Compliance Checks</h5>
                            <div class="list-group">
                                <div class="list-group-item d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="mb-1">Background Check</h6>
                                        <small class="text-muted">Criminal record verification</small>
                                    </div>
                                    <span class="badge badge-success">Complete</span>
                                </div>
                                <div class="list-group-item d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="mb-1">Reference Check</h6>
                                        <small class="text-muted">Professional references</small>
                                    </div>
                                    <span class="badge badge-warning">In Progress</span>
                                </div>
                                <div class="list-group-item d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="mb-1">Drug Test</h6>
                                        <small class="text-muted">Medical screening</small>
                                    </div>
                                    <span class="badge badge-secondary">Pending</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions Tab -->
                <div class="tab-pane fade" id="actions">
                    <div class="row">
                        <div class="col-md-6">
                            <h5>Task Management</h5>
                            <div class="d-grid gap-2">
                                <button class="btn btn-outline-success">
                                    <i class="fe fe-check"></i> Bulk Verify
                                </button>
                                <button class="btn btn-outline-info">
                                    <i class="fe fe-download"></i> Export Checklist
                                </button>
                                <button class="btn btn-outline-warning">
                                    <i class="fe fe-bell"></i> Send Reminders
                                </button>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <h5>Navigation</h5>
                            <div class="d-grid gap-2">
                                <a href="{{ route('admin.approvals.index') }}" class="btn btn-outline-secondary">
                                    <i class="fe fe-check-circle me-2"></i>View Approvals
                                </a>
                                <a href="{{ route('admin.onboarding.scheduler') }}" class="btn btn-outline-secondary">
                                    <i class="fe fe-arrow-right"></i> Next: AI Scheduler
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection