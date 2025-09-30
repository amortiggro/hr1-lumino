@extends('layouts.app')

@section('title', 'Page Not Found')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header bg-warning text-dark">
                        <h4 class="mb-0">
                            <i class="fe fe-search mr-2"></i>
                            Page Not Found
                        </h4>
                    </div>
                    <div class="card-body text-center">
                        <div class="mb-4">
                            <i class="fe fe-search text-warning" style="font-size: 4rem;"></i>
                        </div>

                        <h2 class="text-warning mb-3">404 - Page Not Found</h2>
                        <p class="text-muted mb-4">
                            The page you're looking for doesn't exist or has been moved.
                        </p>

                        <div class="alert alert-info">
                            <strong>What happened?</strong><br>
                            The requested URL was not found on this server.
                        </div>

                        <div class="mt-4">
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-primary mr-2">
                                <i class="fe fe-home mr-1"></i>
                                Go to Dashboard
                            </a>
                            <a href="{{ url()->previous() }}" class="btn btn-secondary">
                                <i class="fe fe-arrow-left mr-1"></i>
                                Go Back
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection







