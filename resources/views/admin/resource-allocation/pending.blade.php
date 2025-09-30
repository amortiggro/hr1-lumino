@extends('layouts.app')

@section('title', 'Pending Allocations - Admin')

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Pending Allocations</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <div class="btn-group mr-2">
                <a href="{{ route('admin.resource-allocation.index') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="fe fe-arrow-left"></i> Back to Dashboard
                </a>
                <form method="POST" action="{{ route('admin.resource-allocation.auto-allocate') }}"
                    style="display: inline;">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-primary">
                        <i class="fe fe-zap"></i> Auto Allocate All
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Applications Pending Allocation ({{ $pendingApplications->count() }})</h5>
        </div>
        <div class="card-body">
            @if($pendingApplications->count() > 0)
                <div class="table-responsive">
                    <table class="table table-striped table-sm">
                        <thead>
                            <tr>
                                <th>Application #</th>
                                <th>Candidate Name</th>
                                <th>Position</th>
                                <th>Source</th>
                                <th>Created</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pendingApplications as $application)
                                <tr>
                                    <td>{{ $application->application_number }}</td>
                                    <td>{{ $application->full_name }}</td>
                                    <td>{{ $application->position_applied }}</td>
                                    <td>
                                        <span
                                            class="badge badge-{{ $application->source == 'manual' ? 'primary' : ($application->source == 'csv' ? 'success' : 'info') }}">
                                            {{ ucfirst($application->source) }}
                                        </span>
                                    </td>
                                    <td>{{ $application->created_at->format('M d, Y') }}</td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('admin.applications.show', $application) }}"
                                                class="btn btn-sm btn-outline-primary">
                                                <i class="fe fe-eye"></i> View
                                            </a>

                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-center">
                    {{ $pendingApplications->links() }}
                </div>
            @else
                <div class="text-center py-4">
                    <i class="fe fe-check-circle fe-3x text-success"></i>
                    <h5 class="mt-3">No pending allocations</h5>
                    <p class="text-muted">All applications have been allocated to recruiters or departments.</p>
                </div>
            @endif
        </div>
    </div>


@endsection