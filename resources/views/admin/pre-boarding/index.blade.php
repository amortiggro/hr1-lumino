@extends('layouts.admin')

@section('title', 'Pre-boarding Tasks - HR1 System')

@section('content')
    <div class="container-fluid">
        <!-- Header with Task Management Theme -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card bg-gradient-secondary text-white">
                    <div class="card-body py-4">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <h2 class="mb-2">
                                    <i class="fe fe-check-square mr-3"></i>
                                    Pre-boarding Task Verification
                                </h2>
                                <p class="mb-0 opacity-75">Verify documents and complete pre-boarding requirements</p>
                            </div>
                            <div class="col-md-4 text-right">
                                <div class="task-summary">
                                    <div class="task-progress">
                                        <div class="progress-circle">
                                            <span class="progress-number">75%</span>
                                            <span class="progress-label">Complete</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Task Statistics -->
        <div class="row mb-4">
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="task-card pending">
                    <div class="task-icon">
                        <i class="fe fe-clock"></i>
                    </div>
                    <div class="task-content">
                        <h3>{{ $stats['pending'] ?? 8 }}</h3>
                        <p>Pending Tasks</p>
                        <div class="task-progress-bar">
                            <div class="progress">
                                <div class="progress-bar bg-warning" style="width: 40%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="task-card in-progress">
                    <div class="task-icon">
                        <i class="fe fe-refresh-cw"></i>
                    </div>
                    <div class="task-content">
                        <h3>{{ $stats['in_progress'] ?? 5 }}</h3>
                        <p>In Progress</p>
                        <div class="task-progress-bar">
                            <div class="progress">
                                <div class="progress-bar bg-info" style="width: 60%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="task-card completed">
                    <div class="task-icon">
                        <i class="fe fe-check-circle"></i>
                    </div>
                    <div class="task-content">
                        <h3>{{ $stats['completed'] ?? 12 }}</h3>
                        <p>Completed</p>
                        <div class="task-progress-bar">
                            <div class="progress">
                                <div class="progress-bar bg-success" style="width: 85%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="task-card overdue">
                    <div class="task-icon">
                        <i class="fe fe-alert-triangle"></i>
                    </div>
                    <div class="task-content">
                        <h3>{{ $stats['overdue'] ?? 2 }}</h3>
                        <p>Overdue</p>
                        <div class="task-progress-bar">
                            <div class="progress">
                                <div class="progress-bar bg-danger" style="width: 20%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="row">
            <!-- Task Board -->
            <div class="col-lg-8 mb-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">
                                <i class="fe fe-list mr-2 text-secondary"></i>
                                Task Board
                            </h5>
                            <div class="btn-group" role="group">
                                <button type="button" class="btn btn-outline-secondary btn-sm active">All</button>
                                <button type="button" class="btn btn-outline-warning btn-sm">Pending</button>
                                <button type="button" class="btn btn-outline-info btn-sm">In Progress</button>
                                <button type="button" class="btn btn-outline-success btn-sm">Completed</button>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="task-board">
                            @forelse($tasks as $task)
                                <div class="task-item {{ $task->status }}">
                                    <div class="task-header">
                                        <div class="task-priority">
                                            <span class="priority-badge {{ $task->priority }}">
                                                {{ ucfirst($task->priority) }}
                                            </span>
                                        </div>
                                        <div class="task-status">
                                            <span class="status-badge {{ $task->status }}">
                                                {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                                            </span>
                                        </div>
                                    </div>
                                    <div class="task-body">
                                        <h6 class="task-title">{{ $task->title ?? 'Document Verification' }}</h6>
                                        <p class="task-description">
                                            {{ $task->description ?? 'Verify uploaded documents and complete verification process' }}
                                        </p>
                                        <div class="task-meta">
                                            <div class="task-assignee">
                                                <i class="fe fe-user mr-1"></i>
                                                <span>{{ $task->assignee ?? 'HR Staff' }}</span>
                                            </div>
                                            <div class="task-deadline">
                                                <i class="fe fe-calendar mr-1"></i>
                                                <span>{{ $task->deadline ?? 'Due in 2 days' }}</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="task-footer">
                                        <div class="btn-group w-100" role="group">
                                            <button class="btn btn-sm btn-outline-primary"
                                                onclick="viewTask({{ $task->id ?? 1 }})">
                                                <i class="fe fe-eye"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-success"
                                                onclick="completeTask({{ $task->id ?? 1 }})">
                                                <i class="fe fe-check"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-warning"
                                                onclick="editTask({{ $task->id ?? 1 }})">
                                                <i class="fe fe-edit-3"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center py-5">
                                    <div class="empty-state">
                                        <i class="fe fe-check-square fe-48 text-muted mb-3"></i>
                                        <h5>No pre-boarding tasks available</h5>
                                        <p class="text-muted">Tasks will appear here once assigned to new hires.</p>
                                    </div>
                                </div>
                            @endforelse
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
                        <button class="btn btn-secondary btn-block mb-3" onclick="createTask()">
                            <i class="fe fe-plus mr-2"></i>Create Task
                        </button>
                        <button class="btn btn-outline-info btn-block mb-3" onclick="uploadDocuments()">
                            <i class="fe fe-upload mr-2"></i>Upload Documents
                        </button>
                        <button class="btn btn-outline-success btn-block mb-3" onclick="bulkComplete()">
                            <i class="fe fe-check mr-2"></i>Bulk Complete
                        </button>
                        <button class="btn btn-outline-warning btn-block" onclick="exportReport()">
                            <i class="fe fe-download mr-2"></i>Export Report
                        </button>
                    </div>
                </div>

                <!-- Recent Activities -->
                <div class="card border-0 shadow-sm mt-4">
                    <div class="card-header bg-white border-0">
                        <h6 class="mb-0">
                            <i class="fe fe-activity mr-2 text-success"></i>
                            Recent Activities
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="activity-item">
                            <div class="activity-icon completed">
                                <i class="fe fe-check"></i>
                            </div>
                            <div class="activity-content">
                                <div class="activity-title">Document verified</div>
                                <div class="activity-time">2 hours ago</div>
                            </div>
                        </div>

                        <div class="activity-item">
                            <div class="activity-icon in-progress">
                                <i class="fe fe-clock"></i>
                            </div>
                            <div class="activity-content">
                                <div class="activity-title">Contract signing initiated</div>
                                <div class="activity-time">4 hours ago</div>
                            </div>
                        </div>

                        <div class="activity-item">
                            <div class="activity-icon pending">
                                <i class="fe fe-alert-circle"></i>
                            </div>
                            <div class="activity-content">
                                <div class="activity-title">Background check requested</div>
                                <div class="activity-time">1 day ago</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Task Modal -->
    <div class="modal fade" id="taskModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-gradient-secondary text-white">
                    <h5 class="modal-title">
                        <i class="fe fe-check-square mr-2"></i>
                        Task Details
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <form id="createTaskForm" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="font-weight-bold">Application</label>
                                    <select id="create_application_id" name="application_id" class="form-control" required>
                                        <option value="" selected disabled>Select application</option>
                                        @foreach(($preBoardingApplications ?? collect()) as $app)
                                            <option value="{{ $app->id }}">{{ data_get($app, 'applicant.name', 'Applicant') }} —
                                                {{ data_get($app, 'job.title', 'Job') }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="font-weight-bold">Task Name</label>
                                    <input type="text" name="task_name" class="form-control"
                                        placeholder="e.g., Verify Government ID" required>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="font-weight-bold">Description (Optional)</label>
                            <textarea name="description" class="form-control" rows="3"
                                placeholder="Short description of the task..."></textarea>
                        </div>
                        <div class="form-check">
                            <input type="checkbox" id="document_required" name="document_required" value="1"
                                class="form-check-input">
                            <label for="document_required" class="form-check-label">Document required</label>
                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">
                            <i class="fe fe-x mr-1"></i>Cancel
                        </button>
                        <button type="submit" class="btn btn-secondary">
                            <i class="fe fe-save mr-1"></i>Save Task
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Task Modal -->
    <div class="modal fade" id="editTaskModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-gradient-secondary text-white">
                    <h5 class="modal-title">
                        <i class="fe fe-edit-3 mr-2"></i>
                        Edit Task
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <div class="modal-body" id="editTaskModalBody">
                    <!-- Task details for editing will be loaded here by JavaScript -->
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        <i class="fe fe-x mr-1"></i>Cancel
                    </button>
                    <button type="submit" class="btn btn-secondary">
                        <i class="fe fe-save mr-1"></i>Save Changes
                    </button>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('scripts')
    <script>
        function createTask() {
            $('#taskModal').modal('show');
        }

        function uploadDocuments() {
            window.location.href = '{{ route('admin.pre-boarding.index') }}';
        }

        function bulkComplete() {
            alert('Select tasks on the board to complete in bulk.');
        }

        function exportReport() {
            window.location.href = '{{ route('admin.pre-boarding.index') }}?export=csv';
        }
        function viewTask(taskId) {
            console.log('Viewing task:', taskId);

            // Show loading modal
            $('#taskModal').modal('show');
            $('#taskModalBody').html('<div class="text-center"><i class="fe fe-loader fe-spin"></i> Loading task details...</div>');

            // Fetch task data
            fetch(`/admin/pre-boarding/tasks/${taskId}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const task = data.task;
                        $('#taskModalBody').html(`
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <h6 class="text-muted">Task Information</h6>
                                                            <p><strong>Task Name:</strong> ${task.task_name}</p>
                                                            <p><strong>Type:</strong> ${task.task_type}</p>
                                                            <p><strong>Priority:</strong> <span class="badge badge-${task.priority === 'high' ? 'danger' : task.priority === 'medium' ? 'warning' : 'success'}">${task.priority}</span></p>
                                                            <p><strong>Due Date:</strong> ${new Date(task.due_date).toLocaleDateString()}</p>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <h6 class="text-muted">Status & Progress</h6>
                                                            <p><strong>Status:</strong> <span class="badge badge-${task.status === 'completed' ? 'success' : task.status === 'in_progress' ? 'warning' : 'secondary'}">${task.status}</span></p>
                                                            <p><strong>Progress:</strong> ${task.progress}%</p>
                                                            <p><strong>Assigned To:</strong> ${task.assigned_to || 'Unassigned'}</p>
                                                            <p><strong>Created:</strong> ${new Date(task.created_at).toLocaleDateString()}</p>
                                                        </div>
                                                    </div>
                                                    <hr>
                                                    <h6 class="text-muted">Task Description</h6>
                                                    <div class="bg-light p-3 rounded">
                                                        <p>${task.task_description}</p>
                                                    </div>
                                                    ${task.notes ? `
                                                        <hr>
                                                        <h6 class="text-muted">Notes</h6>
                                                        <div class="bg-light p-3 rounded">
                                                            <p>${task.notes}</p>
                                                        </div>
                                                    ` : ''}
                                                `);
                    } else {
                        $('#taskModalBody').html('<div class="alert alert-danger">Error loading task details</div>');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    $('#taskModalBody').html('<div class="alert alert-danger">Error loading task details</div>');
                });
        }

        // Create Task submit handler
        document.addEventListener('submit', function (e) {
            if (e.target && e.target.id === 'createTaskForm') {
                e.preventDefault();
                const form = e.target;
                const applicationId = document.getElementById('create_application_id').value;
                if (!applicationId) { alert('Please select an application.'); return; }
                form.action = '/admin/pre-boarding/' + applicationId + '/task';
                form.submit();
            }
        });

        function completeTask(taskId) {
            console.log('Completing task:', taskId);

            if (confirm('Mark this task as completed?')) {
                // Show loading state
                const btn = event.target;
                const originalText = btn.innerHTML;
                btn.innerHTML = '<i class="fe fe-loader fe-spin"></i> Completing...';
                btn.disabled = true;

                fetch(`/admin/pre-boarding/tasks/${taskId}/complete`, {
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
                            alert('Task marked as completed!');
                            location.reload();
                        } else {
                            alert('Error: ' + (data.message || 'Failed to complete task'));
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Error completing task: ' + error.message);
                    })
                    .finally(() => {
                        btn.innerHTML = originalText;
                        btn.disabled = false;
                    });
            }
        }

        function editTask(taskId) {
            console.log('Editing task:', taskId);

            // Show loading modal
            $('#editTaskModal').modal('show');
            $('#editTaskModalBody').html('<div class="text-center"><i class="fe fe-loader fe-spin"></i> Loading task for editing...</div>');

            // Fetch task data for editing
            fetch(`/admin/pre-boarding/tasks/${taskId}/edit`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const task = data.task;

                        // Populate form fields
                        document.getElementById('edit_task_id').value = task.id;
                        document.getElementById('edit_task_name').value = task.task_name;
                        document.getElementById('edit_task_description').value = task.task_description;
                        document.getElementById('edit_task_type').value = task.task_type;
                        document.getElementById('edit_priority').value = task.priority;
                        document.getElementById('edit_due_date').value = task.due_date;
                        document.getElementById('edit_notes').value = task.notes || '';

                        $('#editTaskModalBody').html(`
                                                    <form id="editTaskForm" method="POST">
                                                        @csrf
                                                        <input type="hidden" name="task_id" id="edit_task_id" value="${task.id}">
                                                        <div class="form-group">
                                                            <label>Task Name</label>
                                                            <input type="text" name="task_name" id="edit_task_name" class="form-control" value="${task.task_name}" required>
                                                        </div>
                                                        <div class="form-group">
                                                            <label>Description</label>
                                                            <textarea name="task_description" id="edit_task_description" class="form-control" rows="3" required>${task.task_description}</textarea>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-md-6">
                                                                <div class="form-group">
                                                                    <label>Task Type</label>
                                                                    <select name="task_type" id="edit_task_type" class="form-control" required>
                                                                        <option value="documentation" ${task.task_type === 'documentation' ? 'selected' : ''}>Documentation</option>
                                                                        <option value="training" ${task.task_type === 'training' ? 'selected' : ''}>Training</option>
                                                                        <option value="setup" ${task.task_type === 'setup' ? 'selected' : ''}>Setup</option>
                                                                        <option value="meeting" ${task.task_type === 'meeting' ? 'selected' : ''}>Meeting</option>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <div class="form-group">
                                                                    <label>Priority</label>
                                                                    <select name="priority" id="edit_priority" class="form-control" required>
                                                                        <option value="low" ${task.priority === 'low' ? 'selected' : ''}>Low</option>
                                                                        <option value="medium" ${task.priority === 'medium' ? 'selected' : ''}>Medium</option>
                                                                        <option value="high" ${task.priority === 'high' ? 'selected' : ''}>High</option>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="form-group">
                                                            <label>Due Date</label>
                                                            <input type="date" name="due_date" id="edit_due_date" class="form-control" value="${task.due_date}" required>
                                                        </div>
                                                        <div class="form-group">
                                                            <label>Notes (Optional)</label>
                                                            <textarea name="notes" id="edit_notes" class="form-control" rows="2">${task.notes || ''}</textarea>
                                                        </div>
                                                    </form>
                                                `);
                    } else {
                        $('#editTaskModalBody').html('<div class="alert alert-danger">Error loading task for editing</div>');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    $('#editTaskModalBody').html('<div class="alert alert-danger">Error loading task for editing</div>');
                });
        }

        // Handle edit task form submission
        document.addEventListener('submit', function (e) {
            if (e.target.id === 'editTaskForm') {
                e.preventDefault();

                const formData = new FormData(e.target);
                const submitBtn = e.target.querySelector('button[type="submit"]');
                const originalText = submitBtn.textContent;

                submitBtn.textContent = 'Saving...';
                submitBtn.disabled = true;

                fetch('/admin/pre-boarding/tasks/update', {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                    }
                })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            alert('Task updated successfully!');
                            $('#editTaskModal').modal('hide');
                            location.reload();
                        } else {
                            alert('Error: ' + (data.message || 'Failed to update task'));
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Error updating task');
                    })
                    .finally(() => {
                        submitBtn.textContent = originalText;
                        submitBtn.disabled = false;
                    });
            }
        });
    </script>
@endsection

@push('styles')
    <style>
        .bg-gradient-secondary {
            background: linear-gradient(135deg, #6c757d 0%, #495057 100%);
        }

        .task-summary {
            text-align: center;
        }

        .progress-circle {
            width: 80px;
            height: 80px;
            border: 4px solid rgba(255, 255, 255, 0.3);
            border-top: 4px solid white;
            border-radius: 50%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            margin: 0 auto;
        }

        .progress-number {
            font-size: 1.25rem;
            font-weight: bold;
            display: block;
        }

        .progress-label {
            font-size: 0.75rem;
            opacity: 0.8;
        }

        .task-card {
            background: white;
            border-radius: 1rem;
            padding: 1.5rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            transition: transform 0.2s;
            height: 100%;
            border-left: 4px solid;
        }

        .task-card:hover {
            transform: translateY(-4px);
        }

        .task-card.pending {
            border-left-color: #ffc107;
        }

        .task-card.in-progress {
            border-left-color: #17a2b8;
        }

        .task-card.completed {
            border-left-color: #28a745;
        }

        .task-card.overdue {
            border-left-color: #dc3545;
        }

        .task-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 1rem;
        }

        .task-card.pending .task-icon {
            background: #fff3cd;
            color: #ffc107;
        }

        .task-card.in-progress .task-icon {
            background: #d1ecf1;
            color: #17a2b8;
        }

        .task-card.completed .task-icon {
            background: #d4edda;
            color: #28a745;
        }

        .task-card.overdue .task-icon {
            background: #f8d7da;
            color: #dc3545;
        }

        .task-content h3 {
            font-size: 2rem;
            font-weight: bold;
            margin-bottom: 0.5rem;
        }

        .task-progress-bar {
            margin-top: 1rem;
        }

        .task-board {
            display: grid;
            gap: 1rem;
        }

        .task-item {
            background: white;
            border: 1px solid #e9ecef;
            border-radius: 0.75rem;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .task-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .task-item.pending {
            border-left: 4px solid #ffc107;
        }

        .task-item.in_progress {
            border-left: 4px solid #17a2b8;
        }

        .task-item.completed {
            border-left: 4px solid #28a745;
        }

        .task-item.overdue {
            border-left: 4px solid #dc3545;
        }

        .task-header {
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

        .priority-badge.urgent {
            background: #f8d7da;
            color: #721c24;
        }

        .status-badge {
            padding: 0.25rem 0.5rem;
            border-radius: 0.25rem;
            font-size: 0.75rem;
            font-weight: bold;
        }

        .status-badge.pending {
            background: #fff3cd;
            color: #856404;
        }

        .status-badge.in_progress {
            background: #d1ecf1;
            color: #0c5460;
        }

        .status-badge.completed {
            background: #d4edda;
            color: #155724;
        }

        .status-badge.overdue {
            background: #f8d7da;
            color: #721c24;
        }

        .task-body {
            padding: 1rem;
        }

        .task-title {
            font-weight: bold;
            margin-bottom: 0.5rem;
        }

        .task-description {
            color: #6c757d;
            font-size: 0.875rem;
            margin-bottom: 1rem;
        }

        .task-meta {
            display: flex;
            justify-content: space-between;
            font-size: 0.75rem;
            color: #6c757d;
        }

        .task-footer {
            padding: 1rem;
            background: #f8f9fa;
            border-top: 1px solid #e9ecef;
        }

        .activity-item {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1rem;
            border-bottom: 1px solid #e9ecef;
        }

        .activity-item:last-child {
            border-bottom: none;
        }

        .activity-icon {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.875rem;
        }

        .activity-icon.completed {
            background: #d4edda;
            color: #28a745;
        }

        .activity-icon.in-progress {
            background: #d1ecf1;
            color: #17a2b8;
        }

        .activity-icon.pending {
            background: #fff3cd;
            color: #ffc107;
        }

        .activity-content {
            flex: 1;
        }

        .activity-title {
            font-weight: 500;
            font-size: 0.875rem;
        }

        .activity-time {
            font-size: 0.75rem;
            color: #6c757d;
        }

        .empty-state {
            color: #6c757d;
        }

        .opacity-75 {
            opacity: 0.75;
        }
    </style>
@endpush