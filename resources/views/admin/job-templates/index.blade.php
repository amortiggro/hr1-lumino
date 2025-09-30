@extends('layouts.app')

@section('title', 'Job Templates - Admin')

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Job Templates</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <a href="{{ route('admin.job-requisitions.create') }}" class="btn btn-primary">
                <i class="fe fe-plus"></i> Create Requisition
            </a>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Job Templates</h5>
        </div>
        <div class="card-body">
            <div class="text-center py-4">
                <i class="fe fe-file-text fe-3x text-muted"></i>
                <h5 class="mt-3">Job Templates Module</h5>
                <p class="text-muted">Job templates are now managed within the Job Requisition & Posting module.</p>
                <a href="{{ route('admin.job-requisitions.index') }}" class="btn btn-primary">
                    <i class="fe fe-briefcase"></i> Go to Job Requisitions
                </a>
            </div>
        </div>
    </div>
@endsection


