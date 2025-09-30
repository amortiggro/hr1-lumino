@extends('layouts.applicant')

@section('title', 'Browse Jobs - Applicant Portal')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box">
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="{{ route('applicant.dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item active">Browse Jobs</li>
                </ol>
            </div>
            <h4 class="page-title">Available Job Positions</h4>
        </div>
    </div>
</div>

<!-- Search and Filters -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <form method="GET" action="{{ route('applicant.jobs.index') }}" id="jobSearchForm">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="search">Search Jobs</label>
                                <input type="text" class="form-control" id="search" name="search" 
                                       value="{{ request('search') }}" 
                                       placeholder="Job title, skills, or keywords...">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="department">Department</label>
                                <select class="form-control" id="department" name="department">
                                    <option value="">All Departments</option>
                                    @foreach($departments as $dept)
                                        <option value="{{ $dept }}" {{ request('department') == $dept ? 'selected' : '' }}>
                                            {{ $dept }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="location">Location</label>
                                <select class="form-control" id="location" name="location">
                                    <option value="">All Locations</option>
                                    @foreach($locations as $loc)
                                        <option value="{{ $loc }}" {{ request('location') == $loc ? 'selected' : '' }}>
                                            {{ $loc }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="employment_type">Employment Type</label>
                                <select class="form-control" id="employment_type" name="employment_type">
                                    <option value="">All Types</option>
                                    @foreach($employmentTypes as $type)
                                        <option value="{{ $type }}" {{ request('employment_type') == $type ? 'selected' : '' }}>
                                            {{ $type }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="experience_level">Experience Level</label>
                                <select class="form-control" id="experience_level" name="experience_level">
                                    <option value="">All Levels</option>
                                    @foreach($experienceLevels as $level)
                                        <option value="{{ $level }}" {{ request('experience_level') == $level ? 'selected' : '' }}>
                                            {{ $level }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary">
                                <i class="fe fe-search mr-1"></i> Search Jobs
                            </button>
                            <a href="{{ route('applicant.jobs.index') }}" class="btn btn-outline-secondary ml-2">
                                <i class="fe fe-refresh-cw mr-1"></i> Clear Filters
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Job Results -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4 class="header-title">
                    Job Positions 
                    @if(request('search') || request('department') || request('location') || request('employment_type') || request('experience_level'))
                        <span class="text-muted">(Filtered Results)</span>
                    @endif
                </h4>
                <span class="badge badge-primary">{{ $jobs->total() }} positions found</span>
            </div>
            <div class="card-body">
                @if($jobs->count() > 0)
                    <div class="row">
                        @foreach($jobs as $job)
                        <div class="col-lg-6 col-xl-4 mb-4">
                            <div class="card job-card h-100">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-start mb-3">
                                        <div>
                                            <h5 class="card-title mb-1">
                                                <a href="{{ route('applicant.jobs.show', $job) }}" class="text-dark">
                                                    {{ $job->title }}
                                                </a>
                                            </h5>
                                            <p class="text-muted mb-0">{{ $job->department }}</p>
                                        </div>
                                        @if(in_array($job->id, $appliedJobIds))
                                            <span class="badge badge-success">Applied</span>
                                        @endif
                                    </div>
                                    
                                    <div class="mb-3">
                                        <p class="text-muted mb-2">
                                            <i class="fe fe-map-pin mr-1"></i> {{ $job->location }}
                                        </p>
                                        <p class="text-muted mb-2">
                                            <i class="fe fe-briefcase mr-1"></i> {{ $job->employment_type }}
                                        </p>
                                        <p class="text-muted mb-2">
                                            <i class="fe fe-user mr-1"></i> {{ $job->experience_level }}
                                        </p>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <h6 class="text-uppercase text-muted mb-2">Required Skills</h6>
                                        @if($job->skills_required)
                                            @php
                                                $skills = explode(',', $job->skills_required);
                                                $skills = array_map('trim', $skills);
                                            @endphp
                                            @foreach(array_slice($skills, 0, 3) as $skill)
                                                <span class="badge badge-light mr-1">{{ $skill }}</span>
                                            @endforeach
                                            @if(count($skills) > 3)
                                                <span class="badge badge-light">+{{ count($skills) - 3 }} more</span>
                                            @endif
                                        @else
                                            <span class="text-muted">Skills not specified</span>
                                        @endif
                                    </div>
                                    
                                    <div class="mb-3">
                                        <p class="text-muted small">
                                            {{ Str::limit($job->description, 120) }}
                                        </p>
                                    </div>
                                    
                                    <div class="d-flex justify-content-between align-items-center">
                                        <small class="text-muted">
                                            Posted {{ $job->created_at->diffForHumans() }}
                                        </small>
                                        <div>
                                            @if(in_array($job->id, $appliedJobIds))
                                                <a href="{{ route('applicant.applications.index') }}" 
                                                   class="btn btn-success btn-sm">
                                                    <i class="fe fe-check mr-1"></i> Applied
                                                </a>
                                            @else
                                                <a href="{{ route('applicant.jobs.show', $job) }}" 
                                                   class="btn btn-primary btn-sm">
                                                    <i class="fe fe-eye mr-1"></i> View Details
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    
                    <!-- Pagination -->
                    <div class="row">
                        <div class="col-12">
                            <nav aria-label="Job pagination">
                                {{ $jobs->appends(request()->query())->links() }}
                            </nav>
                        </div>
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="fe fe-briefcase fe-48 text-muted mb-3"></i>
                        <h5>No Jobs Found</h5>
                        <p class="text-muted">
                            @if(request('search') || request('department') || request('location') || request('employment_type') || request('experience_level'))
                                No jobs match your current filters. Try adjusting your search criteria.
                            @else
                                No job positions are currently available. Please check back later.
                            @endif
                        </p>
                        @if(request('search') || request('department') || request('location') || request('employment_type') || request('experience_level'))
                            <a href="{{ route('applicant.jobs.index') }}" class="btn btn-primary">
                                <i class="fe fe-refresh-cw mr-1"></i> Clear Filters
                            </a>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Job Search Tips -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4 class="header-title">Job Search Tips</h4>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6><i class="fe fe-lightbulb text-warning mr-2"></i>Optimize Your Search</h6>
                        <ul class="text-muted">
                            <li>Use specific keywords related to your skills and experience</li>
                            <li>Filter by department to find roles in your area of expertise</li>
                            <li>Consider different employment types (Full-time, Part-time, Contract)</li>
                            <li>Look at various experience levels that match your background</li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <h6><i class="fe fe-check-circle text-success mr-2"></i>Application Best Practices</h6>
                        <ul class="text-muted">
                            <li>Tailor your cover letter to each specific position</li>
                            <li>Ensure your resume highlights relevant skills and experience</li>
                            <li>Apply to multiple positions that interest you</li>
                            <li>Follow up on your applications after submission</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
.job-card {
    transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
    border: 1px solid #e3eaef;
}

.job-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}

.job-card .card-title a {
    text-decoration: none;
    color: #2c3e50;
}

.job-card .card-title a:hover {
    color: #007bff;
}

.badge {
    font-size: 0.75rem;
}

.badge-light {
    background-color: #f8f9fa;
    color: #6c757d;
    border: 1px solid #dee2e6;
}

.job-card .badge-success {
    background-color: #28a745;
    color: white;
}

.pagination {
    justify-content: center;
}

.pagination .page-link {
    color: #007bff;
    border-color: #dee2e6;
}

.pagination .page-item.active .page-link {
    background-color: #007bff;
    border-color: #007bff;
}
</style>
@endsection

@section('scripts')
<script>
$(document).ready(function() {
    // Auto-submit form when filters change
    $('#department, #location, #employment_type, #experience_level').on('change', function() {
        $('#jobSearchForm').submit();
    });
    
    // Debounced search for text input
    let searchTimeout;
    $('#search').on('input', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(function() {
            $('#jobSearchForm').submit();
        }, 500);
    });
    
    // Initialize tooltips
    $('[data-toggle="tooltip"]').tooltip();
});
</script>
@endsection

