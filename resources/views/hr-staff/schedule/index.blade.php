@extends('layouts.hr-staff')

@section('title', 'Schedule Confirmation')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1">Schedule Confirmation</h2>
            <p class="text-muted mb-0">Manage onboarding schedules and confirmations</p>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Onboarding Schedules</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Candidate Name</th>
                            <th>Position</th>
                            <th>Start Date</th>
                            <th>Schedule Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                <i class="fe fe-calendar fe-32 mb-2"></i>
                                <p>No onboarding schedules found</p>
                                <p class="text-muted small">Schedules will appear here once pre-boarding is completed</p>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection