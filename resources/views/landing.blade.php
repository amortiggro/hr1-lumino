@extends('layouts.landing')

@section('title', 'Lumino Shop – Discover Great Products')

@section('styles')
    <style>
        /* Landing page specific styles using template variables */
        .hero-section {
            background: linear-gradient(135deg, #0d6efd, #6610f2);
            color: white;
            padding: 80px 0;
            text-align: center;
        }

        .hero-section h1 {
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 1rem;
        }

        .hero-section p {
            font-size: 1.2rem;
            opacity: 0.9;
            margin-bottom: 2rem;
        }

        .search-box {
            background: white;
            border-radius: 50px;
            padding: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            max-width: 600px;
            margin: 0 auto;
        }

        .search-input {
            border: none;
            outline: none;
            width: 100%;
            padding: 15px 20px;
            border-radius: 25px;
            font-size: 1.1rem;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .search-btn {
            background: var(--primary);
            color: white;
            border: none;
            padding: 15px 30px;
            border-radius: 25px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .search-btn:hover {
            background: var(--blue);
            transform: translateY(-2px);
        }

        .job-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 20px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            border: 1px solid #e9ecef;
        }

        .job-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
        }

        .job-title {
            color: var(--primary);
            font-weight: 700;
            font-size: 1.3rem;
            margin-bottom: 0.5rem;
        }

        .company-name {
            color: var(--secondary);
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .job-meta {
            display: flex;
            gap: 20px;
            margin-bottom: 1rem;
            flex-wrap: wrap;
        }

        .meta-item {
            display: flex;
            align-items: center;
            gap: 5px;
            color: var(--secondary);
            font-size: 0.9rem;
        }

        .meta-item i {
            color: var(--primary);
        }

        .job-description {
            color: var(--gray);
            line-height: 1.6;
            margin-bottom: 1.5rem;
        }

        .apply-btn {
            background: var(--success);
            color: white;
            border: none;
            padding: 10px 25px;
            border-radius: 25px;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .apply-btn:hover {
            background: var(--green);
            transform: translateY(-2px);
            color: white;
            text-decoration: none;
        }

        .stats-section {
            background: white;
            padding: 60px 0;
            margin: 60px 0;
        }

        /* Ecommerce */
        .product-card {
            background: #fff;
            border: 1px solid #e9ecef;
            border-radius: 15px;
            overflow: hidden;
            transition: transform .2s, box-shadow .2s;
            height: 100%;
        }
        .product-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 15px 35px rgba(0,0,0,.12);
        }
        .product-img {
            background: #f8f9fa;
            height: 180px;
            display: block;
            overflow: hidden;
        }
        .product-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }
        .product-body { padding: 16px; }
        .product-title { font-weight: 700; font-size: 1.05rem; }
        .product-price { color: #0d6efd; font-weight: 700; }
        .product-cta { display: flex; gap: 8px; }

        .stat-card {
            text-align: center;
            padding: 30px 20px;
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 0.5rem;
        }

        .stat-label {
            color: var(--secondary);
            font-weight: 600;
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

        .category-badge {
            background: var(--light);
            color: var(--secondary);
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .status-badge {
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .status-active {
            background: #d4edda;
            color: #155724;
        }

        .status-closed {
            background: #f8d7da;
            color: #721c24;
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
@endsection

@section('landing-content')
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="fe fe-shopping-bag me-2"></i>Lumino
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#shop">Shop</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#categories">Categories</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#careers">Careers</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link btn btn-outline-light px-3 me-2" href="{{ route('login') }}">Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link btn btn-light px-3" href="{{ route('register') }}">Create Account</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <h1>Discover Products You’ll Love</h1>
            <p>Shop curated items, best deals, and new arrivals—all in one place</p>

            <div class="search-box">
                <div class="row g-0">
                    <div class="col-md-8">
                        <input type="text" class="search-input" placeholder="Search products, brands, or categories...">
                    </div>
                    <div class="col-md-4">
                        <button class="search-btn w-100">
                            <i class="fe fe-search me-2"></i>Search Store
                        </button>
                    </div>
                </div>
            </div>

            <div class="mt-4">
                <p class="text-white-50 mb-2">First-time here? Create your account for faster checkout</p>
                <a href="{{ route('register') }}" class="btn btn-light btn-lg px-4">
                    <i class="fe fe-user-plus me-2"></i>Create Account
                </a>
            </div>
        </div>
    </section>

    <!-- Featured Products -->
    <section id="shop" class="py-5">
        <div class="container">
            <div class="row mb-4">
                <div class="col-12 text-center">
                    <h2 class="mb-2">Featured Products</h2>
                    <p class="text-muted">Handpicked items from our latest collections</p>
                </div>
            </div>
            <div class="row">
                @php
                    $products = $products ?? [
                        ['title' => 'Smart Watch Pro', 'price' => 199, 'icon' => 'fe fe-watch'],
                        ['title' => 'Wireless Headphones', 'price' => 129, 'icon' => 'fe fe-headphones'],
                        ['title' => '4K Action Camera', 'price' => 259, 'icon' => 'fe fe-camera'],
                        ['title' => 'Portable Speaker', 'price' => 89, 'icon' => 'fe fe-volume-2'],
                        ['title' => 'Gaming Mouse', 'price' => 49, 'icon' => 'fe fe-target'],
                        ['title' => 'Mechanical Keyboard', 'price' => 119, 'icon' => 'fe fe-type'],
                    ];
                @endphp
                @foreach($products as $p)
                    <div class="col-sm-6 col-lg-4 mb-4">
                        <div class="product-card">
                            <div class="product-img">
                                <img
                                    src="{{ $p['image'] ?? ('https://source.unsplash.com/featured/480x360/?' . urlencode($p['title'])) }}"
                                    alt="{{ $p['title'] }}"
                                    loading="lazy"
                                />
                            </div>
                            <div class="product-body">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <div class="product-title">{{ $p['title'] }}</div>
                                    <div class="product-price">${{ number_format($p['price'], 2) }}</div>
                                </div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="text-muted small"><i class="fe fe-truck me-1"></i>Free Shipping</div>
                                    <div class="product-cta">
                                        <button class="btn btn-sm btn-primary">Add to Cart</button>
                                        <button class="btn btn-sm btn-outline-secondary">Details</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-section">
        <div class="container">
            <div class="row">
                <div class="col-md-3">
                    <div class="stat-card">
                        <div class="stat-number">{{ $stats['products'] ?? 240 }}</div>
                        <div class="stat-label">Products</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card">
                        <div class="stat-number">{{ $stats['orders'] ?? 12_430 }}</div>
                        <div class="stat-label">Orders</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card">
                        <div class="stat-number">{{ $stats['customers'] ?? 8_210 }}</div>
                        <div class="stat-label">Customers</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card">
                        <div class="stat-number">{{ $stats['countries'] ?? 32 }}</div>
                        <div class="stat-label">Countries</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Careers: Job Listings Section -->
    <section id="careers" class="py-5">
        <div class="container">
            <div class="row mb-4">
                <div class="col-12">
                    <h2 class="text-center mb-3">We’re Hiring</h2>
                    <p class="text-center text-muted">Explore open roles and grow your career with us</p>
                </div>
            </div>

            @if(isset($jobPostings) && count($jobPostings) > 0)
                <div class="row">
                    @foreach($jobPostings as $posting)
                        <div class="col-lg-6 col-xl-4 mb-4">
                            <div class="job-card">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <div>
                                        <h5 class="job-title">{{ $posting->title }}</h5>
                                        <p class="company-name mb-1">{{ $posting->department }}</p>
                                    </div>
                                    <span class="status-badge status-active">
                                        Active
                                    </span>
                                </div>

                                <div class="job-meta">
                                    <div class="meta-item">
                                        <i class="fe fe-map-pin"></i>
                                        <span>{{ $posting->location }}</span>
                                    </div>
                                    <div class="meta-item">
                                        <i class="fe fe-briefcase"></i>
                                        <span>{{ ucfirst($posting->employment_type) }}</span>
                                    </div>
                                    <div class="meta-item">
                                        <i class="fe fe-clock"></i>
                                        <span>{{ $posting->created_at ? $posting->created_at->diffForHumans() : 'Recently' }}</span>
                                    </div>
                                    @if($posting->salary_min && $posting->salary_max)
                                        <div class="meta-item">
                                            <i class="fe fe-dollar-sign"></i>
                                            <span>${{ number_format($posting->salary_min, 0) }} -
                                                ${{ number_format($posting->salary_max, 0) }}</span>
                                        </div>
                                    @endif
                                </div>

                                <div class="mb-3">
                                    <span class="category-badge">{{ $posting->department }}</span>
                                    @if($posting->experience_level)
                                        <span class="category-badge ms-2">{{ ucfirst($posting->experience_level) }}</span>
                                    @endif
                                </div>

                                <p class="job-description">
                                    {{ Str::limit($posting->description, 150) }}
                                </p>

                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="text-muted small">
                                        <i class="fe fe-users me-1"></i>
                                        {{ $posting->applications->count() }} applications
                                    </div>
                                    <a href="{{ route('jobs.public.show', $posting->id) }}" class="apply-btn">
                                        <i class="fe fe-send me-2"></i>Apply Now
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                @if(isset($jobPostings) && method_exists($jobPostings, 'links'))
                    <div class="d-flex justify-content-center mt-5">
                        {{ $jobPostings->links() }}
                    </div>
                @endif
            @else
                <div class="text-center py-5">
                    <i class="fe fe-briefcase" style="font-size: 4rem; color: #ccc;"></i>
                    <h4 class="mt-3 text-muted">No Open Positions</h4>
                    <p class="text-muted">We don't have any open positions at the moment. Please check back later!</p>
                </div>
            @endif
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="py-5 bg-light">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h2>Why Work With Us?</h2>
                    <p class="lead">We're committed to creating an environment where talented individuals can thrive and
                        grow their careers.</p>
                    <ul class="list-unstyled">
                        <li class="mb-2"><i class="fe fe-check text-success me-2"></i>Competitive salary and benefits
                        </li>
                        <li class="mb-2"><i class="fe fe-check text-success me-2"></i>Professional development
                            opportunities</li>
                        <li class="mb-2"><i class="fe fe-check text-success me-2"></i>Flexible work arrangements</li>
                        <li class="mb-2"><i class="fe fe-check text-success me-2"></i>Inclusive and diverse workplace
                        </li>
                    </ul>
                </div>
                <div class="col-lg-6 text-center">
                    <i class="fe fe-users" style="font-size: 8rem; color: var(--primary);"></i>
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
                        <li><a href="#jobs">Open Positions</a></li>
                        <li><a href="#about">About Us</a></li>
                        <li><a href="#contact">Contact</a></li>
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
@endsection

@section('scripts')
    <script>
        // Simple search functionality
        document.querySelector('.search-btn').addEventListener('click', function () {
            const searchTerm = document.querySelector('.search-input').value;
            if (searchTerm.trim()) {
                // Filter jobs based on search term
                const jobCards = document.querySelectorAll('.job-card');
                jobCards.forEach(card => {
                    const title = card.querySelector('.job-title').textContent.toLowerCase();
                    const description = card.querySelector('.job-description').textContent.toLowerCase();
                    const searchLower = searchTerm.toLowerCase();
                    if (title.includes(searchLower) || description.includes(searchLower)) {
                        card.style.display = 'block';
                    } else {
                        card.style.display = 'none';
                    }
                });
            }
        });
        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    </script>
@endsection