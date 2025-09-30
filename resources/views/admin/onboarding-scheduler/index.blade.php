@extends('layouts.admin')

@section('title', 'AI-Based Onboarding Scheduler - HR1 System')

@section('content')
    <div class="container-fluid">
        <!-- Header with AI Theme -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card bg-gradient-ai text-white">
                    <div class="card-body py-4">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <h2 class="mb-2">
                                    <i class="fe fe-cpu mr-3"></i>
                                    AI-Based Onboarding Scheduler
                                </h2>
                                <p class="mb-0 opacity-75">Intelligent scheduling for seamless employee onboarding</p>
                            </div>
                            <div class="col-md-4 text-right">
                                <div class="ai-summary">
                                    <div class="ai-stats">
                                        <div class="stat-item">
                                            <span
                                                class="stat-number">{{ number_format($stats['ai_generated_percentage'] ?? 0, 1) }}%</span>
                                            <span class="stat-label">AI Generated</span>
                                        </div>
                                        <div class="stat-item">
                                            <span class="stat-number">{{ $stats['completion_rate'] ?? 0 }}%</span>
                                            <span class="stat-label">Completion Rate</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- AI Scheduler Metrics -->
        <div class="row mb-4">
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="ai-card total">
                    <div class="ai-icon">
                        <i class="fe fe-calendar"></i>
                    </div>
                    <div class="ai-content">
                        <h3>{{ $stats['total_schedules'] ?? 0 }}</h3>
                        <p>Total Schedules</p>
                        <div class="ai-progress">
                            <div class="progress">
                                <div class="progress-bar bg-primary" style="width: 100%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="ai-card pending">
                    <div class="ai-icon">
                        <i class="fe fe-clock"></i>
                    </div>
                    <div class="ai-content">
                        <h3>{{ $stats['pending_schedules'] ?? 0 }}</h3>
                        <p>Pending</p>
                        <div class="ai-progress">
                            <div class="progress">
                                <div class="progress-bar bg-warning"
                                    style="width: {{ $stats['pending_schedules'] > 0 ? 75 : 0 }}%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="ai-card active">
                    <div class="ai-icon">
                        <i class="fe fe-play-circle"></i>
                    </div>
                    <div class="ai-content">
                        <h3>{{ $stats['active_schedules'] ?? 0 }}</h3>
                        <p>Active</p>
                        <div class="ai-progress">
                            <div class="progress">
                                <div class="progress-bar bg-success"
                                    style="width: {{ $stats['active_schedules'] > 0 ? 85 : 0 }}%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="ai-card conflicts">
                    <div class="ai-icon">
                        <i class="fe fe-alert-triangle"></i>
                    </div>
                    <div class="ai-content">
                        <h3>{{ $stats['conflicts'] ?? 0 }}</h3>
                        <p>Conflicts</p>
                        <div class="ai-progress">
                            <div class="progress">
                                <div class="progress-bar bg-danger" style="width: {{ $stats['conflicts'] > 0 ? 60 : 0 }}%">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="row">
            <!-- AI Scheduler Dashboard -->
            <div class="col-lg-8 mb-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">
                                <i class="fe fe-cpu mr-2 text-primary"></i>
                                Onboarding Schedules
                            </h5>
                            <div class="btn-group" role="group">
                                <button type="button" class="btn btn-outline-primary btn-sm" onclick="generateAiSchedule()"
                                    id="aiGenerateBtn">
                                    <i class="fe fe-zap mr-1"></i>AI Generate
                                </button>
                                <button type="button" class="btn btn-outline-success btn-sm" data-toggle="modal"
                                    data-target="#manualScheduleModal">
                                    <i class="fe fe-plus mr-1"></i>Manual Schedule
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        @if($schedules->count() > 0)
                            <div class="schedule-grid">
                                @foreach($schedules as $schedule)
                                    <div class="schedule-item {{ $schedule->status }}">
                                        <div class="schedule-header">
                                            <div class="schedule-priority">
                                                <span class="priority-badge {{ $schedule->priority }}">
                                                    {{ ucfirst($schedule->priority) }}
                                                </span>
                                            </div>
                                            <div class="schedule-ai">
                                                @if($schedule->ai_generated)
                                                    <span class="ai-badge">
                                                        <i class="fe fe-cpu"></i> AI Generated
                                                    </span>
                                                @else
                                                    <span class="manual-badge">
                                                        <i class="fe fe-user"></i> Manual
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="schedule-body">
                                            <h6 class="schedule-title">{{ $schedule->employee_name }}</h6>
                                            <p class="schedule-position">{{ $schedule->position }} - {{ $schedule->department }}</p>
                                            <div class="schedule-meta">
                                                <div class="schedule-dates">
                                                    <i class="fe fe-calendar mr-1"></i>
                                                    <span>{{ $schedule->start_date->format('M d, Y') }} -
                                                        {{ $schedule->end_date->format('M d, Y') }}</span>
                                                </div>
                                                <div class="schedule-duration">
                                                    <i class="fe fe-clock mr-1"></i>
                                                    <span>{{ $schedule->duration_days }} days</span>
                                                </div>
                                            </div>
                                            <div class="schedule-progress">
                                                <div class="progress">
                                                    <div class="progress-bar bg-{{ $schedule->status === 'completed' ? 'success' : ($schedule->status === 'active' ? 'info' : 'warning') }}"
                                                        style="width: {{ $schedule->completion_percentage }}%"></div>
                                                </div>
                                                <small class="text-muted">{{ $schedule->completion_percentage }}% Complete</small>
                                            </div>
                                            @if($schedule->assignedHrStaff)
                                                <div class="schedule-assigned">
                                                    <i class="fe fe-user mr-1"></i>
                                                    <span>{{ $schedule->assignedHrStaff->name }}</span>
                                                </div>
                                            @endif
                                        </div>
                                        <div class="schedule-footer">
                                            <div class="btn-group w-100" role="group">
                                                <button class="btn btn-sm btn-outline-primary"
                                                    onclick="viewSchedule({{ $schedule->id }})">
                                                    <i class="fe fe-eye"></i>
                                                </button>
                                                <button class="btn btn-sm btn-outline-success"
                                                    onclick="updateSchedule({{ $schedule->id }})">
                                                    <i class="fe fe-edit"></i>
                                                </button>
                                                @if(!$schedule->conflicts_resolved)
                                                    <button class="btn btn-sm btn-outline-warning"
                                                        onclick="resolveConflicts({{ $schedule->id }})">
                                                        <i class="fe fe-alert-triangle"></i>
                                                    </button>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            <div class="d-flex justify-content-center mt-4">
                                {{ $schedules->links() }}
                            </div>
                        @else
                            <div class="text-center py-5">
                                <div class="empty-state">
                                    <i class="fe fe-calendar fe-48 text-muted mb-3"></i>
                                    <h5>No onboarding schedules</h5>
                                    <p class="text-muted">Create schedules for approved applications to get started.</p>
                                    <button class="btn btn-primary" data-toggle="modal" data-target="#manualScheduleModal">
                                        <i class="fe fe-plus mr-1"></i>Create First Schedule
                                    </button>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- AI Scheduler Sidebar -->
            <div class="col-lg-4 mb-4">
                <!-- Pending Applications -->
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0">
                        <h6 class="mb-0">
                            <i class="fe fe-users mr-2 text-info"></i>
                            Pending Applications
                        </h6>
                    </div>
                    <div class="card-body">
                        @if($pendingApplications->count() > 0)
                            <div class="pending-list">
                                @foreach($pendingApplications->take(5) as $application)
                                    <div class="pending-item">
                                        <div class="pending-info">
                                            <h6 class="pending-name">{{ $application->applicant->name }}</h6>
                                            <p class="pending-position">{{ $application->job->title ?? 'Position' }}</p>
                                        </div>
                                        <div class="pending-actions">
                                            <input type="checkbox" class="application-checkbox" value="{{ $application->id }}">
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            <button class="btn btn-primary btn-block mt-3" onclick="generateAiSchedule()">
                                <i class="fe fe-zap mr-2"></i>Generate AI Schedules
                            </button>
                        @else
                            <p class="text-muted text-center">No pending applications</p>
                        @endif
                    </div>
                </div>

                <!-- AI Insights -->
                <div class="card border-0 shadow-sm mt-4">
                    <div class="card-header bg-white border-0">
                        <h6 class="mb-0">
                            <i class="fe fe-bar-chart-2 mr-2 text-success"></i>
                            AI Insights
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="insight-item">
                            <div class="insight-icon">
                                <i class="fe fe-trending-up"></i>
                            </div>
                            <div class="insight-content">
                                <div class="insight-title">Optimal Scheduling</div>
                                <div class="insight-value">AI recommends scheduling during weekdays</div>
                            </div>
                        </div>

                        <div class="insight-item">
                            <div class="insight-icon">
                                <i class="fe fe-users"></i>
                            </div>
                            <div class="insight-content">
                                <div class="insight-title">HR Staff Load</div>
                                <div class="insight-value">3 HR staff available for onboarding</div>
                            </div>
                        </div>

                        <div class="insight-item">
                            <div class="insight-icon">
                                <i class="fe fe-clock"></i>
                            </div>
                            <div class="insight-content">
                                <div class="insight-title">Average Duration</div>
                                <div class="insight-value">{{ number_format($stats['average_duration'] ?? 5, 1) }} days
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="card border-0 shadow-sm mt-4">
                    <div class="card-header bg-white border-0">
                        <h6 class="mb-0">
                            <i class="fe fe-zap mr-2 text-warning"></i>
                            Quick Actions
                        </h6>
                    </div>
                    <div class="card-body">
                        <button class="btn btn-outline-primary btn-block mb-2" onclick="viewAnalytics()">
                            <i class="fe fe-bar-chart-2 mr-2"></i>View Analytics
                        </button>
                        <button class="btn btn-outline-info btn-block mb-2" onclick="exportSchedules()">
                            <i class="fe fe-download mr-2"></i>Export Schedules
                        </button>
                        <button class="btn btn-outline-warning btn-block" onclick="resolveAllConflicts()">
                            <i class="fe fe-alert-triangle mr-2"></i>Resolve All Conflicts
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Manual Schedule Modal -->
    <div class="modal fade" id="manualScheduleModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-gradient-ai text-white">
                    <h5 class="modal-title">
                        <i class="fe fe-calendar-plus mr-2"></i>
                        Manual Schedule Creation
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <form id="manualScheduleForm" method="POST" action="{{ route('admin.onboarding-scheduler.manual') }}">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="font-weight-bold">
                                        <i class="fe fe-user mr-1"></i>Application
                                    </label>
                                    <select name="application_id" class="form-control" required>
                                        <option value="">Select Application</option>
                                        @foreach($pendingApplications as $application)
                                            <option value="{{ $application->id }}">
                                                {{ $application->applicant->name }} -
                                                {{ $application->job->title ?? 'Position' }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="font-weight-bold">
                                        <i class="fe fe-user mr-1"></i>Employee Name
                                    </label>
                                    <input type="text" name="employee_name" class="form-control" required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="font-weight-bold">
                                        <i class="fe fe-calendar mr-1"></i>Start Date
                                    </label>
                                    <input type="date" name="start_date" class="form-control" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="font-weight-bold">
                                        <i class="fe fe-clock mr-1"></i>Duration (Days)
                                    </label>
                                    <input type="number" name="duration_days" class="form-control" min="1" max="30"
                                        value="5" required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="font-weight-bold">
                                        <i class="fe fe-users mr-1"></i>Assigned HR Staff
                                    </label>
                                    <select name="assigned_hr_staff" class="form-control">
                                        <option value="">Auto Assign</option>
                                        @foreach($hrStaff as $staff)
                                            <option value="{{ $staff->id }}">{{ $staff->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="font-weight-bold">
                                        <i class="fe fe-flag mr-1"></i>Priority
                                    </label>
                                    <select name="priority" class="form-control" required>
                                        <option value="low">Low</option>
                                        <option value="medium" selected>Medium</option>
                                        <option value="high">High</option>
                                        <option value="urgent">Urgent</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="font-weight-bold">
                                        <i class="fe fe-briefcase mr-1"></i>Onboarding Type
                                    </label>
                                    <select name="onboarding_type" class="form-control" required>
                                        <option value="standard" selected>Standard</option>
                                        <option value="executive">Executive</option>
                                        <option value="remote">Remote</option>
                                        <option value="contractor">Contractor</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="font-weight-bold">
                                        <i class="fe fe-message-square mr-1"></i>Notes
                                    </label>
                                    <textarea name="notes" class="form-control" rows="3"
                                        placeholder="Additional notes..."></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">
                            <i class="fe fe-x mr-1"></i>Cancel
                        </button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fe fe-save mr-1"></i>Create Schedule
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function generateAiSchedule() {
            const selectedApplications = Array.from(document.querySelectorAll('.application-checkbox:checked'))
                .map(checkbox => checkbox.value);

            if (selectedApplications.length === 0) {
                showNotification('Please select at least one application to generate AI schedules.', 'warning');
                return;
            }

            // Get the button element
            const button = event.target.closest('button');
            const originalText = button.innerHTML;
            const originalClass = button.className;

            // Show loading state with TinyDash-style spinner
            button.innerHTML = '<span class="spinner-border spinner-border-sm mr-2" role="status" aria-hidden="true"></span><i class="fe fe-zap mr-2"></i> AI Generating...';
            button.className = button.className.replace('btn-primary', 'btn-secondary');
            button.disabled = true;

            // Add visual feedback
            button.style.opacity = '0.7';
            button.style.cursor = 'not-allowed';

            // Use fetch instead of form submission for better control
            fetch('{{ route("admin.onboarding-scheduler.ai-generate") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    application_ids: selectedApplications
                })
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Success state
                        button.innerHTML = '<i class="fe fe-check mr-2"></i> Generated!';
                        button.className = button.className.replace('btn-secondary', 'btn-success');

                        // Show success message
                        showNotification(`AI schedules generated successfully for ${selectedApplications.length} application(s)!`, 'success');

                        // Reload after a short delay
                        setTimeout(() => {
                            location.reload();
                        }, 1500);
                    } else {
                        throw new Error(data.message || 'Unknown error');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);

                    // Error state
                    button.innerHTML = '<i class="fe fe-x mr-2"></i> Failed';
                    button.className = button.className.replace('btn-secondary', 'btn-danger');

                    // Show error message
                    showNotification('Error generating AI schedules: ' + error.message, 'error');

                    // Reset button after delay
                    setTimeout(() => {
                        button.innerHTML = originalText;
                        button.className = originalClass;
                        button.disabled = false;
                        button.style.opacity = '1';
                        button.style.cursor = 'pointer';
                    }, 3000);
                });
        }

        // Notification function for better UX
        function showNotification(message, type = 'info') {
            const notification = document.createElement('div');
            notification.className = `alert alert-${type === 'error' ? 'danger' : type} alert-dismissible fade show position-fixed`;
            notification.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
            notification.innerHTML = `
                    ${message}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                `;

            document.body.appendChild(notification);

            // Auto remove after 5 seconds
            setTimeout(() => {
                if (notification.parentNode) {
                    notification.remove();
                }
            }, 5000);
        }

        function viewSchedule(scheduleId) {
            window.location.href = `/admin/onboarding-scheduler/${scheduleId}`;
        }

        function updateSchedule(scheduleId) {
            // Implementation for updating schedule
            alert('Update schedule functionality will be implemented.');
        }

        function resolveConflicts(scheduleId) {
            if (confirm('Resolve conflicts for this schedule?')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = `/admin/onboarding-scheduler/${scheduleId}/resolve-conflicts`;

                const csrfToken = document.createElement('input');
                csrfToken.type = 'hidden';
                csrfToken.name = '_token';
                csrfToken.value = '{{ csrf_token() }}';
                form.appendChild(csrfToken);

                document.body.appendChild(form);
                form.submit();
            }
        }

        function viewAnalytics() {
            window.location.href = '{{ route("admin.onboarding-scheduler.analytics") }}';
        }

        function exportSchedules() {
            alert('Export functionality will be implemented.');
        }

        function resolveAllConflicts() {
            if (confirm('Resolve all schedule conflicts?')) {
                alert('Bulk conflict resolution will be implemented.');
            }
        }

        $(document).ready(function () {
            // Initialize tooltips
            $('[data-toggle="tooltip"]').tooltip();
        });
    </script>
@endpush

@push('styles')
    <style>
        .bg-gradient-ai {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .ai-summary {
            text-align: center;
        }

        .ai-stats {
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

        .ai-card {
            background: white;
            border-radius: 1rem;
            padding: 1.5rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            transition: transform 0.2s;
            height: 100%;
            border-left: 4px solid;
        }

        .ai-card:hover {
            transform: translateY(-4px);
        }

        .ai-card.total {
            border-left-color: #007bff;
        }

        .ai-card.pending {
            border-left-color: #ffc107;
        }

        .ai-card.active {
            border-left-color: #28a745;
        }

        .ai-card.conflicts {
            border-left-color: #dc3545;
        }

        .ai-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 1rem;
        }

        .ai-card.total .ai-icon {
            background: #e3f2fd;
            color: #007bff;
        }

        .ai-card.pending .ai-icon {
            background: #fff3cd;
            color: #ffc107;
        }

        .ai-card.active .ai-icon {
            background: #d4edda;
            color: #28a745;
        }

        .ai-card.conflicts .ai-icon {
            background: #f8d7da;
            color: #dc3545;
        }

        .ai-content h3 {
            font-size: 2rem;
            font-weight: bold;
            margin-bottom: 0.5rem;
        }

        .ai-progress {
            margin-top: 1rem;
        }

        .schedule-grid {
            display: grid;
            gap: 1rem;
        }

        .schedule-item {
            background: white;
            border: 1px solid #e9ecef;
            border-radius: 0.75rem;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .schedule-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .schedule-item.completed {
            border-left: 4px solid #28a745;
        }

        .schedule-item.active {
            border-left: 4px solid #17a2b8;
        }

        .schedule-item.pending {
            border-left: 4px solid #ffc107;
        }

        .schedule-header {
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

        .priority-badge.urgent {
            background: #f8d7da;
            color: #721c24;
        }

        .priority-badge.high {
            background: #fff3cd;
            color: #856404;
        }

        .priority-badge.medium {
            background: #d1ecf1;
            color: #0c5460;
        }

        .priority-badge.low {
            background: #d4edda;
            color: #155724;
        }

        .ai-badge {
            background: #e3f2fd;
            color: #0d47a1;
            padding: 0.25rem 0.5rem;
            border-radius: 0.25rem;
            font-size: 0.75rem;
            font-weight: bold;
        }

        .manual-badge {
            background: #f3e5f5;
            color: #4a148c;
            padding: 0.25rem 0.5rem;
            border-radius: 0.25rem;
            font-size: 0.75rem;
            font-weight: bold;
        }

        .schedule-body {
            padding: 1rem;
        }

        .schedule-title {
            font-weight: bold;
            margin-bottom: 0.5rem;
        }

        .schedule-position {
            color: #6c757d;
            font-size: 0.875rem;
            margin-bottom: 1rem;
        }

        .schedule-meta {
            display: flex;
            justify-content: space-between;
            font-size: 0.75rem;
            color: #6c757d;
            margin-bottom: 1rem;
        }

        .schedule-progress {
            margin-bottom: 1rem;
        }

        .schedule-assigned {
            font-size: 0.875rem;
            color: #6c757d;
            margin-bottom: 1rem;
        }

        .schedule-footer {
            padding: 1rem;
            background: #f8f9fa;
            border-top: 1px solid #e9ecef;
        }

        .pending-list {
            max-height: 300px;
            overflow-y: auto;
        }

        .pending-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.75rem 0;
            border-bottom: 1px solid #e9ecef;
        }

        .pending-item:last-child {
            border-bottom: none;
        }

        .pending-name {
            font-weight: 500;
            font-size: 0.875rem;
            margin-bottom: 0.25rem;
        }

        .pending-position {
            font-size: 0.75rem;
            color: #6c757d;
            margin-bottom: 0;
        }

        .insight-item {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1rem;
            border-bottom: 1px solid #e9ecef;
        }

        .insight-item:last-child {
            border-bottom: none;
        }

        .insight-icon {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.875rem;
            background: #e3f2fd;
            color: #007bff;
        }

        .insight-content {
            flex: 1;
        }

        .insight-title {
            font-weight: 500;
            font-size: 0.875rem;
        }

        .insight-value {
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