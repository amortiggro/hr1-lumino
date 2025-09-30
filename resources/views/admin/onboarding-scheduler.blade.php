@extends('layouts.admin')

@section('title', 'Onboarding Scheduler')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-12">
            <div class="card shadow mb-4">
                <div class="card-header">
                    <h2 class="mb-0">Onboarding Schedule Management</h2>
                </div>
                <div class="card-body">
                    <div class="mb-4">
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createScheduleModal">
                            <i class="fe fe-plus"></i> Create New Schedule
                        </button>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Applicant</th>
                                    <th>Position</th>
                                    <th>Scheduled Date</th>
                                    <th>Type</th>
                                    <th>Location</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($schedules ?? [] as $schedule)
                                    <tr>
                                        <td>{{ $schedule->application->applicant->full_name }}</td>
                                        <td>{{ $schedule->application->position_applied }}</td>
                                        <td>{{ $schedule->scheduled_date->format('M d, Y h:i A') }}</td>
                                        <td>{{ $schedule->orientation_type }}</td>
                                        <td>{{ $schedule->location }}</td>
                                        <td>
                                            <span class="badge bg-{{ $schedule->status === 'completed' ? 'success' : ($schedule->status === 'cancelled' ? 'danger' : 'primary') }}">
                                                {{ ucfirst($schedule->status) }}
                                            </span>
                                        </td>
                                        <td>
                                            <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#editScheduleModal{{ $schedule->id }}">
                                                <i class="fe fe-edit"></i>
                                            </button>
                                            <form action="{{ route('admin.onboarding-scheduler.destroy', $schedule) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
                                                    <i class="fe fe-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center">No schedules found</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Create Schedule Modal -->
<div class="modal fade" id="createScheduleModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Create New Onboarding Schedule</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.onboarding-scheduler.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Application</label>
                        <select name="application_id" class="form-select" required>
                            <option value="">Select Application</option>
                            @foreach($applications as $application)
                                <option value="{{ $application->id }}">
                                    {{ $application->applicant->full_name }} - {{ $application->position_applied }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Scheduled Date</label>
                        <input type="datetime-local" name="scheduled_date" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Orientation Type</label>
                        <select name="orientation_type" class="form-select" required>
                            <option value="general">General Orientation</option>
                            <option value="department">Department Orientation</option>
                            <option value="technical">Technical Orientation</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Location</label>
                        <input type="text" name="location" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Notes</label>
                        <textarea name="notes" class="form-control" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Create Schedule</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Schedule Modals -->
@foreach($schedules ?? [] as $schedule)
    <div class="modal fade" id="editScheduleModal{{ $schedule->id }}" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Schedule</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('admin.onboarding-scheduler.update', $schedule) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Scheduled Date</label>
                            <input type="datetime-local" name="scheduled_date" class="form-control" value="{{ $schedule->scheduled_date->format('Y-m-d\TH:i') }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select" required>
                                <option value="scheduled" {{ $schedule->status === 'scheduled' ? 'selected' : '' }}>Scheduled</option>
                                <option value="completed" {{ $schedule->status === 'completed' ? 'selected' : '' }}>Completed</option>
                                <option value="cancelled" {{ $schedule->status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Notes</label>
                            <textarea name="notes" class="form-control" rows="3">{{ $schedule->notes }}</textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Update Schedule</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endforeach
@endsection
