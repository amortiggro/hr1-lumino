@extends('layouts.admin')

@section('title', 'AI-Based Scheduler - HR1 System')

@section('content')
    <div class="container-fluid">
        <!-- Header with AI Theme -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card bg-gradient-info text-white">
                    <div class="card-body py-4">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <h2 class="mb-2">
                                    <i class="fe fe-cpu mr-3"></i>
                                    AI-Based Interview Scheduler
                                </h2>
                                <p class="mb-0 opacity-75">Intelligent scheduling powered by artificial intelligence</p>
                            </div>
                            <div class="col-md-4 text-right">
                                <div class="ai-status">
                                    <div class="ai-indicator">
                                        <span class="ai-dot"></span>
                                        <span class="ai-text">AI Active</span>
                                    </div>
                                    <button class="btn btn-light btn-sm mt-2">
                                        <i class="fe fe-zap mr-1"></i>Generate Slots
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Stats -->
        <div class="row mb-4">
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="card bg-white border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <div class="bg-info rounded-circle p-3">
                                    <i class="fe fe-calendar text-white fe-24"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ml-3">
                                <h4 class="mb-1">{{ $stats['scheduled'] ?? 0 }}</h4>
                                <p class="text-muted mb-0">Scheduled</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="card bg-white border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <div class="bg-warning rounded-circle p-3">
                                    <i class="fe fe-clock text-white fe-24"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ml-3">
                                <h4 class="mb-1">{{ $stats['pending'] ?? 0 }}</h4>
                                <p class="text-muted mb-0">Pending</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="card bg-white border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <div class="bg-success rounded-circle p-3">
                                    <i class="fe fe-check-circle text-white fe-24"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ml-3">
                                <h4 class="mb-1">{{ $stats['completed'] ?? 0 }}</h4>
                                <p class="text-muted mb-0">Completed</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="card bg-white border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <div class="bg-primary rounded-circle p-3">
                                    <i class="fe fe-users text-white fe-24"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ml-3">
                                <h4 class="mb-1">{{ $stats['interviewers'] ?? 0 }}</h4>
                                <p class="text-muted mb-0">Interviewers</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="row">
            <!-- Calendar View -->
            <div class="col-lg-8 mb-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">
                                <i class="fe fe-calendar mr-2 text-info"></i>
                                Interview Calendar
                            </h5>
                            <div class="btn-group" role="group">
                                <button type="button" class="btn btn-outline-info btn-sm">
                                    <i class="fe fe-chevron-left mr-1"></i>Prev
                                </button>
                                <button type="button" class="btn btn-info btn-sm">September 2025</button>
                                <button type="button" class="btn btn-outline-info btn-sm">
                                    Next<i class="fe fe-chevron-right ml-1"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <div class="calendar-grid">
                            <!-- Calendar Header -->
                            <div class="calendar-header">
                                <div class="calendar-day-header">Sun</div>
                                <div class="calendar-day-header">Mon</div>
                                <div class="calendar-day-header">Tue</div>
                                <div class="calendar-day-header">Wed</div>
                                <div class="calendar-day-header">Thu</div>
                                <div class="calendar-day-header">Fri</div>
                                <div class="calendar-day-header">Sat</div>
                            </div>

                            <!-- Calendar Days -->
                            <div class="calendar-days">
                                @for($i = 1; $i <= 30; $i++)
                                    <div class="calendar-day {{ $i == 1 ? 'current-month' : '' }}">
                                        <div class="day-number">{{ $i }}</div>
                                        @if($i % 3 == 0)
                                            <div class="interview-slot">
                                                <div class="slot-time">10:00 AM</div>
                                                <div class="slot-candidate">John Doe</div>
                                                <div class="slot-position">Developer</div>
                                            </div>
                                        @endif
                                        @if($i % 5 == 0)
                                            <div class="interview-slot">
                                                <div class="slot-time">2:00 PM</div>
                                                <div class="slot-candidate">Jane Smith</div>
                                                <div class="slot-position">Designer</div>
                                            </div>
                                        @endif
                                    </div>
                                @endfor
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4 mb-4">
                <!-- AI Recommendations -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white border-0">
                        <h6 class="mb-0">
                            <i class="fe fe-bulb mr-2 text-warning"></i>
                            AI Recommendations
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="ai-recommendation">
                            <div class="recommendation-icon">
                                <i class="fe fe-clock text-info"></i>
                            </div>
                            <div class="recommendation-content">
                                <h6>Optimal Time Slots</h6>
                                <p class="text-muted mb-2">Based on interviewer availability and candidate preferences</p>
                                <div class="time-slots">
                                    <span class="badge badge-info mr-1">9:00 AM</span>
                                    <span class="badge badge-info mr-1">11:00 AM</span>
                                    <span class="badge badge-info">2:00 PM</span>
                                </div>
                            </div>
                        </div>

                        <div class="ai-recommendation mt-3">
                            <div class="recommendation-icon">
                                <i class="fe fe-user-check text-success"></i>
                            </div>
                            <div class="recommendation-content">
                                <h6>Best Interviewer Match</h6>
                                <p class="text-muted mb-2">Sarah Johnson - Senior Developer</p>
                                <small class="text-muted">95% skill match, available this week</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white border-0">
                        <h6 class="mb-0">
                            <i class="fe fe-zap mr-2 text-primary"></i>
                            Quick Actions
                        </h6>
                    </div>
                    <div class="card-body">
                        <button class="btn btn-info btn-block mb-2">
                            <i class="fe fe-magic-wand mr-2"></i>AI Auto-Schedule
                        </button>
                        <button class="btn btn-outline-primary btn-block mb-2">
                            <i class="fe fe-plus mr-2"></i>Manual Schedule
                        </button>
                        <button class="btn btn-outline-warning btn-block mb-2">
                            <i class="fe fe-refresh-cw mr-2"></i>Reschedule All
                        </button>
                        <button class="btn btn-outline-success btn-block">
                            <i class="fe fe-download mr-2"></i>Export Schedule
                        </button>
                    </div>
                </div>

                <!-- Upcoming Interviews -->
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0">
                        <h6 class="mb-0">
                            <i class="fe fe-calendar mr-2 text-success"></i>
                            Upcoming Interviews
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="upcoming-interview">
                            <div class="interview-time">Today, 10:00 AM</div>
                            <div class="interview-details">
                                <strong>John Doe</strong>
                                <small class="text-muted d-block">Software Developer</small>
                                <small class="text-info">Sarah Johnson (Interviewer)</small>
                            </div>
                            <div class="interview-actions">
                                <button class="btn btn-sm btn-outline-primary">
                                    <i class="fe fe-video"></i>
                                </button>
                            </div>
                        </div>

                        <div class="upcoming-interview">
                            <div class="interview-time">Tomorrow, 2:00 PM</div>
                            <div class="interview-details">
                                <strong>Jane Smith</strong>
                                <small class="text-muted d-block">UI/UX Designer</small>
                                <small class="text-info">Mike Wilson (Interviewer)</small>
                            </div>
                            <div class="interview-actions">
                                <button class="btn btn-sm btn-outline-primary">
                                    <i class="fe fe-video"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Schedule Modal -->
    <div class="modal fade" id="scheduleModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-gradient-info text-white">
                    <h5 class="modal-title">
                        <i class="fe fe-calendar mr-2"></i>
                        Schedule Interview
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <form id="scheduleForm" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="font-weight-bold">
                                        <i class="fe fe-user mr-1"></i>Candidate
                                    </label>
                                    <select name="candidate_id" class="form-control" required>
                                        <option value="">Select Candidate</option>
                                        <option value="1">John Doe - Developer</option>
                                        <option value="2">Jane Smith - Designer</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="font-weight-bold">
                                        <i class="fe fe-user-check mr-1"></i>Interviewer
                                    </label>
                                    <select name="interviewer_id" class="form-control" required>
                                        <option value="">Select Interviewer</option>
                                        <option value="1">Sarah Johnson - Senior Developer</option>
                                        <option value="2">Mike Wilson - Design Lead</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="font-weight-bold">
                                        <i class="fe fe-calendar mr-1"></i>Date
                                    </label>
                                    <input type="date" name="interview_date" class="form-control" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="font-weight-bold">
                                        <i class="fe fe-clock mr-1"></i>Time
                                    </label>
                                    <input type="time" name="interview_time" class="form-control" required>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="font-weight-bold">
                                <i class="fe fe-message-square mr-1"></i>Notes
                            </label>
                            <textarea name="notes" class="form-control" rows="3"
                                placeholder="Any special instructions..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">
                            <i class="fe fe-x mr-1"></i>Cancel
                        </button>
                        <button type="submit" class="btn btn-info">
                            <i class="fe fe-save mr-1"></i>Schedule Interview
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
    <script>
        function scheduleInterview() {
            $('#scheduleModal').modal('show');
        }

        function aiAutoSchedule() {
            // AI scheduling logic would go here
            alert('AI is analyzing availability and generating optimal schedule...');
        }

        $(document).ready(function () {
            // Initialize tooltips
            $('[data-toggle="tooltip"]').tooltip();

            // Calendar day click handler
            $('.calendar-day').on('click', function () {
                $(this).addClass('selected');
                scheduleInterview();
            });
        });
    </script>
@endpush

@push('styles')
    <style>
        .bg-gradient-info {
            background: linear-gradient(135deg, #17a2b8 0%, #6f42c1 100%);
        }

        .ai-status {
            text-align: center;
        }

        .ai-indicator {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            margin-bottom: 0.5rem;
        }

        .ai-dot {
            width: 8px;
            height: 8px;
            background: #28a745;
            border-radius: 50%;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% {
                opacity: 1;
            }

            50% {
                opacity: 0.5;
            }

            100% {
                opacity: 1;
            }
        }

        .calendar-grid {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 1px;
            background: #e9ecef;
        }

        .calendar-header {
            display: contents;
        }

        .calendar-day-header {
            background: #f8f9fa;
            padding: 1rem;
            text-align: center;
            font-weight: bold;
            color: #6c757d;
        }

        .calendar-days {
            display: contents;
        }

        .calendar-day {
            background: white;
            min-height: 120px;
            padding: 0.5rem;
            cursor: pointer;
            transition: all 0.2s;
            position: relative;
        }

        .calendar-day:hover {
            background: #f8f9fa;
        }

        .calendar-day.selected {
            background: #e3f2fd;
            border: 2px solid #2196f3;
        }

        .calendar-day.current-month {
            background: #fff3cd;
        }

        .day-number {
            font-weight: bold;
            margin-bottom: 0.5rem;
        }

        .interview-slot {
            background: #e3f2fd;
            border-radius: 0.25rem;
            padding: 0.25rem;
            margin-bottom: 0.25rem;
            font-size: 0.75rem;
        }

        .slot-time {
            font-weight: bold;
            color: #1976d2;
        }

        .slot-candidate {
            color: #333;
        }

        .slot-position {
            color: #666;
            font-style: italic;
        }

        .ai-recommendation {
            display: flex;
            align-items: flex-start;
            gap: 1rem;
            padding: 1rem;
            background: #f8f9fa;
            border-radius: 0.5rem;
            margin-bottom: 1rem;
        }

        .recommendation-icon {
            flex-shrink: 0;
            width: 40px;
            height: 40px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
        }

        .recommendation-content {
            flex: 1;
        }

        .time-slots {
            margin-top: 0.5rem;
        }

        .upcoming-interview {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1rem;
            background: #f8f9fa;
            border-radius: 0.5rem;
            margin-bottom: 1rem;
        }

        .interview-time {
            font-weight: bold;
            color: #1976d2;
            font-size: 0.875rem;
        }

        .interview-details {
            flex: 1;
        }

        .interview-actions {
            flex-shrink: 0;
        }

        .opacity-75 {
            opacity: 0.75;
        }
    </style>
@endpush







