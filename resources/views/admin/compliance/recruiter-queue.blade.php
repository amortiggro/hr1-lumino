@extends('layouts.app')

@section('title', 'Recruiter Review Queue - Compliance')

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Recruiter Review Queue</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <div class="btn-group mr-2">
                <a href="{{ route('admin.compliance.index') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="fe fe-arrow-left"></i> Back to Dashboard
                </a>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">Queue Filters</h5>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('admin.compliance.recruiter-queue') }}" class="row">
                <div class="col-md-4">
                    <label for="recruiter_id">Recruiter</label>
                    <select name="recruiter_id" id="recruiter_id" class="form-control">
                        <option value="">All Recruiters</option>
                        @foreach($recruiters as $recruiter)
                            <option value="{{ $recruiter->id }}" {{ request('recruiter_id') == $recruiter->id ? 'selected' : '' }}>
                                {{ $recruiter->full_name }} ({{ $recruiter->allocations()->where('status', 'active')->count() }} in queue)
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="status">Status</label>
                    <select name="status" id="status" class="form-control">
                        <option value="">All Statuses</option>
                        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label>&nbsp;</label>
                    <div>
                        <button type="submit" class="btn btn-primary">Filter</button>
                        <a href="{{ route('admin.compliance.recruiter-queue') }}" class="btn btn-secondary">Clear</a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Recruiter Statistics -->
    <div class="row mb-4">
        @foreach($recruiters as $recruiter)
            @php
                $stats = $queueStats[$recruiter->id] ?? [];
                $totalAllocated = $stats['total_allocated'] ?? 0;
                $completedToday = $stats['completed_today'] ?? 0;
                $avgTime = $stats['avg_completion_time'] ?? 0;
            @endphp
            <div class="col-md-3">
                <div class="card border-left-info shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-info text-uppercase mb-1">{{ $recruiter->full_name }}</div>
                                <div class="h6 mb-0 font-weight-bold text-gray-800">{{ $totalAllocated }} in queue</div>
                                <div class="text-xs text-muted">Completed today: {{ $completedToday }}</div>
                                @if($avgTime > 0)
                                    <div class="text-xs text-muted">Avg: {{ number_format($avgTime, 1) }} hours</div>
                                @endif
                            </div>
                            <div class="col-auto">
                                <i class="fe fe-user-check fe-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Queue Table -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Review Queue</h5>
        </div>
        <div class="card-body">
            @if($allocations->count() > 0)
                <div class="table-responsive">
                    <table class="table table-striped table-sm">
                        <thead>
                            <tr>
                                <th>Candidate</th>
                                <th>Position</th>
                                <th>Recruiter</th>
                                <th>Allocated</th>
                                <th>Compliance Score</th>
                                <th>Status</th>
                                <th>Notes</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($allocations as $allocation)
                                @php
                                    $candidate = $allocation->application->candidate;
                                    $recruiter = $allocation->recruiter;
                                @endphp
                                <tr>
                                    <td>
                                        <div>
                                            <strong>{{ $candidate->full_name }}</strong>
                                            <br>
                                            <small class="text-muted">{{ $candidate->email }}</small>
                                        </div>
                                    </td>
                                    <td>{{ $allocation->application->position_applied ?? 'N/A' }}</td>
                                    <td>{{ $recruiter->full_name }}</td>
                                    <td>{{ $allocation->allocated_at->format('M d, Y H:i') }}</td>
                                    <td>
                                        @if($candidate->screening_score)
                                            <span class="badge badge-{{ $candidate->screening_score >= 80 ? 'success' : ($candidate->screening_score >= 60 ? 'warning' : 'danger') }}">
                                                {{ number_format($candidate->screening_score, 1) }}%
                                            </span>
                                        @else
                                            <span class="badge badge-secondary">Not Scored</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($candidate->recruitment_status == 'new')
                                            <span class="badge badge-info">New</span>
                                        @elseif($candidate->recruitment_status == 'under_review')
                                            <span class="badge badge-warning">Under Review</span>
                                        @elseif($candidate->recruitment_status == 'shortlisted')
                                            <span class="badge badge-success">Shortlisted</span>
                                        @elseif($candidate->recruitment_status == 'rejected')
                                            <span class="badge badge-danger">Rejected</span>
                                        @elseif($candidate->recruitment_status == 'hired')
                                            <span class="badge badge-success">Hired</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($candidate->notes->count() > 0)
                                            <span class="badge badge-info">{{ $candidate->notes->count() }} notes</span>
                                        @else
                                            <span class="text-muted small">No notes</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('admin.candidates.show', $candidate) }}"
                                                class="btn btn-sm btn-outline-primary" title="View Profile">
                                                <i class="fe fe-eye"></i>
                                            </a>

                                            <button type="button" class="btn btn-sm btn-outline-warning dropdown-toggle dropdown-toggle-split"
                                                data-toggle="dropdown">
                                                <span class="sr-only">Toggle Dropdown</span>
                                            </button>
                                            <div class="dropdown-menu">
                                                <form method="POST" action="{{ route('admin.compliance.update-candidate-status', $candidate) }}" class="d-inline">
                                                    @csrf
                                                    <input type="hidden" name="recruitment_status" value="under_review">
                                                    <button type="submit" class="dropdown-item">Mark Under Review</button>
                                                </form>
                                                <form method="POST" action="{{ route('admin.compliance.update-candidate-status', $candidate) }}" class="d-inline">
                                                    @csrf
                                                    <input type="hidden" name="recruitment_status" value="shortlisted">
                                                    <button type="submit" class="dropdown-item">Mark Shortlisted</button>
                                                </form>
                                                <form method="POST" action="{{ route('admin.compliance.update-candidate-status', $candidate) }}" class="d-inline">
                                                    @csrf
                                                    <input type="hidden" name="recruitment_status" value="rejected">
                                                    <button type="submit" class="dropdown-item">Mark Rejected</button>
                                                </form>
                                                <div class="dropdown-divider"></div>
                                                <form method="POST" action="{{ route('admin.resource-allocation.complete', $allocation) }}" class="d-inline">
                                                    @csrf
                                                    <button type="submit" class="dropdown-item">Complete Review</button>
                                                </form>
                                            </div>
                                        </div>


                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-center">
                    {{ $allocations->links() }}
                </div>
            @else
                <div class="text-center py-4">
                    <i class="fe fe-users fe-3x text-muted"></i>
                    <h5 class="mt-3">No candidates in queue</h5>
                    <p class="text-muted">No candidates are currently assigned to recruiters for review.</p>
                </div>
            @endif
        </div>
    </div>
@endsection
