@extends('layouts.admin')

@section('title', 'Job Requisition Details - Admin Portal')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Job Requisition Request Details</h3>
                        <div class="card-tools">
                            <a href="{{ route('admin.job-requisitions.index') }}" class="btn btn-secondary btn-sm">
                                <i class="fe fe-arrow-left"></i> Back to List
                            </a>
                            @if($jobRequisitionRequest->status === 'pending')
                                <button type="button" class="btn btn-success btn-sm" onclick="approveRequisition({{ $jobRequisitionRequest->id }})">
                                    <i class="fe fe-check"></i> Approve
                                </button>
                                <button type="button" class="btn btn-danger btn-sm" onclick="rejectRequisition({{ $jobRequisitionRequest->id }})">
                                    <i class="fe fe-x"></i> Reject
                                </button>
                            @endif
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-8">
                                <!-- Basic Information -->
                                <div class="row mb-4">
                                    <div class="col-md-6">
                                        <h5 class="text-primary">Basic Information</h5>
                                        <table class="table table-borderless">
                                            <tr>
                                                <td><strong>Job Title:</strong></td>
                                                <td>{{ $jobRequisitionRequest->title }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Department:</strong></td>
                                                <td>{{ $jobRequisitionRequest->department }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Location:</strong></td>
                                                <td>{{ $jobRequisitionRequest->location ?? 'N/A' }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Number of Positions:</strong></td>
                                                <td>{{ $jobRequisitionRequest->number_of_positions ?? 1 }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Position Type:</strong></td>
                                                <td>
                                                    <span class="badge badge-info">{{ ucfirst($jobRequisitionRequest->position_type) }}</span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td><strong>Urgency Level:</strong></td>
                                                <td>
                                                    @php
                                                        $urgencyColors = [
                                                            'low' => 'secondary',
                                                            'medium' => 'info',
                                                            'high' => 'warning',
                                                            'critical' => 'danger'
                                                        ];
                                                    @endphp
                                                    <span class="badge badge-{{ $urgencyColors[$jobRequisitionRequest->urgency] }}">
                                                        {{ ucfirst($jobRequisitionRequest->urgency) }}
                                                    </span>
                                                </td>
                                            </tr>
                                        </table>
                                    </div>
                                    <div class="col-md-6">
                                        <h5 class="text-primary">Salary & Timeline</h5>
                                        <table class="table table-borderless">
                                            @if($jobRequisitionRequest->salary_min && $jobRequisitionRequest->salary_max)
                                                <tr>
                                                    <td><strong>Salary Range:</strong></td>
                                                    <td>${{ number_format($jobRequisitionRequest->salary_min, 0) }} - ${{ number_format($jobRequisitionRequest->salary_max, 0) }}</td>
                                                </tr>
                                            @endif
                                            @if($jobRequisitionRequest->budget_range)
                                                <tr>
                                                    <td><strong>Budget Range:</strong></td>
                                                    <td>${{ number_format($jobRequisitionRequest->budget_range, 2) }}</td>
                                                </tr>
                                            @endif
                                            @if($jobRequisitionRequest->deadline)
                                                <tr>
                                                    <td><strong>Application Deadline:</strong></td>
                                                    <td>{{ $jobRequisitionRequest->deadline->format('M d, Y') }}</td>
                                                </tr>
                                            @endif
                                            @if($jobRequisitionRequest->experience_level)
                                                <tr>
                                                    <td><strong>Experience Level:</strong></td>
                                                    <td>{{ ucfirst($jobRequisitionRequest->experience_level) }}</td>
                                                </tr>
                                            @endif
                                            @if($jobRequisitionRequest->remote_allowed !== null)
                                                <tr>
                                                    <td><strong>Remote Work:</strong></td>
                                                    <td>
                                                        @php
                                                            $remoteOptions = [0 => 'No', 1 => 'Yes', 2 => 'Hybrid'];
                                                        @endphp
                                                        {{ $remoteOptions[$jobRequisitionRequest->remote_allowed] ?? 'N/A' }}
                                                    </td>
                                                </tr>
                                            @endif
                                        </table>
                                    </div>
                                </div>

                                <!-- Job Description -->
                                @if($jobRequisitionRequest->job_description)
                                    <div class="mb-4">
                                        <h5 class="text-primary">Job Description</h5>
                                        <div class="card">
                                            <div class="card-body">
                                                <p class="mb-0">{{ $jobRequisitionRequest->job_description }}</p>
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                <!-- Justification -->
                                <div class="mb-4">
                                    <h5 class="text-primary">Justification</h5>
                                    <div class="card">
                                        <div class="card-body">
                                            <p class="mb-0">{{ $jobRequisitionRequest->justification }}</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Job Requirements -->
                                <div class="mb-4">
                                    <h5 class="text-primary">Job Requirements</h5>
                                    <div class="card">
                                        <div class="card-body">
                                            <p class="mb-0">{{ $jobRequisitionRequest->requirements }}</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Skills Required -->
                                @if($jobRequisitionRequest->skills_required)
                                    <div class="mb-4">
                                        <h5 class="text-primary">Skills Required</h5>
                                        <div class="card">
                                            <div class="card-body">
                                                <p class="mb-0">{{ $jobRequisitionRequest->skills_required }}</p>
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                <!-- Preferred Qualifications -->
                                @if($jobRequisitionRequest->preferred_qualifications)
                                    <div class="mb-4">
                                        <h5 class="text-primary">Preferred Qualifications</h5>
                                        <div class="card">
                                            <div class="card-body">
                                                <p class="mb-0">{{ $jobRequisitionRequest->preferred_qualifications }}</p>
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                <!-- Benefits -->
                                @if($jobRequisitionRequest->benefits)
                                    <div class="mb-4">
                                        <h5 class="text-primary">Benefits & Perks</h5>
                                        <div class="card">
                                            <div class="card-body">
                                                <p class="mb-0">{{ $jobRequisitionRequest->benefits }}</p>
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                <!-- Created Job Posting -->
                                @if($jobRequisitionRequest->status === 'approved' && $jobRequisitionRequest->createdJob)
                                    <div class="mb-4">
                                        <h5 class="text-success">
                                            <i class="fe fe-check-circle mr-2"></i>Created Job Posting
                                        </h5>
                                        <div class="card border-success">
                                            <div class="card-body">
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <strong>Job Title:</strong> {{ $jobRequisitionRequest->createdJob->title }}<br>
                                                        <strong>Status:</strong> 
                                                        <span class="badge badge-success">Active</span><br>
                                                        <strong>Posted:</strong> {{ $jobRequisitionRequest->createdJob->created_at->format('M d, Y h:i A') }}
                                                    </div>
                                                    <div class="col-md-6">
                                                        <strong>Applications:</strong> {{ $jobRequisitionRequest->createdJob->applications->count() }}<br>
                                                        <strong>Location:</strong> {{ $jobRequisitionRequest->createdJob->location }}<br>
                                                        <strong>Department:</strong> {{ $jobRequisitionRequest->createdJob->department }}
                                                    </div>
                                                </div>
                                                <div class="mt-3">
                                                    <a href="{{ route('jobs.show', $jobRequisitionRequest->createdJob->id) }}" 
                                                       class="btn btn-sm btn-outline-success">
                                                        <i class="fe fe-eye mr-1"></i>View Job Posting
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                <!-- Admin Notes -->
                                @if($jobRequisitionRequest->admin_notes)
                                    <div class="mb-4">
                                        <h5 class="text-primary">Admin Notes</h5>
                                        <div class="card">
                                            <div class="card-body">
                                                <p class="mb-0">{{ $jobRequisitionRequest->admin_notes }}</p>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>

                            <div class="col-md-4">
                                <!-- Request Status -->
                                <div class="card mb-3">
                                    <div class="card-header">
                                        <h6 class="card-title mb-0">Request Status</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-3">
                                            @php
                                                $statusColors = [
                                                    'pending' => 'warning',
                                                    'approved' => 'success',
                                                    'rejected' => 'danger'
                                                ];
                                            @endphp
                                            <span class="badge badge-{{ $statusColors[$jobRequisitionRequest->status] }} badge-lg">
                                                {{ ucfirst($jobRequisitionRequest->status) }}
                                            </span>
                                        </div>
                                        <table class="table table-sm table-borderless">
                                            <tr>
                                                <td><strong>Requested By:</strong></td>
                                                <td>{{ $jobRequisitionRequest->hrStaff->name ?? 'N/A' }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Submitted:</strong></td>
                                                <td>{{ $jobRequisitionRequest->submitted_at->format('M d, Y \a\t h:i A') }}</td>
                                            </tr>
                                            @if($jobRequisitionRequest->approved_at)
                                                <tr>
                                                    <td><strong>Approved:</strong></td>
                                                    <td>{{ $jobRequisitionRequest->approved_at->format('M d, Y \a\t h:i A') }}</td>
                                                </tr>
                                            @endif
                                            @if($jobRequisitionRequest->rejected_at)
                                                <tr>
                                                    <td><strong>Rejected:</strong></td>
                                                    <td>{{ $jobRequisitionRequest->rejected_at->format('M d, Y \a\t h:i A') }}</td>
                                                </tr>
                                            @endif
                                        </table>
                                    </div>
                                </div>

                                <!-- Status Timeline -->
                                <div class="card">
                                    <div class="card-header">
                                        <h6 class="card-title mb-0">Request Timeline</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="timeline">
                                            <div class="timeline-item">
                                                <div class="timeline-marker bg-primary"></div>
                                                <div class="timeline-content">
                                                    <h6 class="timeline-title">Request Submitted</h6>
                                                    <p class="timeline-text">
                                                        {{ $jobRequisitionRequest->submitted_at->format('M d, Y h:i A') }}</p>
                                                </div>
                                            </div>

                                            @if($jobRequisitionRequest->status === 'approved')
                                                <div class="timeline-item">
                                                    <div class="timeline-marker bg-success"></div>
                                                    <div class="timeline-content">
                                                        <h6 class="timeline-title">Request Approved</h6>
                                                        <p class="timeline-text">
                                                            {{ $jobRequisitionRequest->approved_at->format('M d, Y h:i A') }}</p>
                                                    </div>
                                                </div>
                                            @endif

                                            @if($jobRequisitionRequest->status === 'rejected')
                                                <div class="timeline-item">
                                                    <div class="timeline-marker bg-danger"></div>
                                                    <div class="timeline-content">
                                                        <h6 class="timeline-title">Request Rejected</h6>
                                                        <p class="timeline-text">
                                                            {{ $jobRequisitionRequest->rejected_at->format('M d, Y h:i A') }}</p>
                                                    </div>
                                                </div>
                                            @endif

                                            @if($jobRequisitionRequest->status === 'pending')
                                                <div class="timeline-item">
                                                    <div class="timeline-marker bg-warning"></div>
                                                    <div class="timeline-content">
                                                        <h6 class="timeline-title">Pending Review</h6>
                                                        <p class="timeline-text">Awaiting admin approval</p>
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <!-- Actions -->
                                <div class="card mt-3">
                                    <div class="card-header">
                                        <h6 class="card-title mb-0">Actions</h6>
                                    </div>
                                    <div class="card-body">
                                        @if($jobRequisitionRequest->status === 'pending')
                                            <div class="d-grid gap-2">
                                                <button type="button" class="btn btn-success btn-sm" onclick="approveRequisition({{ $jobRequisitionRequest->id }})">
                                                    <i class="fe fe-check"></i> Approve Request
                                                </button>
                                                <button type="button" class="btn btn-danger btn-sm" onclick="rejectRequisition({{ $jobRequisitionRequest->id }})">
                                                    <i class="fe fe-x"></i> Reject Request
                                                </button>
                                            </div>
                                        @else
                                            <div class="alert alert-info">
                                                <i class="fe fe-info"></i>
                                                This request has been {{ $jobRequisitionRequest->status }}.
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Approve Modal -->
    <div class="modal fade" id="approveModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Approve Job Requisition</h5>
                    <button type="button" class="close" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <form id="approveForm" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="admin_notes">Admin Notes (Optional)</label>
                            <textarea class="form-control" id="admin_notes" name="admin_notes" rows="3"
                                placeholder="Add any notes or comments..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-success">Approve Request</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Reject Modal -->
    <div class="modal fade" id="rejectModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Reject Job Requisition</h5>
                    <button type="button" class="close" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <form id="rejectForm" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="rejection_notes">Rejection Reason *</label>
                            <textarea class="form-control" id="rejection_notes" name="admin_notes" rows="3"
                                placeholder="Please provide a reason for rejection..." required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-danger">Reject Request</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <style>
        .timeline {
            position: relative;
            padding-left: 30px;
        }

        .timeline-item {
            position: relative;
            margin-bottom: 20px;
        }

        .timeline-marker {
            position: absolute;
            left: -35px;
            top: 0;
            width: 12px;
            height: 12px;
            border-radius: 50%;
        }

        .timeline-content {
            padding-left: 10px;
        }

        .timeline-title {
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .timeline-text {
            font-size: 12px;
            color: #6c757d;
            margin-bottom: 0;
        }
    </style>

    <script>
        function approveRequisition(id) {
            $('#approveForm').attr('action', `/admin/job-requisitions/${id}/approve`);
            $('#approveModal').modal('show');
        }

        function rejectRequisition(id) {
            $('#rejectForm').attr('action', `/admin/job-requisitions/${id}/reject`);
            $('#rejectModal').modal('show');
        }
    </script>
@endsection
