@extends('layouts.applicant')

@section('title', 'Orientation')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Orientation Sessions</h4>
                        <p class="card-subtitle">Track your orientation progress</p>
                    </div>
                    <div class="card-body">
                        @if($orientations->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Orientation Type</th>
                                            <th>Status</th>
                                            <th>Started At</th>
                                            <th>Completed At</th>
                                            <th>Location</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($orientations as $orientation)
                                            <tr>
                                                <td>
                                                    <span
                                                        class="badge badge-info">{{ ucfirst($orientation->orientation_type) }}</span>
                                                </td>
                                                <td>
                                                    @if($orientation->status === 'completed')
                                                        <span class="badge badge-success">Completed</span>
                                                    @elseif($orientation->status === 'in_progress')
                                                        <span class="badge badge-warning">In Progress</span>
                                                    @else
                                                        <span class="badge badge-secondary">{{ ucfirst($orientation->status) }}</span>
                                                    @endif
                                                </td>
                                                <td>{{ $orientation->started_at ? $orientation->started_at->format('M d, Y H:i') : 'Not Started' }}
                                                </td>
                                                <td>{{ $orientation->completed_at ? $orientation->completed_at->format('M d, Y H:i') : 'Not Completed' }}
                                                </td>
                                                <td>{{ $orientation->location ?? 'TBD' }}</td>
                                                <td>
                                                    <a href="{{ route('applicant.orientation.show', $orientation) }}"
                                                        class="btn btn-sm btn-primary">View Details</a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-center py-4">
                                <i class="fe fe-users fe-48 text-muted"></i>
                                <h5 class="mt-3">No Orientation Sessions Scheduled</h5>
                                <p class="text-muted">Your orientation sessions will appear here once scheduled by the HR team.
                                </p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection






