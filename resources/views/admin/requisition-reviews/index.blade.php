@extends('layouts.admin')

@section('title', 'Requisition Reviews')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                        <li class="breadcrumb-item active">Requisition Reviews</li>
                    </ol>
                </div>
                <h4 class="page-title">Requisition Reviews</h4>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row">
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="avatar-sm rounded-circle bg-warning-subtle text-warning">
                                <i class="fe fe-clock font-22"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h5 class="mb-1">{{ $stats['pending'] }}</h5>
                            <p class="text-muted mb-0">Pending Review</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="avatar-sm rounded-circle bg-info-subtle text-info">
                                <i class="fe fe-eye font-22"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h5 class="mb-1">{{ $stats['under_review'] }}</h5>
                            <p class="text-muted mb-0">Under Review</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="avatar-sm rounded-circle bg-success-subtle text-success">
                                <i class="fe fe-check font-22"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h5 class="mb-1">{{ $stats['approved_today'] }}</h5>
                            <p class="text-muted mb-0">Approved Today</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="avatar-sm rounded-circle bg-danger-subtle text-danger">
                                <i class="fe fe-x font-22"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h5 class="mb-1">{{ $stats['declined_today'] }}</h5>
                            <p class="text-muted mb-0">Declined Today</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="row align-items-center">
                        <div class="col">
                            <h5 class="card-title mb-0">Pending Requisitions</h5>
                        </div>
                        <div class="col-auto">
                            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#bulkActionModal">
                                <i class="fe fe-check-square"></i> Bulk Actions
                            </button>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    @if($requisitions->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th>
                                            <input type="checkbox" id="selectAll" class="form-check-input">
                                        </th>
                                        <th>Requisition #</th>
                                        <th>Applicant</th>
                                        <th>Job Position</th>
                                        <th>HR Recommendation</th>
                                        <th>Status</th>
                                        <th>Submitted</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($requisitions as $requisition)
                                        <tr>
                                            <td>
                                                <input type="checkbox" name="requisition_ids[]" value="{{ $requisition->id }}" class="form-check-input requisition-checkbox">
                                            </td>
                                            <td>
                                                <span class="fw-bold text-primary">{{ $requisition->requisition_number }}</span>
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="avatar-sm bg-primary rounded-circle d-flex align-items-center justify-content-center me-2">
                                                        <span class="text-white fw-bold">{{ substr($requisition->application->applicant->name ?? 'A', 0, 1) }}</span>
                                                    </div>
                                                    <div>
                                                        <h6 class="mb-0">{{ $requisition->application->applicant->name ?? 'Unknown' }}</h6>
                                                        <small class="text-muted">{{ $requisition->application->applicant->email ?? 'No email' }}</small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="fw-medium">{{ $requisition->application->job->title ?? 'Unknown Position' }}</span>
                                            </td>
                                            <td>
                                                @if($requisition->recommendation === 'hire')
                                                    <span class="badge badge-success">Recommend for Hire</span>
                                                @else
                                                    <span class="badge badge-danger">Do Not Hire</span>
                                                @endif
                                            </td>
                                            <td>
                                                <span class="badge badge-{{ $requisition->status_color }}">
                                                    {{ $requisition->status_text }}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="text-muted">{{ $requisition->submitted_at ? $requisition->submitted_at->format('M d, Y') : 'Not submitted' }}</span>
                                            </td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <a href="{{ route('admin.requisition-reviews.show', $requisition) }}" 
                                                       class="btn btn-sm btn-outline-primary">
                                                        <i class="fe fe-eye"></i> Review
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="d-flex justify-content-center mt-3">
                            {{ $requisitions->links() }}
                        </div>
                    @else
                        <div class="text-center py-5">
                            <div class="mb-3">
                                <i class="fe fe-check-circle" style="font-size: 48px; color: #28a745;"></i>
                            </div>
                            <h5 class="text-muted">All Caught Up!</h5>
                            <p class="text-muted">There are no pending requisitions to review at the moment.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bulk Action Modal -->
<div class="modal fade" id="bulkActionModal" tabindex="-1" aria-labelledby="bulkActionModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="bulkActionModalLabel">Bulk Action</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.requisition-reviews.bulk-action') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="action" class="form-label">Action</label>
                        <select class="form-select" name="action" id="action" required>
                            <option value="">Select Action</option>
                            <option value="approve">Approve Selected</option>
                            <option value="decline">Decline Selected</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="admin_notes" class="form-label">Notes</label>
                        <textarea class="form-control" name="admin_notes" id="admin_notes" rows="3" 
                                  placeholder="Add notes for this bulk action..."></textarea>
                    </div>
                    <div class="alert alert-info">
                        <small><strong>Note:</strong> This action will be applied to all selected requisitions.</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Apply Action</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        // Select all functionality
        $('#selectAll').change(function() {
            $('.requisition-checkbox').prop('checked', this.checked);
        });

        $('.requisition-checkbox').change(function() {
            if (!this.checked) {
                $('#selectAll').prop('checked', false);
            }
            
            if ($('.requisition-checkbox:checked').length === $('.requisition-checkbox').length) {
                $('#selectAll').prop('checked', true);
            }
        });

        // Auto-refresh every 30 seconds
        setInterval(function() {
            location.reload();
        }, 30000);
    });
</script>
@endpush
