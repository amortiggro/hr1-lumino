@extends('layouts.hr-staff')

@section('title', 'Job Details - HR Staff Portal')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Job Position Details</h3>
                        <div class="card-tools">
                                                    <a href="{{ route('hr-staff.job-requisition.index') }}" class="btn btn-secondary btn-sm">
                            <i class="fe fe-arrow-left"></i> Back to List
                        </a>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-8">
                                <!-- Job Information -->
                                <div class="row mb-4">
                                    <div class="col-md-6">
                                        <h5 class="text-primary">Job Information</h5>
                                        <table class="table table-borderless">
                                            <tr>
                                                <td><strong>Job Title:</strong></td>
                                                <td>{{ $job->title }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Department:</strong></td>
                                                <td>{{ $job->department }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Location:</strong></td>
                                                <td>{{ $job->location }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Employment Type:</strong></td>
                                                <td>
                                                    <span
                                                        class="badge badge-info">{{ ucfirst($job->employment_type) }}</span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td><strong>Status:</strong></td>
                                                <td>
                                                    <span class="badge badge-success">{{ ucfirst($job->status) }}</span>
                                                </td>
                                            </tr>
                                            @if($job->salary_min && $job->salary_max)
                                                <tr>
                                                    <td><strong>Salary Range:</strong></td>
                                                    <td>${{ number_format($job->salary_min) }} -
                                                        ${{ number_format($job->salary_max) }}</td>
                                                </tr>
                                            @endif
                                            @if($job->deadline)
                                                <tr>
                                                    <td><strong>Application Deadline:</strong></td>
                                                    <td>{{ $job->deadline->format('M d, Y') }}</td>
                                                </tr>
                                            @endif
                                        </table>
                                    </div>
                                    <div class="col-md-6">
                                        <h5 class="text-primary">Additional Details</h5>
                                        <table class="table table-borderless">
                                            <tr>
                                                <td><strong>Posted By:</strong></td>
                                                <td>{{ $job->postedBy->name ?? 'N/A' }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Posted Date:</strong></td>
                                                <td>{{ $job->created_at->format('M d, Y') }}</td>
                                            </tr>
                                            @if($job->experience_level)
                                                <tr>
                                                    <td><strong>Experience Level:</strong></td>
                                                    <td>{{ ucfirst($job->experience_level) }}</td>
                                                </tr>
                                            @endif
                                            @if($job->remote_allowed)
                                                <tr>
                                                    <td><strong>Remote Work:</strong></td>
                                                    <td>
                                                        <span class="badge badge-success">Allowed</span>
                                                    </td>
                                                </tr>
                                            @endif
                                            @if($job->applications_count)
                                                <tr>
                                                    <td><strong>Applications:</strong></td>
                                                    <td>{{ $job->applications_count }} received</td>
                                                </tr>
                                            @endif
                                        </table>
                                    </div>
                                </div>

                                <!-- Job Description -->
                                <div class="mb-4">
                                    <h5 class="text-primary">Job Description</h5>
                                    <div class="card">
                                        <div class="card-body">
                                            <p class="mb-0">{{ $job->description }}</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Job Requirements -->
                                <div class="mb-4">
                                    <h5 class="text-primary">Job Requirements</h5>
                                    <div class="card">
                                        <div class="card-body">
                                            <p class="mb-0">{{ $job->requirements }}</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Skills Required -->
                                @if($job->skills_required)
                                    <div class="mb-4">
                                        <h5 class="text-primary">Skills Required</h5>
                                        <div class="card">
                                            <div class="card-body">
                                                <p class="mb-0">{{ $job->skills_required }}</p>
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                <!-- Benefits -->
                                @if($job->benefits)
                                    <div class="mb-4">
                                        <h5 class="text-primary">Benefits</h5>
                                        <div class="card">
                                            <div class="card-body">
                                                <p class="mb-0">{{ $job->benefits }}</p>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>

                            <div class="col-md-4">
                                <!-- Quick Stats -->
                                <div class="card">
                                    <div class="card-header">
                                        <h6 class="card-title mb-0">Job Statistics</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="row text-center">
                                            <div class="col-6">
                                                <div class="mb-3">
                                                    <h4 class="text-primary mb-0">{{ $job->applications->count() ?? 0 }}
                                                    </h4>
                                                    <small class="text-muted">Applications</small>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="mb-3">
                                                    <h4 class="text-success mb-0">
                                                        {{ $job->status === 'active' ? 'Active' : 'Inactive' }}</h4>
                                                    <small class="text-muted">Status</small>
                                                </div>
                                            </div>
                                        </div>

                                        @if($job->deadline)
                                            <div class="mt-3">
                                                                                        <div class="alert alert-info">
                                            <i class="fe fe-clock"></i>
                                            <strong>Deadline:</strong> {{ $job->deadline->format('M d, Y') }}
                                                    @if($job->deadline->isPast())
                                                        <br><small class="text-danger">Application period has ended</small>
                                                    @else
                                                        <br><small class="text-success">{{ $job->deadline->diffForHumans() }}
                                                            remaining</small>
                                                    @endif
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                <!-- Actions -->
                                <div class="card mt-3">
                                    <div class="card-header">
                                        <h6 class="card-title mb-0">Actions</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="d-grid gap-2">
                                            @if($job->status === 'active' && (!$job->deadline || $job->deadline->isFuture()))
                                                                                            <a href="{{ route('jobs.public.show', $job) }}" class="btn btn-primary btn-sm"
                                                target="_blank">
                                                <i class="fe fe-external-link"></i> View Public Posting
                                            </a>
                                            @endif

                                            <a href="{{ route('hr-staff.job-requisition.index') }}"
                                                class="btn btn-secondary btn-sm">
                                                <i class="fe fe-list"></i> Back to Job List
                                            </a>
                                        </div>
                                    </div>
                                </div>

                                <!-- Recent Applications -->
                                @if($job->applications->count() > 0)
                                    <div class="card mt-3">
                                        <div class="card-header">
                                            <h6 class="card-title mb-0">Recent Applications</h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="list-group list-group-flush">
                                                @foreach($job->applications->take(5) as $application)
                                                    <div class="list-group-item px-0">
                                                        <div class="d-flex justify-content-between align-items-center">
                                                            <div>
                                                                <h6 class="mb-1">{{ $application->first_name }}
                                                                    {{ $application->last_name }}</h6>
                                                                <small
                                                                    class="text-muted">{{ $application->applied_at->format('M d, Y') }}</small>
                                                            </div>
                                                            <span
                                                                class="badge badge-{{ $application->status === 'pending' ? 'warning' : ($application->status === 'approved' ? 'success' : 'secondary') }}">
                                                                {{ ucfirst($application->status) }}
                                                            </span>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                            @if($job->applications->count() > 5)
                                                <div class="text-center mt-2">
                                                    <small class="text-muted">And {{ $job->applications->count() - 5 }} more
                                                        applications...</small>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                @endif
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
            // Any additional JavaScript functionality can be added here
        });
    </script>
@endsection
