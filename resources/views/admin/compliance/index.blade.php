@extends('layouts.admin')

@section('title', 'Compliance - HR1 System')

@section('content')
    <div class="container-fluid">
        <!-- Header -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card bg-gradient-danger text-white">
                    <div class="card-body py-4">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <h2 class="mb-2">
                                    <i class="fe fe-shield mr-3"></i>
                                    Compliance Management
                                </h2>
                                <p class="mb-0 opacity-75">Monitor and ensure regulatory compliance</p>
                            </div>
                            <div class="col-md-4 text-right">
                                <button class="btn btn-light">
                                    <i class="fe fe-plus mr-2"></i>New Policy
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="row mb-4">
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <div class="avatar avatar-lg bg-primary text-white rounded-circle">
                                    <i class="fe fe-shield"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h3 class="mb-1">15</h3>
                                <p class="text-muted mb-0">Active Policies</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <div class="avatar avatar-lg bg-success text-white rounded-circle">
                                    <i class="fe fe-check-circle"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h3 class="mb-1">12</h3>
                                <p class="text-muted mb-0">Compliant</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <div class="avatar avatar-lg bg-warning text-white rounded-circle">
                                    <i class="fe fe-alert-triangle"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h3 class="mb-1">3</h3>
                                <p class="text-muted mb-0">Needs Review</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <div class="avatar avatar-lg bg-info text-white rounded-circle">
                                    <i class="fe fe-percent"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h3 class="mb-1">95%</h3>
                                <p class="text-muted mb-0">Compliance Rate</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="row">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">
                                <i class="fe fe-shield mr-2 text-primary"></i>
                                Compliance Policies
                            </h5>
                            <div class="btn-group" role="group">
                                <button type="button" class="btn btn-outline-primary btn-sm">
                                    <i class="fe fe-download mr-1"></i>Export
                                </button>
                                <button type="button" class="btn btn-primary btn-sm">
                                    <i class="fe fe-plus mr-1"></i>Add Policy
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="text-center py-5">
                            <i class="fe fe-shield fe-4x text-muted mb-3"></i>
                            <h5 class="text-muted mb-3">No compliance policies found</h5>
                            <p class="text-muted mb-4">Create your first compliance policy to get started</p>
                            <button class="btn btn-primary">
                                <i class="fe fe-plus mr-2"></i>Create First Policy
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .bg-gradient-danger {
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
        }

        .avatar {
            width: 60px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }

        .opacity-75 {
            opacity: 0.75;
        }
    </style>
@endpush