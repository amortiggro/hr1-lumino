@extends('layouts.app')

@section('title', 'Training Programs - HR2 Integration')

@section('content')
    <!-- HR1 Step 11: Training flows to HR2 Training Management -->
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Training Programs (HR2 Integration)</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createProgramModal">
                <i class="fe fe-plus"></i> Create Program
            </button>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card border-primary">
                <div class="card-body text-center">
                    <h4 class="text-primary">{{ $totalPrograms }}</h4>
                    <small class="text-muted">Total Programs</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-success">
                <div class="card-body text-center">
                    <h4 class="text-success">{{ $activePrograms }}</h4>
                    <small class="text-muted">Active Programs</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-info">
                <div class="card-body text-center">
                    <h4 class="text-info">{{ $upcomingPrograms }}</h4>
                    <small class="text-muted">Upcoming Programs</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-warning">
                <div class="card-body text-center">
                    <h4 class="text-warning">{{ $totalEnrollments }}</h4>
                    <small class="text-muted">Total Enrollments</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Training Programs Overview -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">
                <i class="fe fe-book"></i> Training Programs Overview
            </h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Program Name</th>
                            <th>Category</th>
                            <th>Duration</th>
                            <th>Instructor</th>
                            <th>Enrolled</th>
                            <th>Completion Rate</th>
                            <th>Status</th>
                            <th>Start Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($trainingPrograms as $program)
                            <tr>
                                <td>
                                    <strong>{{ $program['name'] }}</strong><br>
                                    <small class="text-muted">{{ Str::limit($program['description'], 50) }}</small>
                                </td>
                                <td>
                                    <span class="badge badge-info">{{ $program['category'] }}</span>
                                </td>
                                <td>{{ $program['duration'] }}</td>
                                <td>{{ $program['instructor'] }}</td>
                                <td>
                                    {{ $program['enrolled'] }}/{{ $program['capacity'] }}<br>
                                    <small class="text-muted">
                                        @php
                                            $enrollmentRate = $program['capacity'] > 0 ? round(($program['enrolled'] / $program['capacity']) * 100) : 0;
                                        @endphp
                                        {{ $enrollmentRate }}% capacity
                                    </small>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="progress flex-grow-1 mr-2" style="height: 6px;">
                                            <div class="progress-bar 
                                                                    @if($program['completion_rate'] >= 80) bg-success
                                                                    @elseif($program['completion_rate'] >= 60) bg-warning
                                                                    @else bg-danger
                                                                    @endif" style="width: {{ $program['completion_rate'] }}%">
                                            </div>
                                        </div>
                                        <small class="text-muted">{{ $program['completion_rate'] }}%</small>
                                    </div>
                                </td>
                                <td>
                                    @if($program['status'] == 'active')
                                        <span class="badge badge-success">Active</span>
                                    @elseif($program['status'] == 'completed')
                                        <span class="badge badge-secondary">Completed</span>
                                    @elseif($program['status'] == 'upcoming')
                                        <span class="badge badge-info">Upcoming</span>
                                    @else
                                        <span class="badge badge-secondary">{{ ucfirst($program['status']) }}</span>
                                    @endif
                                </td>
                                <td>
                                    {{ $program['start_date'] }}<br>
                                    <small class="text-muted">to {{ $program['end_date'] }}</small>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('admin.training-management.training-programs.show', $program['id']) }}"
                                            class="btn btn-outline-primary">
                                            <i class="fe fe-eye"></i>
                                        </a>
                                        <button class="btn btn-outline-info" onclick="viewEnrollments({{ $program['id'] }})">
                                            <i class="fe fe-users"></i>
                                        </button>
                                        <button class="btn btn-outline-success" onclick="viewProgress({{ $program['id'] }})">
                                            <i class="fe fe-trending-up"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- HR1 Integration Section -->
    <div class="card mt-4">
        <div class="card-header">
            <h5 class="mb-0">
                <i class="fe fe-link"></i> HR1 Integration
            </h5>
        </div>
        <div class="card-body">
            <p class="text-muted mb-3">Training programs from HR2 integrate with HR1 onboarding and performance management.
            </p>

            <div class="row">
                <div class="col-md-6">
                    <h6>Integration Points</h6>
                    <div class="list-group">
                        <a href="{{ route('admin.orientation.index') }}" class="list-group-item list-group-item-action">
                            <i class="fe fe-calendar"></i> Orientation & Training Tracking
                        </a>
                        <a href="{{ route('admin.orientation.index') }}" class="list-group-item list-group-item-action">
                            <i class="fe fe-trending-up"></i> Training Progress Monitoring
                        </a>
                        <a href="{{ route('admin.training-management.training-progress') }}"
                            class="list-group-item list-group-item-action">
                            <i class="fe fe-bar-chart"></i> Progress Analytics
                        </a>
                        <a href="{{ route('admin.probation-goals.index') }}" class="list-group-item list-group-item-action">
                            <i class="fe fe-target"></i> Probation Goal Setting
                        </a>
                    </div>
                </div>
                <div class="col-md-6">
                    <h6>Training Flow</h6>
                    <div class="timeline">
                        <div class="timeline-item">
                            <div class="timeline-marker bg-primary"></div>
                            <div class="timeline-content">
                                <h6 class="timeline-title">1. New Hire Onboarding</h6>
                                <p class="timeline-text">Employee completes orientation and basic training.</p>
                            </div>
                        </div>
                        <div class="timeline-item">
                            <div class="timeline-marker bg-info"></div>
                            <div class="timeline-content">
                                <h6 class="timeline-title">2. HR2 Training Programs</h6>
                                <p class="timeline-text">Employee enrolls in specialized training programs.</p>
                            </div>
                        </div>
                        <div class="timeline-item">
                            <div class="timeline-marker bg-warning"></div>
                            <div class="timeline-content">
                                <h6 class="timeline-title">3. Progress Monitoring</h6>
                                <p class="timeline-text">Training progress is tracked and evaluated.</p>
                            </div>
                        </div>
                        <div class="timeline-item">
                            <div class="timeline-marker bg-success"></div>
                            <div class="timeline-content">
                                <h6 class="timeline-title">4. Performance Management</h6>
                                <p class="timeline-text">Training outcomes inform probation goals and reviews.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Program Categories -->
    <div class="card mt-4">
        <div class="card-header">
            <h5 class="mb-0">
                <i class="fe fe-tag"></i> Program Categories
            </h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-3">
                    <div class="card">
                        <div class="card-body text-center">
                            <i class="fe fe-code fe-48 text-primary"></i>
                            <h6 class="mt-2">Technical</h6>
                            <p class="text-muted">Software development, IT skills, technical tools</p>
                            <span class="badge badge-primary">{{ $activePrograms }} Active</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card">
                        <div class="card-body text-center">
                            <i class="fe fe-users fe-48 text-info"></i>
                            <h6 class="mt-2">Leadership</h6>
                            <p class="text-muted">Management, leadership, project management</p>
                            <span class="badge badge-info">2 Active</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card">
                        <div class="card-body text-center">
                            <i class="fe fe-message-circle fe-48 text-warning"></i>
                            <h6 class="mt-2">Soft Skills</h6>
                            <p class="text-muted">Communication, teamwork, customer service</p>
                            <span class="badge badge-warning">1 Active</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card">
                        <div class="card-body text-center">
                            <i class="fe fe-shield fe-48 text-success"></i>
                            <h6 class="mt-2">Compliance</h6>
                            <p class="text-muted">Safety, compliance, regulatory training</p>
                            <span class="badge badge-success">1 Active</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Create Program Modal -->
    <div class="modal fade" id="createProgramModal" tabindex="-1" role="dialog" aria-labelledby="createProgramModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="createProgramModalLabel">
                        <i class="fe fe-plus"></i> Create New Training Program
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="programForm">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Program Name</label>
                                    <input type="text" class="form-control" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Category</label>
                                    <select class="form-control" required>
                                        <option value="">Select category...</option>
                                        <option value="technical">Technical</option>
                                        <option value="leadership">Leadership</option>
                                        <option value="soft_skills">Soft Skills</option>
                                        <option value="compliance">Compliance</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Instructor</label>
                                    <select class="form-control" required>
                                        <option value="">Select instructor...</option>
                                        <option value="1">David Wilson</option>
                                        <option value="2">Emily Brown</option>
                                        <option value="3">Robert Garcia</option>
                                        <option value="4">Jennifer Lee</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Duration (weeks)</label>
                                    <input type="number" class="form-control" min="1" required>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Start Date</label>
                                    <input type="date" class="form-control" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Capacity</label>
                                    <input type="number" class="form-control" min="1" required>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Description</label>
                            <textarea class="form-control" rows="3" placeholder="Program description..."></textarea>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" onclick="createProgram()">
                        <i class="fe fe-save"></i> Create Program
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        function viewEnrollments(programId) {
            console.log('Viewing enrollments for program:', programId);

            // Show loading modal
            $('#enrollmentsModal').modal('show');
            $('#enrollmentsModalBody').html('<div class="text-center"><i class="fe fe-loader fe-spin"></i> Loading enrollments...</div>');

            // Fetch enrollments data
            fetch(`/admin/training-management/programs/${programId}/enrollments`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const enrollments = data.enrollments;
                        let html = '<div class="table-responsive"><table class="table table-hover">';
                        html += '<thead><tr><th>Employee</th><th>Department</th><th>Enrollment Date</th><th>Progress</th><th>Status</th></tr></thead><tbody>';

                        enrollments.forEach(enrollment => {
                            html += `
                                    <tr>
                                        <td>${enrollment.employee_name}</td>
                                        <td>${enrollment.department}</td>
                                        <td>${new Date(enrollment.enrolled_at).toLocaleDateString()}</td>
                                        <td>
                                            <div class="progress" style="height: 20px;">
                                                <div class="progress-bar" style="width: ${enrollment.progress}%">${enrollment.progress}%</div>
                                            </div>
                                        </td>
                                        <td><span class="badge badge-${enrollment.status === 'completed' ? 'success' : enrollment.status === 'in_progress' ? 'warning' : 'secondary'}">${enrollment.status}</span></td>
                                    </tr>
                                `;
                        });

                        html += '</tbody></table></div>';
                        $('#enrollmentsModalBody').html(html);
                    } else {
                        $('#enrollmentsModalBody').html('<div class="alert alert-danger">Error loading enrollments</div>');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    $('#enrollmentsModalBody').html('<div class="alert alert-danger">Error loading enrollments</div>');
                });
        }

        function viewProgress(programId) {
            console.log('Viewing progress for program:', programId);

            // Show loading modal
            $('#progressModal').modal('show');
            $('#progressModalBody').html('<div class="text-center"><i class="fe fe-loader fe-spin"></i> Loading progress...</div>');

            // Fetch progress data
            fetch(`/admin/training-management/programs/${programId}/progress`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const progress = data.progress;
                        $('#progressModalBody').html(`
                                <div class="row">
                                    <div class="col-md-6">
                                        <h6 class="text-muted">Program Statistics</h6>
                                        <p><strong>Total Enrollments:</strong> ${progress.total_enrollments}</p>
                                        <p><strong>Completed:</strong> ${progress.completed}</p>
                                        <p><strong>In Progress:</strong> ${progress.in_progress}</p>
                                        <p><strong>Not Started:</strong> ${progress.not_started}</p>
                                    </div>
                                    <div class="col-md-6">
                                        <h6 class="text-muted">Completion Rate</h6>
                                        <div class="progress" style="height: 30px;">
                                            <div class="progress-bar bg-success" style="width: ${progress.completion_rate}%">
                                                ${progress.completion_rate}%
                                            </div>
                                        </div>
                                        <p class="mt-2"><strong>Average Score:</strong> ${progress.average_score}/100</p>
                                    </div>
                                </div>
                                <hr>
                                <h6 class="text-muted">Recent Activity</h6>
                                <div class="list-group">
                                    ${progress.recent_activity.map(activity => `
                                        <div class="list-group-item">
                                            <div class="d-flex justify-content-between">
                                                <span>${activity.employee_name} - ${activity.action}</span>
                                                <small class="text-muted">${new Date(activity.timestamp).toLocaleDateString()}</small>
                                            </div>
                                        </div>
                                    `).join('')}
                                </div>
                            `);
                    } else {
                        $('#progressModalBody').html('<div class="alert alert-danger">Error loading progress</div>');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    $('#progressModalBody').html('<div class="alert alert-danger">Error loading progress</div>');
                });
        }

        function createProgram() {
            console.log('Creating new training program');

            // Show creation modal
            $('#createProgramModal').modal('show');
        }

        // Handle program creation form submission
        document.getElementById('createProgramForm').addEventListener('submit', function (e) {
            e.preventDefault();

            const formData = new FormData(this);
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.textContent;

            submitBtn.textContent = 'Creating...';
            submitBtn.disabled = true;

            fetch('/admin/training-management/programs', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                }
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Training program created successfully!');
                        $('#createProgramModal').modal('hide');
                        location.reload();
                    } else {
                        alert('Error: ' + (data.message || 'Failed to create program'));
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error creating training program');
                })
                .finally(() => {
                    submitBtn.textContent = originalText;
                    submitBtn.disabled = false;
                });
        });
    </script>

    <style>
        .timeline {
            position: relative;
            padding-left: 30px;
        }

        .timeline-item {
            position: relative;
            margin-bottom: 20px;
        }

        .timeline-marker {
            position: absolute;
            left: -35px;
            top: 5px;
            width: 12px;
            height: 12px;
            border-radius: 50%;
        }

        .timeline-content {
            padding-left: 20px;
            border-left: 2px solid #e9ecef;
            padding-bottom: 20px;
        }

        .timeline-title {
            margin-bottom: 5px;
            font-weight: 600;
        }

        .timeline-text {
            color: #6c757d;
            margin-bottom: 0;
        }
    </style>
@endsection