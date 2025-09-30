@extends('layouts.hr-staff')

@section('title', 'Job Requisition & Posting - HR Staff Portal')

@section('content')
    <div class="container-fluid">
        <!-- Page Header -->
        <div class="row mb-3">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <h1 class="h3 mb-0">Job Requisition & Posting</h1>
                    <div>
                        <a href="{{ route('hr-staff.job-requisition.create') }}" class="btn btn-primary">
                            <i class="fe fe-plus"></i> New Requisition Request
                        </a>
                        <a href="{{ route('hr-staff.job-requisition.create-posting') }}" class="btn btn-success">
                            <i class="fe fe-file-text"></i> Create Job Posting
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-lg-3 col-md-6">
                <div class="card bg-primary text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h4 class="mb-0">{{ $stats['my_requests'] }}</h4>
                                <p class="mb-0">My Requests</p>
                            </div>
                            <div class="align-self-center">
                                <i class="fe fe-file-text fe-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="card bg-warning text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h4 class="mb-0">{{ $stats['pending_approval'] }}</h4>
                                <p class="mb-0">Pending Approval</p>
                            </div>
                            <div class="align-self-center">
                                <i class="fe fe-clock fe-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="card bg-success text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h4 class="mb-0">{{ $stats['approved_requests'] }}</h4>
                                <p class="mb-0">Approved Requests</p>
                            </div>
                            <div class="align-self-center">
                                <i class="fe fe-check-circle fe-2x"></i>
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
                                <h4 class="mb-0">{{ $stats['available_positions'] }}</h4>
                                <p class="mb-0">Available Positions</p>
                            </div>
                            <div class="align-self-center">
                                <i class="fe fe-briefcase fe-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabs -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <ul class="nav nav-tabs card-header-tabs" id="jobTabs" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" id="requests-tab" data-toggle="tab" href="#requests" role="tab">
                                    My Requisition Requests
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="jobs-tab" data-toggle="tab" href="#jobs" role="tab">
                                    Available Job Positions
                                </a>
                            </li>
                        </ul>
                    </div>
                    <div class="card-body">
                        <div class="tab-content" id="jobTabsContent">
                            <!-- My Requisition Requests Tab -->
                            <div class="tab-pane fade show active" id="requests" role="tabpanel">
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>Title</th>
                                                <th>Department</th>
                                                <th>Position Type</th>
                                                <th>Urgency</th>
                                                <th>Status</th>
                                                <th>Submitted</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($myRequests as $request)
                                                <tr>
                                                    <td>{{ $request->title }}</td>
                                                    <td>{{ $request->department }}</td>
                                                    <td>
                                                        <span
                                                            class="badge badge-info">{{ ucfirst($request->position_type) }}</span>
                                                    </td>
                                                    <td>
                                                        @php
                                                            $urgencyColors = [
                                                                'low' => 'secondary',
                                                                'medium' => 'info',
                                                                'high' => 'warning',
                                                                'critical' => 'danger'
                                                            ];
                                                        @endphp
                                                        <span class="badge badge-{{ $urgencyColors[$request->urgency] }}">
                                                            {{ ucfirst($request->urgency) }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        @php
                                                            $statusColors = [
                                                                'pending' => 'warning',
                                                                'approved' => 'success',
                                                                'rejected' => 'danger'
                                                            ];
                                                        @endphp
                                                        <span class="badge badge-{{ $statusColors[$request->status] }}">
                                                            {{ ucfirst($request->status) }}
                                                        </span>
                                                    </td>
                                                    <td>{{ $request->submitted_at->format('M d, Y') }}</td>
                                                    <td>
                                                        <a href="{{ route('hr-staff.job-requisition.show', $request) }}"
                                                            class="btn btn-sm btn-info">
                                                            <i class="fe fe-eye"></i>
                                                        </a>
                                                        @if($request->status === 'pending')
                                                            <a href="{{ route('hr-staff.job-requisition.edit', $request) }}"
                                                                class="btn btn-sm btn-warning">
                                                                <i class="fe fe-edit"></i>
                                                            </a>
                                                            <form action="{{ route('hr-staff.job-requisition.destroy', $request) }}"
                                                                method="POST" class="d-inline">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="btn btn-sm btn-danger"
                                                                    onclick="return confirm('Are you sure you want to delete this request?')">
                                                                    <i class="fe fe-trash-2"></i>
                                                                </button>
                                                            </form>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="7" class="text-center">No requisition requests found.</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                                {{ $myRequests->links() }}
                            </div>

                            <!-- Available Job Positions Tab -->
                            <div class="tab-pane fade" id="jobs" role="tabpanel">
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>Title</th>
                                                <th>Department</th>
                                                <th>Location</th>
                                                <th>Employment Type</th>
                                                <th>Status</th>
                                                <th>Posted</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($availableJobs as $job)
                                                <tr>
                                                    <td>{{ $job->title }}</td>
                                                    <td>{{ $job->department }}</td>
                                                    <td>{{ $job->location }}</td>
                                                    <td>
                                                        <span
                                                            class="badge badge-info">{{ ucfirst($job->employment_type) }}</span>
                                                    </td>
                                                    <td>
                                                        <span class="badge badge-success">{{ ucfirst($job->status) }}</span>
                                                    </td>
                                                    <td>{{ $job->created_at->format('M d, Y') }}</td>
                                                    <td>
                                                        <a href="{{ route('hr-staff.job-requisition.show-job', $job) }}"
                                                            class="btn btn-sm btn-info">
                                                            <i class="fe fe-eye"></i> View Details
                                                        </a>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="7" class="text-center">No available job positions found.</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                                {{ $availableJobs->links() }}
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
            // Tab functionality
            $('a[data-toggle="tab"]').on('shown.bs.tab', function (e) {
                // You can add any additional functionality here when tabs are switched
            });
        });
    </script>
@endsection