@extends('layouts.app')

@section('title', 'Probation Review & Outcomes - Admin')

@section('content')
    <!-- Simple Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1">Probation Review & Outcomes</h2>
        </div>
    </div>

    <!-- Simple Stats -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body text-center">
                    <h3>{{ $stats['total_reviews'] ?? 0 }}</h3>
                    <small>Total Reviews</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body text-center">
                    <h3>{{ $stats['regularized'] ?? 0 }}</h3>
                    <small>Regularized</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body text-center">
                    <h3>{{ $stats['extended'] ?? 0 }}</h3>
                    <small>Extended</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-danger text-white">
                <div class="card-body text-center">
                    <h3>{{ $stats['terminated'] ?? 0 }}</h3>
                    <small>Terminated</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Pending Probation Reviews</h5>
        </div>
        <div class="card-body">
            @if(isset($pendingReviews) && is_array($pendingReviews) && count($pendingReviews) > 0)
                <div class="list-group">
                    @foreach(array_slice($pendingReviews, 0, 10) as $review)
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-1">{{ $review['employee_name'] ?? 'Employee Name' }}</h6>
                                <small class="text-muted">{{ $review['position'] ?? 'Position' }} • Ends:
                                    {{ $review['probation_end_date'] ?? 'TBD' }}</small>
                            </div>
                            <div>
                                <button class="btn btn-sm btn-success mr-1">Regularize</button>
                                <button class="btn btn-sm btn-warning mr-1">Extend</button>
                                <button class="btn btn-sm btn-danger">Terminate</button>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-muted text-center">No pending reviews</p>
            @endif
        </div>
    </div>

    <!-- Recent Decisions -->
    <div class="card mt-4">
        <div class="card-header">
            <h5 class="mb-0">Recent Decisions</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h6>Recent Regularizations</h6>
                    @if(isset($recentRegularizations) && is_array($recentRegularizations) && count($recentRegularizations) > 0)
                        <div class="list-group">
                            @foreach(array_slice($recentRegularizations, 0, 5) as $regularization)
                                <div class="list-group-item">
                                    <strong>{{ $regularization['employee_name'] ?? 'Employee Name' }}</strong>
                                    <br>
                                    <small class="text-muted">{{ $regularization['decision_date'] ?? 'Recently' }}</small>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-muted">No recent regularizations</p>
                    @endif
                </div>
                <div class="col-md-6">
                    <h6>Recent Extensions</h6>
                    @if(isset($recentExtensions) && is_array($recentExtensions) && count($recentExtensions) > 0)
                        <div class="list-group">
                            @foreach(array_slice($recentExtensions, 0, 5) as $extension)
                                <div class="list-group-item">
                                    <strong>{{ $extension['employee_name'] ?? 'Employee Name' }}</strong>
                                    <br>
                                    <small class="text-muted">{{ $extension['decision_date'] ?? 'Recently' }}</small>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-muted">No recent extensions</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection