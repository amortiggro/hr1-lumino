@extends('layouts.admin')

@section('title', 'Dashboard - HR Management System')

@section('content')
    <x-page-header title="Admin Dashboard" subtitle="Welcome back, {{ Auth::user()->name }}!" :breadcrumb="[['title' => 'Dashboard', 'url' => route('admin.dashboard')]]" />

    <div class="row">
        <x-stat-card title="Total Employees" value="125" icon="fe-users" color="primary" trend="5.5" trendText="+5.5%" />

        <x-stat-card title="New Hires" value="12" icon="fe-user-plus" color="success" trend="16.5" trendText="+16.5%" />

        <x-stat-card title="Open Positions" value="8" icon="fe-briefcase" color="info" progress="60" />

        <x-stat-card title="Training Completed" value="45" icon="fe-award" color="warning" />
    </div>

    <div class="row align-items-center my-2">
        <div class="col-auto ml-auto">
            <form class="form-inline">
                <div class="form-group">
                    <label for="reportrange" class="sr-only">Date Ranges</label>
                    <div id="reportrange" class="px-2 py-2 text-muted">
                        <i class="fe fe-calendar fe-16 mx-2"></i>
                        <span class="small">Last 30 days</span>
                    </div>
                </div>
                <div class="form-group">
                    <button type="button" class="btn btn-sm"><span
                            class="fe fe-refresh-ccw fe-12 text-muted"></span></button>
                    <button type="button" class="btn btn-sm"><span class="fe fe-filter fe-12 text-muted"></span></button>
                </div>
            </form>
        </div>
    </div>

    <!-- Charts -->
    <div class="row my-4">
        <div class="col-md-12">
            <div class="card shadow">
                <div class="card-body">
                    <h5 class="card-title">HR Analytics Overview</h5>
                    <div id="columnChart"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activities -->
    <div class="row">
        <div class="col-md-12">
            <div class="card shadow">
                <div class="card-body">
                    <h5 class="card-title">Recent HR Activities</h5>
                    <div class="table-responsive">
                        <table class="table table-borderless table-striped">
                            <thead>
                                <tr role="row">
                                    <th>Date</th>
                                    <th>Activity</th>
                                    <th>Employee</th>
                                    <th>Department</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>2024-01-15</td>
                                    <td>New Hire Onboarding</td>
                                    <td>John Doe</td>
                                    <td>Engineering</td>
                                    <td><span class="badge badge-success">Completed</span></td>
                                </tr>
                                <tr>
                                    <td>2024-01-14</td>
                                    <td>Performance Review</td>
                                    <td>Jane Smith</td>
                                    <td>Marketing</td>
                                    <td><span class="badge badge-warning">Pending</span></td>
                                </tr>
                                <tr>
                                    <td>2024-01-13</td>
                                    <td>Training Completion</td>
                                    <td>Mike Johnson</td>
                                    <td>Sales</td>
                                    <td><span class="badge badge-success">Completed</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
    </div>
@endsection

@section('scripts')
    <script>
        $(document).ready(function () {
            // Initialize dashboard charts and functionality
            console.log('HR Dashboard loaded');
        });
    </script>
@endsection