<div class="row">
    <div class="col-md-6">
        <h6 class="text-muted">Applicant Information</h6>
        <p><strong>Name:</strong> {{ $application->first_name ?? 'John' }} {{ $application->last_name ?? 'Doe' }}</p>
        <p><strong>Email:</strong> {{ $application->email ?? 'john.doe@example.com' }}</p>
        <p><strong>Phone:</strong> {{ $application->phone ?? 'N/A' }}</p>
        <p><strong>Applied Date:</strong>
            {{ $application->created_at ? $application->created_at->format('M d, Y h:i A') : 'N/A' }}</p>
    </div>
    <div class="col-md-6">
        <h6 class="text-muted">Position Information</h6>
        <p><strong>Position:</strong> {{ $application->position_applied ?? 'Software Developer' }}</p>
        <p><strong>Department:</strong> {{ $application->job->department ?? 'N/A' }}</p>
        <p><strong>Location:</strong> {{ $application->job->location ?? 'N/A' }}</p>
        <p><strong>Status:</strong>
            @php
                $status = $application->screening_status ?? 'pending';
                $statusClass = $status === 'passed' ? 'success' : ($status === 'failed' ? 'danger' : 'warning');
            @endphp
            <span class="badge badge-{{ $statusClass }} status-{{ $status }}">{{ ucfirst($status) }}</span>
        </p>
    </div>
</div>

@if($application->cover_letter)
    <hr>
    <h6 class="text-muted">Cover Letter</h6>
    <div class="bg-light p-3 rounded">
        <p>{{ $application->cover_letter }}</p>
    </div>
@endif

@if($application->screeningResults->count() > 0)
    <hr>
    <h6 class="text-muted">Screening Results</h6>
    @foreach($application->screeningResults as $screening)
        <div class="card border-0 bg-light">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Screened By:</strong> {{ $screening->hrStaff->name ?? 'N/A' }}</p>
                        <p><strong>Screening Date:</strong>
                            {{ $screening->screened_at ? $screening->screened_at->format('M d, Y h:i A') : 'N/A' }}</p>
                        <p><strong>Status:</strong>
                            @php
                                $screeningStatus = $screening->status ?? 'pending';
                                $screeningStatusClass = $screeningStatus === 'passed' ? 'success' : ($screeningStatus === 'failed' ? 'danger' : 'warning');
                            @endphp
                            <span class="badge badge-{{ $screeningStatusClass }}">{{ ucfirst($screeningStatus) }}</span>
                        </p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Skills Rating:</strong> {{ $screening->skills_rating ?? 'N/A' }}/10</p>
                        <p><strong>Education Rating:</strong> {{ $screening->education_rating ?? 'N/A' }}/10</p>
                        <p><strong>Experience Rating:</strong> {{ $screening->experience_rating ?? 'N/A' }}/10</p>
                        <p><strong>Overall Rating:</strong> {{ $screening->overall_rating ?? 'N/A' }}/10</p>
                    </div>
                </div>
                @if($screening->notes)
                    <hr>
                    <p><strong>Notes:</strong></p>
                    <p>{{ $screening->notes }}</p>
                @endif
                @if($screening->recommendation)
                    <p><strong>Recommendation:</strong> {{ $screening->recommendation }}</p>
                @endif
            </div>
        </div>
    @endforeach
@else
    <hr>
    <div class="alert alert-info">
        <i class="fe fe-info mr-2"></i>
        No screening results available yet. This application is pending screening by HR Staff.
    </div>
@endif

@if($application->resume_path)
    <hr>
    <h6 class="text-muted">Resume</h6>
    <a href="{{ Storage::url($application->resume_path) }}" class="btn btn-outline-primary" target="_blank">
        <i class="fe fe-download mr-2"></i>Download Resume
    </a>
@endif





