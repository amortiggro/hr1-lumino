@extends('layouts.hr-staff')

@section('title', 'Interview Evaluations')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('hr-staff.dashboard') }}">HR Staff</a></li>
                        <li class="breadcrumb-item active">Interview Evaluations</li>
                    </ol>
                </div>
                <h4 class="page-title">Interview Evaluations</h4>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="row align-items-center">
                        <div class="col">
                            <h5 class="card-title mb-0">Interview Evaluations</h5>
                        </div>
                        <div class="col-auto">
                            <a href="{{ route('hr-staff.interview-evaluations.create') }}" class="btn btn-primary">
                                <i class="fe fe-plus"></i> New Evaluation
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    @if($evaluations->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th>Applicant</th>
                                        <th>Job Position</th>
                                        <th>Interview Date</th>
                                        <th>Type</th>
                                        <th>Overall Rating</th>
                                        <th>Recommendation</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($evaluations as $evaluation)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="avatar-sm bg-primary rounded-circle d-flex align-items-center justify-content-center me-2">
                                                        <span class="text-white fw-bold">{{ substr($evaluation->application->applicant->name ?? 'A', 0, 1) }}</span>
                                                    </div>
                                                    <div>
                                                        <h6 class="mb-0">{{ $evaluation->application->applicant->name ?? 'Unknown' }}</h6>
                                                        <small class="text-muted">{{ $evaluation->application->applicant->email ?? 'No email' }}</small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="fw-medium">{{ $evaluation->application->job->title ?? 'Unknown Position' }}</span>
                                            </td>
                                            <td>
                                                <span class="text-muted">{{ $evaluation->interview_date->format('M d, Y H:i') }}</span>
                                            </td>
                                            <td>
                                                <span class="badge badge-info">{{ ucfirst($evaluation->interview_type) }}</span>
                                            </td>
                                            <td>
                                                @if($evaluation->overall_rating)
                                                    <div class="d-flex align-items-center">
                                                        <span class="me-2">{{ $evaluation->overall_rating }}/10</span>
                                                        <div class="progress" style="width: 60px; height: 6px;">
                                                            <div class="progress-bar bg-{{ $evaluation->overall_rating >= 7 ? 'success' : ($evaluation->overall_rating >= 5 ? 'warning' : 'danger') }}" 
                                                                 style="width: {{ ($evaluation->overall_rating / 10) * 100 }}%"></div>
                                                        </div>
                                                    </div>
                                                @else
                                                    <span class="text-muted">Not rated</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($evaluation->recommendation === 'pass')
                                                    <span class="badge badge-success">Pass</span>
                                                @elseif($evaluation->recommendation === 'fail')
                                                    <span class="badge badge-danger">Fail</span>
                                                @else
                                                    <span class="badge badge-warning">Conditional</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($evaluation->status === 'draft')
                                                    <span class="badge badge-secondary">Draft</span>
                                                @elseif($evaluation->status === 'submitted')
                                                    <span class="badge badge-primary">Submitted</span>
                                                @else
                                                    <span class="badge badge-success">Reviewed</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <a href="{{ route('hr-staff.interview-evaluations.show', $evaluation) }}" 
                                                       class="btn btn-sm btn-outline-primary">
                                                        <i class="fe fe-eye"></i>
                                                    </a>
                                                    @if($evaluation->status === 'draft')
                                                        <a href="{{ route('hr-staff.interview-evaluations.edit', $evaluation) }}" 
                                                           class="btn btn-sm btn-outline-warning">
                                                            <i class="fe fe-edit"></i>
                                                        </a>
                                                        <form action="{{ route('hr-staff.interview-evaluations.destroy', $evaluation) }}" 
                                                              method="POST" class="d-inline" 
                                                              onsubmit="return confirm('Are you sure you want to delete this evaluation?')">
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
                            {{ $evaluations->links() }}
                        </div>
                    @else
                        <div class="text-center py-5">
                            <div class="mb-3">
                                <i class="fe fe-clipboard" style="font-size: 48px; color: #6c757d;"></i>
                            </div>
                            <h5 class="text-muted">No Interview Evaluations</h5>
                            <p class="text-muted">You haven't created any interview evaluations yet.</p>
                            <a href="{{ route('hr-staff.interview-evaluations.create') }}" class="btn btn-primary">
                                <i class="fe fe-plus"></i> Create First Evaluation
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
