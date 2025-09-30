<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $job->title }} - HR Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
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
                <a class="nav-link" href="{{ route('jobs.public') }}">
                    <i class="fas fa-arrow-left me-1"></i>Back to Jobs
                </a>
                <a class="nav-link" href="{{ route('login') }}">Login</a>
                <a class="nav-link" href="{{ route('register') }}">Register</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('landing') }}">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('jobs.public') }}">Browse Jobs</a></li>
                <li class="breadcrumb-item active">{{ $job->title }}</li>
            </ol>
        </nav>

        <div class="row">
            <div class="col-lg-8">
                <!-- Job Details -->
                <div class="card">
                    <div class="card-body">
                        <h1 class="card-title">{{ $job->title }}</h1>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <p class="mb-2">
                                    <i class="fas fa-building text-primary me-2"></i>
                                    <strong>Department:</strong> {{ $job->department }}
                                </p>
                                <p class="mb-2">
                                    <i class="fas fa-map-marker-alt text-primary me-2"></i>
                                    <strong>Location:</strong> {{ $job->location }}
                                </p>
                            </div>
                            <div class="col-md-6">
                                <p class="mb-2">
                                    <i class="fas fa-clock text-primary me-2"></i>
                                    <strong>Employment Type:</strong> {{ ucfirst($job->employment_type) }}
                                </p>
                                <p class="mb-2">
                                    <i class="fas fa-user text-primary me-2"></i>
                                    <strong>Experience Level:</strong> {{ ucfirst($job->experience_level) }}
                                </p>
                            </div>
                        </div>

                        @if($job->salary_min || $job->salary_max)
                            <div class="alert alert-info">
                                <i class="fas fa-dollar-sign me-2"></i>
                                <strong>Salary Range:</strong>
                                @if($job->salary_min && $job->salary_max)
                                    ${{ number_format($job->salary_min) }} - ${{ number_format($job->salary_max) }}
                                @elseif($job->salary_min)
                                    Starting from ${{ number_format($job->salary_min) }}
                                @elseif($job->salary_max)
                                    Up to ${{ number_format($job->salary_max) }}
                                @endif
                            </div>
                        @endif

                        <h4>Job Description</h4>
                        <div class="mb-4">
                            {!! nl2br(e($job->description)) !!}
                        </div>

                        @if($job->requirements)
                            <h4>Requirements</h4>
                            <div class="mb-4">
                                {!! nl2br(e($job->requirements)) !!}
                            </div>
                        @endif

                        @if($job->skills_required)
                            <h4>Required Skills</h4>
                            <div class="mb-4">
                                @foreach(explode(',', $job->skills_required) as $skill)
                                    <span class="badge bg-primary me-2 mb-2">{{ trim($skill) }}</span>
                                @endforeach
                            </div>
                        @endif

                        @if($job->benefits)
                            <h4>Benefits</h4>
                            <div class="mb-4">
                                {!! nl2br(e($job->benefits)) !!}
                            </div>
                        @endif

                        <div class="alert alert-warning">
                            <i class="fas fa-info-circle me-2"></i>
                            <strong>To apply for this position, please register for an account or login if you already
                                have one.</strong>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <!-- Apply Card -->
                <div class="card">
                    <div class="card-body text-center">
                        <h5 class="card-title">Ready to Apply?</h5>
                        <p class="card-text">Create an account or login to apply for this position.</p>
                        <div class="d-grid gap-2">
                            <a href="{{ route('register') }}" class="btn btn-primary">
                                <i class="fas fa-user-plus me-2"></i>Register to Apply
                            </a>
                            <a href="{{ route('login') }}" class="btn btn-outline-primary">
                                <i class="fas fa-sign-in-alt me-2"></i>Login to Apply
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Job Info -->
                <div class="card mt-3">
                    <div class="card-body">
                        <h6 class="card-title">Job Information</h6>
                        <ul class="list-unstyled">
                            <li class="mb-2">
                                <i class="fas fa-calendar text-muted me-2"></i>
                                Posted: {{ $job->created_at->format('M d, Y') }}
                            </li>
                            @if($job->deadline)
                                <li class="mb-2">
                                    <i class="fas fa-clock text-muted me-2"></i>
                                    Deadline: {{ \Carbon\Carbon::parse($job->deadline)->format('M d, Y') }}
                                </li>
                            @endif
                            <li class="mb-2">
                                <i class="fas fa-eye text-muted me-2"></i>
                                Job ID: #{{ $job->id }}
                            </li>
                        </ul>
                    </div>
                </div>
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