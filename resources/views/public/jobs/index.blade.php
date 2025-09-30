<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Browse Jobs - HR Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }

        .job-card {
            transition: transform 0.2s;
        }

        .job-card:hover {
            transform: translateY(-2px);
        }

        .navbar-brand {
            font-weight: bold;
        }
    </style>
</head>

<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="{{ route('landing') }}">
                <i class="fas fa-briefcase me-2"></i>HR Management System
            </a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="{{ route('login') }}">Login</a>
                <a class="nav-link" href="{{ route('register') }}">Register</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <!-- Header -->
        <div class="row">
            <div class="col-12">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('landing') }}">Home</a></li>
                        <li class="breadcrumb-item active">Browse Jobs</li>
                    </ol>
                </nav>
                <h1 class="display-6 mb-4">Available Job Positions</h1>
            </div>
        </div>

        <!-- Search and Filters -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <form method="GET" action="{{ route('jobs.public') }}">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="search" class="form-label">Search Jobs</label>
                                    <input type="text" class="form-control" id="search" name="search"
                                        value="{{ request('search') }}" placeholder="Job title, skills, or keywords...">
                                </div>
                                <div class="col-md-3">
                                    <label for="department" class="form-label">Department</label>
                                    <select class="form-select" id="department" name="department">
                                        <option value="">All Departments</option>
                                        @foreach($departments as $dept)
                                            <option value="{{ $dept }}" {{ request('department') == $dept ? 'selected' : '' }}>
                                                {{ $dept }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label for="location" class="form-label">Location</label>
                                    <select class="form-select" id="location" name="location">
                                        <option value="">All Locations</option>
                                        @foreach($locations as $loc)
                                            <option value="{{ $loc }}" {{ request('location') == $loc ? 'selected' : '' }}>
                                                {{ $loc }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label for="employment_type" class="form-label">Employment Type</label>
                                    <select class="form-select" id="employment_type" name="employment_type">
                                        <option value="">All Types</option>
                                        @foreach($employmentTypes as $type)
                                            <option value="{{ $type }}" {{ request('employment_type') == $type ? 'selected' : '' }}>
                                                {{ ucfirst($type) }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label for="experience_level" class="form-label">Experience Level</label>
                                    <select class="form-select" id="experience_level" name="experience_level">
                                        <option value="">All Levels</option>
                                        @foreach($experienceLevels as $level)
                                            <option value="{{ $level }}" {{ request('experience_level') == $level ? 'selected' : '' }}>
                                                {{ ucfirst($level) }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6 d-flex align-items-end">
                                    <button type="submit" class="btn btn-primary me-2">
                                        <i class="fas fa-search me-1"></i>Search Jobs
                                    </button>
                                    <a href="{{ route('jobs.public') }}" class="btn btn-outline-secondary">Clear
                                        Filters</a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Job Listings -->
        <div class="row">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h3>Job Positions</h3>
                    <span class="badge bg-primary">{{ $jobs->total() }} positions found</span>
                </div>

                @if($jobs->count() > 0)
                    <div class="row">
                        @foreach($jobs as $job)
                            <div class="col-md-6 col-lg-4 mb-4">
                                <div class="card job-card h-100">
                                    <div class="card-body">
                                        <h5 class="card-title">{{ $job->title }}</h5>
                                        <p class="card-text">
                                            <small class="text-muted">
                                                <i class="fas fa-building me-1"></i>{{ $job->department }}<br>
                                                <i class="fas fa-map-marker-alt me-1"></i>{{ $job->location }}<br>
                                                <i class="fas fa-clock me-1"></i>{{ ucfirst($job->employment_type) }}<br>
                                                <i class="fas fa-user me-1"></i>{{ ucfirst($job->experience_level) }} level
                                            </small>
                                        </p>
                                        @if($job->skills_required)
                                            <div class="mb-2">
                                                <small class="text-muted">Required Skills:</small><br>
                                                @foreach(explode(',', $job->skills_required) as $skill)
                                                    <span class="badge bg-secondary me-1">{{ trim($skill) }}</span>
                                                @endforeach
                                            </div>
                                        @endif
                                        <p class="card-text">
                                            <small class="text-muted">
                                                <i class="fas fa-calendar me-1"></i>Posted
                                                {{ $job->created_at->diffForHumans() }}
                                            </small>
                                        </p>
                                    </div>
                                    <div class="card-footer bg-transparent">
                                        <a href="{{ route('jobs.public.show', $job) }}" class="btn btn-primary btn-sm">
                                            <i class="fas fa-eye me-1"></i>View Details
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Pagination -->
                    <div class="d-flex justify-content-center">
                        {{ $jobs->links() }}
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="fas fa-search fa-3x text-muted mb-3"></i>
                        <h4>No jobs found</h4>
                        <p class="text-muted">Try adjusting your search criteria or check back later for new opportunities.
                        </p>
                        <a href="{{ route('jobs.public') }}" class="btn btn-primary">View All Jobs</a>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-dark text-light py-4 mt-5">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5>HR Management System</h5>
                    <p class="mb-0">Find your next career opportunity with us.</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p class="mb-0">&copy; 2024 HR Management System. All rights reserved.</p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>