@extends('layouts.hr-staff')

@section('title', 'Requisitions to Hire')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('hr-staff.dashboard') }}">HR Staff</a></li>
                        <li class="breadcrumb-item active">Requisitions to Hire</li>
                    </ol>
                </div>
                <h4 class="page-title">Requisitions to Hire</h4>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
    <div class="card">
        <div class="card-header">
                    <div class="row align-items-center">
                        <div class="col">
                            <h5 class="card-title mb-0">Requisitions to Hire</h5>
                        </div>
                        <div class="col-auto">
                            <a href="{{ route('hr-staff.requisitions.create') }}" class="btn btn-primary">
                                <i class="fe fe-plus"></i> New Requisition
                            </a>
                        </div>
                    </div>
        </div>
        <div class="card-body">
                    @if($requisitions->count() > 0)
            <div class="table-responsive">
                            <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                                        <th>Requisition #</th>
                                        <th>Applicant</th>
                                        <th>Job Position</th>
                                        <th>Recommendation</th>
                            <th>Status</th>
                                        <th>Admin Decision</th>
                                        <th>Submitted</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                                    @foreach($requisitions as $requisition)
                                        <tr>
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
                                                @if($requisition->admin_decision === 'pending')
                                                    <span class="badge badge-warning">Pending</span>
                                                @elseif($requisition->admin_decision === 'approved')
                                                    <span class="badge badge-success">Approved</span>
                                                @elseif($requisition->admin_decision === 'declined')
                                                    <span class="badge badge-danger">Declined</span>
                                                @else
                                                    <span class="badge badge-secondary">Not Reviewed</span>
                                                @endif
                                            </td>
                                            <td>
                                                <span class="text-muted">{{ $requisition->submitted_at ? $requisition->submitted_at->format('M d, Y') : 'Not submitted' }}</span>
                                            </td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <a href="{{ route('hr-staff.requisitions.show', $requisition) }}" 
                                                       class="btn btn-sm btn-outline-primary">
                                                        <i class="fe fe-eye"></i>
                                                    </a>
                                                    @if($requisition->status === 'pending')
                                                        <a href="{{ route('hr-staff.requisitions.edit', $requisition) }}" 
                                                           class="btn btn-sm btn-outline-warning">
                                                            <i class="fe fe-edit"></i>
                                                        </a>
                                                        <form action="{{ route('hr-staff.requisitions.submit', $requisition) }}" 
                                                              method="POST" class="d-inline">
                                                            @csrf
                                                            <button type="submit" class="btn btn-sm btn-outline-success" 
                                                                    onclick="return confirm('Are you sure you want to submit this requisition for admin review?')">
                                                                <i class="fe fe-send"></i>
                                                            </button>
                                                        </form>
                                                        <form action="{{ route('hr-staff.requisitions.destroy', $requisition) }}" 
                                                              method="POST" class="d-inline" 
                                                              onsubmit="return confirm('Are you sure you want to delete this requisition?')">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                                <i class="fe fe-trash"></i>
                                                            </button>
                                                        </form>
                                                    @endif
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
                                <i class="fe fe-file-text" style="font-size: 48px; color: #6c757d;"></i>
                            </div>
                            <h5 class="text-muted">No Requisitions to Hire</h5>
                            <p class="text-muted">You haven't created any requisitions to hire yet.</p>
                            <a href="{{ route('hr-staff.requisitions.create') }}" class="btn btn-primary">
                                <i class="fe fe-plus"></i> Create First Requisition
                            </a>
                        </div>
                    @endif
                </div>
            </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        // Auto-refresh every 30 seconds to show real-time updates
        setInterval(function() {
            location.reload();
        }, 30000);
    });
</script>
@endpush