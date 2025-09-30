@extends('layouts.hr-staff')

@section('title', 'Pre-Boarding')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1">Pre-Boarding</h2>
            <p class="text-muted mb-0">Manage pre-boarding tasks for approved candidates</p>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Pre-Boarding Tasks</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Candidate Name</th>
                            <th>Position</th>
                            <th>Approval Date</th>
                            <th>Tasks Completed</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                <i class="fe fe-check-circle fe-32 mb-2"></i>
                                <p>No pre-boarding tasks found</p>
                                <p class="text-muted small">Pre-boarding tasks will appear here once candidates are approved
                                </p>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection