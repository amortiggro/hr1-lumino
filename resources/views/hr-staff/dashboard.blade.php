@extends('layouts.hr-staff')

@section('title', 'HR Staff Dashboard')

@section('content')
    <x-page-header title="HR Staff Dashboard" subtitle="Welcome back, {{ Auth::user()->name }}!" :breadcrumb="[['title' => 'Dashboard', 'url' => route('hr-staff.dashboard')]]" />

    <div class="row">
        <x-stat-card title="Pending Screenings" value="{{ $stats['pending_screenings'] ?? 0 }}" icon="fe-clipboard"
            color="primary" />

        <x-stat-card title="Screened Today" value="{{ $stats['screened_today'] ?? 0 }}" icon="fe-check-circle"
            color="success" />
        <div class="col-lg-3 col-md-6">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="mb-0">{{ $stats['interviews_today'] ?? 0 }}</h4>
                            <p class="mb-0">Interviews Today</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fe fe-calendar fe-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="mb-0">{{ $stats['pending_requests'] ?? 0 }}</h4>
                            <p class="mb-0">Pending Requests</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fe fe-file-text fe-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activities -->
    <div class="row">
        <!-- Recent Screenings -->
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fe fe-clipboard mr-2"></i>Recent Screenings
                    </h5>
                </div>
                <div class="card-body">
                    @if(isset($recentScreenings) && $recentScreenings->count() > 0)
                        <div class="list-group list-group-flush">
                            @foreach($recentScreenings as $screening)
                                <div class="list-group-item px-0">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="mb-1">{{ $screening->application->applicant->name ?? 'N/A' }}</h6>
                                            <small class="text-muted">{{ $screening->application->job->title ?? 'N/A' }}</small>
                                        </div>
                                        <div class="text-right">
                                            <span
                                                class="badge badge-{{ $screening->status === 'pass' ? 'success' : ($screening->status === 'fail' ? 'danger' : 'warning') }}">
                                                {{ ucfirst($screening->status) }}
                                            </span>
                                            <br>
                                            <small class="text-muted">{{ $screening->screened_at->format('M d, Y') }}</small>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-3">
                            <i class="fe fe-clipboard text-muted fe-2x mb-2"></i>
                            <p class="text-muted">No recent screenings</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Recent Interviews -->
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fe fe-calendar mr-2"></i>Recent Interviews
                    </h5>
                </div>
                <div class="card-body">
                    @if(isset($recentInterviews) && $recentInterviews->count() > 0)
                        <div class="list-group list-group-flush">
                            @foreach($recentInterviews as $interview)
                                <div class="list-group-item px-0">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="mb-1">{{ $interview->application->applicant->name ?? 'N/A' }}</h6>
                                            <small class="text-muted">{{ $interview->application->job->title ?? 'N/A' }}</small>
                                        </div>
                                        <div class="text-right">
                                            <span
                                                class="badge badge-{{ $interview->status === 'completed' ? 'success' : ($interview->status === 'scheduled' ? 'info' : 'warning') }}">
                                                {{ ucfirst($interview->status) }}
                                            </span>
                                            <br>
                                            <small class="text-muted">{{ $interview->scheduled_at->format('M d, Y') }}</small>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-3">
                            <i class="fe fe-calendar text-muted fe-2x mb-2"></i>
                            <p class="text-muted">No recent interviews</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Quick Actions</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <a href="{{ route('hr-staff.application-intake.index') }}"
                                class="btn btn-outline-primary btn-block mb-2">
                                <i class="fe fe-users mr-2"></i>Application Intake
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="{{ route('hr-staff.screening.index') }}"
                                class="btn btn-outline-success btn-block mb-2">
                                <i class="fe fe-check-circle mr-2"></i>Screening & Review
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="{{ route('hr-staff.interview-support.index') }}"
                                class="btn btn-outline-info btn-block mb-2">
                                <i class="fe fe-calendar mr-2"></i>Interview Support
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="{{ route('hr-staff.job-requisition.index') }}"
                                class="btn btn-outline-warning btn-block mb-2">
                                <i class="fe fe-briefcase mr-2"></i>Job Requisition
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
@endsection

@section('scripts')
    <script>
        $(document).ready(function () {
            // Dashboard functionality
            console.log('HR Staff Dashboard loaded');
        });
    </script>
@endsection