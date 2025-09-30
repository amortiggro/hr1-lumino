@extends('layouts.hr-staff')

@section('title', 'Orientation & Training Tracking')

@section('content')
    <div class="row justify-content-center">
        <div class="col-12">
            <!-- Page Header -->
            <div class="page-header">
                <div class="row align-items-center">
                    <div class="col">
                        <h3 class="page-title">
                            <i class="fe fe-book mr-2"></i>Orientation & Training Tracking
                        </h3>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('hr-staff.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item active">Orientation & Training Tracking</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Statistics Cards -->
            <div class="row">
                <div class="col-md-3">
                    <div class="card shadow border-0">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="circle circle-sm bg-primary">
                                    <i class="fe fe-book text-white"></i>
                                </div>
                                <div class="ml-3">
                                    <h6 class="mb-0">{{ $stats['total_activities'] ?? 0 }}</h6>
                                    <small class="text-muted">Total Activities</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card shadow border-0">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="circle circle-sm bg-warning">
                                    <i class="fe fe-clock text-white"></i>
                                </div>
                                <div class="ml-3">
                                    <h6 class="mb-0">{{ $stats['ongoing_activities'] ?? 0 }}</h6>
                                    <small class="text-muted">Ongoing</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card shadow border-0">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="circle circle-sm bg-success">
                                    <i class="fe fe-check text-white"></i>
                                </div>
                                <div class="ml-3">
                                    <h6 class="mb-0">{{ $stats['completed_activities'] ?? 0 }}</h6>
                                    <small class="text-muted">Completed</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card shadow border-0">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="circle circle-sm bg-danger">
                                    <i class="fe fe-alert-triangle text-white"></i>
                                </div>
                                <div class="ml-3">
                                    <h6 class="mb-0">{{ $stats['flagged_concerns'] ?? 0 }}</h6>
                                    <small class="text-muted">Flagged Concerns</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Activities Table -->
            <div class="row mt-4">
                <div class="col-12">
                    <div class="card shadow border-0">
                        <div class="card-header">
                            <h4 class="card-title mb-0">
                                <i class="fe fe-list mr-2"></i>Training Activities
                            </h4>
                        </div>
                        <div class="card-body">
                            @if($activities->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>Activity</th>
                                                <th>Participant</th>
                                                <th>Type</th>
                                                <th>Status</th>
                                                <th>Progress</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($activities as $activity)
                                                <tr>
                                                    <td>
                                                        <div>
                                                            <h6 class="mb-0">{{ $activity->activity_name ?? 'N/A' }}</h6>
                                                            <small class="text-muted">{{ $activity->description ?? 'N/A' }}</small>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            <div class="avatar avatar-sm mr-3">
                                                                <img src="{{ asset('assets/avatars/face-1.jpg') }}" alt="Avatar"
                                                                    class="avatar-img rounded-circle">
                                                            </div>
                                                            <div>
                                                                <h6 class="mb-0">{{ $activity->participant_name ?? 'N/A' }}</h6>
                                                                <small
                                                                    class="text-muted">{{ $activity->participant_email ?? 'N/A' }}</small>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span
                                                            class="badge badge-light">{{ $activity->activity_type ?? 'N/A' }}</span>
                                                    </td>
                                                    <td>
                                                        @if($activity->status === 'completed')
                                                            <span class="badge badge-success">Completed</span>
                                                        @elseif($activity->status === 'ongoing')
                                                            <span class="badge badge-warning">Ongoing</span>
                                                        @elseif($activity->status === 'flagged')
                                                            <span class="badge badge-danger">Flagged</span>
                                                        @else
                                                            <span class="badge badge-secondary">{{ ucfirst($activity->status) }}</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            <div class="progress flex-grow-1 mr-2" style="height: 6px;">
                                                                <div class="progress-bar bg-{{ $activity->progress >= 80 ? 'success' : ($activity->progress >= 50 ? 'warning' : 'danger') }}"
                                                                    style="width: {{ $activity->progress }}%"></div>
                                                            </div>
                                                            <span
                                                                class="badge badge-{{ $activity->progress >= 80 ? 'success' : ($activity->progress >= 50 ? 'warning' : 'danger') }}">
                                                                {{ $activity->progress }}%
                                                            </span>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <a href="{{ route('hr-staff.orientation-tracking.show', $activity) }}"
                                                            class="btn btn-sm btn-outline-primary">
                                                            <i class="fe fe-eye"></i> View
                                                        </a>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>

                                <!-- Pagination -->
                                <div class="d-flex justify-content-center">
                                    {{ $activities->links() }}
                                </div>
                            @else
                                <div class="text-center py-4">
                                    <div class="mb-3">
                                        <i class="fe fe-book text-muted" style="font-size: 3rem;"></i>
                                    </div>
                                    <h5 class="text-muted">No Training Activities Found</h5>
                                    <p class="text-muted">There are no training activities in the system at the moment.</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection







