@extends('layouts.hr-staff')

@section('title', 'Pre-Boarding Assistance')

@section('content')
    <div class="row justify-content-center">
        <div class="col-12">
            <!-- Page Header -->
            <div class="page-header">
                <div class="row align-items-center">
                    <div class="col">
                        <h3 class="page-title">
                            <i class="fe fe-check-circle mr-2"></i>Pre-Boarding Assistance
                        </h3>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('hr-staff.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item active">Pre-Boarding Assistance</li>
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
                                    <i class="fe fe-users text-white"></i>
                                </div>
                                <div class="ml-3">
                                    <h6 class="mb-0">{{ $stats['total_preboarding'] ?? 0 }}</h6>
                                    <small class="text-muted">Total Pre-Boarding</small>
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
                                    <h6 class="mb-0">{{ $stats['pending_verification'] ?? 0 }}</h6>
                                    <small class="text-muted">Pending Verification</small>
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
                                    <h6 class="mb-0">{{ $stats['completed_today'] ?? 0 }}</h6>
                                    <small class="text-muted">Completed Today</small>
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
                                    <h6 class="mb-0">{{ $stats['flagged_issues'] ?? 0 }}</h6>
                                    <small class="text-muted">Flagged Issues</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Applications Table -->
            <div class="row mt-4">
                <div class="col-12">
                    <div class="card shadow border-0">
                        <div class="card-header">
                            <h4 class="card-title mb-0">
                                <i class="fe fe-list mr-2"></i>Pre-Boarding Applications
                            </h4>
                        </div>
                        <div class="card-body">
                            @if($applications->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>Applicant</th>
                                                <th>Position</th>
                                                <th>Approved Date</th>
                                                <th>Status</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($applications as $application)
                                                <tr>
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            <div class="avatar avatar-sm mr-3">
                                                                <img src="{{ asset('assets/avatars/face-1.jpg') }}" alt="Avatar"
                                                                    class="avatar-img rounded-circle">
                                                            </div>
                                                            <div>
                                                                <h6 class="mb-0">{{ $application->applicant->name ?? 'N/A' }}</h6>
                                                                <small
                                                                    class="text-muted">{{ $application->applicant->email ?? 'N/A' }}</small>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span
                                                            class="badge badge-light">{{ $application->job->title ?? 'N/A' }}</span>
                                                    </td>
                                                    <td>
                                                        <div>
                                                            <strong>{{ $application->updated_at ? $application->updated_at->format('M d, Y') : 'N/A' }}</strong>
                                                            <br>
                                                            <small
                                                                class="text-muted">{{ $application->updated_at ? $application->updated_at->format('h:i A') : 'N/A' }}</small>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span class="badge badge-success">Approved</span>
                                                    </td>
                                                    <td>
                                                        <a href="{{ route('hr-staff.pre-boarding-assistance.show', $application) }}"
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
                                    {{ $applications->links() }}
                                </div>
                            @else
                                <div class="text-center py-4">
                                    <div class="mb-3">
                                        <i class="fe fe-check-circle text-muted" style="font-size: 3rem;"></i>
                                    </div>
                                    <h5 class="text-muted">No Pre-Boarding Applications Found</h5>
                                    <p class="text-muted">There are no approved applications in pre-boarding status at the
                                        moment.</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection







