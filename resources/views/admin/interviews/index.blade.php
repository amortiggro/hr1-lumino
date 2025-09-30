@extends('layouts.admin')

@section('title', 'Interview Management & Scheduling')

@section('content')
    <div class="container-fluid">
        <!-- Header -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card bg-gradient-primary text-white">
                    <div class="card-body py-4">
                        <h2 class="mb-2">
                            <i class="fe fe-calendar mr-3"></i>
                            Interview Management & Scheduling
                        </h2>
                        <p class="mb-0 opacity-75">Manage applicants forwarded from screening and schedule interviews</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Interview Calendar -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card" id="calendar-card">
                    <div class="card-header" id="calendar-header">
                        <div class="row align-items-center">
                            <div class="col">
                                <h5 class="card-title mb-0" id="calendar-title">
                                    <i class="fe fe-calendar mr-2"></i>
                                    Interview Calendar
                                </h5>
                            </div>
                            <div class="col-auto">
                                <div class="btn-group" role="group">
                                    <button type="button" class="btn btn-sm btn-outline-secondary" data-toggle="modal"
                                        data-target="#calendarLegendModal" id="legend-btn">
                                        <i class="fe fe-info"></i> Legend
                                    </button>
                                    <button type="button" class="btn btn-sm btn-primary" onclick="location.reload()"
                                        id="refresh-btn">
                                        <i class="fe fe-refresh-cw"></i> Refresh
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-body" id="calendar-body">
                        <div id='interview-calendar' style="min-height: 600px; border-radius: 4px; padding: 20px;">
                            <div class="text-center text-muted">
                                <i class="fe fe-calendar" id="loading-icon"
                                    style="font-size: 48px; margin-bottom: 16px;"></i>
                                <h5 id="loading-text">Loading Calendar...</h5>
                                <p id="loading-subtext">If this message persists, there may be a JavaScript error.</p>
                                <div id="js-test" class="mt-3"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <!-- Forwarded Applicants Section -->
        <div class="row">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0">
                        <h5 class="mb-0">
                            <i class="fe fe-users mr-2 text-info"></i>
                            Applicants Forwarded from Screening
                        </h5>
                    </div>
                    <div class="card-body">
                        @if(isset($forwardedApplications) && count($forwardedApplications) > 0)
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Applicant</th>
                                            <th>Position</th>
                                            <th>Screening Score</th>
                                            <th>Forwarded Date</th>
                                            <th>Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($forwardedApplications as $application)
                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <div class="avatar avatar-sm mr-3">
                                                            <i class="fe fe-user"></i>
                                                        </div>
                                                        <div>
                                                            <h6 class="mb-0">
                                                                {{ $application->applicant->name ?? 'Unknown Applicant' }}
                                                            </h6>
                                                            <small
                                                                class="text-muted">{{ $application->applicant->email ?? 'No email' }}</small>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <span
                                                        class="badge badge-light">{{ $application->job->title ?? 'Senior Software Developer' }}</span>
                                                </td>
                                                <td>
                                                    <span
                                                        class="badge badge-info">{{ $application->screeningResults->first()->score ?? '85' }}/100</span>
                                                </td>
                                                <td>{{ $application->updated_at ? $application->updated_at->format('M d, Y') : 'Jan 15, 2024' }}
                                                </td>
                                                <td>
                                                    @if($application->interviews && $application->interviews->count() > 0)
                                                        <span class="badge badge-success">Scheduled</span>
                                                    @else
                                                        <span class="badge badge-warning">Pending</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <div class="btn-group" role="group">
                                                        <button type="button" class="btn btn-sm btn-outline-primary"
                                                            onclick="viewApplicantDetails({{ $application->id }})">
                                                            <i class="fe fe-eye"></i> View
                                                        </button>
                                                        @if(!$application->interviews || $application->interviews->count() == 0)
                                                            <button type="button" class="btn btn-sm btn-success"
                                                                onclick="scheduleInterview({{ $application->id }})">
                                                                <i class="fe fe-calendar"></i> Schedule
                                                            </button>
                                                            <button type="button" class="btn btn-sm btn-info"
                                                                onclick="aiSchedule({{ $application->id }})">
                                                                <i class="fe fe-zap"></i> AI Schedule
                                                            </button>
                                                        @else
                                                            <button type="button" class="btn btn-sm btn-warning"
                                                                onclick="viewInterview({{ $application->interviews->first()->id }})">
                                                                <i class="fe fe-calendar"></i> View Interview
                                                            </button>
                                                        @endif
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-center py-5">
                                <i class="fe fe-users fe-48 text-muted mb-3"></i>
                                <h5>No applicants forwarded yet</h5>
                                <p class="text-muted">Applicants will appear here once they are forwarded from the screening
                                    stage.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Scheduled Interviews Section -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0">
                        <h5 class="mb-0">
                            <i class="fe fe-calendar mr-2 text-success"></i>
                            Scheduled Interviews
                        </h5>
                    </div>
                    <div class="card-body">
                        @if(isset($scheduledInterviews) && count($scheduledInterviews) > 0)
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Applicant</th>
                                            <th>Position</th>
                                            <th>Interviewer</th>
                                            <th>Date & Time</th>
                                            <th>Type</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($scheduledInterviews as $interview)
                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <div class="avatar avatar-sm mr-3">
                                                            <i class="fe fe-user"></i>
                                                        </div>
                                                        <div>
                                                            <h6 class="mb-0">
                                                                {{ $interview->application->applicant->name ?? 'Unknown Applicant' }}
                                                            </h6>
                                                            <small
                                                                class="text-muted">{{ $interview->application->applicant->email ?? 'No email' }}</small>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <span
                                                        class="badge badge-light">{{ $interview->application->job->title ?? 'Senior Software Developer' }}</span>
                                                </td>
                                                <td>{{ $interview->interviewer->name ?? 'Sarah Johnson' }}</td>
                                                <td>
                                                    <strong>{{ $interview->scheduled_at ? \Carbon\Carbon::parse($interview->scheduled_at)->format('M d, Y') : 'Jan 20, 2024' }}</strong><br>
                                                    <small
                                                        class="text-muted">{{ $interview->scheduled_at ? \Carbon\Carbon::parse($interview->scheduled_at)->format('g:i A') : '2:00 PM' }}</small>
                                                </td>
                                                <td>
                                                    <span
                                                        class="badge badge-{{ $interview->type === 'video' ? 'info' : ($interview->type === 'in-person' ? 'success' : 'warning') }}">
                                                        {{ ucfirst($interview->type ?? 'video') }}
                                                    </span>
                                                </td>
                                                <td>
                                                    <div class="btn-group" role="group">
                                                        <button type="button" class="btn btn-sm btn-outline-primary"
                                                            onclick="viewInterview({{ $interview->id }})">
                                                            <i class="fe fe-eye"></i> View
                                                        </button>
                                                        <button type="button" class="btn btn-sm btn-success"
                                                            onclick="recordResults({{ $interview->id }})">
                                                            <i class="fe fe-edit"></i> Record Results
                                                        </button>
                                                        <button type="button" class="btn btn-sm btn-warning"
                                                            onclick="rescheduleInterview({{ $interview->id }})">
                                                            <i class="fe fe-calendar"></i> Reschedule
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-center py-5">
                                <i class="fe fe-calendar fe-48 text-muted mb-3"></i>
                                <h5>No scheduled interviews</h5>
                                <p class="text-muted">Interviews will appear here once they are scheduled.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Applicant Details Modal -->
    <div class="modal fade" id="applicantModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-gradient-info text-white">
                    <h5 class="modal-title">
                        <i class="fe fe-user mr-2"></i>
                        Applicant Details
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <div class="modal-body" id="applicantModalBody">
                    <!-- Content will be loaded here -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-success" id="scheduleFromModal" style="display: none;">
                        <i class="fe fe-calendar mr-1"></i>Schedule Interview
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Schedule Interview Modal -->
    <div class="modal fade" id="scheduleModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-gradient-success text-white">
                    <h5 class="modal-title">
                        <i class="fe fe-calendar mr-2"></i>
                        Schedule Interview
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="scheduleForm">
                        <div class="form-group">
                            <label>Applicant</label>
                            <input type="text" class="form-control" id="applicantName" readonly>
                        </div>
                        <div class="form-group">
                            <label>Position</label>
                            <input type="text" class="form-control" id="positionName" readonly>
                        </div>
                        <div class="form-group">
                            <label>Interviewer</label>
                            <select class="form-control" id="interviewerSelect" required>
                                <option value="">Select Interviewer</option>
                                <option value="1">Sarah Johnson</option>
                                <option value="2">Mike Chen</option>
                                <option value="3">Lisa Park</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Date & Time</label>
                            <input type="datetime-local" class="form-control" id="interviewDateTime" required>
                        </div>
                        <div class="form-group">
                            <label>Duration (minutes)</label>
                            <select class="form-control" id="durationSelect" required>
                                <option value="30">30 minutes</option>
                                <option value="60" selected>60 minutes</option>
                                <option value="90">90 minutes</option>
                                <option value="120">120 minutes</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Interview Type</label>
                            <select class="form-control" id="interviewType" required>
                                <option value="video">Video Call</option>
                                <option value="in-person">In-Person</option>
                                <option value="phone">Phone Call</option>
                                <option value="panel">Panel Interview</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Location/Link</label>
                            <input type="text" class="form-control" id="locationLink"
                                placeholder="Room number, address, or meeting link">
                        </div>
                        <div class="form-group">
                            <label>Notes</label>
                            <textarea class="form-control" id="interviewNotes" rows="3"
                                placeholder="Additional notes for the interview"></textarea>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-success" onclick="saveInterview()">
                        <i class="fe fe-save mr-1"></i>Schedule Interview
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Calendar events data
        var calendarEvents = @json($calendarEvents ?? []);

        // Simple JavaScript test
        console.log('Script tag loaded');
        document.addEventListener('DOMContentLoaded', function () {
            console.log('DOM loaded - basic test');
            var testEl = document.getElementById('js-test');
            if (testEl) {
                testEl.innerHTML = '<div class="alert alert-success">JavaScript is working!</div>';
                console.log('Test message added');
            }

            // Apply theme to card elements
            applyThemeToCard();

            // Initialize calendar immediately
            createCalendar();

            // Listen for theme changes
            var observer = new MutationObserver(function (mutations) {
                mutations.forEach(function (mutation) {
                    if (mutation.type === 'attributes' &&
                        (mutation.attributeName === 'class' || mutation.attributeName === 'data-theme')) {
                        console.log('Theme change detected, updating calendar...');
                        applyThemeToCard();
                        createSimpleCalendar(); // Recreate calendar with new theme
                    }
                });
            });

            // Observe theme changes on body and html elements
            observer.observe(document.body, { attributes: true, attributeFilter: ['class', 'data-theme'] });
            observer.observe(document.documentElement, { attributes: true, attributeFilter: ['class', 'data-theme'] });

            // Also listen for mode switcher clicks
            var modeSwitcher = document.getElementById('modeSwitcher');
            if (modeSwitcher) {
                modeSwitcher.addEventListener('click', function () {
                    setTimeout(function () {
                        console.log('Mode switcher clicked, updating calendar...');
                        applyThemeToCard();
                        createSimpleCalendar();
                    }, 100); // Small delay to allow theme change to complete
                });
            }

            // Also listen for media query changes (system theme changes)
            if (window.matchMedia) {
                window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', function () {
                    console.log('System theme change detected, updating calendar...');
                    applyThemeToCard();
                    createSimpleCalendar();
                });
            }
        });

        function createCalendar() {
            console.log('Creating FullCalendar...');
            var calendarEl = document.getElementById('interview-calendar');
            if (!calendarEl) {
                console.error('Calendar element not found!');
                return;
            }

            // Debug: Check what's available
            console.log('jQuery available:', typeof $ !== 'undefined');
            console.log('FullCalendar available:', typeof $.fn.fullCalendar !== 'undefined');
            console.log('FullCalendar object:', typeof FullCalendar);
            console.log('Calendar events:', calendarEvents);

            try {
                // Check if jQuery and FullCalendar are available
                if (typeof $ === 'undefined' || typeof $.fn.fullCalendar === 'undefined') {
                    console.log('jQuery or FullCalendar not available, creating simple calendar...');
                    console.log('jQuery:', typeof $);
                    console.log('$.fn.fullCalendar:', typeof $.fn.fullCalendar);
                    createSimpleCalendar();
                    return;
                }

                // Initialize FullCalendar using jQuery API (older version)
                $(calendarEl).fullCalendar({
                    header: {
                        left: 'today prev,next',
                        center: 'title',
                        right: 'month,agendaWeek,agendaDay,listWeek'
                    },
                    defaultView: 'month',
                    events: calendarEvents,
                    eventClick: function (calEvent, jsEvent, view) {
                        if (calEvent.url) {
                            window.location.href = calEvent.url;
                        }
                    },
                    eventMouseover: function (calEvent, jsEvent, view) {
                        // Show tooltip on hover
                        var tooltip = calEvent.candidate + ' - ' + calEvent.position;
                        $(this).attr('title', tooltip);
                    },
                    height: 'auto',
                    aspectRatio: 1.8,
                    dayMaxEvents: 3,
                    moreLinkClick: 'popover',
                    eventDisplay: 'block',
                    timeFormat: 'h:mm A',
                    slotMinutes: 15,
                    minTime: '08:00:00',
                    maxTime: '18:00:00',
                    businessHours: {
                        dow: [1, 2, 3, 4, 5],
                        start: '09:00',
                        end: '17:00'
                    },
                    nowIndicator: true,
                    editable: false,
                    selectable: false,
                    selectMirror: true,
                    dayMaxEvents: true,
                    weekends: true,
                    eventRender: function (event, element) {
                        // Custom event rendering
                        element.attr('title', event.candidate + ' - ' + event.position);
                    }
                });

                console.log('FullCalendar created successfully');

            } catch (error) {
                console.error('Error creating FullCalendar:', error);
                createSimpleCalendar();
            }
        }

        function applyThemeToCard() {
            // Force light mode for now to fix the theme issue
            var isDarkMode = false; // Force light mode

            console.log('Card theme applied:', isDarkMode ? 'DARK' : 'LIGHT');

            // Theme-aware colors
            var theme = {
                cardBackground: isDarkMode ? '#2c3e50' : '#ffffff',
                headerBackground: isDarkMode ? '#34495e' : '#ffffff',
                text: isDarkMode ? '#ffffff' : '#333333',
                secondaryText: isDarkMode ? '#bdc3c7' : '#6c757d',
                border: isDarkMode ? '#34495e' : '#e9ecef',
                primary: '#007bff'
            };

            // Apply theme to card elements
            var card = document.getElementById('calendar-card');
            var header = document.getElementById('calendar-header');
            var body = document.getElementById('calendar-body');
            var title = document.getElementById('calendar-title');
            var loadingIcon = document.getElementById('loading-icon');
            var loadingText = document.getElementById('loading-text');
            var loadingSubtext = document.getElementById('loading-subtext');
            var legendBtn = document.getElementById('legend-btn');
            var refreshBtn = document.getElementById('refresh-btn');

            if (card) {
                card.style.background = theme.cardBackground;
                card.style.border = '1px solid ' + theme.border;
                card.style.boxShadow = '0 2px 4px rgba(0,0,0,' + (isDarkMode ? '0.3' : '0.1') + ')';
            }

            if (header) {
                header.style.background = theme.headerBackground;
                header.style.borderBottom = '1px solid ' + theme.border;
                header.style.color = theme.text;
            }

            if (body) {
                body.style.background = theme.cardBackground;
            }

            if (title) {
                title.style.color = theme.text;
            }

            if (loadingIcon) {
                loadingIcon.style.color = theme.secondaryText;
            }

            if (loadingText) {
                loadingText.style.color = theme.secondaryText;
            }

            if (loadingSubtext) {
                loadingSubtext.style.color = theme.secondaryText;
            }

            if (legendBtn) {
                legendBtn.style.borderColor = theme.secondaryText;
                legendBtn.style.color = theme.secondaryText;
            }

            if (refreshBtn) {
                refreshBtn.style.background = theme.primary;
                refreshBtn.style.borderColor = theme.primary;
            }
        }

        function createSimpleCalendar() {
            console.log('Creating professional calendar...');
            var calendarEl = document.getElementById('interview-calendar');

            try {
                var today = new Date();
                var currentMonth = today.getMonth();
                var currentYear = today.getFullYear();

                var monthNames = ["January", "February", "March", "April", "May", "June",
                    "July", "August", "September", "October", "November", "December"];

                var daysInMonth = new Date(currentYear, currentMonth + 1, 0).getDate();
                var firstDay = new Date(currentYear, currentMonth, 1).getDay();

                // Detect current theme - check for 'light' class (default is light mode)
                var isDarkMode = !document.body.classList.contains('light') &&
                    !document.documentElement.classList.contains('light') &&
                    (document.body.classList.contains('dark') ||
                        document.documentElement.classList.contains('dark') ||
                        window.matchMedia('(prefers-color-scheme: dark)').matches);

                // Theme-aware colors
                var theme = {
                    background: isDarkMode ? '#2c3e50' : '#ffffff',
                    cardBackground: isDarkMode ? '#34495e' : '#ffffff',
                    text: isDarkMode ? '#ffffff' : '#333333',
                    secondaryText: isDarkMode ? '#bdc3c7' : '#6c757d',
                    border: isDarkMode ? '#34495e' : '#e9ecef',
                    headerBackground: isDarkMode ? '#34495e' : '#f8f9fa',
                    primary: '#007bff',
                    today: isDarkMode ? '#4fd1c7' : '#007bff'
                };

                // Create theme-aware calendar
                var html = '<div class="calendar-container" style="background: ' + theme.background + '; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,' + (isDarkMode ? '0.3' : '0.1') + '); color: ' + theme.text + ';">';

                // Header with navigation (theme-aware)
                html += '<div class="calendar-header" style="padding: 20px; border-bottom: 1px solid ' + theme.border + '; display: flex; justify-content: space-between; align-items: center; background: ' + theme.cardBackground + ';">';
                html += '<div class="calendar-nav" style="display: flex; align-items: center; gap: 10px;">';
                html += '<button class="btn btn-outline-secondary btn-sm" onclick="changeMonth(-1)" style="border-color: ' + theme.secondaryText + '; color: ' + theme.secondaryText + ';"><i class="fe fe-chevron-left"></i></button>';
                html += '<button class="btn btn-primary btn-sm" onclick="goToToday()" style="background: ' + theme.primary + '; border-color: ' + theme.primary + ';">TODAY</button>';
                html += '<button class="btn btn-outline-secondary btn-sm" onclick="changeMonth(1)" style="border-color: ' + theme.secondaryText + '; color: ' + theme.secondaryText + ';"><i class="fe fe-chevron-right"></i></button>';
                html += '</div>';
                html += '<h4 class="mb-0" style="font-weight: 600; color: ' + theme.text + ';">' + monthNames[currentMonth] + ' ' + currentYear + '</h4>';
                html += '<div class="calendar-views" style="display: flex; gap: 5px;">';
                html += '<button class="btn btn-primary btn-sm" style="background: ' + theme.primary + '; border-color: ' + theme.primary + ';">MONTH</button>';
                html += '<button class="btn btn-outline-secondary btn-sm" style="border-color: ' + theme.secondaryText + '; color: ' + theme.secondaryText + ';">WEEK</button>';
                html += '<button class="btn btn-outline-secondary btn-sm" style="border-color: ' + theme.secondaryText + '; color: ' + theme.secondaryText + ';">DAY</button>';
                html += '<button class="btn btn-outline-secondary btn-sm" style="border-color: ' + theme.secondaryText + '; color: ' + theme.secondaryText + ';">LIST</button>';
                html += '</div>';
                html += '</div>';

                // Calendar grid
                html += '<div class="calendar-grid" style="padding: 0;">';

                // Weekday headers (theme-aware)
                html += '<div class="calendar-weekdays" style="display: grid; grid-template-columns: repeat(7, 1fr); background: ' + theme.headerBackground + '; border-bottom: 1px solid ' + theme.border + ';">';
                var weekdays = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
                for (var w = 0; w < weekdays.length; w++) {
                    html += '<div class="weekday-header" style="padding: 15px 10px; text-align: center; font-weight: 600; color: ' + theme.secondaryText + '; border-right: 1px solid ' + theme.border + ';">' + weekdays[w] + '</div>';
                }
                html += '</div>';

                // Calendar days
                html += '<div class="calendar-days" style="display: grid; grid-template-columns: repeat(7, 1fr);">';

                // Empty cells for days before month starts (theme-aware)
                for (var i = 0; i < firstDay; i++) {
                    html += '<div class="calendar-day empty" style="min-height: 120px; border-right: 1px solid ' + theme.border + '; border-bottom: 1px solid ' + theme.border + '; background: ' + theme.headerBackground + ';"></div>';
                }

                // Days of the month
                for (var day = 1; day <= daysInMonth; day++) {
                    var dayEvents = [];
                    if (calendarEvents && calendarEvents.length > 0) {
                        for (var e = 0; e < calendarEvents.length; e++) {
                            var event = calendarEvents[e];
                            if (event && event.start) {
                                var eventDate = new Date(event.start);
                                if (eventDate.getDate() === day &&
                                    eventDate.getMonth() === currentMonth &&
                                    eventDate.getFullYear() === currentYear) {
                                    dayEvents.push(event);
                                }
                            }
                        }
                    }

                    var dayClass = 'calendar-day';
                    var dayStyle = 'min-height: 120px; padding: 10px; border-right: 1px solid ' + theme.border + '; border-bottom: 1px solid ' + theme.border + '; position: relative; cursor: pointer;';

                    if (day === today.getDate() && currentMonth === today.getMonth() && currentYear === today.getFullYear()) {
                        dayStyle += ' background: ' + theme.today + '; color: white;';
                    } else {
                        dayStyle += ' background: ' + theme.background + '; color: ' + theme.text + ';';
                    }

                    html += '<div class="' + dayClass + '" style="' + dayStyle + '">';
                    html += '<div class="day-number" style="font-weight: 600; margin-bottom: 5px;">' + day + '</div>';

                    if (dayEvents.length > 0) {
                        html += '<div class="day-events" style="display: flex; flex-direction: column; gap: 2px;">';
                        for (var d = 0; d < Math.min(dayEvents.length, 3); d++) {
                            var event = dayEvents[d];
                            var eventColor = (event.backgroundColor === '#28a745') ? '#28a745' : '#6c757d';
                            var eventTitle = event.title || 'Interview';
                            html += '<div class="calendar-event" style="background: ' + eventColor + '; color: white; padding: 2px 6px; border-radius: 3px; font-size: 11px; cursor: pointer; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="' + eventTitle + '">';
                            html += eventTitle;
                            html += '</div>';
                        }
                        if (dayEvents.length > 3) {
                            html += '<div class="more-events" style="color: ' + theme.secondaryText + '; font-size: 10px; text-align: center;">+' + (dayEvents.length - 3) + ' more</div>';
                        }
                        html += '</div>';
                    }

                    html += '</div>';
                }

                html += '</div>';
                html += '</div>';
                html += '</div>';

                calendarEl.innerHTML = html;
                console.log('Professional calendar created successfully');
            } catch (error) {
                console.error('Error creating calendar:', error);
                calendarEl.innerHTML = '<div class="alert alert-danger">Error creating calendar: ' + error.message + '</div>';
            }
        }

        // Navigation functions
        function changeMonth(direction) {
            console.log('Changing month by:', direction);
            // This would update the calendar to show the previous/next month
            // For now, just refresh the current month
            createCalendar();
        }

        function goToToday() {
            console.log('Going to today');
            createCalendar();
        }

        let currentApplicationId = null;

        function viewApplicantDetails(applicationId) {
            console.log('Viewing applicant details:', applicationId);

            $('#applicantModal').modal('show');
            $('#applicantModalBody').html('<div class="text-center"><i class="fe fe-loader fe-spin"></i> Loading...</div>');

            setTimeout(function () {
                $('#applicantModalBody').html(`
                                                                                <div class="row">
                                                                                    <div class="col-md-6">
                                                                                        <h6 class="text-muted">Applicant Information</h6>
                                                                                        <p><strong>Name:</strong> John Doe</p>
                                                                                        <p><strong>Email:</strong> john.doe@example.com</p>
                                                                                        <p><strong>Phone:</strong> +1 (555) 123-4567</p>
                                                                                        <p><strong>Position:</strong> Senior Software Developer</p>
                                                                                    </div>
                                                                                    <div class="col-md-6">
                                                                                        <h6 class="text-muted">Screening Results</h6>
                                                                                        <p><strong>Score:</strong> 85/100</p>
                                                                                        <p><strong>Screened By:</strong> Sarah Johnson</p>
                                                                                        <p><strong>Date:</strong> Jan 15, 2024</p>
                                                                                        <p><strong>Status:</strong> <span class="badge badge-success">Forwarded</span></p>
                                                                                    </div>
                                                                                </div>
                                                                                <hr>
                                                                                <h6 class="text-muted">Screening Notes</h6>
                                                                                <div class="bg-light p-3 rounded">
                                                                                    <p>Strong technical background with 5+ years of experience in web development. 
                                                                                    Excellent communication skills and team collaboration. 
                                                                                    Passed technical assessment with high scores. 
                                                                                    Recommended for interview stage.</p>
                                                                                </div>
                                                                            `);

                $('#scheduleFromModal').show();
            }, 1000);
        }

        function scheduleInterview(applicationId) {
            currentApplicationId = applicationId;
            console.log('Scheduling interview for application:', applicationId);

            // Set default values
            $('#applicantName').val('John Doe');
            $('#positionName').val('Senior Software Developer');
            $('#interviewDateTime').val('');
            $('#locationLink').val('');
            $('#interviewNotes').val('');

            $('#scheduleModal').modal('show');
        }

        function aiSchedule(applicationId) {
            console.log('AI scheduling interview for application:', applicationId);

            // Check if CSRF token exists
            const csrfToken = document.querySelector('meta[name="csrf-token"]');
            if (!csrfToken) {
                console.error('CSRF token not found!');
                showNotification('CSRF token missing. Please refresh the page.', 'error');
                return;
            }

            if (confirm('Use AI to automatically schedule this interview?')) {
                // Get the button element
                const button = event.target.closest('button');
                const originalText = button.innerHTML;
                const originalClass = button.className;

                // Show loading state with TinyDash-style spinner
                button.innerHTML = '<span class="spinner-border spinner-border-sm mr-2" role="status" aria-hidden="true"></span><i class="fe fe-zap mr-1"></i> AI Scheduling...';
                button.className = button.className.replace('btn-info', 'btn-secondary');
                button.disabled = true;

                // Add visual feedback
                button.style.opacity = '0.7';
                button.style.cursor = 'not-allowed';

                // Call AI scheduler API
                console.log('Making request to /admin/interviews/ai-schedule');
                console.log('CSRF Token:', csrfToken.getAttribute('content'));
                console.log('Request body:', JSON.stringify({ application_id: applicationId }));

                // Create AbortController for timeout
                const controller = new AbortController();
                const timeoutId = setTimeout(() => controller.abort(), 10000); // 10 second timeout

                fetch('/admin/interviews/ai-schedule', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken.getAttribute('content'),
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        application_id: applicationId
                    }),
                    signal: controller.signal
                })
                    .then(response => {
                        clearTimeout(timeoutId);
                        console.log('Response received:', response.status);
                        if (!response.ok) {
                            throw new Error(`HTTP error! status: ${response.status}`);
                        }
                        return response.json();
                    })
                    .then(data => {
                        if (data.success) {
                            // Success state
                            button.innerHTML = '<i class="fe fe-check mr-1"></i> Scheduled!';
                            button.className = button.className.replace('btn-secondary', 'btn-success');

                            // Show success message
                            showNotification(data.message || 'Interview automatically scheduled successfully!', 'success');

                            // Reload after a short delay
                            setTimeout(() => {
                                location.reload();
                            }, 1500);
                        } else {
                            throw new Error(data.message || 'Unknown error');
                        }
                    })
                    .catch(error => {
                        clearTimeout(timeoutId);
                        console.error('Error:', error);

                        // Error state
                        button.innerHTML = '<i class="fe fe-x mr-1"></i> Failed';
                        button.className = button.className.replace('btn-secondary', 'btn-danger');

                        // Show error message
                        let errorMessage = 'Error scheduling interview: ';
                        if (error.name === 'AbortError') {
                            errorMessage += 'Request timeout (10 seconds)';
                        } else {
                            errorMessage += error.message;
                        }
                        showNotification(errorMessage, 'error');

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

        function saveInterview() {
            console.log('Saving interview for application:', currentApplicationId);

            // Validate form
            if (!$('#interviewerSelect').val() || !$('#interviewDateTime').val()) {
                alert('Please fill in all required fields');
                return;
            }

            // Simulate saving
            alert('Interview scheduled successfully!');
            $('#scheduleModal').modal('hide');

            // Update the UI
            location.reload();
        }

        function viewInterview(interviewId) {
            console.log('Viewing interview:', interviewId);
            window.location.href = '/admin/interviews/' + interviewId;
        }

        function recordResults(interviewId) {
            console.log('Recording results for interview:', interviewId);
            window.location.href = '/admin/interviews/' + interviewId + '/edit#results';
        }

        function rescheduleInterview(interviewId) {
            console.log('Rescheduling interview:', interviewId);
            window.location.href = '/admin/interviews/' + interviewId + '/edit#reschedule';
        }

        // Schedule from modal
        $('#scheduleFromModal').on('click', function () {
            $('#applicantModal').modal('hide');
            scheduleInterview(currentApplicationId);
        });


    </script>

    <!-- Calendar Legend Modal -->
    <div class="modal fade" id="calendarLegendModal" tabindex="-1" role="dialog" aria-labelledby="calendarLegendModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="calendarLegendModalLabel">
                        <i class="fe fe-info mr-2"></i>
                        Calendar Legend
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-12">
                            <h6 class="text-muted mb-3">Interview Status Colors:</h6>
                            <div class="d-flex align-items-center mb-2">
                                <div class="badge badge-success mr-3" style="width: 20px; height: 20px;"></div>
                                <span><strong>Scheduled Interviews</strong> - Green events show upcoming interviews</span>
                            </div>
                            <div class="d-flex align-items-center mb-2">
                                <div class="badge badge-secondary mr-3" style="width: 20px; height: 20px;"></div>
                                <span><strong>Completed Interviews</strong> - Gray events show finished interviews</span>
                            </div>

                            <hr>

                            <h6 class="text-muted mb-3">How to Use:</h6>
                            <ul class="list-unstyled">
                                <li class="mb-2"><i class="fe fe-mouse-pointer text-primary mr-2"></i><strong>Click</strong>
                                    on any interview event to view details</li>
                                <li class="mb-2"><i class="fe fe-eye text-info mr-2"></i><strong>Hover</strong> over events
                                    to see quick information</li>
                                <li class="mb-2"><i class="fe fe-calendar text-success mr-2"></i><strong>Switch
                                        views</strong> using the buttons in the top-right</li>
                                <li class="mb-2"><i
                                        class="fe fe-arrow-left-right text-warning mr-2"></i><strong>Navigate</strong>
                                    between months/weeks using arrow buttons</li>
                            </ul>

                            <hr>

                            <h6 class="text-muted mb-3">Calendar Views:</h6>
                            <ul class="list-unstyled">
                                <li class="mb-1"><strong>Month View:</strong> See all interviews for the month</li>
                                <li class="mb-1"><strong>Week View:</strong> Detailed weekly schedule</li>
                                <li class="mb-1"><strong>Day View:</strong> Hour-by-hour daily schedule</li>
                                <li class="mb-1"><strong>List View:</strong> Chronological list of all interviews</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .bg-gradient-primary {
            background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
        }

        /* Calendar Tooltip Styles */
        .calendar-tooltip {
            background: #333;
            color: white;
            padding: 8px 12px;
            border-radius: 4px;
            font-size: 12px;
            max-width: 250px;
            z-index: 1000;
        }

        /* FullCalendar Custom Styles */
        .fc-event {
            border-radius: 4px;
            border: none !important;
            padding: 2px 4px;
            font-size: 12px;
            cursor: pointer;
        }

        .fc-event:hover {
            opacity: 0.8;
            transform: scale(1.02);
            transition: all 0.2s ease;
        }

        .fc-daygrid-event {
            margin: 1px 0;
        }

        .fc-timegrid-event {
            border-radius: 3px;
        }

        /* Calendar Header Customization */
        .fc-toolbar {
            margin-bottom: 1.5rem;
        }

        .fc-button {
            border-radius: 4px;
            font-weight: 500;
        }

        .fc-button-primary {
            background-color: #007bff;
            border-color: #007bff;
        }

        .fc-button-primary:hover {
            background-color: #0056b3;
            border-color: #0056b3;
        }

        .fc-button-primary:focus {
            box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
        }

        .fc-button-primary:not(:disabled):active {
            background-color: #0056b3;
            border-color: #0056b3;
        }

        /* Calendar Legend Badge Styles */
        .calendar-legend .badge {
            width: 20px;
            height: 20px;
            border-radius: 50%;
        }

        .bg-gradient-info {
            background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);
        }

        .bg-gradient-success {
            background: linear-gradient(135deg, #28a745 0%, #1e7e34 100%);
        }

        .avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #e9ecef;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            color: #6c757d;
        }

        .opacity-75 {
            opacity: 0.75;
        }

        .fe-spin {
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            from {
                transform: rotate(0deg);
            }

            to {
                transform: rotate(360deg);
            }
        }
    </style>
@endpush