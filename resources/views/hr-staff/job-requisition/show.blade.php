@extends('layouts.hr-staff')

@section('title', 'Job Requisition Details - HR Staff Portal')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Job Requisition Request Details</h3>
                        <div class="card-tools">
                                                    <a href="{{ route('hr-staff.job-requisition.index') }}" class="btn btn-secondary btn-sm">
                            <i class="fe fe-arrow-left"></i> Back to List
                        </a>
                        @if($request->status === 'pending')
                            <a href="{{ route('hr-staff.job-requisition.edit', $request) }}" class="btn btn-warning btn-sm">
                                <i class="fe fe-edit"></i> Edit Request
                            </a>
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
                                                <td>{{ $request->title }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Department:</strong></td>
                                                <td>{{ $request->department }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Position Type:</strong></td>
                                                <td>
                                                    <span
                                                        class="badge badge-info">{{ ucfirst($request->position_type) }}</span>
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
                                                    <span class="badge badge-{{ $urgencyColors[$request->urgency] }}">
                                                        {{ ucfirst($request->urgency) }}
                                                    </span>
                                                </td>
                                            </tr>
                                            @if($request->budget_range)
                                                <tr>
                                                    <td><strong>Budget Range:</strong></td>
                                                    <td>${{ number_format($request->budget_range, 2) }}</td>
                                                </tr>
                                            @endif
                                        </table>
                                    </div>
                                    <div class="col-md-6">
                                        <h5 class="text-primary">Request Status</h5>
                                        <table class="table table-borderless">
                                            <tr>
                                                <td><strong>Status:</strong></td>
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
                                            </tr>
                                            <tr>
                                                <td><strong>Submitted:</strong></td>
                                                <td>{{ $request->submitted_at->format('M d, Y \a\t h:i A') }}</td>
                                            </tr>
                                            @if($request->approved_at)
                                                <tr>
                                                    <td><strong>Approved:</strong></td>
                                                    <td>{{ $request->approved_at->format('M d, Y \a\t h:i A') }}</td>
                                                </tr>
                                            @endif
                                            @if($request->rejected_at)
                                                <tr>
                                                    <td><strong>Rejected:</strong></td>
                                                    <td>{{ $request->rejected_at->format('M d, Y \a\t h:i A') }}</td>
                                                </tr>
                                            @endif
                                        </table>
                                    </div>
                                </div>

                                <!-- Justification -->
                                <div class="mb-4">
                                    <h5 class="text-primary">Justification</h5>
                                    <div class="card">
                                        <div class="card-body">
                                            <p class="mb-0">{{ $request->justification }}</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Job Requirements -->
                                <div class="mb-4">
                                    <h5 class="text-primary">Job Requirements</h5>
                                    <div class="card">
                                        <div class="card-body">
                                            <p class="mb-0">{{ $request->requirements }}</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Preferred Qualifications -->
                                @if($request->preferred_qualifications)
                                    <div class="mb-4">
                                        <h5 class="text-primary">Preferred Qualifications</h5>
                                        <div class="card">
                                            <div class="card-body">
                                                <p class="mb-0">{{ $request->preferred_qualifications }}</p>
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                <!-- Admin Notes -->
                                @if($request->admin_notes)
                                    <div class="mb-4">
                                        <h5 class="text-primary">Admin Notes</h5>
                                        <div class="card">
                                            <div class="card-body">
                                                <p class="mb-0">{{ $request->admin_notes }}</p>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>

                            <div class="col-md-4">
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
                                                        {{ $request->submitted_at->format('M d, Y h:i A') }}</p>
                                                </div>
                                            </div>

                                            @if($request->status === 'approved')
                                                <div class="timeline-item">
                                                    <div class="timeline-marker bg-success"></div>
                                                    <div class="timeline-content">
                                                        <h6 class="timeline-title">Request Approved</h6>
                                                        <p class="timeline-text">
                                                            {{ $request->approved_at->format('M d, Y h:i A') }}</p>
                                                    </div>
                                                </div>
                                            @endif

                                            @if($request->status === 'rejected')
                                                <div class="timeline-item">
                                                    <div class="timeline-marker bg-danger"></div>
                                                    <div class="timeline-content">
                                                        <h6 class="timeline-title">Request Rejected</h6>
                                                        <p class="timeline-text">
                                                            {{ $request->rejected_at->format('M d, Y h:i A') }}</p>
                                                    </div>
                                                </div>
                                            @endif

                                            @if($request->status === 'pending')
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
                                        @if($request->status === 'pending')
                                            <div class="d-grid gap-2">
                                                                                        <a href="{{ route('hr-staff.job-requisition.edit', $request) }}"
                                            class="btn btn-warning btn-sm">
                                            <i class="fe fe-edit"></i> Edit Request
                                        </a>
                                                <form action="{{ route('hr-staff.job-requisition.destroy', $request) }}"
                                                    method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                                                                <button type="submit" class="btn btn-danger btn-sm w-100"
                                                onclick="return confirm('Are you sure you want to delete this request?')">
                                                <i class="fe fe-trash-2"></i> Delete Request
                                            </button>
                                                </form>
                                            </div>
                                        @else
                                                                                <div class="alert alert-info">
                                        <i class="fe fe-info"></i>
                                        This request cannot be modified as it has been {{ $request->status }}.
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
@endsection
