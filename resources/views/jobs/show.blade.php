<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Job Details">
    <meta name="author" content="">
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    <title>{{ $jobPosting->job_title ?? 'Job Details' }} - Lumino</title>
    
    <!-- Simple bar CSS -->
    <link rel="stylesheet" href="{{ asset('css/simplebar.css') }}">
    <!-- Fonts CSS -->
    <link href="https://fonts.googleapis.com/css2?family=Overpass:ital,wght@0,100;0,200;0,300;0,400;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,600;1,700;1,800;1,900&amp;display=swap" rel="stylesheet">
    <!-- Icons CSS -->
    <link rel="stylesheet" href="{{ asset('css/feather.css') }}">
    <!-- App CSS -->
    <link rel="stylesheet" href="{{ asset('css/app-light.css') }}" id="lightTheme">
    
    <style>
        /* Job detail specific styles using template variables */
        .job-header {
            background: white;
            padding: 40px 0;
            border-bottom: 1px solid #e9ecef;
            position: relative;
        }
        
        .job-header .col-lg-4 {
            position: sticky;
            top: 20px;
        }
        
        .job-title {
            color: var(--primary);
            font-weight: 700;
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }
        
        .company-name {
            color: var(--secondary);
            font-weight: 600;
            font-size: 1.2rem;
            margin-bottom: 1rem;
        }
        
        .job-meta {
            display: flex;
            gap: 30px;
            margin-bottom: 1.5rem;
            flex-wrap: wrap;
        }
        
        .meta-item {
            display: flex;
            align-items: center;
            gap: 8px;
            color: var(--secondary);
            font-size: 1rem;
        }
        
        .meta-item i {
            color: var(--primary);
            font-size: 1.2rem;
        }
        
        .apply-section {
            background: linear-gradient(135deg, #28a745, #20c997);
            padding: 30px;
            border-radius: 15px;
            text-align: center;
            color: white;
            box-shadow: 0 10px 30px rgba(40, 167, 69, 0.3);
            margin-bottom: 20px;
        }
        
        .apply-section h4 {
            color: white;
            font-weight: 700;
        }
        
        .apply-section p {
            color: rgba(255, 255, 255, 0.9);
        }
        
        .apply-btn {
            background: white;
            color: #28a745;
            border: 2px solid white;
            padding: 15px 40px;
            border-radius: 30px;
            font-weight: 700;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }
        
        .apply-btn:hover {
            background: transparent;
            color: white;
            border-color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }
        
        .job-content {
            background: white;
            padding: 40px;
            border-radius: 15px;
            margin: 30px 0;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
        }
        
        .section-title {
            color: var(--primary);
            font-weight: 700;
            margin-bottom: 1.5rem;
            padding-bottom: 10px;
            border-bottom: 2px solid var(--light);
        }
        
        .back-btn {
            background: var(--secondary);
            color: white;
            border: none;
            padding: 10px 25px;
            border-radius: 25px;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }
        
        .back-btn:hover {
            background: var(--gray);
            color: white;
            transform: translateY(-2px);
        }
        
        .category-badge {
            background: var(--light);
            color: var(--secondary);
            padding: 8px 20px;
            border-radius: 25px;
            font-size: 0.9rem;
            font-weight: 600;
        }
        
        .status-badge {
            padding: 8px 20px;
            border-radius: 25px;
            font-size: 0.9rem;
            font-weight: 600;
        }
        
        .status-active {
            background: #d4edda;
            color: #155724;
        }
        
        .footer {
            background: var(--dark);
            color: white;
            padding: 40px 0 20px;
            margin-top: 60px;
        }
        
        .footer h5 {
            color: var(--primary);
            margin-bottom: 1rem;
        }
        
        .footer a {
            color: #adb5bd;
            text-decoration: none;
            transition: color 0.3s ease;
        }
        
        .footer a:hover {
            color: white;
        }
        
        .navbar {
            background: linear-gradient(135deg, var(--primary), var(--blue));
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        
        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
        }
    </style>
</head>

<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <i class="fe fe-briefcase me-2"></i>Lumino
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}">Back to Jobs</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('login') }}">Admin Login</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Job Header -->
    <section class="job-header">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <h1 class="job-title">{{ $jobPosting->job_title ?? 'Job Title' }}</h1>
                    <p class="company-name">{{ $jobPosting->department ?? 'Department' }}</p>
                    
                    <div class="job-meta">
                        <div class="meta-item">
                            <i class="fe fe-map-pin"></i>
                            <span>{{ $jobPosting->location ?? 'Location' }}</span>
                        </div>
                        <div class="meta-item">
                            <i class="fe fe-briefcase"></i>
                            <span>{{ ucfirst($jobPosting->employment_type ?? 'Full-time') }}</span>
                        </div>
                        <div class="meta-item">
                            <i class="fe fe-clock"></i>
                            <span>{{ $jobPosting->created_at ? $jobPosting->created_at->diffForHumans() : 'Recently' }}</span>
                        </div>
                        <div class="meta-item">
                            <i class="fe fe-users"></i>
                            <span>0 applications</span>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <span class="category-badge">{{ $jobPosting->department ?? 'Department' }}</span>
                        <span class="status-badge status-active ms-2">Approved</span>
                    </div>
                    
                    <!-- Prominent Apply Button for Non-Authenticated Users -->
                    @guest
                        <div class="mt-4">
                            <a href="{{ route('register') }}" class="btn btn-success btn-lg me-3">
                                <i class="fe fe-user-plus me-2"></i>Apply Now - Create Account
                            </a>
                            <a href="{{ route('login') }}" class="btn btn-outline-primary btn-lg">
                                <i class="fe fe-log-in me-2"></i>Already Have Account? Login
                            </a>
                        </div>
                    @endguest
                </div>
                
                <div class="col-lg-4">
                    <div class="apply-section">
                        <h4 class="mb-3">🚀 Ready to Apply?</h4>
                        <p class="mb-4">This is your opportunity to join our team!</p>
                        @auth
                            @if(auth()->user()->role === 'applicant')
                                <a href="{{ route('applicant.jobs.show', $jobPosting->id) }}" class="apply-btn">
                                    <i class="fe fe-send me-2"></i>Apply Now
                                </a>
                            @else
                                <a href="{{ route('login') }}" class="apply-btn">
                                    <i class="fe fe-log-in me-2"></i>Switch to Applicant Account
                                </a>
                            @endif
                        @else
                            <a href="{{ route('login') }}" class="apply-btn">
                                <i class="fe fe-log-in me-2"></i>Login to Apply
                            </a>
                            <p class="text-muted mt-2 small">Don't have an account? <a href="{{ route('register') }}">Create one here</a></p>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Job Content -->
    <section class="job-content">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <div class="mb-5">
                        <h3 class="section-title">Job Description</h3>
                        <div class="job-description">
                            {!! nl2br(e($jobPosting->job_description ?? 'Job description not available')) !!}
                        </div>
                    </div>
                    
                    @if($jobPosting->requirements)
                    <div class="mb-5">
                        <h3 class="section-title">Requirements</h3>
                        <div class="requirements">
                            {!! nl2br(e($jobPosting->requirements)) !!}
                        </div>
                    </div>
                    @endif
                    
                    @if($jobPosting->responsibilities)
                    <div class="mb-5">
                        <h3 class="section-title">Responsibilities</h3>
                        <div class="responsibilities">
                            {!! nl2br(e($jobPosting->responsibilities)) !!}
                        </div>
                    </div>
                    @endif
                    
                    @if($jobPosting->benefits)
                    <div class="mb-5">
                        <h3 class="section-title">Benefits & Perks</h3>
                        <div class="benefits">
                            {!! nl2br(e($jobPosting->benefits)) !!}
                        </div>
                    </div>
                    @endif
                </div>
                
                <div class="col-lg-4">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">Job Details</h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <strong>Department:</strong>
                                <p class="mb-0">{{ $jobPosting->department ?? 'Not specified' }}</p>
                            </div>
                            <div class="mb-3">
                                <strong>Location:</strong>
                                <p class="mb-0">{{ $jobPosting->location ?? 'Not specified' }}</p>
                            </div>
                            <div class="mb-3">
                                <strong>Employment Type:</strong>
                                <p class="mb-0">{{ ucfirst($jobPosting->employment_type ?? 'Not specified') }}</p>
                            </div>
                            <div class="mb-3">
                                <strong>Experience Level:</strong>
                                <p class="mb-0">{{ $jobPosting->experience_level ?? 'Not specified' }}</p>
                            </div>
                            <div class="mb-3">
                                <strong>Posted:</strong>
                                <p class="mb-0">{{ $jobPosting->created_at ? $jobPosting->created_at->format('M d, Y') : 'Recently' }}</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="text-center mt-3">
                        <a href="{{ route('home') }}" class="back-btn">
                            <i class="fe fe-arrow-left me-2"></i>Back to Jobs
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-4">
                    <h5><i class="fe fe-briefcase me-2"></i>Lumino</h5>
                    <p>Connecting talented professionals with exciting career opportunities.</p>
                </div>
                <div class="col-lg-4">
                    <h5>Quick Links</h5>
                    <ul class="list-unstyled">
                        <li><a href="{{ route('home') }}">All Jobs</a></li>
                                                        <li><a href="{{ route('login') }}">Admin Portal</a></li>
                    </ul>
                </div>
                <div class="col-lg-4">
                    <h5>Contact Info</h5>
                    <ul class="list-unstyled">
                        <li><i class="fe fe-mail me-2"></i>careers@company.com</li>
                        <li><i class="fe fe-phone me-2"></i>+1 (555) 123-4567</li>
                        <li><i class="fe fe-map-pin me-2"></i>123 Business St, City, State</li>
                    </ul>
                </div>
            </div>
            <hr class="my-4">
            <div class="text-center">
                <p>&copy; {{ date('Y') }} Lumino. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
