@extends('layouts.hr-staff')

@section('title', 'Job Management')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1">Job Management</h2>
            <p class="text-muted mb-0">Manage available positions and job postings</p>
        </div>
        <a href="{{ route('hr-staff.jobs.create') }}" class="btn btn-primary">
            <i class="fe fe-plus mr-1"></i>Create New Job
        </a>
    </div>

    <!-- Filters -->
    <div class="card mb-3">
        <div class="card-body">
            <form method="GET" action="{{ route('hr-staff.jobs.index') }}" class="row g-3">
                <div class="col-md-4">
                    <input type="text" name="search" class="form-control" placeholder="Search jobs..."
                        value="{{ request('search') }}">
                </div>
                <div class="col-md-3">
                    <select name="department" class="form-select">
                        <option value="">All Departments</option>
                        @foreach($departments as $dept)
                            <option value="{{ $dept }}" {{ request('department') == $dept ? 'selected' : '' }}>
                                {{ $dept }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <select name="status" class="form-select">
                        <option value="">All Statuses</option>
                        <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                        <option value="pending_approval" {{ request('status') == 'pending_approval' ? 'selected' : '' }}>
                            Pending Approval</option>
                        <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                        <option value="archived" {{ request('status') == 'archived' ? 'selected' : '' }}>Archived</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">Filter</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Job Postings</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Position</th>
                            <th>Department</th>
                            <th>Status</th>
                            <th>Applications</th>
                            <th>Posted Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($jobs as $job)
                            <tr>
                                <td>
                                    <div>
                                        <strong>{{ $job->job_title }}</strong>
                                        <br>
                                        <small class="text-muted">{{ $job->location }}</small>
                                    </div>
                                </td>
                                <td>{{ $job->department }}</td>
                                <td>
                                    <span
                                        class="badge bg-{{ $job->status === 'approved' ? 'success' : ($job->status === 'pending_approval' ? 'warning' : ($job->status === 'draft' ? 'secondary' : 'danger')) }}">
                                        {{ ucfirst(str_replace('_', ' ', $job->status)) }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-info">0</span>
                                </td>
                                <td>{{ $job->created_at->format('M d, Y') }}</td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('hr-staff.jobs.show', $job) }}"
                                            class="btn btn-sm btn-outline-primary">
                                            <i class="fe fe-eye"></i>
                                        </a>
                                        @if($job->status === 'draft')
                                            <a href="{{ route('hr-staff.jobs.edit', $job) }}"
                                                class="btn btn-sm btn-outline-secondary">
                                                <i class="fe fe-edit"></i>
                                            </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    <i class="fe fe-briefcase fe-32 mb-2"></i>
                                    <p>No job postings found</p>
                                    <a href="{{ route('hr-staff.jobs.create') }}" class="btn btn-sm btn-primary">
                                        Create Your First Job Posting
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection