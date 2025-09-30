@extends('layouts.hr-staff')

@section('title', 'Ranking Statistics')

@section('content')
    <div class="row justify-content-center">
        <div class="col-12">
            <!-- Page Header -->
            <div class="page-header">
                <div class="row align-items-center">
                    <div class="col">
                        <h3 class="page-title">
                            <i class="fe fe-bar-chart mr-2"></i>Ranking Statistics
                        </h3>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('hr-staff.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('hr-staff.candidate-profiles.index') }}">Candidate
                                    Profiles</a></li>
                            <li class="breadcrumb-item active">Ranking Statistics</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Statistics Cards -->
            <div class="row">
                <div class="col-md-3">
                    <div class="card shadow border-0">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="circle circle-sm bg-info">
                                    <i class="fe fe-bar-chart text-white"></i>
                                </div>
                                <div class="ml-3">
                                    <h6 class="mb-0">{{ number_format($stats->avg_ranking ?? 0, 1) }}</h6>
                                    <small class="text-muted">Average Ranking</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card shadow border-0">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="circle circle-sm bg-success">
                                    <i class="fe fe-star text-white"></i>
                                </div>
                                <div class="ml-3">
                                    <h6 class="mb-0">{{ $stats->top_candidates ?? 0 }}</h6>
                                    <small class="text-muted">Top Candidates (8+)</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card shadow border-0">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="circle circle-sm bg-warning">
                                    <i class="fe fe-users text-white"></i>
                                </div>
                                <div class="ml-3">
                                    <h6 class="mb-0">{{ $stats->good_candidates ?? 0 }}</h6>
                                    <small class="text-muted">Good Candidates (6-7)</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card shadow border-0">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="circle circle-sm bg-danger">
                                    <i class="fe fe-alert-circle text-white"></i>
                                </div>
                                <div class="ml-3">
                                    <h6 class="mb-0">{{ $stats->average_candidates ?? 0 }}</h6>
                                    <small class="text-muted">Average (< 6)</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Charts Section -->
            <div class="row">
                <div class="col-md-6">
                    <div class="card shadow border-0">
                        <div class="card-header">
                            <h4 class="card-title mb-0">
                                <i class="fe fe-pie-chart mr-2"></i>Candidate Distribution
                            </h4>
                        </div>
                        <div class="card-body">
                            <div id="candidateDistributionChart" style="height: 300px;"></div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card shadow border-0">
                        <div class="card-header">
                            <h4 class="card-title mb-0">
                                <i class="fe fe-bar-chart mr-2"></i>Ranking Breakdown
                            </h4>
                        </div>
                        <div class="card-body">
                            <div id="rankingBreakdownChart" style="height: 300px;"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Summary Table -->
            <div class="row mt-4">
                <div class="col-12">
                    <div class="card shadow border-0">
                        <div class="card-header">
                            <h4 class="card-title mb-0">
                                <i class="fe fe-list mr-2"></i>Ranking Summary
                            </h4>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Ranking Category</th>
                                            <th>Count</th>
                                            <th>Percentage</th>
                                            <th>Description</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php
                                            $total = ($stats->top_candidates ?? 0) + ($stats->good_candidates ?? 0) + ($stats->average_candidates ?? 0);
                                            $topPercentage = $total > 0 ? round((($stats->top_candidates ?? 0) / $total) * 100, 1) : 0;
                                            $goodPercentage = $total > 0 ? round((($stats->good_candidates ?? 0) / $total) * 100, 1) : 0;
                                            $averagePercentage = $total > 0 ? round((($stats->average_candidates ?? 0) / $total) * 100, 1) : 0;
                                        @endphp
                                        <tr>
                                            <td>
                                                <span class="badge badge-success badge-lg">Top Candidates</span>
                                            </td>
                                            <td><strong>{{ $stats->top_candidates ?? 0 }}</strong></td>
                                            <td><strong>{{ $topPercentage }}%</strong></td>
                                            <td>Candidates with ranking 8 or higher</td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <span class="badge badge-warning badge-lg">Good Candidates</span>
                                            </td>
                                            <td><strong>{{ $stats->good_candidates ?? 0 }}</strong></td>
                                            <td><strong>{{ $goodPercentage }}%</strong></td>
                                            <td>Candidates with ranking 6-7</td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <span class="badge badge-danger badge-lg">Average Candidates</span>
                                            </td>
                                            <td><strong>{{ $stats->average_candidates ?? 0 }}</strong></td>
                                            <td><strong>{{ $averagePercentage }}%</strong></td>
                                            <td>Candidates with ranking below 6</td>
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

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
        <script>
            // Candidate Distribution Chart
            var candidateDistributionOptions = {
                series: [{{ $stats->top_candidates ?? 0 }}, {{ $stats->good_candidates ?? 0 }}, {{ $stats->average_candidates ?? 0 }}],
                chart: {
                    type: 'pie',
                    height: 300
                },
                labels: ['Top Candidates', 'Good Candidates', 'Average Candidates'],
                colors: ['#28a745', '#ffc107', '#dc3545'],
                legend: {
                    position: 'bottom'
                },
                responsive: [{
                    breakpoint: 480,
                    options: {
                        chart: {
                            width: 200
                        },
                        legend: {
                            position: 'bottom'
                        }
                    }
                }]
            };

            var candidateDistributionChart = new ApexCharts(document.querySelector("#candidateDistributionChart"), candidateDistributionOptions);
            candidateDistributionChart.render();

            // Ranking Breakdown Chart
            var rankingBreakdownOptions = {
                series: [{
                    name: 'Candidates',
                    data: [{{ $stats->average_candidates ?? 0 }}, {{ $stats->good_candidates ?? 0 }}, {{ $stats->top_candidates ?? 0 }}]
                }],
                chart: {
                    type: 'bar',
                    height: 300
                },
                plotOptions: {
                    bar: {
                        horizontal: true,
                        dataLabels: {
                            position: 'top',
                        },
                    }
                },
                colors: ['#dc3545', '#ffc107', '#28a745'],
                dataLabels: {
                    enabled: true,
                    formatter: function (val) {
                        return val
                    },
                    offsetX: 40,
                    style: {
                        fontSize: '12px',
                        colors: ['#fff']
                    }
                },
                xaxis: {
                    categories: ['Average (< 6)', 'Good (6-7)', 'Top (8+)'],
                },
                yaxis: {
                    labels: {
                        show: false
                    }
                }
            };

            var rankingBreakdownChart = new ApexCharts(document.querySelector("#rankingBreakdownChart"), rankingBreakdownOptions);
            rankingBreakdownChart.render();
        </script>
    @endpush
@endsection







