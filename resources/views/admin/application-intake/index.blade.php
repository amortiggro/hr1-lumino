@extends('layouts.admin')

@section('title', 'Application Intake - HR1 System')

@section('content')
    <div class="container-fluid">
        <!-- Header Section with Gradient Background -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card bg-gradient-primary text-white">
                    <div class="card-body py-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h2 class="mb-1">
                                    <i class="fe fe-inbox mr-3"></i>
                                    Application Intake Center
                                </h2>
                                <p class="mb-0 opacity-75">Manage and review incoming applications</p>
                            </div>
                            <div class="text-right">
                                <h3 class="mb-0">{{ $stats['total'] ?? 0 }}</h3>
                                <small class="opacity-75">Total Applications</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistics Cards with Icons -->
        <div class="row mb-4">
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="card border-left-warning h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <div class="bg-warning rounded-circle p-3">
                                    <i class="fe fe-clock text-white fe-24"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ml-3">
                                <h4 class="mb-1">{{ $stats['pending'] ?? 0 }}</h4>
                                <p class="text-muted mb-0">Pending Review</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="card border-left-info h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <div class="bg-info rounded-circle p-3">
                                    <i class="fe fe-search text-white fe-24"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ml-3">
                                <h4 class="mb-1">{{ $stats['screening'] ?? 0 }}</h4>
                                <p class="text-muted mb-0">In Screening</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="card border-left-success h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <div class="bg-success rounded-circle p-3">
                                    <i class="fe fe-check-circle text-white fe-24"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ml-3">
                                <h4 class="mb-1">{{ $stats['approved'] ?? 0 }}</h4>
                                <p class="text-muted mb-0">Approved</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="card border-left-danger h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <div class="bg-danger rounded-circle p-3">
                                    <i class="fe fe-x-circle text-white fe-24"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ml-3">
                                <h4 class="mb-1">{{ $stats['denied'] ?? 0 }}</h4>
                                <p class="text-muted mb-0">Denied</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Applications Table with Enhanced Design -->
        <div class="row">
            <div class="col-12">
                <div class="card shadow-sm">
                    <div class="card-header bg-white">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">
                                <i class="fe fe-list mr-2 text-primary"></i>
                                Recent Applications
                            </h5>
                            <div class="btn-group" role="group">
                                <button type="button" class="btn btn-outline-primary btn-sm">All</button>
                                <button type="button" class="btn btn-outline-warning btn-sm">Pending</button>
                                <button type="button" class="btn btn-outline-info btn-sm">Screening</button>
                            </div>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="border-0">
                                            <i class="fe fe-hash mr-1"></i>ID
                                        </th>
                                        <th class="border-0">
                                            <i class="fe fe-user mr-1"></i>Applicant
                                        </th>
                                        <th class="border-0">
                                            <i class="fe fe-briefcase mr-1"></i>Position
                                        </th>
                                        <th class="border-0">
                                            <i class="fe fe-flag mr-1"></i>Status
                                        </th>
                                        <th class="border-0">
                                            <i class="fe fe-calendar mr-1"></i>Submitted
                                        </th>
                                        <th class="border-0 text-center">
                                            <i class="fe fe-settings mr-1"></i>Actions
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($applications as $application)
                                        <tr class="border-bottom">
                                            <td class="align-middle">
                                                <span class="badge badge-light">#{{ $application->id }}</span>
                                            </td>
                                            <td class="align-middle">
                                                <div class="d-flex align-items-center">
                                                    <div class="avatar avatar-sm bg-primary rounded-circle mr-2">
                                                        <i class="fe fe-user text-white"></i>
                                                    </div>
                                                    <div>
                                                        <div class="font-weight-bold">
                                                            {{ $application->applicant->name ?? 'N/A' }}</div>
                                                        <small class="text-muted">{{ $application->email ?? 'N/A' }}</small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="align-middle">
                                                <span class="font-weight-medium">{{ $application->job->title ?? 'N/A' }}</span>
                                            </td>
                                            <td class="align-middle">
                                                @php
                                                    $statusColors = [
                                                        'pending' => 'warning',
                                                        'screening' => 'info',
                                                        'interview' => 'primary',
                                                        'approved' => 'success',
                                                        'denied' => 'danger'
                                                    ];
                                                    $color = $statusColors[$application->status] ?? 'secondary';
                                                @endphp
                                                <span class="badge badge-{{ $color }} badge-pill">
                                                    <i
                                                        class="fe fe-{{ $application->status === 'pending' ? 'clock' : ($application->status === 'approved' ? 'check' : 'search') }} mr-1"></i>
                                                    {{ ucfirst($application->status) }}
                                                </span>
                                            </td>
                                            <td class="align-middle">
                                                <div class="text-muted">
                                                    <i class="fe fe-calendar mr-1"></i>
                                                    {{ $application->created_at->format('M d, Y') }}
                                                </div>
                                            </td>
                                            <td class="align-middle text-center">
                                                <div class="btn-group" role="group">
                                                    <button class="btn btn-sm btn-outline-primary"
                                                        onclick="viewApplication({{ $application->id }})">
                                                        <i class="fe fe-eye"></i>
                                                    </button>
                                                    <button class="btn btn-sm btn-outline-success"
                                                        onclick="updateStatus({{ $application->id }}, 'approved')">
                                                        <i class="fe fe-check"></i>
                                                    </button>
                                                    <button class="btn btn-sm btn-outline-danger"
                                                        onclick="updateStatus({{ $application->id }}, 'denied')">
                                                        <i class="fe fe-x"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center py-5">
                                                <div class="text-muted">
                                                    <i class="fe fe-inbox fe-48 mb-3"></i>
                                                    <h5>No applications found</h5>
                                                    <p>Applications will appear here once submitted by candidates.</p>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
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

    <!-- Enhanced Status Update Modal -->
    <div class="modal fade" id="statusModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-gradient-primary text-white">
                    <h5 class="modal-title">
                        <i class="fe fe-edit-3 mr-2"></i>
                        Update Application Status
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <form id="statusForm" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="status" class="font-weight-bold">
                                <i class="fe fe-flag mr-1"></i>Status
                            </label>
                            <select name="status" id="status" class="form-control form-control-lg" required>
                                <option value="pending">⏳ Pending Review</option>
                                <option value="screening">🔍 In Screening</option>
                                <option value="interview">📅 Interview Scheduled</option>
                                <option value="approved">✅ Approved</option>
                                <option value="denied">❌ Denied</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="notes" class="font-weight-bold">
                                <i class="fe fe-message-square mr-1"></i>Notes
                            </label>
                            <textarea name="notes" id="notes" class="form-control" rows="4"
                                placeholder="Add any notes or comments..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">
                            <i class="fe fe-x mr-1"></i>Cancel
                        </button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fe fe-save mr-1"></i>Update Status
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
    <script>
        function updateStatus(applicationId, status) {
            $('#status').val(status);
            $('#statusForm').attr('action', '{{ url("admin/application-intake") }}/' + applicationId + '/update-status');
            $('#statusModal').modal('show');
        }

        function viewApplication(applicationId) {
            window.location.href = '{{ url("admin/application-intake") }}/' + applicationId;
        }

        $(document).ready(function () {
            // Initialize tooltips
            $('[data-toggle="tooltip"]').tooltip();

            // Add hover effects to table rows
            $('.table tbody tr').hover(
                function () { $(this).addClass('bg-light'); },
                function () { $(this).removeClass('bg-light'); }
            );
        });
    </script>
@endpush

@push('styles')
    <style>
        .border-left-warning {
            border-left: 4px solid #ffc107 !important;
        }

        .border-left-info {
            border-left: 4px solid #17a2b8 !important;
        }

        .border-left-success {
            border-left: 4px solid #28a745 !important;
        }

        .border-left-danger {
            border-left: 4px solid #dc3545 !important;
        }

        .border-left-primary {
            border-left: 4px solid #007bff !important;
        }

        .bg-gradient-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .avatar {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
        }

        .avatar-sm {
            width: 24px;
            height: 24px;
        }

        .opacity-75 {
            opacity: 0.75;
        }

        .table-hover tbody tr:hover {
            background-color: rgba(0, 123, 255, 0.05) !important;
        }
    </style>
@endpush







