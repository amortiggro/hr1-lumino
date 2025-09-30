@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <!-- Simple Header -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h2 class="page-title mb-1">Recognition Analytics</h2>
                        <p class="text-muted mb-0">Track and analyze recognition patterns</p>
                    </div>
                    <div class="d-flex gap-2">
                        <button class="btn btn-outline-secondary btn-sm">
                            <i class="fe fe-download me-2"></i>Export
                        </button>
                        <button class="btn btn-outline-primary btn-sm">
                            <i class="fe fe-refresh-cw me-2"></i>Refresh
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Simple Stats -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center">
                        <div class="avatar-sm mx-auto mb-3">
                            <span class="avatar-title bg-soft-primary rounded-circle">
                                <i class="fe fe-award text-primary"></i>
                            </span>
                        </div>
                        <h4 class="mb-1">{{ $stats['total_badges'] ?? 8 }}</h4>
                        <p class="text-muted mb-0">Total Badges</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center">
                        <div class="avatar-sm mx-auto mb-3">
                            <span class="avatar-title bg-soft-success rounded-circle">
                                <i class="fe fe-star text-success"></i>
                            </span>
                        </div>
                        <h4 class="mb-1">{{ $stats['total_badges_earned'] ?? 24 }}</h4>
                        <p class="text-muted mb-0">Badges Earned</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center">
                        <div class="avatar-sm mx-auto mb-3">
                            <span class="avatar-title bg-soft-warning rounded-circle">
                                <i class="fe fe-clock text-warning"></i>
                            </span>
                        </div>
                        <h4 class="mb-1">{{ $stats['pending_recognitions'] ?? 5 }}</h4>
                        <p class="text-muted mb-0">Pending</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center">
                        <div class="avatar-sm mx-auto mb-3">
                            <span class="avatar-title bg-soft-info rounded-circle">
                                <i class="fe fe-check-circle text-info"></i>
                            </span>
                        </div>
                        <h4 class="mb-1">{{ $stats['approved_recognitions'] ?? 19 }}</h4>
                        <p class="text-muted mb-0">Approved</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts Row -->
        <div class="row mb-4">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <h6 class="card-title mb-3">Recognition Trends</h6>
                        <div id="recognition-chart" style="height: 300px;">
                            <div class="d-flex align-items-center justify-content-center h-100 text-muted">
                                <div class="text-center">
                                    <i class="fe fe-bar-chart-2" style="font-size: 3rem;"></i>
                                    <p class="mt-2">Recognition Chart</p>
                                    <small>Monthly recognition patterns</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <h6 class="card-title mb-3">Top Recognized Users</h6>
                        <div class="list-group list-group-flush">
                            @forelse($topRecognizedUsers ?? [] as $user)
                                <div class="list-group-item border-0 px-0 py-2">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-sm me-3">
                                            <span class="avatar-title bg-soft-primary rounded-circle">
                                                <i class="fe fe-user text-primary"></i>
                                            </span>
                                        </div>
                                        <div class="flex-grow-1">
                                            <h6 class="mb-0">{{ $user['name'] ?? 'Unknown User' }}</h6>
                                            <small class="text-muted">{{ $user['received_recognitions_count'] ?? 0 }}
                                                recognitions</small>
                                        </div>
                                        <span class="badge badge-primary">{{ $user['received_recognitions_count'] ?? 0 }}</span>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center py-3">
                                    <small class="text-muted">No data available</small>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Badge Performance -->
        <div class="row">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <h6 class="card-title mb-3">Badge Performance</h6>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-dark">
                                    <tr>
                                        <th>Badge</th>
                                        <th>Icon</th>
                                        <th>Earned Count</th>
                                        <th>Status</th>
                                        <th>Performance</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($badgeStats ?? [] as $badge)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="avatar-sm me-3">
                                                        <span class="avatar-title rounded-circle"
                                                            style="background-color: {{ $badge['color'] }}; color: white; width: 40px; height: 40px;">
                                                            <i class="{{ $badge['icon'] }}"></i>
                                                        </span>
                                                    </div>
                                                    <div>
                                                        <h6 class="mb-0">{{ $badge['name'] }}</h6>
                                                        <small class="text-muted">Badge</small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="badge badge-secondary">{{ $badge['icon'] }}</span>
                                            </td>
                                            <td>
                                                <span class="h6 mb-0">{{ $badge['awarded_count'] ?? 0 }}</span>
                                            </td>
                                            <td>
                                                <span class="badge badge-{{ $badge['is_active'] ? 'success' : 'secondary' }}">
                                                    {{ $badge['is_active'] ? 'Active' : 'Inactive' }}
                                                </span>
                                            </td>
                                            <td>
                                                <div class="progress" style="height: 8px;">
                                                    @php
                                                        $badgeStatsArray = $badgeStats ? $badgeStats->toArray() : [];
                                                        $maxEarned = !empty($badgeStatsArray) ? max(array_column($badgeStatsArray, 'earned_badges_count')) : 1;
                                                        $percentage = $badge['awarded_count'] > 0 ? min(100, ($badge['awarded_count'] / $maxEarned) * 100) : 0;
                                                    @endphp
                                                    <div class="progress-bar bg-primary" style="width: {{ $percentage }}%">
                                                    </div>
                                                </div>
                                                <small class="text-muted">{{ number_format($percentage, 1) }}%</small>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center py-4">
                                                <div class="avatar-lg mx-auto mb-3">
                                                    <span class="avatar-title bg-soft-secondary rounded-circle">
                                                        <i class="fe fe-bar-chart-2 text-secondary"
                                                            style="font-size: 2rem;"></i>
                                                    </span>
                                                </div>
                                                <h6 class="mb-2">No Badge Data</h6>
                                                <small class="text-muted">Badge performance data will appear here</small>
                                            </td>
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
@endsection

@push('styles')
    <style>
        .avatar-sm {
            width: 3rem;
            height: 3rem;
        }

        .avatar-lg {
            width: 5rem;
            height: 5rem;
        }

        .avatar-title {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            height: 100%;
            font-size: 1.25rem;
        }

        .bg-soft-primary {
            background-color: rgba(27, 104, 255, 0.1) !important;
        }

        .bg-soft-success {
            background-color: rgba(58, 210, 159, 0.1) !important;
        }

        .bg-soft-warning {
            background-color: rgba(238, 163, 3, 0.1) !important;
        }

        .bg-soft-info {
            background-color: rgba(23, 162, 184, 0.1) !important;
        }

        .bg-soft-secondary {
            background-color: rgba(108, 117, 125, 0.1) !important;
        }

        .card {
            transition: all 0.2s ease;
        }

        .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15) !important;
        }

        .table-dark {
            background-color: #2c3034 !important;
            border-color: #495057 !important;
        }

        .table-dark th {
            background-color: #2c3034 !important;
            border-color: #495057 !important;
            color: #e9ecef !important;
            font-weight: 600;
            border-bottom: 2px solid #495057 !important;
        }

        .table-dark td {
            border-color: #495057 !important;
            color: #ced4da !important;
        }

        .table-hover tbody tr:hover {
            background-color: rgba(255, 255, 255, 0.05) !important;
        }

        .table {
            background-color: transparent !important;
            border-color: #495057 !important;
        }

        .table td,
        .table th {
            padding: 0.75rem !important;
            vertical-align: middle !important;
        }

        .table tbody tr {
            border-bottom: 1px solid #495057 !important;
        }

        .table tbody tr:last-child {
            border-bottom: none !important;
        }

        .badge {
            font-size: 0.75rem !important;
            padding: 0.375rem 0.75rem !important;
        }

        .progress {
            background-color: rgba(255, 255, 255, 0.1);
        }

        .progress-bar {
            background-color: #007bff;
        }

        .list-group-item {
            background-color: transparent;
            border-color: rgba(255, 255, 255, 0.1);
        }

        .gap-2 {
            gap: 0.5rem;
        }
    </style>
@endpush

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            console.log('Analytics page loaded');

            // Initialize charts here
            // Example: Chart.js, ApexCharts, etc.
        });
    </script>
@endpush