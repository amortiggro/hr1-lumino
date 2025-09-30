@extends('layouts.hr-staff')

@section('title', 'Applicant Management')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1">Applicant Management</h2>
            <p class="text-muted mb-0">Manage and review job applicants</p>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">All Applicants</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Position Applied</th>
                            <th>Status</th>
                            <th>Application Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                <i class="fe fe-users fe-32 mb-2"></i>
                                <p>No applicants assigned to you yet</p>
                                <p class="text-muted small">Applicants will appear here once an admin assigns them to your
                                    account</p>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection