@extends('layouts.app')

@section('title', 'Candidate Profile Management - Admin')

@section('content')
    <!-- Simple Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1">Candidate Profile Management</h2>
        </div>
    </div>

    <!-- Simple Stats -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body text-center">
                    <h3>{{ $stats['total_candidates'] ?? 0 }}</h3>
                    <small>Total Candidates</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body text-center">
                    <h3>{{ $stats['active_candidates'] ?? 0 }}</h3>
                    <small>Active</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body text-center">
                    <h3>{{ $stats['shortlisted'] ?? 0 }}</h3>
                    <small>Shortlisted</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body text-center">
                    <h3>{{ $stats['tagged'] ?? 0 }}</h3>
                    <small>Tagged</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Candidate Profiles</h5>
        </div>
        <div class="card-body">
            @if(isset($candidates) && count($candidates) > 0)
                <div class="list-group">
                    @foreach($candidates->take(10) as $candidate)
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-1">{{ $candidate['first_name'] ?? 'John' }} {{ $candidate['last_name'] ?? 'Doe' }}</h6>
                                <small class="text-muted">{{ $candidate['position'] ?? 'Position' }} • {{ $candidate['email'] ?? 'email@example.com' }}</small>
                            </div>
                            <div>
                                <span class="badge badge-{{ $candidate['status'] == 'active' ? 'success' : ($candidate['status'] == 'shortlisted' ? 'warning' : 'secondary') }} mr-2">
                                    {{ ucfirst($candidate['status'] ?? 'pending') }}
                                </span>
                                <button class="btn btn-sm btn-primary">View Profile</button>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-muted text-center">No candidates found</p>
            @endif
        </div>
    </div>

    <!-- Search & Tags -->
    <div class="card mt-4">
        <div class="card-header">
            <h5 class="mb-0">Search & Tags</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h6>Popular Tags</h6>
                    <div class="mb-3">
                        <span class="badge badge-primary mr-1">Software Engineer</span>
                        <span class="badge badge-primary mr-1">Marketing</span>
                        <span class="badge badge-primary mr-1">Sales</span>
                        <span class="badge badge-primary mr-1">Design</span>
                        <span class="badge badge-primary mr-1">Management</span>
                    </div>
                </div>
                <div class="col-md-6">
                    <h6>Recent Searches</h6>
                    <div class="list-group">
                        <div class="list-group-item">
                            <small class="text-muted">"PHP developers with 3+ years experience"</small>
                        </div>
                        <div class="list-group-item">
                            <small class="text-muted">"Marketing specialists in tech industry"</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection