@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <!-- Header -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h2 class="page-title mb-1">Milestone Badges</h2>
                        <p class="text-muted mb-0">Badge Management & Automated Reward System</p>
                    </div>
                    <div class="d-flex gap-2">
                        <button class="btn btn-outline-primary btn-sm" onclick="runAutomatedAwarding()">
                            <i class="fe fe-play me-2"></i>Run Auto-Awarding
                        </button>
                        <button class="btn btn-primary" data-toggle="modal" data-target="#createBadgeModal">
                            <i class="fe fe-plus me-2"></i>Create Badge
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content Tabs -->
        <div class="row">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-header border-0 bg-transparent">
                        <ul class="nav nav-tabs card-header-tabs" id="badgeTabs" role="tablist">
                            <li class="nav-item" role="presentation">
                                <a class="nav-link active" id="rules-tab" data-toggle="tab" href="#rules" role="tab">
                                    <i class="fe fe-settings me-2"></i>Define Badge Rules
                                </a>
                            </li>
                            <li class="nav-item" role="presentation">
                                <a class="nav-link" id="automation-tab" data-toggle="tab" href="#automation" role="tab">
                                    <i class="fe fe-zap me-2"></i>Automated Reward Settings
                                </a>
                            </li>
                            <li class="nav-item" role="presentation">
                                <a class="nav-link" id="library-tab" data-toggle="tab" href="#library" role="tab">
                                    <i class="fe fe-award me-2"></i>Badge Library
                                </a>
                            </li>
                            <li class="nav-item" role="presentation">
                                <a class="nav-link" id="override-tab" data-toggle="tab" href="#override" role="tab">
                                    <i class="fe fe-user-check me-2"></i>Badge Assignment Override
                                </a>
                            </li>
                        </ul>
                    </div>
                    <div class="card-body">
                        <div class="tab-content" id="badgeTabContent">
                            <!-- Define Badge Rules Tab -->
                            <div class="tab-pane fade show active" id="rules" role="tabpanel">
                                <div class="row">
                                    <div class="col-md-8">
                                        <h5 class="mb-3">Badge Rule Configuration</h5>
                                        <p class="text-muted mb-4">Set criteria for different types of achievements to
                                            automatically award badges.</p>

                                        <!-- Rule Types -->
                                        <div class="row">
                                            <div class="col-md-6 mb-4">
                                                <div class="card border-0 shadow-sm h-100">
                                                    <div class="card-body text-center">
                                                        <div class="avatar-lg mx-auto mb-3">
                                                            <span class="avatar-title bg-soft-primary rounded-circle">
                                                                <i class="fe fe-target text-primary"></i>
                                                            </span>
                                                        </div>
                                                        <h6 class="card-title">Sales Targets</h6>
                                                        <p class="text-muted small">Set monthly/quarterly sales goals</p>
                                                        <button class="btn btn-outline-primary btn-sm"
                                                            onclick="configureSalesRules()">
                                                            Configure Rules
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-6 mb-4">
                                                <div class="card border-0 shadow-sm h-100">
                                                    <div class="card-body text-center">
                                                        <div class="avatar-lg mx-auto mb-3">
                                                            <span class="avatar-title bg-soft-success rounded-circle">
                                                                <i class="fe fe-calendar text-success"></i>
                                                            </span>
                                                        </div>
                                                        <h6 class="card-title">Work Anniversaries</h6>
                                                        <p class="text-muted small">Celebrate service milestones</p>
                                                        <button class="btn btn-outline-success btn-sm"
                                                            onclick="configureAnniversaryRules()">
                                                            Configure Rules
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-6 mb-4">
                                                <div class="card border-0 shadow-sm h-100">
                                                    <div class="card-body text-center">
                                                        <div class="avatar-lg mx-auto mb-3">
                                                            <span class="avatar-title bg-soft-warning rounded-circle">
                                                                <i class="fe fe-trending-up text-warning"></i>
                                                            </span>
                                                        </div>
                                                        <h6 class="card-title">Performance Metrics</h6>
                                                        <p class="text-muted small">Track KPIs and achievements</p>
                                                        <button class="btn btn-outline-warning btn-sm"
                                                            onclick="configurePerformanceRules()">
                                                            Configure Rules
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-6 mb-4">
                                                <div class="card border-0 shadow-sm h-100">
                                                    <div class="card-body text-center">
                                                        <div class="avatar-lg mx-auto mb-3">
                                                            <span class="avatar-title bg-soft-info rounded-circle">
                                                                <i class="fe fe-users text-info"></i>
                                                            </span>
                                                        </div>
                                                        <h6 class="card-title">Team Collaboration</h6>
                                                        <p class="text-muted small">Recognize teamwork and support</p>
                                                        <button class="btn btn-outline-info btn-sm"
                                                            onclick="configureCollaborationRules()">
                                                            Configure Rules
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="card border-0 shadow-sm">
                                            <div class="card-body">
                                                <h6 class="card-title">Quick Rule Templates</h6>
                                                <div class="list-group list-group-flush">
                                                    <button class="list-group-item list-group-item-action border-0"
                                                        onclick="applyTemplate('sales')">
                                                        <i class="fe fe-target me-2 text-primary"></i>
                                                        <strong>Sales Champion</strong>
                                                        <small class="d-block text-muted">Monthly sales target: $50K</small>
                                                    </button>
                                                    <button class="list-group-item list-group-item-action border-0"
                                                        onclick="applyTemplate('anniversary')">
                                                        <i class="fe fe-calendar me-2 text-success"></i>
                                                        <strong>Service Milestone</strong>
                                                        <small class="d-block text-muted">1, 3, 5, 10 year
                                                            anniversaries</small>
                                                    </button>
                                                    <button class="list-group-item list-group-item-action border-0"
                                                        onclick="applyTemplate('performance')">
                                                        <i class="fe fe-star me-2 text-warning"></i>
                                                        <strong>Top Performer</strong>
                                                        <small class="d-block text-muted">Exceed targets by 20%</small>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Automated Reward Settings Tab -->
                            <div class="tab-pane fade" id="automation" role="tabpanel">
                                <div class="row">
                                    <div class="col-md-8">
                                        <h5 class="mb-3">Automation Configuration</h5>
                                        <p class="text-muted mb-4">Configure when and how badges are automatically awarded.
                                        </p>

                                        <!-- Automation Settings -->
                                        <div class="card border-0 shadow-sm mb-4">
                                            <div class="card-body">
                                                <h6 class="card-title">Global Automation Settings</h6>
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="form-check mb-3">
                                                            <input class="form-check-input" type="checkbox"
                                                                id="autoAwardEnabled" checked>
                                                            <label class="form-check-label" for="autoAwardEnabled">
                                                                Enable automatic badge awarding
                                                            </label>
                                                        </div>
                                                        <div class="form-check mb-3">
                                                            <input class="form-check-input" type="checkbox"
                                                                id="notificationsEnabled" checked>
                                                            <label class="form-check-label" for="notificationsEnabled">
                                                                Send notifications when badges are awarded
                                                            </label>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label class="form-label">Awarding Frequency</label>
                                                            <select class="form-control" id="awardingFrequency">
                                                                <option value="daily">Daily</option>
                                                                <option value="weekly" selected>Weekly</option>
                                                                <option value="monthly">Monthly</option>
                                                                <option value="real_time">Real-time</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Trigger Rules -->
                                        <div class="card border-0 shadow-sm">
                                            <div class="card-body">
                                                <h6 class="card-title">Trigger Rules</h6>
                                                <div class="table-responsive">
                                                    <table class="table table-hover">
                                                        <thead class="table-dark">
                                                            <tr>
                                                                <th>Rule Name</th>
                                                                <th>Trigger Condition</th>
                                                                <th>Frequency</th>
                                                                <th>Status</th>
                                                                <th>Actions</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr>
                                                                <td>Sales Target Check</td>
                                                                <td>Monthly sales report</td>
                                                                <td>Monthly</td>
                                                                <td><span class="badge badge-success">Active</span></td>
                                                                <td>
                                                                    <button
                                                                        class="btn btn-outline-primary btn-sm">Edit</button>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td>Anniversary Check</td>
                                                                <td>Daily employee check</td>
                                                                <td>Daily</td>
                                                                <td><span class="badge badge-success">Active</span></td>
                                                                <td>
                                                                    <button
                                                                        class="btn btn-outline-primary btn-sm">Edit</button>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td>Performance Review</td>
                                                                <td>Quarterly review cycle</td>
                                                                <td>Quarterly</td>
                                                                <td><span class="badge badge-warning">Pending</span></td>
                                                                <td>
                                                                    <button
                                                                        class="btn btn-outline-primary btn-sm">Edit</button>
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="card border-0 shadow-sm">
                                            <div class="card-body">
                                                <h6 class="card-title">Automation Status</h6>
                                                <div class="d-flex align-items-center mb-3">
                                                    <div class="avatar-sm me-3">
                                                        <span class="avatar-title bg-soft-success rounded-circle">
                                                            <i class="fe fe-check-circle text-success"></i>
                                                        </span>
                                                    </div>
                                                    <div>
                                                        <h6 class="mb-0">System Active</h6>
                                                        <small class="text-muted">Last run: 2 hours ago</small>
                                                    </div>
                                                </div>
                                                <div class="d-flex align-items-center mb-3">
                                                    <div class="avatar-sm me-3">
                                                        <span class="avatar-title bg-soft-info rounded-circle">
                                                            <i class="fe fe-award text-info"></i>
                                                        </span>
                                                    </div>
                                                    <div>
                                                        <h6 class="mb-0">Badges Awarded</h6>
                                                        <small class="text-muted">This month: 24</small>
                                                    </div>
                                                </div>
                                                <button class="btn btn-primary w-100" onclick="runAutomatedAwarding()">
                                                    <i class="fe fe-play me-2"></i>Run Now
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Badge Library Tab -->
                            <div class="tab-pane fade" id="library" role="tabpanel">
                                <div class="row mb-4">
                                    <div class="col-12">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <h5 class="mb-0">Badge Library</h5>
                                            <div class="d-flex gap-2">
                                                <div class="input-group" style="width: 300px;">
                                                    <input type="text" class="form-control" placeholder="Search badges...">
                                                    <div class="input-group-append">
                                                        <button class="btn btn-outline-secondary" type="button">
                                                            <i class="fe fe-search"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                                <button class="btn btn-primary" data-toggle="modal"
                                                    data-target="#createBadgeModal">
                                                    <i class="fe fe-plus me-2"></i>Create Badge
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Badge Grid -->
                                <div class="row">
                                    @forelse($badges as $badge)
                                        <div class="col-md-6 col-lg-4 mb-4">
                                            <div class="card border-0 shadow-sm h-100">
                                                <div class="card-body text-center">
                                                    <div class="avatar-lg mx-auto mb-3">
                                                        <span class="avatar-title rounded-circle"
                                                            style="background-color: {{ $badge['color'] }}; color: white; width: 80px; height: 80px; font-size: 2rem;">
                                                            <i class="{{ $badge['icon'] }}"></i>
                                                        </span>
                                                    </div>
                                                    <h5 class="card-title mb-2">{{ $badge['name'] }}</h5>
                                                    <p class="text-muted mb-3">{{ Str::limit($badge['description'], 80) }}</p>

                                                    <!-- Badge Info -->
                                                    <div class="mb-3">
                                                        <span
                                                            class="badge badge-{{ $badge['auto_award'] ?? false ? 'success' : 'secondary' }} px-3 py-2 mb-2">
                                                            <i
                                                                class="fe fe-{{ $badge['auto_award'] ?? false ? 'zap' : 'clock' }} me-1"></i>
                                                            {{ $badge['auto_award'] ?? false ? 'Auto-Award' : 'Manual' }}
                                                        </span>
                                                        <br>
                                                        <small class="text-muted">
                                                            <strong>Type:</strong>
                                                            {{ ucfirst(str_replace('_', ' ', $badge['criteria_type'] ?? 'basic')) }}
                                                        </small>
                                                    </div>

                                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                                        <span
                                                            class="badge badge-{{ $badge['is_active'] ? 'success' : 'secondary' }} px-3 py-2">
                                                            {{ $badge['is_active'] ? 'Active' : 'Inactive' }}
                                                        </span>
                                                        <small class="text-muted">{{ $badge['awarded_count'] ?? 0 }}
                                                            earned</small>
                                                    </div>

                                                    <div class="btn-group w-100">
                                                        <button class="btn btn-outline-primary btn-sm"
                                                            onclick="editBadge({{ $badge['id'] }})">
                                                            <i class="fe fe-edit me-1"></i>Edit
                                                        </button>
                                                        <button class="btn btn-outline-danger btn-sm"
                                                            onclick="deleteBadge({{ $badge['id'] }})">
                                                            <i class="fe fe-trash-2 me-1"></i>Delete
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @empty
                                        <div class="col-12">
                                            <div class="card border-0 shadow-sm">
                                                <div class="card-body text-center py-5">
                                                    <div class="avatar-lg mx-auto mb-3">
                                                        <span class="avatar-title bg-soft-secondary rounded-circle">
                                                            <i class="fe fe-award text-secondary" style="font-size: 2rem;"></i>
                                                        </span>
                                                    </div>
                                                    <h5 class="mb-2">No Badges Found</h5>
                                                    <p class="text-muted mb-3">Start by creating your first badge</p>
                                                    <button class="btn btn-primary" data-toggle="modal"
                                                        data-target="#createBadgeModal">
                                                        <i class="fe fe-plus me-2"></i>Create Badge
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    @endforelse
                                </div>
                            </div>

                            <!-- Badge Assignment Override Tab -->
                            <div class="tab-pane fade" id="override" role="tabpanel">
                                <div class="row">
                                    <div class="col-md-8">
                                        <h5 class="mb-3">Manual Badge Assignment</h5>
                                        <p class="text-muted mb-4">Override automated rules and manually assign badges to
                                            employees when needed.</p>

                                        <!-- Manual Assignment Form -->
                                        <div class="card border-0 shadow-sm mb-4">
                                            <div class="card-body">
                                                <form id="manualAssignmentForm">
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <div class="form-group mb-3">
                                                                <label class="form-label">Select Employee</label>
                                                                <select class="form-control" name="employee_id" required>
                                                                    <option value="">Choose employee...</option>
                                                                    @foreach($users ?? [] as $user)
                                                                        <option value="{{ $user->id }}">{{ $user->name }}
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-group mb-3">
                                                                <label class="form-label">Select Badge</label>
                                                                <select class="form-control" name="badge_id" required>
                                                                    <option value="">Choose badge...</option>
                                                                    @foreach($badges as $badge)
                                                                        <option value="{{ $badge['id'] }}">{{ $badge['name'] }}
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="form-group mb-3">
                                                        <label class="form-label">Reason for Override</label>
                                                        <textarea class="form-control" name="override_reason" rows="3"
                                                            placeholder="Explain why this badge is being manually assigned..."
                                                            required></textarea>
                                                    </div>
                                                    <div class="form-group mb-3">
                                                        <label class="form-label">Effective Date</label>
                                                        <input type="date" class="form-control" name="effective_date"
                                                            value="{{ date('Y-m-d') }}" required>
                                                    </div>
                                                    <button type="submit" class="btn btn-primary">
                                                        <i class="fe fe-award me-2"></i>Assign Badge
                                                    </button>
                                                </form>
                                            </div>
                                        </div>

                                        <!-- Recent Overrides -->
                                        <div class="card border-0 shadow-sm">
                                            <div class="card-body">
                                                <h6 class="card-title">Recent Manual Assignments</h6>
                                                <div class="table-responsive">
                                                    <table class="table table-hover">
                                                        <thead class="table-dark">
                                                            <tr>
                                                                <th>Employee</th>
                                                                <th>Badge</th>
                                                                <th>Assigned Date</th>
                                                                <th>Reason</th>
                                                                <th>Assigned By</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr>
                                                                <td>John Doe</td>
                                                                <td>Sales Champion</td>
                                                                <td>2024-01-15</td>
                                                                <td>Exceptional Q4 performance</td>
                                                                <td>Admin</td>
                                                            </tr>
                                                            <tr>
                                                                <td>Jane Smith</td>
                                                                <td>Team Player</td>
                                                                <td>2024-01-10</td>
                                                                <td>Led successful project</td>
                                                                <td>Manager</td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="card border-0 shadow-sm">
                                            <div class="card-body">
                                                <h6 class="card-title">Override Guidelines</h6>
                                                <div class="alert alert-info">
                                                    <i class="fe fe-info me-2"></i>
                                                    <strong>When to use manual assignment:</strong>
                                                    <ul class="mb-0 mt-2">
                                                        <li>Exceptional circumstances</li>
                                                        <li>System errors or delays</li>
                                                        <li>Special recognition events</li>
                                                        <li>Corrective actions</li>
                                                    </ul>
                                                </div>
                                                <div class="alert alert-warning">
                                                    <i class="fe fe-alert-triangle me-2"></i>
                                                    <strong>Note:</strong> All manual assignments are logged and require
                                                    approval.
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Create Badge Modal -->
    <div class="modal fade" id="createBadgeModal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content border-0 shadow">
                <div class="modal-header border-0">
                    <h5 class="modal-title">Create New Badge</h5>
                    <button type="button" class="close" data-dismiss="modal">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="createBadgeForm">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label">Badge Name</label>
                                    <input type="text" class="form-control" name="name" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label">Icon</label>
                                    <select class="form-control" name="icon" required>
                                        <option value="">Select icon</option>
                                        <option value="award">Award</option>
                                        <option value="star">Star</option>
                                        <option value="heart">Heart</option>
                                        <option value="lightbulb">Lightbulb</option>
                                        <option value="check-circle">Check Circle</option>
                                        <option value="users">Team</option>
                                        <option value="clock">Time</option>
                                        <option value="trending-up">Growth</option>
                                        <option value="target">Target</option>
                                        <option value="calendar">Calendar</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="form-group mb-3">
                            <label class="form-label">Description</label>
                            <textarea class="form-control" name="description" rows="3" required></textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label">Color</label>
                                    <input type="color" class="form-control" name="color" value="#007bff" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label">Auto-Award</label>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="auto_award" id="auto_award"
                                            checked>
                                        <label class="form-check-label" for="auto_award">
                                            Automatically award when criteria met
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group mb-3">
                            <label class="form-label">Criteria Type</label>
                            <select class="form-control" name="criteria_type" id="criteria_type" required>
                                <option value="">Select criteria type</option>
                                <option value="time_based">Time-Based (Years/Months of Service)</option>
                                <option value="achievement_based">Achievement-Based (Projects, Certifications)</option>
                                <option value="social_based">Social-Based (Recognition, Collaboration)</option>
                                <option value="sales_based">Sales-Based (Targets, Revenue)</option>
                                <option value="performance_based">Performance-Based (KPIs, Metrics)</option>
                            </select>
                        </div>

                        <!-- Dynamic Criteria Fields -->
                        <div id="criteria_fields" class="mb-3" style="display: none;">
                            <label class="form-label">Criteria Values</label>
                            <div id="time_criteria" class="criteria-section" style="display: none;">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label">Years of Service</label>
                                            <input type="number" class="form-control" name="criteria_value[years]" min="0"
                                                step="0.5">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label">Months of Service</label>
                                            <input type="number" class="form-control" name="criteria_value[months]" min="0">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div id="sales_criteria" class="criteria-section" style="display: none;">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label">Monthly Sales Target</label>
                                            <input type="number" class="form-control" name="criteria_value[monthly_target]"
                                                min="0" step="1000">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label">Quarterly Sales Target</label>
                                            <input type="number" class="form-control"
                                                name="criteria_value[quarterly_target]" min="0" step="1000">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div id="performance_criteria" class="criteria-section" style="display: none;">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label">Performance Rating</label>
                                            <select class="form-control" name="criteria_value[rating]">
                                                <option value="">Select rating</option>
                                                <option value="exceeds">Exceeds Expectations</option>
                                                <option value="meets">Meets Expectations</option>
                                                <option value="developing">Developing</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label">Target Achievement %</label>
                                            <input type="number" class="form-control"
                                                name="criteria_value[achievement_percent]" min="0" max="200" step="5">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div id="achievement_criteria" class="criteria-section" style="display: none;">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label">Completed Projects</label>
                                            <input type="number" class="form-control"
                                                name="criteria_value[completed_projects]" min="0">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label">Certifications</label>
                                            <input type="number" class="form-control" name="criteria_value[certifications]"
                                                min="0">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div id="social_criteria" class="criteria-section" style="display: none;">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label">Recognitions Received</label>
                                            <input type="number" class="form-control"
                                                name="criteria_value[recognitions_received]" min="0">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label">Recognitions Given</label>
                                            <input type="number" class="form-control"
                                                name="criteria_value[recognitions_given]" min="0">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group mb-3">
                            <label class="form-label">Notification Message (Optional)</label>
                            <textarea class="form-control" name="notification_message" rows="2"
                                placeholder="Custom message when badge is awarded..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer border-0">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fe fe-plus me-2"></i>Create Badge
                        </button>
                    </div>
                </form>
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

        .btn-group .btn {
            border-radius: 0.375rem !important;
        }

        .btn-group .btn:first-child {
            border-top-right-radius: 0 !important;
            border-bottom-right-radius: 0 !important;
        }

        .btn-group .btn:last-child {
            border-top-left-radius: 0 !important;
            border-bottom-left-radius: 0 !important;
        }

        .criteria-section {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 0.5rem;
            padding: 1rem;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .nav-tabs .nav-link {
            color: #6c757d;
            border: none;
            padding: 0.75rem 1rem;
        }

        .nav-tabs .nav-link.active {
            color: #007bff;
            background: transparent;
            border-bottom: 2px solid #007bff;
        }

        .nav-tabs .nav-link:hover {
            color: #007bff;
            background: transparent;
        }
    </style>
@endpush

@push('scripts')
    <script>
        // Show/hide criteria fields based on type selection
        document.getElementById('criteria_type').addEventListener('change', function () {
            const criteriaFields = document.getElementById('criteria_fields');
            const timeCriteria = document.getElementById('time_criteria');
            const salesCriteria = document.getElementById('sales_criteria');
            const performanceCriteria = document.getElementById('performance_criteria');
            const achievementCriteria = document.getElementById('achievement_criteria');
            const socialCriteria = document.getElementById('social_criteria');

            // Hide all criteria sections first
            [timeCriteria, salesCriteria, performanceCriteria, achievementCriteria, socialCriteria].forEach(section => {
                section.style.display = 'none';
            });

            if (this.value) {
                criteriaFields.style.display = 'block';

                switch (this.value) {
                    case 'time_based':
                        timeCriteria.style.display = 'block';
                        break;
                    case 'sales_based':
                        salesCriteria.style.display = 'block';
                        break;
                    case 'performance_based':
                        performanceCriteria.style.display = 'block';
                        break;
                    case 'achievement_based':
                        achievementCriteria.style.display = 'block';
                        break;
                    case 'social_based':
                        socialCriteria.style.display = 'block';
                        break;
                }
            } else {
                criteriaFields.style.display = 'none';
            }
        });

        // Handle badge creation form
        document.getElementById('createBadgeForm').addEventListener('submit', function (e) {
            e.preventDefault();

            const formData = new FormData(this);
            const data = Object.fromEntries(formData.entries());

            // Convert checkbox value to boolean
            data.auto_award = formData.has('auto_award');

            // Convert criteria values to proper format
            if (data.criteria_type) {
                const criteriaValue = {};
                for (let [key, value] of formData.entries()) {
                    if (key.startsWith('criteria_value[') && value) {
                        const cleanKey = key.replace('criteria_value[', '').replace(']', '');
                        criteriaValue[cleanKey] = isNaN(value) ? value : parseInt(value) || 0;
                    }
                }
                data.criteria_value = criteriaValue;
            }

            // Send AJAX request
            fetch('{{ route("admin.social-recognition.milestone-badges.store") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify(data)
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Badge created successfully!');
                        location.reload();
                    } else {
                        alert('Error creating badge: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error creating badge. Please try again.');
                });
        });

        function configureSalesRules() {
            console.log('Configuring sales rules');
            $('#salesRulesModal').modal('show');
        }

        function configureAnniversaryRules() {
            console.log('Configuring anniversary rules');
            $('#anniversaryRulesModal').modal('show');
        }

        function configurePerformanceRules() {
            console.log('Configuring performance rules');
            $('#performanceRulesModal').modal('show');
        }

        function configureCollaborationRules() {
            console.log('Configuring collaboration rules');
            $('#collaborationRulesModal').modal('show');
        }

        function applyTemplate(type) {
            console.log('Applying template:', type);

            if (confirm(`Apply ${type} template to badge configuration?`)) {
                fetch(`/admin/social-recognition/milestone-badges/apply-template/${type}`, {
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
                            alert(`${type} template applied successfully!`);
                            location.reload();
                        } else {
                            alert('Error: ' + (data.message || 'Failed to apply template'));
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Error applying template: ' + error.message);
                    });
            }
        }

        function editBadge(id) {
            console.log('Editing badge:', id);

            // Show loading modal
            $('#editBadgeModal').modal('show');
            $('#editBadgeModalBody').html('<div class="text-center"><i class="fe fe-loader fe-spin"></i> Loading badge details...</div>');

            // Fetch badge data for editing
            fetch(`/admin/social-recognition/milestone-badges/${id}/edit`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const badge = data.badge;

                        // Populate form fields
                        document.getElementById('edit_badge_id').value = badge.id;
                        document.getElementById('edit_badge_name').value = badge.name;
                        document.getElementById('edit_badge_description').value = badge.description;
                        document.getElementById('edit_badge_type').value = badge.type;
                        document.getElementById('edit_criteria').value = badge.criteria;
                        document.getElementById('edit_points_required').value = badge.points_required;

                        $('#editBadgeModalBody').html(`
                                    <form id="editBadgeForm" method="POST">
                                        @csrf
                                        <input type="hidden" name="badge_id" id="edit_badge_id" value="${badge.id}">
                                        <div class="form-group">
                                            <label>Badge Name</label>
                                            <input type="text" name="badge_name" id="edit_badge_name" class="form-control" value="${badge.name}" required>
                                        </div>
                                        <div class="form-group">
                                            <label>Description</label>
                                            <textarea name="badge_description" id="edit_badge_description" class="form-control" rows="3" required>${badge.description}</textarea>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>Badge Type</label>
                                                    <select name="badge_type" id="edit_badge_type" class="form-control" required>
                                                        <option value="sales" ${badge.type === 'sales' ? 'selected' : ''}>Sales</option>
                                                        <option value="anniversary" ${badge.type === 'anniversary' ? 'selected' : ''}>Anniversary</option>
                                                        <option value="performance" ${badge.type === 'performance' ? 'selected' : ''}>Performance</option>
                                                        <option value="collaboration" ${badge.type === 'collaboration' ? 'selected' : ''}>Collaboration</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>Points Required</label>
                                                    <input type="number" name="points_required" id="edit_points_required" class="form-control" value="${badge.points_required}" required>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label>Criteria</label>
                                            <textarea name="criteria" id="edit_criteria" class="form-control" rows="3" required>${badge.criteria}</textarea>
                                        </div>
                                    </form>
                                `);
                    } else {
                        $('#editBadgeModalBody').html('<div class="alert alert-danger">Error loading badge for editing</div>');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    $('#editBadgeModalBody').html('<div class="alert alert-danger">Error loading badge for editing</div>');
                });
        }

        function deleteBadge(id) {
            console.log('Deleting badge:', id);

            if (confirm('Are you sure you want to delete this badge? This action cannot be undone.')) {
                // Show loading state
                const btn = event.target;
                const originalText = btn.innerHTML;
                btn.innerHTML = '<i class="fe fe-loader fe-spin"></i> Deleting...';
                btn.disabled = true;

                fetch(`/admin/social-recognition/milestone-badges/${id}/delete`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                    }
                })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            alert('Badge deleted successfully!');
                            location.reload();
                        } else {
                            alert('Error: ' + (data.message || 'Failed to delete badge'));
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Error deleting badge: ' + error.message);
                    })
                    .finally(() => {
                        btn.innerHTML = originalText;
                        btn.disabled = false;
                    });
            }
        }

        // Handle badge form submissions
        document.addEventListener('submit', function (e) {
            if (e.target.id === 'editBadgeForm') {
                e.preventDefault();

                const formData = new FormData(e.target);
                const submitBtn = e.target.querySelector('button[type="submit"]');
                const originalText = submitBtn.textContent;

                submitBtn.textContent = 'Saving...';
                submitBtn.disabled = true;

                fetch('/admin/social-recognition/milestone-badges/update', {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                    }
                })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            alert('Badge updated successfully!');
                            $('#editBadgeModal').modal('hide');
                            location.reload();
                        } else {
                            alert('Error: ' + (data.message || 'Failed to update badge'));
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Error updating badge');
                    })
                    .finally(() => {
                        submitBtn.textContent = originalText;
                        submitBtn.disabled = false;
                    });
            }
        });

        // Handle manual assignment form
        document.getElementById('manualAssignmentForm').addEventListener('submit', function (e) {
            e.preventDefault();

            const formData = new FormData(this);
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.textContent;

            submitBtn.textContent = 'Assigning...';
            submitBtn.disabled = true;

            fetch('/admin/social-recognition/milestone-badges/manual-assign', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                }
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Badge assigned successfully!');
                        $('#manualAssignmentModal').modal('hide');
                        location.reload();
                    } else {
                        alert('Error: ' + (data.message || 'Failed to assign badge'));
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error assigning badge');
                })
                .finally(() => {
                    submitBtn.textContent = originalText;
                    submitBtn.disabled = false;
                });
        });
    </script>
@endpush