@extends('layouts.admin')

@section('title', 'Probation Goal Settings - HR1 System')

@section('content')
    <div class="container-fluid">
        <!-- Header with Goal Setting Theme -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card bg-gradient-danger text-white">
                    <div class="card-body py-4">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <h2 class="mb-2">
                                    <i class="fe fe-target mr-3"></i>
                                    Probation Goal Management
                                </h2>
                                <p class="mb-0 opacity-75">Set and track probation goals for new hires</p>
                            </div>
                            <div class="col-md-4 text-right">
                                <div class="goal-summary">
                                    <div class="goal-overview">
                                        <div class="goal-stat">
                                            <span class="goal-number">85%</span>
                                            <span class="goal-label">Avg Achievement</span>
                                        </div>
                                        <div class="goal-stat">
                                            <span class="goal-number">24</span>
                                            <span class="goal-label">Active Goals</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Goal Metrics -->
        <div class="row mb-4">
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="goal-card active">
                    <div class="goal-icon">
                        <i class="fe fe-target"></i>
                    </div>
                    <div class="goal-content">
                        <h3>{{ $stats['active'] ?? 18 }}</h3>
                        <p>Active Goals</p>
                        <div class="goal-progress">
                            <div class="progress">
                                <div class="progress-bar bg-danger" style="width: 75%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="goal-card achieved">
                    <div class="goal-icon">
                        <i class="fe fe-check-circle"></i>
                    </div>
                    <div class="goal-content">
                        <h3>{{ $stats['achieved'] ?? 12 }}</h3>
                        <p>Achieved</p>
                        <div class="goal-progress">
                            <div class="progress">
                                <div class="progress-bar bg-success" style="width: 85%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="goal-card overdue">
                    <div class="goal-icon">
                        <i class="fe fe-alert-triangle"></i>
                    </div>
                    <div class="goal-content">
                        <h3>{{ $stats['overdue'] ?? 3 }}</h3>
                        <p>Overdue</p>
                        <div class="goal-progress">
                            <div class="progress">
                                <div class="progress-bar bg-warning" style="width: 25%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="goal-card employees">
                    <div class="goal-icon">
                        <i class="fe fe-users"></i>
                    </div>
                    <div class="goal-content">
                        <h3>{{ $stats['employees'] ?? 8 }}</h3>
                        <p>Employees</p>
                        <div class="goal-progress">
                            <div class="progress">
                                <div class="progress-bar bg-info" style="width: 60%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="row">
            <!-- Goal Dashboard -->
            <div class="col-lg-8 mb-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">
                                <i class="fe fe-target mr-2 text-danger"></i>
                                Goal Dashboard
                            </h5>
                            <div class="btn-group" role="group">
                                <button type="button" class="btn btn-outline-danger btn-sm active">All Goals</button>
                                <button type="button" class="btn btn-outline-success btn-sm">Achieved</button>
                                <button type="button" class="btn btn-outline-warning btn-sm">Overdue</button>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="goal-list">
                            @forelse($goals as $goal)
                                <div class="goal-item {{ $goal->status }}">
                                    <div class="goal-header">
                                        <div class="goal-priority">
                                            <span class="priority-badge {{ $goal->priority }}">
                                                {{ ucfirst($goal->priority) }}
                                            </span>
                                        </div>
                                        <div class="goal-progress-indicator">
                                            <div class="progress-ring">
                                                <svg width="60" height="60">
                                                    <circle cx="30" cy="30" r="25" fill="none" stroke="#e9ecef"
                                                        stroke-width="4" />
                                                    <circle cx="30" cy="30" r="25" fill="none" stroke="#dc3545" stroke-width="4"
                                                        stroke-dasharray="{{ $goal->progress ?? 75 }} 100" stroke-dashoffset="0"
                                                        transform="rotate(-90 30 30)" />
                                                </svg>
                                                <span class="progress-text">{{ $goal->progress ?? 75 }}%</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="goal-body">
                                        <h6 class="goal-title">{{ $goal->title ?? 'Complete Training Modules' }}</h6>
                                        <p class="goal-description">
                                            {{ $goal->description ?? 'Complete all required training modules within the probation period' }}
                                        </p>
                                        <div class="goal-meta">
                                            <div class="goal-employee">
                                                <i class="fe fe-user mr-1"></i>
                                                <span>{{ $goal->employee ?? 'John Doe' }}</span>
                                            </div>
                                            <div class="goal-deadline">
                                                <i class="fe fe-calendar mr-1"></i>
                                                <span>{{ $goal->deadline ?? 'Due in 15 days' }}</span>
                                            </div>
                                            <div class="goal-category">
                                                <i class="fe fe-tag mr-1"></i>
                                                <span>{{ $goal->category ?? 'Training' }}</span>
                                            </div>
                                        </div>
                                        <div class="goal-progress-bar">
                                            <div class="progress">
                                                <div class="progress-bar bg-{{ $goal->status === 'achieved' ? 'success' : ($goal->status === 'overdue' ? 'warning' : 'danger') }}"
                                                    style="width: {{ $goal->progress ?? 75 }}%"></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="goal-footer">
                                        <div class="btn-group w-100" role="group">
                                            <button class="btn btn-sm btn-outline-primary"
                                                onclick="viewGoal({{ $goal->id ?? 1 }})">
                                                <i class="fe fe-eye"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-success"
                                                onclick="markAchieved({{ $goal->id ?? 1 }})">
                                                <i class="fe fe-check"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-warning"
                                                onclick="updateProgress({{ $goal->id ?? 1 }})">
                                                <i class="fe fe-edit-3"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center py-5">
                                    <div class="empty-state">
                                        <i class="fe fe-target fe-48 text-muted mb-3"></i>
                                        <h5>No probation goals set</h5>
                                        <p class="text-muted">Goals will appear here once created for new hires.</p>
                                    </div>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

            <!-- Goal Management -->
            <div class="col-lg-4 mb-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0">
                        <h6 class="mb-0">
                            <i class="fe fe-zap mr-2 text-primary"></i>
                            Goal Actions
                        </h6>
                    </div>
                    <div class="card-body">
                        <button class="btn btn-danger btn-block mb-3">
                            <i class="fe fe-plus mr-2"></i>Create Goal
                        </button>
                        <button class="btn btn-outline-primary btn-block mb-3">
                            <i class="fe fe-users mr-2"></i>Assign Goals
                        </button>
                        <button class="btn btn-outline-success btn-block mb-3">
                            <i class="fe fe-check mr-2"></i>Bulk Complete
                        </button>
                        <button class="btn btn-outline-info btn-block">
                            <i class="fe fe-download mr-2"></i>Export Report
                        </button>
                    </div>
                </div>

                <!-- Recent Achievements -->
                <div class="card border-0 shadow-sm mt-4">
                    <div class="card-header bg-white border-0">
                        <h6 class="mb-0">
                            <i class="fe fe-award mr-2 text-success"></i>
                            Recent Achievements
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="achievement-item">
                            <div class="achievement-icon">
                                <i class="fe fe-check-circle"></i>
                            </div>
                            <div class="achievement-content">
                                <div class="achievement-title">John Doe achieved Sales Goal</div>
                                <div class="achievement-time">2 hours ago</div>
                            </div>
                        </div>

                        <div class="achievement-item">
                            <div class="achievement-icon">
                                <i class="fe fe-star"></i>
                            </div>
                            <div class="achievement-content">
                                <div class="achievement-title">Jane Smith completed Training</div>
                                <div class="achievement-time">1 day ago</div>
                            </div>
                        </div>

                        <div class="achievement-item">
                            <div class="achievement-icon">
                                <i class="fe fe-target"></i>
                            </div>
                            <div class="achievement-content">
                                <div class="achievement-title">Mike Wilson met KPIs</div>
                                <div class="achievement-time">2 days ago</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Goal Analytics -->
                <div class="card border-0 shadow-sm mt-4">
                    <div class="card-header bg-white border-0">
                        <h6 class="mb-0">
                            <i class="fe fe-bar-chart-2 mr-2 text-info"></i>
                            Goal Analytics
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="analytics-item">
                            <div class="analytics-label">Average Completion Time</div>
                            <div class="analytics-value">45 days</div>
                        </div>

                        <div class="analytics-item">
                            <div class="analytics-label">Success Rate</div>
                            <div class="analytics-value">78%</div>
                        </div>

                        <div class="analytics-item">
                            <div class="analytics-label">Goals Per Employee</div>
                            <div class="analytics-value">3.2</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Goal Modal -->
    <div class="modal fade" id="goalModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-gradient-danger text-white">
                    <h5 class="modal-title">
                        <i class="fe fe-target mr-2"></i>
                        Goal Details
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <form id="goalForm" method="POST">
                    @csrf
                    <div class="modal-body" id="goalModalBody">
                        <!-- Content will be loaded here by JavaScript -->
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">
                            <i class="fe fe-x mr-1"></i>Cancel
                        </button>
                        <button type="submit" class="btn btn-danger">
                            <i class="fe fe-save mr-1"></i>Save Goal
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
    <script>
        function viewGoal(goalId) {
            console.log('Viewing goal:', goalId);

            // Show loading modal
            $('#goalModal').modal('show');
            $('#goalModalBody').html('<div class="text-center"><i class="fe fe-loader fe-spin"></i> Loading goal details...</div>');

            // Fetch goal data
            fetch(`/admin/probation-goals/${goalId}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const goal = data.goal;
                        $('#goalModalBody').html(`
                                <div class="row">
                                    <div class="col-md-6">
                                        <h6 class="text-muted">Goal Information</h6>
                                        <p><strong>Goal Title:</strong> ${goal.title}</p>
                                        <p><strong>Employee:</strong> ${goal.employee_name}</p>
                                        <p><strong>Department:</strong> ${goal.department}</p>
                                        <p><strong>Priority:</strong> <span class="badge badge-${goal.priority === 'high' ? 'danger' : goal.priority === 'medium' ? 'warning' : 'success'}">${goal.priority}</span></p>
                                    </div>
                                    <div class="col-md-6">
                                        <h6 class="text-muted">Progress & Timeline</h6>
                                        <p><strong>Progress:</strong> ${goal.progress}%</p>
                                        <p><strong>Status:</strong> <span class="badge badge-${goal.status === 'achieved' ? 'success' : goal.status === 'in_progress' ? 'warning' : 'secondary'}">${goal.status}</span></p>
                                        <p><strong>Target Date:</strong> ${new Date(goal.target_date).toLocaleDateString()}</p>
                                        <p><strong>Created:</strong> ${new Date(goal.created_at).toLocaleDateString()}</p>
                                    </div>
                                </div>
                                <hr>
                                <h6 class="text-muted">Goal Description</h6>
                                <div class="bg-light p-3 rounded">
                                    <p>${goal.description}</p>
                                </div>
                                ${goal.notes ? `
                                    <hr>
                                    <h6 class="text-muted">Notes</h6>
                                    <div class="bg-light p-3 rounded">
                                        <p>${goal.notes}</p>
                                    </div>
                                ` : ''}
                            `);
                    } else {
                        $('#goalModalBody').html('<div class="alert alert-danger">Error loading goal details</div>');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    $('#goalModalBody').html('<div class="alert alert-danger">Error loading goal details</div>');
                });
        }

        function markAchieved(goalId) {
            console.log('Marking goal as achieved:', goalId);

            if (confirm('Mark this goal as achieved?')) {
                // Show loading state
                const btn = event.target;
                const originalText = btn.innerHTML;
                btn.innerHTML = '<i class="fe fe-loader fe-spin"></i> Updating...';
                btn.disabled = true;

                fetch(`/admin/probation-goals/${goalId}/mark-achieved`, {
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
                            alert('Goal marked as achieved!');
                            location.reload();
                        } else {
                            alert('Error: ' + (data.message || 'Failed to mark goal as achieved'));
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Error marking goal as achieved: ' + error.message);
                    })
                    .finally(() => {
                        btn.innerHTML = originalText;
                        btn.disabled = false;
                    });
            }
        }

        function updateProgress(goalId) {
            console.log('Updating progress for goal:', goalId);

            const newProgress = prompt('Enter new progress percentage (0-100):');
            if (newProgress && !isNaN(newProgress) && newProgress >= 0 && newProgress <= 100) {
                // Show loading state
                const btn = event.target;
                const originalText = btn.innerHTML;
                btn.innerHTML = '<i class="fe fe-loader fe-spin"></i> Updating...';
                btn.disabled = true;

                fetch(`/admin/probation-goals/${goalId}/update-progress`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({ progress: parseInt(newProgress) })
                })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            alert('Progress updated successfully!');
                            location.reload();
                        } else {
                            alert('Error: ' + (data.message || 'Failed to update progress'));
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Error updating progress: ' + error.message);
                    })
                    .finally(() => {
                        btn.innerHTML = originalText;
                        btn.disabled = false;
                    });
            } else if (newProgress !== null) {
                alert('Please enter a valid progress percentage between 0 and 100');
            }
        }

        // Handle goal form submission
        document.getElementById('goalForm').addEventListener('submit', function (e) {
            e.preventDefault();

            const formData = new FormData(this);
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.textContent;

            submitBtn.textContent = 'Creating...';
            submitBtn.disabled = true;

            fetch('/admin/probation-goals', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                }
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Goal created successfully!');
                        $('#goalModal').modal('hide');
                        location.reload();
                    } else {
                        alert('Error: ' + (data.message || 'Failed to create goal'));
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error creating goal');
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
        .bg-gradient-danger {
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
        }

        .goal-summary {
            text-align: center;
        }

        .goal-overview {
            display: flex;
            justify-content: space-around;
        }

        .goal-stat {
            text-align: center;
        }

        .goal-number {
            font-size: 1.5rem;
            font-weight: bold;
            display: block;
        }

        .goal-label {
            font-size: 0.75rem;
            opacity: 0.8;
        }

        .goal-card {
            background: white;
            border-radius: 1rem;
            padding: 1.5rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            transition: transform 0.2s;
            height: 100%;
            border-left: 4px solid;
        }

        .goal-card:hover {
            transform: translateY(-4px);
        }

        .goal-card.active {
            border-left-color: #dc3545;
        }

        .goal-card.achieved {
            border-left-color: #28a745;
        }

        .goal-card.overdue {
            border-left-color: #ffc107;
        }

        .goal-card.employees {
            border-left-color: #17a2b8;
        }

        .goal-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 1rem;
        }

        .goal-card.active .goal-icon {
            background: #f8d7da;
            color: #dc3545;
        }

        .goal-card.achieved .goal-icon {
            background: #d4edda;
            color: #28a745;
        }

        .goal-card.overdue .goal-icon {
            background: #fff3cd;
            color: #ffc107;
        }

        .goal-card.employees .goal-icon {
            background: #d1ecf1;
            color: #17a2b8;
        }

        .goal-content h3 {
            font-size: 2rem;
            font-weight: bold;
            margin-bottom: 0.5rem;
        }

        .goal-progress {
            margin-top: 1rem;
        }

        .goal-list {
            display: grid;
            gap: 1rem;
        }

        .goal-item {
            background: white;
            border: 1px solid #e9ecef;
            border-radius: 0.75rem;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .goal-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .goal-item.achieved {
            border-left: 4px solid #28a745;
        }

        .goal-item.overdue {
            border-left: 4px solid #ffc107;
        }

        .goal-item.active {
            border-left: 4px solid #dc3545;
        }

        .goal-header {
            padding: 1rem;
            background: #f8f9fa;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .priority-badge {
            padding: 0.25rem 0.5rem;
            border-radius: 0.25rem;
            font-size: 0.75rem;
            font-weight: bold;
        }

        .priority-badge.low {
            background: #d4edda;
            color: #155724;
        }

        .priority-badge.medium {
            background: #fff3cd;
            color: #856404;
        }

        .priority-badge.high {
            background: #f8d7da;
            color: #721c24;
        }

        .priority-badge.critical {
            background: #f8d7da;
            color: #721c24;
        }

        .progress-ring {
            position: relative;
            display: inline-block;
        }

        .progress-text {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            font-weight: bold;
            font-size: 0.875rem;
        }

        .goal-body {
            padding: 1rem;
        }

        .goal-title {
            font-weight: bold;
            margin-bottom: 0.5rem;
        }

        .goal-description {
            color: #6c757d;
            font-size: 0.875rem;
            margin-bottom: 1rem;
        }

        .goal-meta {
            display: flex;
            justify-content: space-between;
            font-size: 0.75rem;
            color: #6c757d;
            margin-bottom: 1rem;
        }

        .goal-progress-bar {
            margin-bottom: 1rem;
        }

        .goal-footer {
            padding: 1rem;
            background: #f8f9fa;
            border-top: 1px solid #e9ecef;
        }

        .achievement-item {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1rem;
            border-bottom: 1px solid #e9ecef;
        }

        .achievement-item:last-child {
            border-bottom: none;
        }

        .achievement-icon {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.875rem;
            background: #d4edda;
            color: #28a745;
        }

        .achievement-content {
            flex: 1;
        }

        .achievement-title {
            font-weight: 500;
            font-size: 0.875rem;
        }

        .achievement-time {
            font-size: 0.75rem;
            color: #6c757d;
        }

        .analytics-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.75rem 0;
            border-bottom: 1px solid #e9ecef;
        }

        .analytics-item:last-child {
            border-bottom: none;
        }

        .analytics-label {
            font-size: 0.875rem;
            color: #6c757d;
        }

        .analytics-value {
            font-weight: bold;
            color: #343a40;
        }

        .empty-state {
            color: #6c757d;
        }

        .opacity-75 {
            opacity: 0.75;
        }
    </style>
@endpush