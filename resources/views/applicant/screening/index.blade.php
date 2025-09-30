@extends('layouts.applicant')

@section('title', 'Screening Results')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Screening Results</h4>
                        <p class="card-subtitle">View your application screening results</p>
                    </div>
                    <div class="card-body">
                        @if($screeningResults->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Job Position</th>
                                            <th>Screening Type</th>
                                            <th>Result</th>
                                            <th>Score</th>
                                            <th>Screened At</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($screeningResults as $screening)
                                            <tr>
                                                <td>{{ $screening->application->job->title ?? 'N/A' }}</td>
                                                <td>
                                                    <span
                                                        class="badge badge-info">{{ ucfirst($screening->screening_type ?? 'General') }}</span>
                                                </td>
                                                <td>
                                                    @if($screening->result === 'pass')
                                                        <span class="badge badge-success">Pass</span>
                                                    @elseif($screening->result === 'fail')
                                                        <span class="badge badge-danger">Fail</span>
                                                    @else
                                                        <span class="badge badge-warning">Pending</span>
                                                    @endif
                                                </td>
                                                <td>{{ $screening->score ?? 'N/A' }}</td>
                                                <td>{{ $screening->screened_at ? $screening->screened_at->format('M d, Y H:i') : 'N/A' }}
                                                </td>
                                                <td>
                                                    <a href="{{ route('applicant.screening.show', $screening) }}"
                                                        class="btn btn-sm btn-primary">View Details</a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-center py-4">
                                <i class="fe fe-check-circle fe-48 text-muted"></i>
                                <h5 class="mt-3">No Screening Results Yet</h5>
                                <p class="text-muted">Your applications will appear here once they are screened by HR staff.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection