@extends('layouts.admin')

@section('title', 'Orientation & Training Tracking - HR1 System')

@section('content')
    <div class="container-fluid">
        <!-- Header with Learning Theme -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card bg-gradient-dark text-white">
                    <div class="card-body py-4">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <h2 class="mb-2">
                                    <i class="fe fe-book-open mr-3"></i>
                                    Orientation & Training Center
                                </h2>
                                <p class="mb-0 opacity-75">Track learning progress and manage training programs</p>
                            </div>
                            <div class="col-md-4 text-right">
                                <div class="learning-summary">
                                    <div class="learning-stats">
                                        <div class="stat-item">
                                            <span class="stat-number">92%</span>
                                            <span class="stat-label">Completion Rate</span>
                                        </div>
                                        <div class="stat-item">
                                            <span class="stat-number">15</span>
                                            <span class="stat-label">Active Learners</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Learning Metrics -->
        <div class="row mb-4">
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="learning-card enrolled">
                    <div class="learning-icon">
                        <i class="fe fe-users"></i>
                    </div>
                    <div class="learning-content">
                        <h3>{{ $stats['enrolled'] ?? 25 }}</h3>
                        <p>Enrolled</p>
                        <div class="learning-progress">
                            <div class="progress">
                                <div class="progress-bar bg-primary" style="width: 75%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="learning-card in-progress">
                    <div class="learning-icon">
                        <i class="fe fe-play-circle"></i>
                    </div>
                    <div class="learning-content">
                        <h3>{{ $stats['in_progress'] ?? 8 }}</h3>
                        <p>In Progress</p>
                        <div class="learning-progress">
                            <div class="progress">
                                <div class="progress-bar bg-info" style="width: 45%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="learning-card completed">
                    <div class="learning-icon">
                        <i class="fe fe-award"></i>
                    </div>
                    <div class="learning-content">
                        <h3>{{ $stats['completed'] ?? 17 }}</h3>
                        <p>Completed</p>
                        <div class="learning-progress">
                            <div class="progress">
                                <div class="progress-bar bg-success" style="width: 90%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="learning-card certificates">
                    <div class="learning-icon">
                        <i class="fe fe-file-text"></i>
                    </div>
                    <div class="learning-content">
                        <h3>{{ $stats['certificates'] ?? 12 }}</h3>
                        <p>Certificates</p>
                        <div class="learning-progress">
                            <div class="progress">
                                <div class="progress-bar bg-warning" style="width: 65%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="row">
            <!-- Course Progress -->
            <div class="col-lg-8 mb-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">
                                <i class="fe fe-book mr-2 text-dark"></i>
                                Course Progress
                            </h5>
                            <div class="btn-group" role="group">
                                <button type="button" class="btn btn-outline-dark btn-sm active">All Courses</button>
                                <button type="button" class="btn btn-outline-primary btn-sm">In Progress</button>
                                <button type="button" class="btn btn-outline-success btn-sm">Completed</button>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="course-grid">
                            @forelse($activeActivities as $activity)
                                <div class="course-item {{ $activity->status }}">
                                    <div class="course-header">
                                        <div class="course-category">
                                            <span class="category-badge {{ $activity->status }}">
                                                {{ ucfirst($activity->status ?? 'Orientation') }}
                                            </span>
                                        </div>
                                        <div class="course-progress">
                                            <div class="progress-circle">
                                                <span class="progress-text">{{ $activity->progress_percentage ?? 0 }}%</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="course-body">
                                        <h6 class="course-title">{{ $activity->activity_name ?? 'Company Orientation' }}</h6>
                                        <p class="course-description">
                                            {{ $activity->description ?? 'Learn about company policies, culture, and procedures' }}
                                        </p>
                                        <div class="course-meta">
                                            <div class="course-duration">
                                                <i class="fe fe-clock mr-1"></i>
                                                <span>{{ $activity->started_at ? $activity->started_at->diffForHumans() : 'Not started' }}</span>
                                            </div>
                                            <div class="course-modules">
                                                <i class="fe fe-list mr-1"></i>
                                                <span>{{ $activity->application->applicant->name ?? 'Unknown' }}</span>
                                            </div>
                                        </div>
                                        <div class="course-progress-bar">
                                            <div class="progress">
                                                <div class="progress-bar bg-{{ $activity->status === 'completed' ? 'success' : ($activity->status === 'in_progress' ? 'info' : 'warning') }}"
                                                    style="width: {{ $activity->progress_percentage ?? 0 }}%"></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="course-footer">
                                        <div class="btn-group w-100" role="group">
                                            <button class="btn btn-sm btn-outline-primary"
                                                onclick="viewActivity({{ $activity->id }})">
                                                <i class="fe fe-eye"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-success"
                                                onclick="startActivity({{ $activity->id }})">
                                                <i class="fe fe-play"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-info"
                                                onclick="trackProgress({{ $activity->id }})">
                                                <i class="fe fe-bar-chart-2"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center py-5">
                                    <div class="empty-state">
                                        <i class="fe fe-book-open fe-48 text-muted mb-3"></i>
                                        <h5>No active activities</h5>
                                        <p class="text-muted">Orientation activities will appear here once created.</p>
                                    </div>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

            <!-- Learning Dashboard -->
            <div class="col-lg-4 mb-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0">
                        <h6 class="mb-0">
                            <i class="fe fe-zap mr-2 text-primary"></i>
                            Learning Actions
                        </h6>
                    </div>
                    <div class="card-body">
                        <button class="btn btn-dark btn-block mb-3">
                            <i class="fe fe-plus mr-2"></i>Create Course
                        </button>
                        <button class="btn btn-outline-primary btn-block mb-3">
                            <i class="fe fe-users mr-2"></i>Enroll Learners
                        </button>
                        <button class="btn btn-outline-success btn-block mb-3">
                            <i class="fe fe-award mr-2"></i>Issue Certificates
                        </button>
                        <button class="btn btn-outline-info btn-block">
                            <i class="fe fe-download mr-2"></i>Export Reports
                        </button>
                    </div>
                </div>

                <!-- Recent Achievements -->
                <div class="card border-0 shadow-sm mt-4">
                    <div class="card-header bg-white border-0">
                        <h6 class="mb-0">
                            <i class="fe fe-award mr-2 text-warning"></i>
                            Recent Achievements
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="achievement-item">
                            <div class="achievement-icon">
                                <i class="fe fe-award"></i>
                            </div>
                            <div class="achievement-content">
                                <div class="achievement-title">John Doe completed Orientation</div>
                                <div class="achievement-time">1 hour ago</div>
                            </div>
                        </div>

                        <div class="achievement-item">
                            <div class="achievement-icon">
                                <i class="fe fe-star"></i>
                            </div>
                            <div class="achievement-content">
                                <div class="achievement-title">Jane Smith earned Safety Certificate</div>
                                <div class="achievement-time">3 hours ago</div>
                            </div>
                        </div>

                        <div class="achievement-item">
                            <div class="achievement-icon">
                                <i class="fe fe-trending-up"></i>
                            </div>
                            <div class="achievement-content">
                                <div class="achievement-title">Mike Wilson started Leadership Training</div>
                                <div class="achievement-time">1 day ago</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Learning Analytics -->
                <div class="card border-0 shadow-sm mt-4">
                    <div class="card-header bg-white border-0">
                        <h6 class="mb-0">
                            <i class="fe fe-bar-chart-2 mr-2 text-success"></i>
                            Learning Analytics
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="analytics-item">
                            <div class="analytics-label">Average Completion Time</div>
                            <div class="analytics-value">3.2 days</div>
                        </div>

                        <div class="analytics-item">
                            <div class="analytics-label">Pass Rate</div>
                            <div class="analytics-value">94%</div>
                        </div>

                        <div class="analytics-item">
                            <div class="analytics-label">Active Sessions</div>
                            <div class="analytics-value">8</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Course Modal -->
    <div class="modal fade" id="courseModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-gradient-dark text-white">
                    <h5 class="modal-title">
                        <i class="fe fe-book-open mr-2"></i>
                        Course Details
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <form id="courseForm" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="font-weight-bold">
                                        <i class="fe fe-book mr-1"></i>Course Title
                                    </label>
                                    <input type="text" name="title" class="form-control" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="font-weight-bold">
                                        <i class="fe fe-tag mr-1"></i>Category
                                    </label>
                                    <select name="category" class="form-control" required>
                                        <option value="orientation">Orientation</option>
                                        <option value="safety">Safety Training</option>
                                        <option value="leadership">Leadership</option>
                                        <option value="technical">Technical Skills</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="font-weight-bold">
                                        <i class="fe fe-clock mr-1"></i>Duration
                                    </label>
                                    <input type="text" name="duration" class="form-control" placeholder="e.g., 2 hours">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="font-weight-bold">
                                        <i class="fe fe-users mr-1"></i>Max Learners
                                    </label>
                                    <input type="number" name="max_learners" class="form-control">
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="font-weight-bold">
                                <i class="fe fe-message-square mr-1"></i>Description
                            </label>
                            <textarea name="description" class="form-control" rows="4"
                                placeholder="Course description..."></textarea>
                        </div>

                        <div class="form-group">
                            <label class="font-weight-bold">
                                <i class="fe fe-list mr-1"></i>Modules
                            </label>
                            <textarea name="modules" class="form-control" rows="3"
                                placeholder="Module 1: Introduction&#10;Module 2: Core Content&#10;Module 3: Assessment"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">
                            <i class="fe fe-x mr-1"></i>Cancel
                        </button>
                        <button type="submit" class="btn btn-dark">
                            <i class="fe fe-save mr-1"></i>Save Course
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Activity Modal -->
    <div class="modal fade" id="activityModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-gradient-dark text-white">
                    <h5 class="modal-title">
                        <i class="fe fe-book-open mr-2"></i>
                        Activity Details
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <div class="modal-body" id="activityModalBody">
                    <!-- Content will be loaded here by JavaScript -->
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        <i class="fe fe-x mr-1"></i>Close
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Progress Modal -->
    <div class="modal fade" id="progressModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-gradient-dark text-white">
                    <h5 class="modal-title">
                        <i class="fe fe-bar-chart-2 mr-2"></i>
                        Progress Details
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <div class="modal-body" id="progressModalBody">
                    <!-- Content will be loaded here by JavaScript -->
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        <i class="fe fe-x mr-1"></i>Close
                    </button>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
    <script>
        function viewActivity(activityId) {
            console.log('Viewing activity:', activityId);

            // Show loading modal
            $('#activityModal').modal('show');
            $('#activityModalBody').html('<div class="text-center"><i class="fe fe-loader fe-spin"></i> Loading activity details...</div>');

            // Fetch activity data
            fetch(`/admin/orientation/activities/${activityId}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const activity = data.activity;
                        $('#activityModalBody').html(`
                                <div class="row">
                                    <div class="col-md-6">
                                        <h6 class="text-muted">Activity Information</h6>
                                        <p><strong>Activity Name:</strong> ${activity.name}</p>
                                        <p><strong>Type:</strong> ${activity.type}</p>
                                        <p><strong>Duration:</strong> ${activity.duration} minutes</p>
                                        <p><strong>Status:</strong> <span class="badge badge-${activity.status === 'completed' ? 'success' : activity.status === 'in_progress' ? 'warning' : 'secondary'}">${activity.status}</span></p>
                                    </div>
                                    <div class="col-md-6">
                                        <h6 class="text-muted">Progress & Participants</h6>
                                        <p><strong>Progress:</strong> ${activity.progress}%</p>
                                        <p><strong>Participants:</strong> ${activity.participants_count}</p>
                                        <p><strong>Start Date:</strong> ${new Date(activity.start_date).toLocaleDateString()}</p>
                                        <p><strong>End Date:</strong> ${new Date(activity.end_date).toLocaleDateString()}</p>
                                    </div>
                                </div>
                                <hr>
                                <h6 class="text-muted">Activity Description</h6>
                                <div class="bg-light p-3 rounded">
                                    <p>${activity.description}</p>
                                </div>
                                ${activity.instructions ? `
                                    <hr>
                                    <h6 class="text-muted">Instructions</h6>
                                    <div class="bg-light p-3 rounded">
                                        <p>${activity.instructions}</p>
                                    </div>
                                ` : ''}
                            `);
                    } else {
                        $('#activityModalBody').html('<div class="alert alert-danger">Error loading activity details</div>');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    $('#activityModalBody').html('<div class="alert alert-danger">Error loading activity details</div>');
                });
        }

        function startActivity(activityId) {
            console.log('Starting activity:', activityId);

            if (confirm('Start this orientation activity?')) {
                // Show loading state
                const btn = event.target;
                const originalText = btn.innerHTML;
                btn.innerHTML = '<i class="fe fe-loader fe-spin"></i> Starting...';
                btn.disabled = true;

                fetch(`/admin/orientation/activities/${activityId}/start`, {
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
                            alert('Activity started successfully!');
                            location.reload();
                        } else {
                            alert('Error: ' + (data.message || 'Failed to start activity'));
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Error starting activity: ' + error.message);
                    })
                    .finally(() => {
                        btn.innerHTML = originalText;
                        btn.disabled = false;
                    });
            }
        }

        function trackProgress(activityId) {
            console.log('Tracking progress for activity:', activityId);

            // Show progress modal
            $('#progressModal').modal('show');
            $('#progressModalBody').html('<div class="text-center"><i class="fe fe-loader fe-spin"></i> Loading progress data...</div>');

            // Fetch progress data
            fetch(`/admin/orientation/activities/${activityId}/progress`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const progress = data.progress;
                        $('#progressModalBody').html(`
                                <div class="row">
                                    <div class="col-md-6">
                                        <h6 class="text-muted">Activity Progress</h6>
                                        <p><strong>Activity:</strong> ${progress.activity_name}</p>
                                        <p><strong>Overall Progress:</strong> ${progress.overall_progress}%</p>
                                        <p><strong>Participants:</strong> ${progress.total_participants}</p>
                                        <p><strong>Completed:</strong> ${progress.completed_participants}</p>
                                    </div>
                                    <div class="col-md-6">
                                        <h6 class="text-muted">Progress Breakdown</h6>
                                        <div class="progress mb-2" style="height: 20px;">
                                            <div class="progress-bar bg-success" style="width: ${progress.completion_rate}%">
                                                ${progress.completion_rate}% Complete
                                            </div>
                                        </div>
                                        <p><strong>In Progress:</strong> ${progress.in_progress_participants}</p>
                                        <p><strong>Not Started:</strong> ${progress.not_started_participants}</p>
                                    </div>
                                </div>
                                <hr>
                                <h6 class="text-muted">Participant Progress</h6>
                                <div class="table-responsive">
                                    <table class="table table-sm">
                                        <thead>
                                            <tr>
                                                <th>Participant</th>
                                                <th>Department</th>
                                                <th>Progress</th>
                                                <th>Status</th>
                                                <th>Last Activity</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            ${progress.participants.map(participant => `
                                                <tr>
                                                    <td>${participant.name}</td>
                                                    <td>${participant.department}</td>
                                                    <td>
                                                        <div class="progress" style="height: 15px;">
                                                            <div class="progress-bar" style="width: ${participant.progress}%">${participant.progress}%</div>
                                                        </div>
                                                    </td>
                                                    <td><span class="badge badge-${participant.status === 'completed' ? 'success' : participant.status === 'in_progress' ? 'warning' : 'secondary'}">${participant.status}</span></td>
                                                    <td>${participant.last_activity ? new Date(participant.last_activity).toLocaleDateString() : 'N/A'}</td>
                                                </tr>
                                            `).join('')}
                                        </tbody>
                                    </table>
                                </div>
                            `);
                    } else {
                        $('#progressModalBody').html('<div class="alert alert-danger">Error loading progress data</div>');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    $('#progressModalBody').html('<div class="alert alert-danger">Error loading progress data</div>');
                });
        }

        // Handle activity form submission
        document.getElementById('activityForm').addEventListener('submit', function (e) {
            e.preventDefault();

            const formData = new FormData(this);
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.textContent;

            submitBtn.textContent = 'Creating...';
            submitBtn.disabled = true;

            fetch('/admin/orientation/activities', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                }
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Activity created successfully!');
                        $('#activityModal').modal('hide');
                        location.reload();
                    } else {
                        alert('Error: ' + (data.message || 'Failed to create activity'));
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error creating activity');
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
        .bg-gradient-dark {
            background: linear-gradient(135deg, #343a40 0%, #212529 100%);
        }

        .learning-summary {
            text-align: center;
        }

        .learning-stats {
            display: flex;
            justify-content: space-around;
        }

        .stat-item {
            text-align: center;
        }

        .stat-number {
            font-size: 1.5rem;
            font-weight: bold;
            display: block;
        }

        .stat-label {
            font-size: 0.75rem;
            opacity: 0.8;
        }

        .learning-card {
            background: white;
            border-radius: 1rem;
            padding: 1.5rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            transition: transform 0.2s;
            height: 100%;
            border-left: 4px solid;
        }

        .learning-card:hover {
            transform: translateY(-4px);
        }

        .learning-card.enrolled {
            border-left-color: #007bff;
        }

        .learning-card.in-progress {
            border-left-color: #17a2b8;
        }

        .learning-card.completed {
            border-left-color: #28a745;
        }

        .learning-card.certificates {
            border-left-color: #ffc107;
        }

        .learning-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 1rem;
        }

        .learning-card.enrolled .learning-icon {
            background: #e3f2fd;
            color: #007bff;
        }

        .learning-card.in-progress .learning-icon {
            background: #d1ecf1;
            color: #17a2b8;
        }

        .learning-card.completed .learning-icon {
            background: #d4edda;
            color: #28a745;
        }

        .learning-card.certificates .learning-icon {
            background: #fff3cd;
            color: #ffc107;
        }

        .learning-content h3 {
            font-size: 2rem;
            font-weight: bold;
            margin-bottom: 0.5rem;
        }

        .learning-progress {
            margin-top: 1rem;
        }

        .course-grid {
            display: grid;
            gap: 1rem;
        }

        .course-item {
            background: white;
            border: 1px solid #e9ecef;
            border-radius: 0.75rem;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .course-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .course-item.completed {
            border-left: 4px solid #28a745;
        }

        .course-item.in_progress {
            border-left: 4px solid #17a2b8;
        }

        .course-item.enrolled {
            border-left: 4px solid #007bff;
        }

        .course-header {
            padding: 1rem;
            background: #f8f9fa;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .category-badge {
            padding: 0.25rem 0.5rem;
            border-radius: 0.25rem;
            font-size: 0.75rem;
            font-weight: bold;
        }

        .category-badge.orientation {
            background: #e3f2fd;
            color: #0d47a1;
        }

        .category-badge.safety {
            background: #fff3cd;
            color: #856404;
        }

        .category-badge.leadership {
            background: #f8d7da;
            color: #721c24;
        }

        .category-badge.technical {
            background: #d4edda;
            color: #155724;
        }

        .progress-circle {
            width: 50px;
            height: 50px;
            border: 3px solid #e9ecef;
            border-top: 3px solid #007bff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 0.875rem;
        }

        .course-body {
            padding: 1rem;
        }

        .course-title {
            font-weight: bold;
            margin-bottom: 0.5rem;
        }

        .course-description {
            color: #6c757d;
            font-size: 0.875rem;
            margin-bottom: 1rem;
        }

        .course-meta {
            display: flex;
            justify-content: space-between;
            font-size: 0.75rem;
            color: #6c757d;
            margin-bottom: 1rem;
        }

        .course-progress-bar {
            margin-bottom: 1rem;
        }

        .course-footer {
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
            background: #fff3cd;
            color: #ffc107;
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