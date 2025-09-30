@extends('layouts.admin')

@section('title', 'Hiring Decisions - HR1 System')

@section('content')
    <div class="container-fluid">
        <!-- Hero Section with Timeline Visual -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card bg-gradient-success text-white">
                    <div class="card-body py-5">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <h1 class="display-4 mb-3">
                                    <i class="fe fe-award mr-3"></i>
                                    Hiring Decisions
                                </h1>
                                <p class="lead mb-0">Review and approve candidates for final hiring decisions</p>
                            </div>
                            <div class="col-md-4 text-center">
                                <div class="timeline-indicator">
                                    <div class="timeline-step active">
                                        <i class="fe fe-check-circle"></i>
                                        <span>Review</span>
                                    </div>
                                    <div class="timeline-step">
                                        <i class="fe fe-clock"></i>
                                        <span>Decision</span>
                                    </div>
                                    <div class="timeline-step">
                                        <i class="fe fe-send"></i>
                                        <span>Notify</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Decision Statistics -->
        <div class="row mb-4">
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="card bg-white border-0 shadow-sm h-100">
                    <div class="card-body text-center">
                        <div class="decision-stat approved">
                            <i class="fe fe-thumbs-up"></i>
                            <h3 class="mt-3 mb-1">{{ $stats['approved'] ?? 0 }}</h3>
                            <p class="text-muted mb-0">Approved</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="card bg-white border-0 shadow-sm h-100">
                    <div class="card-body text-center">
                        <div class="decision-stat denied">
                            <i class="fe fe-thumbs-down"></i>
                            <h3 class="mt-3 mb-1">{{ $stats['denied'] ?? 0 }}</h3>
                            <p class="text-muted mb-0">Denied</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="card bg-white border-0 shadow-sm h-100">
                    <div class="card-body text-center">
                        <div class="decision-stat pending">
                            <i class="fe fe-pause-circle"></i>
                            <h3 class="mt-3 mb-1">{{ $stats['pending'] ?? 0 }}</h3>
                            <p class="text-muted mb-0">Pending</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="card bg-white border-0 shadow-sm h-100">
                    <div class="card-body text-center">
                        <div class="decision-stat total">
                            <i class="fe fe-bar-chart-2"></i>
                            <h3 class="mt-3 mb-1">{{ $stats['total'] ?? 0 }}</h3>
                            <p class="text-muted mb-0">Total</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Applications Grid Layout -->
        <div class="row">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">
                                <i class="fe fe-users mr-2 text-success"></i>
                                Candidates Awaiting Decision
                            </h5>
                            <div class="btn-group" role="group">
                                <a href="{{ route('admin.requisition-reviews.index') }}" class="btn btn-primary btn-sm">
                                    <i class="fe fe-file-text mr-1"></i>Requisition Reviews
                                </a>
                                <button type="button" class="btn btn-outline-success btn-sm">
                                    <i class="fe fe-filter mr-1"></i>Filter
                                </button>
                                <button type="button" class="btn btn-outline-primary btn-sm">
                                    <i class="fe fe-download mr-1"></i>Export
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            @forelse($applications as $application)
                                <div class="col-lg-6 col-xl-4 mb-4">
                                    <div class="candidate-card">
                                        <div class="candidate-header">
                                            <div class="candidate-avatar">
                                                <i class="fe fe-user"></i>
                                            </div>
                                            <div class="candidate-info">
                                                <h6 class="mb-1">{{ $application->applicant->name ?? 'N/A' }}</h6>
                                                <small class="text-muted">{{ $application->job->title ?? 'N/A' }}</small>
                                            </div>
                                            <div class="candidate-status">
                                                <span class="badge badge-warning badge-pill">
                                                    <i class="fe fe-clock mr-1"></i>Pending
                                                </span>
                                            </div>
                                        </div>
                                        <div class="candidate-body">
                                            <div class="candidate-details">
                                                <div class="detail-item">
                                                    <i class="fe fe-mail text-muted"></i>
                                                    <span>{{ $application->email ?? 'N/A' }}</span>
                                                </div>
                                                <div class="detail-item">
                                                    <i class="fe fe-calendar text-muted"></i>
                                                    <span>Applied {{ $application->created_at->diffForHumans() }}</span>
                                                </div>
                                                <div class="detail-item">
                                                    <i class="fe fe-file-text text-muted"></i>
                                                    <span>{{ Str::limit($application->cover_letter ?? 'No cover letter', 50) }}</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="candidate-footer">
                                            <div class="btn-group w-100" role="group">
                                                <a href="{{ route('admin.requisition-reviews.show', $application->requisitions->first()) }}"
                                                    class="btn btn-outline-primary btn-sm">
                                                    <i class="fe fe-eye mr-1"></i>Review
                                                </a>
                                                @if($application->requisitions->isNotEmpty())
                                                    <a href="{{ route('admin.requisition-reviews.show', $application->requisitions->first()) }}"
                                                        class="btn btn-success btn-sm">
                                                        <i class="fe fe-check mr-1"></i>Approve
                                                    </a>
                                                    <a href="{{ route('admin.requisition-reviews.show', $application->requisitions->first()) }}"
                                                        class="btn btn-danger btn-sm">
                                                        <i class="fe fe-x mr-1"></i>Decline
                                                    </a>
                                                @else
                                                    <span class="btn btn-secondary btn-sm disabled">
                                                        <i class="fe fe-info mr-1"></i>No Requisition
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="col-12">
                                    <div class="text-center py-5">
                                        <div class="empty-state">
                                            <i class="fe fe-award fe-64 text-muted mb-3"></i>
                                            <h5>No candidates awaiting decision</h5>
                                            <p class="text-muted">All applications have been processed or are still in review.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pagination -->
        @if($applications->hasPages())
            <div class="row mt-4">
                <div class="col-12">
                    <div class="d-flex justify-content-center">
                        {{ $applications->links() }}
                    </div>
                </div>
            </div>
        @endif
    </div>

    <!-- Decisions Table -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fe fe-list mr-2 text-primary"></i>
                        Recent Hiring Decisions
                    </h5>
                </div>
                <div class="card-body">
                    @if(isset($decisions) && $decisions->count())
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Decision Date</th>
                                        <th>Applicant</th>
                                        <th>Position</th>
                                        <th>Decision</th>
                                        <th>By</th>
                                        <th>Notes</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($decisions as $decision)
                                        <tr>
                                            <td>{{ optional($decision->decision_date)->format('M d, Y H:i') }}</td>
                                            <td>{{ $decision->application->applicant->name ?? 'N/A' }}</td>
                                            <td>{{ $decision->application->job->title ?? 'N/A' }}</td>
                                            <td>
                                                @if($decision->decision === 'approved')
                                                    <span class="badge badge-success">Approved</span>
                                                @elseif($decision->decision === 'denied')
                                                    <span class="badge badge-danger">Denied</span>
                                                @else
                                                    <span class="badge badge-secondary">{{ ucfirst($decision->decision) }}</span>
                                                @endif
                                            </td>
                                            <td>{{ $decision->admin->name ?? 'System' }}</td>
                                            <td>{{ Str::limit($decision->decision_notes ?? '—', 60) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="d-flex justify-content-end">
                            {{ $decisions->links() }}
                        </div>
                    @else
                        <div class="text-center text-muted py-4">No decisions recorded yet.</div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Decision Modal -->
    <div class="modal fade" id="decisionModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-gradient-success text-white">
                    <h5 class="modal-title">
                        <i class="fe fe-award mr-2"></i>
                        Make Hiring Decision
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <form id="decisionForm" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="font-weight-bold">
                                        <i class="fe fe-flag mr-1"></i>Decision
                                    </label>
                                    <div class="decision-options">
                                        <div class="custom-control custom-radio mb-2">
                                            <input type="radio" id="approve" name="decision" value="approved"
                                                class="custom-control-input">
                                            <label class="custom-control-label" for="approve">
                                                <i class="fe fe-check-circle text-success mr-2"></i>Approve Candidate
                                            </label>
                                        </div>
                                        <div class="custom-control custom-radio">
                                            <input type="radio" id="deny" name="decision" value="denied"
                                                class="custom-control-input">
                                            <label class="custom-control-label" for="deny">
                                                <i class="fe fe-x-circle text-danger mr-2"></i>Deny Application
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="font-weight-bold">
                                        <i class="fe fe-message-square mr-1"></i>Decision Notes
                                    </label>
                                    <textarea name="notes" class="form-control" rows="4"
                                        placeholder="Provide detailed feedback..."></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="alert alert-info">
                            <i class="fe fe-info mr-2"></i>
                            <strong>Note:</strong> Approved candidates will be automatically forwarded to pre-boarding, and
                            denial emails will be sent automatically.
                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">
                            <i class="fe fe-x mr-1"></i>Cancel
                        </button>
                        <button type="submit" class="btn btn-success">
                            <i class="fe fe-save mr-1"></i>Submit Decision
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
    <script>
        function approveCandidate(applicationId) {
            $('#approve').prop('checked', true);
            $('#decisionForm').attr('action', '{{ url("admin/hiring-decisions") }}/' + applicationId + '/approve');
            $('#decisionModal').modal('show');
        }

        function denyCandidate(applicationId) {
            $('#deny').prop('checked', true);
            $('#decisionForm').attr('action', '{{ url("admin/hiring-decisions") }}/' + applicationId + '/deny');
            $('#decisionModal').modal('show');
        }

        function viewCandidate(applicationId) {
            window.location.href = '{{ url("admin/hiring-decisions") }}/' + applicationId;
        }

        $(document).ready(function () {
            // Initialize tooltips
            $('[data-toggle="tooltip"]').tooltip();
        });
    </script>
@endpush

@push('styles')
    <style>
        .bg-gradient-success {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        }

        .timeline-indicator {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 300px;
            margin: 0 auto;
        }

        .timeline-step {
            display: flex;
            flex-direction: column;
            align-items: center;
            color: rgba(255, 255, 255, 0.7);
            font-size: 0.875rem;
        }

        .timeline-step.active {
            color: white;
        }

        .timeline-step i {
            font-size: 1.5rem;
            margin-bottom: 0.5rem;
        }

        .decision-stat {
            padding: 1rem;
            border-radius: 0.5rem;
            transition: transform 0.2s;
        }

        .decision-stat:hover {
            transform: translateY(-2px);
        }

        .decision-stat.approved i {
            color: #28a745;
            font-size: 2rem;
        }

        .decision-stat.denied i {
            color: #dc3545;
            font-size: 2rem;
        }

        .decision-stat.pending i {
            color: #ffc107;
            font-size: 2rem;
        }

        .decision-stat.total i {
            color: #6c757d;
            font-size: 2rem;
        }

        .candidate-card {
            background: white;
            border: 1px solid #e9ecef;
            border-radius: 0.75rem;
            overflow: hidden;
            transition: all 0.3s ease;
            height: 100%;
        }

        .candidate-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        }

        .candidate-header {
            padding: 1.5rem;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .candidate-avatar {
            width: 48px;
            height: 48px;
            background: #007bff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.25rem;
        }

        .candidate-info {
            flex: 1;
        }

        .candidate-body {
            padding: 1.5rem;
        }

        .detail-item {
            display: flex;
            align-items: center;
            margin-bottom: 0.75rem;
            font-size: 0.875rem;
        }

        .detail-item i {
            width: 16px;
            margin-right: 0.5rem;
        }

        .candidate-footer {
            padding: 1rem 1.5rem;
            background: #f8f9fa;
            border-top: 1px solid #e9ecef;
        }

        .empty-state {
            color: #6c757d;
        }

        .decision-options {
            padding: 1rem;
            background: #f8f9fa;
            border-radius: 0.5rem;
        }

        .custom-control-label {
            cursor: pointer;
            font-weight: 500;
        }
    </style>
@endpush