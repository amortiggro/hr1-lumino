@extends('layouts.admin')

@section('title', 'Performance Monitoring - HR1 System')

@section('content')
    <div class="container-fluid">
        <!-- Header with Performance Theme -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card bg-gradient-warning text-white">
                    <div class="card-body py-4">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <h2 class="mb-2">
                                    <i class="fe fe-trending-up mr-3"></i>
                                    Performance Monitoring Dashboard
                                </h2>
                                <p class="mb-0 opacity-75">Track and evaluate employee performance during probation</p>
                            </div>
                            <div class="col-md-4 text-right">
                                <div class="performance-summary">
                                    <div class="performance-score">
                                        <span class="score-number">87%</span>
                                        <span class="score-label">Avg Performance</span>
                                    </div>
                                    <div class="performance-trend">
                                        <i class="fe fe-arrow-up text-success"></i>
                                        <span>+5.2% this month</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Performance Metrics -->
        <div class="row mb-4">
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="metric-card excellent">
                    <div class="metric-icon">
                        <i class="fe fe-star"></i>
                    </div>
                    <div class="metric-content">
                        <h3>{{ $stats['excellent'] ?? 12 }}</h3>
                        <p>Excellent</p>
                        <div class="metric-progress">
                            <div class="progress">
                                <div class="progress-bar bg-success" style="width: 85%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="metric-card good">
                    <div class="metric-icon">
                        <i class="fe fe-thumbs-up"></i>
                    </div>
                    <div class="metric-content">
                        <h3>{{ $stats['good'] ?? 8 }}</h3>
                        <p>Good</p>
                        <div class="metric-progress">
                            <div class="progress">
                                <div class="progress-bar bg-info" style="width: 65%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="metric-card average">
                    <div class="metric-icon">
                        <i class="fe fe-minus-circle"></i>
                    </div>
                    <div class="metric-content">
                        <h3>{{ $stats['average'] ?? 3 }}</h3>
                        <p>Average</p>
                        <div class="metric-progress">
                            <div class="progress">
                                <div class="progress-bar bg-warning" style="width: 45%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="metric-card needs-improvement">
                    <div class="metric-icon">
                        <i class="fe fe-alert-triangle"></i>
                    </div>
                    <div class="metric-content">
                        <h3>{{ $stats['needs_improvement'] ?? 1 }}</h3>
                        <p>Needs Improvement</p>
                        <div class="metric-progress">
                            <div class="progress">
                                <div class="progress-bar bg-danger" style="width: 25%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="row">
            <!-- Performance Chart -->
            <div class="col-lg-8 mb-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">
                                <i class="fe fe-bar-chart-2 mr-2 text-warning"></i>
                                Performance Trends
                            </h5>
                            <div class="btn-group" role="group">
                                <button type="button" class="btn btn-outline-warning btn-sm active">Monthly</button>
                                <button type="button" class="btn btn-outline-warning btn-sm">Quarterly</button>
                                <button type="button" class="btn btn-outline-warning btn-sm">Yearly</button>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="performance-chart">
                            <canvas id="performanceChart" height="300"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="col-lg-4 mb-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0">
                        <h6 class="mb-0">
                            <i class="fe fe-zap mr-2 text-primary"></i>
                            Quick Actions
                        </h6>
                    </div>
                    <div class="card-body">
                        <button class="btn btn-warning btn-block mb-3">
                            <i class="fe fe-plus mr-2"></i>New Assessment
                        </button>
                        <button class="btn btn-outline-info btn-block mb-3">
                            <i class="fe fe-download mr-2"></i>Generate Report
                        </button>
                        <button class="btn btn-outline-success btn-block mb-3">
                            <i class="fe fe-mail mr-2"></i>Send Feedback
                        </button>
                        <button class="btn btn-outline-primary btn-block">
                            <i class="fe fe-users mr-2"></i>Team Review
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Employee Performance List -->
        <div class="row">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">
                                <i class="fe fe-users mr-2 text-warning"></i>
                                Employee Performance
                            </h5>
                            <div class="search-box">
                                <input type="text" class="form-control form-control-sm" placeholder="Search employees...">
                            </div>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="border-0">
                                            <i class="fe fe-user mr-1"></i>Employee
                                        </th>
                                        <th class="border-0">
                                            <i class="fe fe-briefcase mr-1"></i>Position
                                        </th>
                                        <th class="border-0">
                                            <i class="fe fe-star mr-1"></i>Performance Score
                                        </th>
                                        <th class="border-0">
                                            <i class="fe fe-trending-up mr-1"></i>Trend
                                        </th>
                                        <th class="border-0">
                                            <i class="fe fe-calendar mr-1"></i>Last Review
                                        </th>
                                        <th class="border-0">
                                            <i class="fe fe-flag mr-1"></i>Status
                                        </th>
                                        <th class="border-0 text-center">
                                            <i class="fe fe-settings mr-1"></i>Actions
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($employees as $employee)
                                        <tr class="border-bottom">
                                            <td class="align-middle">
                                                <div class="d-flex align-items-center">
                                                    <div class="employee-avatar">
                                                        <i class="fe fe-user"></i>
                                                    </div>
                                                    <div class="ml-3">
                                                        <div class="font-weight-bold">{{ $employee->name ?? 'John Doe' }}</div>
                                                        <small class="text-muted">{{ $employee->email ?? 'john@example.com'
                                                            }}</small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="align-middle">
                                                <span
                                                    class="font-weight-medium">{{ $employee->position ?? 'Software Developer' }}</span>
                                            </td>
                                            <td class="align-middle">
                                                <div class="performance-score-display">
                                                    <div
                                                        class="score-circle {{ $employee->performance_score >= 80 ? 'excellent' : ($employee->performance_score >= 60 ? 'good' : 'average') }}">
                                                        {{ $employee->performance_score ?? 85 }}%
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="align-middle">
                                                <div class="trend-indicator">
                                                    @if(($employee->trend ?? 'up') === 'up')
                                                        <i class="fe fe-trending-up text-success"></i>
                                                        <span class="text-success">+5.2%</span>
                                                    @else
                                                        <i class="fe fe-trending-down text-danger"></i>
                                                        <span class="text-danger">-2.1%</span>
                                                    @endif
                                                </div>
                                            </td>
                                            <td class="align-middle">
                                                <div class="text-muted">
                                                    <i class="fe fe-calendar mr-1"></i>
                                                    {{ $employee->last_review ?? '2 days ago' }}
                                                </div>
                                            </td>
                                            <td class="align-middle">
                                                @php
                                                    $statusColors = [
                                                        'excellent' => 'success',
                                                        'good' => 'info',
                                                        'average' => 'warning',
                                                        'needs_improvement' => 'danger'
                                                    ];
                                                    $status = $employee->status ?? 'good';
                                                    $color = $statusColors[$status] ?? 'secondary';
                                                @endphp
                                                <span class="badge badge-{{ $color }} badge-pill">
                                                    {{ ucfirst($status) }}
                                                </span>
                                            </td>
                                            <td class="align-middle text-center">
                                                <div class="btn-group" role="group">
                                                    <button class="btn btn-sm btn-outline-primary"
                                                        onclick="viewPerformance({{ $employee->id ?? 1 }})">
                                                        <i class="fe fe-eye"></i>
                                                    </button>
                                                    <button class="btn btn-sm btn-outline-warning"
                                                        onclick="assessPerformance({{ $employee->id ?? 1 }})">
                                                        <i class="fe fe-edit-3"></i>
                                                    </button>
                                                    <button class="btn btn-sm btn-outline-info"
                                                        onclick="generateReport({{ $employee->id ?? 1 }})">
                                                        <i class="fe fe-file-text"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center py-5">
                                                <div class="empty-state">
                                                    <i class="fe fe-trending-up fe-48 text-muted mb-3"></i>
                                                    <h5>No performance data available</h5>
                                                    <p class="text-muted">Performance assessments will appear here once
                                                        conducted.</p>
                                                </div>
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

    <!-- Assessment Modal -->
    <div class="modal fade" id="assessmentModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-gradient-warning text-white">
                    <h5 class="modal-title">
                        <i class="fe fe-edit-3 mr-2"></i>
                        Performance Assessment
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <form id="assessmentForm" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="font-weight-bold">
                                        <i class="fe fe-user mr-1"></i>Employee
                                    </label>
                                    <select name="employee_id" class="form-control" required>
                                        <option value="">Select Employee</option>
                                        <option value="1">John Doe - Developer</option>
                                        <option value="2">Jane Smith - Designer</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="font-weight-bold">
                                        <i class="fe fe-calendar mr-1"></i>Assessment Date
                                    </label>
                                    <input type="date" name="assessment_date" class="form-control" required>
                                </div>
                            </div>
                        </div>

                        <div class="assessment-criteria">
                            <h6 class="mb-3">Assessment Criteria</h6>

                            <div class="criteria-item">
                                <label class="font-weight-bold">Productivity & Output</label>
                                <div class="rating-stars">
                                    <i class="fe fe-star" data-rating="1"></i>
                                    <i class="fe fe-star" data-rating="2"></i>
                                    <i class="fe fe-star" data-rating="3"></i>
                                    <i class="fe fe-star" data-rating="4"></i>
                                    <i class="fe fe-star" data-rating="5"></i>
                                </div>
                            </div>

                            <div class="criteria-item">
                                <label class="font-weight-bold">Quality of Work</label>
                                <div class="rating-stars">
                                    <i class="fe fe-star" data-rating="1"></i>
                                    <i class="fe fe-star" data-rating="2"></i>
                                    <i class="fe fe-star" data-rating="3"></i>
                                    <i class="fe fe-star" data-rating="4"></i>
                                    <i class="fe fe-star" data-rating="5"></i>
                                </div>
                            </div>

                            <div class="criteria-item">
                                <label class="font-weight-bold">Team Collaboration</label>
                                <div class="rating-stars">
                                    <i class="fe fe-star" data-rating="1"></i>
                                    <i class="fe fe-star" data-rating="2"></i>
                                    <i class="fe fe-star" data-rating="3"></i>
                                    <i class="fe fe-star" data-rating="4"></i>
                                    <i class="fe fe-star" data-rating="5"></i>
                                </div>
                            </div>

                            <div class="criteria-item">
                                <label class="font-weight-bold">Initiative & Learning</label>
                                <div class="rating-stars">
                                    <i class="fe fe-star" data-rating="1"></i>
                                    <i class="fe fe-star" data-rating="2"></i>
                                    <i class="fe fe-star" data-rating="3"></i>
                                    <i class="fe fe-star" data-rating="4"></i>
                                    <i class="fe fe-star" data-rating="5"></i>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="font-weight-bold">
                                <i class="fe fe-message-square mr-1"></i>Comments & Feedback
                            </label>
                            <textarea name="feedback" class="form-control" rows="4"
                                placeholder="Provide detailed feedback..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">
                            <i class="fe fe-x mr-1"></i>Cancel
                        </button>
                        <button type="submit" class="btn btn-warning">
                            <i class="fe fe-save mr-1"></i>Save Assessment
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        function viewPerformance(employeeId) {
            console.log('Viewing performance for employee:', employeeId);

            // Show loading modal
            $('#performanceModal').modal('show');
            $('#performanceModalBody').html('<div class="text-center"><i class="fe fe-loader fe-spin"></i> Loading performance data...</div>');

            // Fetch performance data
            fetch(`/admin/performance-monitoring/${employeeId}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const performance = data.performance;
                        $('#performanceModalBody').html(`
                                <div class="row">
                                    <div class="col-md-6">
                                        <h6 class="text-muted">Employee Information</h6>
                                        <p><strong>Name:</strong> ${performance.employee_name}</p>
                                        <p><strong>Department:</strong> ${performance.department}</p>
                                        <p><strong>Position:</strong> ${performance.position}</p>
                                        <p><strong>Hire Date:</strong> ${new Date(performance.hire_date).toLocaleDateString()}</p>
                                    </div>
                                    <div class="col-md-6">
                                        <h6 class="text-muted">Performance Metrics</h6>
                                        <p><strong>Overall Score:</strong> ${performance.overall_score}/100</p>
                                        <p><strong>Productivity:</strong> ${performance.productivity}%</p>
                                        <p><strong>Quality:</strong> ${performance.quality}%</p>
                                        <p><strong>Attendance:</strong> ${performance.attendance}%</p>
                                    </div>
                                </div>
                                <hr>
                                <h6 class="text-muted">Performance History</h6>
                                <div class="table-responsive">
                                    <table class="table table-sm">
                                        <thead>
                                            <tr>
                                                <th>Period</th>
                                                <th>Score</th>
                                                <th>Rating</th>
                                                <th>Comments</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            ${performance.history.map(entry => `
                                                <tr>
                                                    <td>${entry.period}</td>
                                                    <td>${entry.score}/100</td>
                                                    <td><span class="badge badge-${entry.rating === 'excellent' ? 'success' : entry.rating === 'good' ? 'info' : entry.rating === 'average' ? 'warning' : 'danger'}">${entry.rating}</span></td>
                                                    <td>${entry.comments}</td>
                                                </tr>
                                            `).join('')}
                                        </tbody>
                                    </table>
                                </div>
                            `);
                    } else {
                        $('#performanceModalBody').html('<div class="alert alert-danger">Error loading performance data</div>');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    $('#performanceModalBody').html('<div class="alert alert-danger">Error loading performance data</div>');
                });
        }

        function assessPerformance(employeeId) {
            console.log('Assessing performance for employee:', employeeId);

            // Show assessment modal
            $('#assessmentModal').modal('show');
            document.getElementById('employee_id').value = employeeId;
        }

        function generateReport(employeeId) {
            console.log('Generating report for employee:', employeeId);

            if (confirm('Generate performance report for this employee?')) {
                // Show loading state
                const btn = event.target;
                const originalText = btn.innerHTML;
                btn.innerHTML = '<i class="fe fe-loader fe-spin"></i> Generating...';
                btn.disabled = true;

                fetch(`/admin/performance-monitoring/${employeeId}/report`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                    }
                })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            alert('Performance report generated successfully!');
                            // Download the report
                            window.open(data.report_url, '_blank');
                        } else {
                            alert('Error: ' + (data.message || 'Failed to generate report'));
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Error generating report: ' + error.message);
                    })
                    .finally(() => {
                        btn.innerHTML = originalText;
                        btn.disabled = false;
                    });
            }
        }

        // Handle assessment form submission
        document.getElementById('assessmentForm').addEventListener('submit', function (e) {
            e.preventDefault();

            const formData = new FormData(this);
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.textContent;

            submitBtn.textContent = 'Saving...';
            submitBtn.disabled = true;

            fetch('/admin/performance-monitoring/assess', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                }
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Performance assessment saved successfully!');
                        $('#assessmentModal').modal('hide');
                        location.reload();
                    } else {
                        alert('Error: ' + (data.message || 'Failed to save assessment'));
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error saving performance assessment');
                })
                .finally(() => {
                    submitBtn.textContent = originalText;
                    submitBtn.disabled = false;
                });
        });
    </script>
@endpush

@push('styles')
    <style>
        .bg-gradient-warning {
            background: linear-gradient(135deg, #ffc107 0%, #fd7e14 100%);
        }

        .performance-summary {
            text-align: center;
        }

        .performance-score {
            margin-bottom: 0.5rem;
        }

        .score-number {
            font-size: 2rem;
            font-weight: bold;
            display: block;
        }

        .score-label {
            font-size: 0.875rem;
            opacity: 0.8;
        }

        .performance-trend {
            font-size: 0.875rem;
            opacity: 0.8;
        }

        .metric-card {
            background: white;
            border-radius: 1rem;
            padding: 1.5rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            transition: transform 0.2s;
            height: 100%;
        }

        .metric-card:hover {
            transform: translateY(-4px);
        }

        .metric-card.excellent {
            border-left: 4px solid #28a745;
        }

        .metric-card.good {
            border-left: 4px solid #17a2b8;
        }

        .metric-card.average {
            border-left: 4px solid #ffc107;
        }

        .metric-card.needs-improvement {
            border-left: 4px solid #dc3545;
        }

        .metric-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 1rem;
        }

        .metric-card.excellent .metric-icon {
            background: #d4edda;
            color: #28a745;
        }

        .metric-card.good .metric-icon {
            background: #d1ecf1;
            color: #17a2b8;
        }

        .metric-card.average .metric-icon {
            background: #fff3cd;
            color: #ffc107;
        }

        .metric-card.needs-improvement .metric-icon {
            background: #f8d7da;
            color: #dc3545;
        }

        .metric-content h3 {
            font-size: 2rem;
            font-weight: bold;
            margin-bottom: 0.5rem;
        }

        .metric-progress {
            margin-top: 1rem;
        }

        .performance-chart {
            position: relative;
            height: 300px;
        }

        .employee-avatar {
            width: 40px;
            height: 40px;
            background: #ffc107;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
        }

        .performance-score-display {
            text-align: center;
        }

        .score-circle {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 0.875rem;
            color: white;
        }

        .score-circle.excellent {
            background: #28a745;
        }

        .score-circle.good {
            background: #17a2b8;
        }

        .score-circle.average {
            background: #ffc107;
        }

        .trend-indicator {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .assessment-criteria {
            background: #f8f9fa;
            padding: 1.5rem;
            border-radius: 0.5rem;
            margin-bottom: 1.5rem;
        }

        .criteria-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #e9ecef;
        }

        .criteria-item:last-child {
            border-bottom: none;
            margin-bottom: 0;
        }

        .rating-stars {
            display: flex;
            gap: 0.25rem;
        }

        .rating-stars i {
            cursor: pointer;
            font-size: 1.25rem;
            color: #e9ecef;
            transition: color 0.2s;
        }

        .rating-stars i:hover,
        .rating-stars i.text-warning {
            color: #ffc107;
        }

        .empty-state {
            color: #6c757d;
        }

        .opacity-75 {
            opacity: 0.75;
        }
    </style>
@endpush