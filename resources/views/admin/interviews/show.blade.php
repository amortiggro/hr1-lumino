@extends('layouts.admin')

@section('title', 'Interview Details')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="page-title-box">
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.interviews.index') }}">Interview
                                    Management</a></li>
                            <li class="breadcrumb-item active">Interview Details</li>
                        </ol>
                    </div>
                    <h4 class="page-title">Interview Details</h4>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="fe fe-calendar mr-2"></i>
                            Interview Information
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <h6 class="text-muted">Interview Details</h6>
                                <p><strong>Date:</strong>
                                    {{ $interview->scheduled_at ? $interview->scheduled_at->format('M d, Y') : 'N/A' }}
                                </p>
                                <p><strong>Time:</strong>
                                    {{ $interview->scheduled_at ? $interview->scheduled_at->format('h:i A') : 'N/A' }}
                                </p>
                                <p><strong>Duration:</strong> {{ $interview->duration_minutes ?? 'N/A' }} minutes</p>
                                <p><strong>Type:</strong>
                                    <span class="badge badge-info">
                                        {{ ucfirst(str_replace('_', ' ', $interview->type ?? 'N/A')) }}
                                    </span>
                                </p>
                                <p><strong>Status:</strong>
                                    @if($interview->status === 'scheduled')
                                        <span class="badge badge-warning">Scheduled</span>
                                    @elseif($interview->status === 'completed')
                                        <span class="badge badge-success">Completed</span>
                                    @elseif($interview->status === 'cancelled')
                                        <span class="badge badge-danger">Cancelled</span>
                                    @else
                                        <span class="badge badge-secondary">{{ ucfirst($interview->status) }}</span>
                                    @endif
                                </p>
                            </div>
                            <div class="col-md-6">
                                <h6 class="text-muted">Location & Contact</h6>
                                @if($interview->location)
                                    <p><strong>Location:</strong> {{ $interview->location }}</p>
                                @endif
                                @if($interview->meeting_link)
                                    <p><strong>Meeting Link:</strong>
                                        <a href="{{ $interview->meeting_link }}" target="_blank" class="text-primary">
                                            {{ $interview->meeting_link }}
                                        </a>
                                    </p>
                                @endif
                                @if($interview->notes)
                                    <p><strong>Notes:</strong></p>
                                    <div class="bg-light p-3 rounded">
                                        {{ $interview->notes }}
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Interview Results -->
                @if($interview->status === 'completed')
                    <div class="card mt-4">
                        <div class="card-header">
                            <h5 class="card-title mb-0">
                                <i class="fe fe-check-circle mr-2"></i>
                                Interview Results
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <p><strong>Rating:</strong>
                                        @if($interview->rating)
                                            @for($i = 1; $i <= 5; $i++)
                                                @if($i <= $interview->rating)
                                                    <i class="fe fe-star text-warning"></i>
                                                @else
                                                    <i class="fe fe-star text-muted"></i>
                                                @endif
                                            @endfor
                                            ({{ $interview->rating }}/5)
                                        @else
                                            Not rated
                                        @endif
                                    </p>
                                    <p><strong>Recommendation:</strong>
                                        @if($interview->recommendation)
                                            @if($interview->recommendation === 'hire')
                                                <span class="badge badge-success">Hire</span>
                                            @elseif($interview->recommendation === 'no-hire')
                                                <span class="badge badge-danger">No Hire</span>
                                            @else
                                                <span class="badge badge-warning">Maybe</span>
                                            @endif
                                        @else
                                            Not provided
                                        @endif
                                    </p>
                                </div>
                                <div class="col-md-6">
                                    @if($interview->feedback)
                                        <p><strong>Feedback:</strong></p>
                                        <div class="bg-light p-3 rounded">
                                            {{ $interview->feedback }}
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            <div class="col-lg-4">
                <!-- Candidate Information -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="fe fe-user mr-2"></i>
                            Candidate Information
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="text-center mb-3">
                            <div class="avatar-lg mx-auto mb-3">
                                <div class="avatar-title rounded-circle bg-primary text-white font-size-20">
                                    {{ substr($interview->application->applicant->name ?? 'N/A', 0, 1) }}
                                </div>
                            </div>
                            <h5 class="mb-1">{{ $interview->application->applicant->name ?? 'N/A' }}</h5>
                            <p class="text-muted">{{ $interview->application->applicant->email ?? 'N/A' }}</p>
                        </div>

                        <hr>

                        <h6 class="text-muted">Application Details</h6>
                        <p><strong>Position:</strong> {{ $interview->application->job->title ?? 'N/A' }}</p>
                        <p><strong>Department:</strong> {{ $interview->application->job->department ?? 'N/A' }}</p>
                        <p><strong>Application Date:</strong>
                            {{ $interview->application->created_at ? $interview->application->created_at->format('M d, Y') : 'N/A' }}
                        </p>
                        <p><strong>Application Status:</strong>
                            <span
                                class="badge badge-info">{{ ucfirst(str_replace('_', ' ', $interview->application->status)) }}</span>
                        </p>
                    </div>
                </div>

                <!-- Interviewer Information -->
                <div class="card mt-4">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="fe fe-users mr-2"></i>
                            Interviewer Information
                        </h5>
                    </div>
                    <div class="card-body">
                        @if($interview->interviewer)
                            <div class="text-center mb-3">
                                <div class="avatar-lg mx-auto mb-3">
                                    <div class="avatar-title rounded-circle bg-success text-white font-size-20">
                                        {{ substr($interview->interviewer->name ?? 'N/A', 0, 1) }}
                                    </div>
                                </div>
                                <h5 class="mb-1">{{ $interview->interviewer->name ?? 'N/A' }}</h5>
                                <p class="text-muted">{{ $interview->interviewer->email ?? 'N/A' }}</p>
                            </div>

                            <hr>

                            <p><strong>Role:</strong>
                                {{ ucfirst(str_replace('_', ' ', $interview->interviewer->role ?? 'N/A')) }}</p>
                            <p><strong>Department:</strong> {{ $interview->interviewer->department ?? 'N/A' }}</p>
                        @else
                            <p class="text-muted">No interviewer assigned</p>
                        @endif
                    </div>
                </div>

                <!-- Actions -->
                <div class="card mt-4">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="fe fe-settings mr-2"></i>
                            Actions
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <a href="{{ route('admin.interviews.edit', $interview) }}" class="btn btn-primary">
                                <i class="fe fe-edit mr-1"></i> Edit Interview
                            </a>

                            @if($interview->status === 'scheduled')
                                <button type="button" class="btn btn-success" onclick="recordResults({{ $interview->id }})">
                                    <i class="fe fe-check-circle mr-1"></i> Record Results
                                </button>
                                <button type="button" class="btn btn-warning"
                                    onclick="rescheduleInterview({{ $interview->id }})">
                                    <i class="fe fe-calendar mr-1"></i> Reschedule
                                </button>
                            @endif

                            <a href="{{ route('admin.interviews.index') }}" class="btn btn-secondary">
                                <i class="fe fe-arrow-left mr-1"></i> Back to Interviews
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function recordResults(interviewId) {
            // Redirect to edit page with results focus
            window.location.href = "{{ route('admin.interviews.edit', $interview) }}#results";
        }

        function rescheduleInterview(interviewId) {
            // Redirect to edit page with reschedule focus
            window.location.href = "{{ route('admin.interviews.edit', $interview) }}#reschedule";
        }
    </script>
@endsection


