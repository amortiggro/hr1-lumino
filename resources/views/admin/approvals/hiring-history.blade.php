@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h2 class="page-title mb-1">Hiring Decision History</h2>
                        <p class="text-muted mb-0">Track all hiring decisions made for applicants who passed interviews</p>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.approvals.index') }}" class="btn btn-outline-secondary">
                            <i class="fe fe-arrow-left me-2"></i>Back to Approvals
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-primary shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Decisions</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $hiringStats['total_decisions'] }}
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fe fe-clipboard fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-success shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Hired</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $hiringStats['hired'] }}</div>
                            </div>
                            <div class="col-auto">
                                <i class="fe fe-check-circle fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-danger shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Not Hired</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $hiringStats['not_hired'] }}</div>
                            </div>
                            <div class="col-auto">
                                <i class="fe fe-x-circle fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-warning shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Hiring Rate</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $hiringStats['hiring_rate'] }}%</div>
                            </div>
                            <div class="col-auto">
                                <i class="fe fe-trending-up fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Hiring History Table -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Hiring Decision History</h6>
            </div>
            <div class="card-body">
                @if($hiringHistory->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-bordered" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>Applicant</th>
                                    <th>Position</th>
                                    <th>Interview Date</th>
                                    <th>Decision</th>
                                    <th>Decision Date</th>
                                    <th>Decision By</th>
                                    <th>Notes</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($hiringHistory as $approval)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="avatar avatar-sm me-3">
                                                    <div class="avatar-title bg-primary rounded-circle">
                                                        {{ substr($approval->applicant->first_name ?? 'A', 0, 1) }}{{ substr($approval->applicant->last_name ?? 'P', 0, 1) }}
                                                    </div>
                                                </div>
                                                <div>
                                                    <div class="fw-bold">{{ $approval->applicant->first_name ?? 'N/A' }}
                                                        {{ $approval->applicant->last_name ?? 'N/A' }}</div>
                                                    <div class="text-muted small">{{ $approval->applicant->email ?? 'N/A' }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span
                                                class="badge bg-secondary">{{ $approval->applicant->current_position ?? 'N/A' }}</span>
                                        </td>
                                        <td>
                                            @if($approval->interview)
                                                {{ $approval->interview->scheduled_at ? \Carbon\Carbon::parse($approval->interview->scheduled_at)->format('M d, Y') : 'N/A' }}
                                            @else
                                                N/A
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $approval->hiring_decision_color }}">
                                                {{ $approval->hiring_decision_label }}
                                            </span>
                                        </td>
                                        <td>
                                            {{ $approval->decision_date ? $approval->decision_date->format('M d, Y') : 'N/A' }}
                                        </td>
                                        <td>
                                            {{ $approval->decisionBy->name ?? 'N/A' }}
                                        </td>
                                        <td>
                                            @if($approval->hiring_notes)
                                                <span class="text-truncate d-inline-block" style="max-width: 200px;"
                                                    title="{{ $approval->hiring_notes }}">
                                                    {{ Str::limit($approval->hiring_notes, 50) }}
                                                </span>
                                            @else
                                                <span class="text-muted">No notes</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('admin.approvals.show', $approval) }}"
                                                    class="btn btn-sm btn-outline-primary">
                                                    <i class="fe fe-eye"></i>
                                                </a>
                                                @if($approval->isHired())
                                                    <span class="btn btn-sm btn-success disabled">
                                                        <i class="fe fe-check"></i>
                                                    </span>
                                                @elseif($approval->isNotHired())
                                                    <span class="btn btn-sm btn-danger disabled">
                                                        <i class="fe fe-x"></i>
                                                    </span>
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
                        <i class="fe fe-inbox fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">No Hiring Decisions Yet</h5>
                        <p class="text-muted">Hiring decisions will appear here once you start processing applications.</p>
                        <a href="{{ route('admin.approvals.create') }}" class="btn btn-primary">
                            <i class="fe fe-plus me-2"></i>Create First Approval
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <style>
        .avatar {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 14px;
        }

        .avatar-sm {
            width: 32px;
            height: 32px;
            font-size: 12px;
        }
    </style>

@endsection
@section('content')
    <div class="container-fluid">
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h2 class="page-title mb-1">Hiring Decision History</h2>
                        <p class="text-muted mb-0">Track all hiring decisions made for applicants who passed interviews</p>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.approvals.index') }}" class="btn btn-outline-secondary">
                            <i class="fe fe-arrow-left me-2"></i>Back to Approvals
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-primary shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Decisions</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $hiringStats['total_decisions'] }}
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fe fe-clipboard fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-success shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Hired</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $hiringStats['hired'] }}</div>
                            </div>
                            <div class="col-auto">
                                <i class="fe fe-check-circle fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-danger shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Not Hired</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $hiringStats['not_hired'] }}</div>
                            </div>
                            <div class="col-auto">
                                <i class="fe fe-x-circle fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-warning shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Hiring Rate</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $hiringStats['hiring_rate'] }}%</div>
                            </div>
                            <div class="col-auto">
                                <i class="fe fe-trending-up fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Hiring History Table -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Hiring Decision History</h6>
            </div>
            <div class="card-body">
                @if($hiringHistory->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-bordered" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>Applicant</th>
                                    <th>Position</th>
                                    <th>Interview Date</th>
                                    <th>Decision</th>
                                    <th>Decision Date</th>
                                    <th>Decision By</th>
                                    <th>Notes</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($hiringHistory as $approval)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="avatar avatar-sm me-3">
                                                    <div class="avatar-title bg-primary rounded-circle">
                                                        {{ substr($approval->applicant->first_name ?? 'A', 0, 1) }}{{ substr($approval->applicant->last_name ?? 'P', 0, 1) }}
                                                    </div>
                                                </div>
                                                <div>
                                                    <div class="fw-bold">{{ $approval->applicant->first_name ?? 'N/A' }}
                                                        {{ $approval->applicant->last_name ?? 'N/A' }}</div>
                                                    <div class="text-muted small">{{ $approval->applicant->email ?? 'N/A' }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span
                                                class="badge bg-secondary">{{ $approval->applicant->current_position ?? 'N/A' }}</span>
                                        </td>
                                        <td>
                                            @if($approval->interview)
                                                {{ $approval->interview->scheduled_at ? \Carbon\Carbon::parse($approval->interview->scheduled_at)->format('M d, Y') : 'N/A' }}
                                            @else
                                                N/A
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $approval->hiring_decision_color }}">
                                                {{ $approval->hiring_decision_label }}
                                            </span>
                                        </td>
                                        <td>
                                            {{ $approval->decision_date ? $approval->decision_date->format('M d, Y') : 'N/A' }}
                                        </td>
                                        <td>
                                            {{ $approval->decisionBy->name ?? 'N/A' }}
                                        </td>
                                        <td>
                                            @if($approval->hiring_notes)
                                                <span class="text-truncate d-inline-block" style="max-width: 200px;"
                                                    title="{{ $approval->hiring_notes }}">
                                                    {{ Str::limit($approval->hiring_notes, 50) }}
                                                </span>
                                            @else
                                                <span class="text-muted">No notes</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('admin.approvals.show', $approval) }}"
                                                    class="btn btn-sm btn-outline-primary">
                                                    <i class="fe fe-eye"></i>
                                                </a>
                                                @if($approval->isHired())
                                                    <span class="btn btn-sm btn-success disabled">
                                                        <i class="fe fe-check"></i>
                                                    </span>
                                                @elseif($approval->isNotHired())
                                                    <span class="btn btn-sm btn-danger disabled">
                                                        <i class="fe fe-x"></i>
                                                    </span>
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
                        <i class="fe fe-inbox fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">No Hiring Decisions Yet</h5>
                        <p class="text-muted">Hiring decisions will appear here once you start processing applications.</p>
                        <a href="{{ route('admin.approvals.create') }}" class="btn btn-primary">
                            <i class="fe fe-plus me-2"></i>Create First Approval
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <style>
        .avatar {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 14px;
        }

        .avatar-sm {
            width: 32px;
            height: 32px;
            font-size: 12px;
        }
    </style>

@endsection