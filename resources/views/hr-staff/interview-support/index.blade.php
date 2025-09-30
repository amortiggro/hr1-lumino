@extends('layouts.hr-staff')

@section('title', 'Interview Support')

@section('content')
    <div class="row justify-content-center">
        <div class="col-12">
            <!-- Page Header -->
            <div class="page-header">
                <div class="row align-items-center">
                    <div class="col">
                        <h3 class="page-title">
                            <i class="fe fe-calendar mr-2"></i>Interview Support
                        </h3>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('hr-staff.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item active">Interview Support</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Statistics Cards -->
            <div class="row">
                <div class="col-md-2">
                    <div class="card shadow border-0">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="circle circle-sm bg-primary">
                                    <i class="fe fe-calendar text-white"></i>
                                </div>
                                <div class="ml-3">
                                    <h6 class="mb-0">{{ $stats['my_interviews_today'] }}</h6>
                                    <small class="text-muted">Today's Interviews</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="card shadow border-0">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="circle circle-sm bg-success">
                                    <i class="fe fe-calendar text-white"></i>
                                </div>
                                <div class="ml-3">
                                    <h6 class="mb-0">{{ $stats['my_interviews_this_week'] }}</h6>
                                    <small class="text-muted">This Week</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="card shadow border-0">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="circle circle-sm bg-warning">
                                    <i class="fe fe-clock text-white"></i>
                                </div>
                                <div class="ml-3">
                                    <h6 class="mb-0">{{ $stats['pending_confirmation'] }}</h6>
                                    <small class="text-muted">Pending Interview</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="card shadow border-0">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="circle circle-sm bg-info">
                                    <i class="fe fe-message-square text-white"></i>
                                </div>
                                <div class="ml-3">
                                    <h6 class="mb-0">{{ $stats['completed_with_feedback'] }}</h6>
                                    <small class="text-muted">With Feedback</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="card shadow border-0">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="circle circle-sm bg-secondary">
                                    <i class="fe fe-file-text text-white"></i>
                                </div>
                                <div class="ml-3">
                                    <h6 class="mb-0">{{ $stats['pending_requisitions'] ?? 0 }}</h6>
                                    <small class="text-muted">Pending Requisitions</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="card shadow border-0">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="circle circle-sm bg-dark">
                                    <i class="fe fe-check-circle text-white"></i>
                                </div>
                                <div class="ml-3">
                                    <h6 class="mb-0">{{ $stats['submitted_requisitions'] ?? 0 }}</h6>
                                    <small class="text-muted">Submitted Requisitions</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- My Interviews Section -->
            <div class="row mt-4">
                <div class="col-12">
                    <div class="card shadow border-0">
                        <div class="card-header">
                            <h4 class="card-title mb-0">
                                <i class="fe fe-calendar mr-2"></i>My Interviews to Conduct
                            </h4>
                        </div>
                        <div class="card-body">
                            @if($myInterviews->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>Applicant</th>
                                                <th>Position</th>
                                                <th>Date & Time</th>
                                                <th>Status</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($myInterviews as $interview)
                                                <tr>
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            <div class="avatar avatar-sm mr-3">
                                                                <img src="{{ asset('assets/avatars/face-1.jpg') }}" alt="Avatar"
                                                                    class="avatar-img rounded-circle">
                                                            </div>
                                                            <div>
                                                                <h6 class="mb-0">
                                                                    {{ $interview->application->applicant->name ?? 'N/A' }}
                                                                </h6>
                                                                <small
                                                                    class="text-muted">{{ $interview->application->applicant->email ?? 'N/A' }}</small>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span
                                                            class="badge badge-light">{{ $interview->application->job->title ?? 'N/A' }}</span>
                                                    </td>
                                                    <td>
                                                        <div>
                                                            <strong>{{ $interview->scheduled_at ? $interview->scheduled_at->format('M d, Y') : 'N/A' }}</strong>
                                                            <br>
                                                            <small
                                                                class="text-muted">{{ $interview->scheduled_at ? $interview->scheduled_at->format('h:i A') : 'N/A' }}</small>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        @if($interview->status === 'scheduled')
                                                            <span class="badge badge-warning">Scheduled</span>
                                                        @elseif($interview->status === 'confirmed')
                                                            <span class="badge badge-success">Confirmed</span>
                                                        @elseif($interview->status === 'completed')
                                                            <span class="badge badge-info">Completed</span>
                                                        @else
                                                            <span class="badge badge-secondary">{{ ucfirst($interview->status) }}</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <div class="btn-group" role="group">
                                                            <a href="{{ route('hr-staff.interview-support.show', $interview) }}"
                                                                class="btn btn-sm btn-outline-primary">
                                                                <i class="fe fe-eye"></i> View
                                                            </a>
                                                            @if($interview->status === 'scheduled')
                                                                <a href="{{ route('hr-staff.interview-support.show', $interview) }}"
                                                                    class="btn btn-sm btn-success">
                                                                    <i class="fe fe-play"></i> Conduct Interview
                                                                </a>
                                                            @elseif($interview->status === 'completed')
                                                                <a href="{{ route('hr-staff.interview-support.show', $interview) }}"
                                                                    class="btn btn-sm btn-info">
                                                                    <i class="fe fe-edit"></i> Add Feedback
                                                                </a>
                                                                @php
                                                                    $hasPositiveFeedback = $interview->feedbacks()
                                                                        ->where('hr_staff_id', auth()->id())
                                                                        ->where('recommendation', 'hire')
                                                                        ->exists();
                                                                    $hasRequisition = $interview->application->requisitions()
                                                                        ->where('hr_staff_id', auth()->id())
                                                                        ->exists();
                                                                @endphp
                                                                @if($hasPositiveFeedback && !$hasRequisition)
                                                                    <a href="{{ route('hr-staff.requisitions.create', ['application_id' => $interview->application_id]) }}"
                                                                        class="btn btn-sm btn-warning">
                                                                        <i class="fe fe-file-text"></i> Submit Requisition
                                                                    </a>
                                                                @elseif($hasRequisition)
                                                                    <span class="btn btn-sm btn-secondary disabled">
                                                                        <i class="fe fe-check"></i> Requisition Submitted
                                                                    </span>
                                                                @endif
                                                            @endif
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>

                                <!-- Pagination -->
                                <div class="d-flex justify-content-center">
                                    {{ $myInterviews->links() }}
                                </div>
                            @else
                                <div class="text-center py-4">
                                    <div class="mb-3">
                                        <i class="fe fe-calendar text-muted" style="font-size: 3rem;"></i>
                                    </div>
                                    <h5 class="text-muted">No Interviews to Conduct</h5>
                                    <p class="text-muted">You don't have any interviews scheduled to conduct at the moment.</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- All Interviews Section -->
            <div class="row mt-4">
                <div class="col-12">
                    <div class="card shadow border-0">
                        <div class="card-header">
                            <h4 class="card-title mb-0">
                                <i class="fe fe-users mr-2"></i>All Interviews
                            </h4>
                        </div>
                        <div class="card-body">
                            @if($allInterviews->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>Applicant</th>
                                                <th>Position</th>
                                                <th>Interviewer</th>
                                                <th>Date & Time</th>
                                                <th>Status</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($allInterviews as $interview)
                                                <tr>
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            <div class="avatar avatar-sm mr-3">
                                                                <img src="{{ asset('assets/avatars/face-1.jpg') }}" alt="Avatar"
                                                                    class="avatar-img rounded-circle">
                                                            </div>
                                                            <div>
                                                                <h6 class="mb-0">
                                                                    {{ $interview->application->applicant->name ?? 'N/A' }}
                                                                </h6>
                                                                <small
                                                                    class="text-muted">{{ $interview->application->applicant->email ?? 'N/A' }}</small>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span
                                                            class="badge badge-light">{{ $interview->application->job->title ?? 'N/A' }}</span>
                                                    </td>
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            <div class="avatar avatar-sm mr-2">
                                                                <img src="{{ $interview->interviewer->profile_picture ? Storage::url($interview->interviewer->profile_picture) : asset('assets/avatars/face-1.jpg') }}"
                                                                    alt="Interviewer" class="avatar-img rounded-circle">
                                                            </div>
                                                            <span>{{ $interview->interviewer->name ?? 'N/A' }}</span>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div>
                                                            <strong>{{ $interview->scheduled_at ? $interview->scheduled_at->format('M d, Y') : 'N/A' }}</strong>
                                                            <br>
                                                            <small
                                                                class="text-muted">{{ $interview->scheduled_at ? $interview->scheduled_at->format('h:i A') : 'N/A' }}</small>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        @if($interview->status === 'scheduled')
                                                            <span class="badge badge-warning">Scheduled</span>
                                                        @elseif($interview->status === 'confirmed')
                                                            <span class="badge badge-success">Confirmed</span>
                                                        @elseif($interview->status === 'completed')
                                                            <span class="badge badge-info">Completed</span>
                                                        @else
                                                            <span class="badge badge-secondary">{{ ucfirst($interview->status) }}</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <a href="{{ route('hr-staff.interview-support.show', $interview) }}"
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
                                    {{ $allInterviews->links() }}
                                </div>
                            @else
                                <div class="text-center py-4">
                                    <div class="mb-3">
                                        <i class="fe fe-users text-muted" style="font-size: 3rem;"></i>
                                    </div>
                                    <h5 class="text-muted">No Interviews Found</h5>
                                    <p class="text-muted">There are no interviews scheduled in the system.</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection