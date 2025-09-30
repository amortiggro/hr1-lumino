@extends('layouts.applicant')

@section('title', 'Interview Schedule')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Interview Schedule</h4>
                        <p class="card-subtitle">View and manage your interview appointments</p>
                    </div>
                    <div class="card-body">
                        @if($interviews->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Job Position</th>
                                            <th>Interview Type</th>
                                            <th>Scheduled Date</th>
                                            <th>Duration</th>
                                            <th>Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($interviews as $interview)
                                            <tr>
                                                <td>{{ $interview->application->job->title ?? 'N/A' }}</td>
                                                <td>
                                                    <span class="badge badge-info">{{ ucfirst($interview->type) }}</span>
                                                </td>
                                                <td>{{ $interview->scheduled_at ? $interview->scheduled_at->format('M d, Y H:i') : 'TBD' }}
                                                </td>
                                                <td>{{ $interview->duration_minutes ?? 60 }} minutes</td>
                                                <td>
                                                    @if($interview->status === 'scheduled')
                                                        <span class="badge badge-warning">Scheduled</span>
                                                    @elseif($interview->status === 'confirmed')
                                                        <span class="badge badge-success">Confirmed</span>
                                                    @elseif($interview->status === 'completed')
                                                        <span class="badge badge-info">Completed</span>
                                                    @else
                                                        <span class="badge badge-secondary">{{ ucfirst($interview->status) }}</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <a href="{{ route('applicant.interviews.show', $interview) }}"
                                                        class="btn btn-sm btn-primary">View Details</a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-center py-4">
                                <i class="fe fe-calendar fe-48 text-muted"></i>
                                <h5 class="mt-3">No Interviews Scheduled</h5>
                                <p class="text-muted">Your interview appointments will appear here once scheduled by the hiring
                                    team.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection