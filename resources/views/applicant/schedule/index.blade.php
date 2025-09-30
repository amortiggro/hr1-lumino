@extends('layouts.applicant')

@section('title', 'Onboarding Schedule - Applicant Portal')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <h4 class="page-title">Onboarding Schedule</h4>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="header-title">Orientation & Training Schedule</h4>
                    <p class="text-muted mb-0">Your personalized onboarding timeline</p>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <div class="timeline">
                                <div class="timeline-item">
                                    <div class="timeline-marker bg-success">
                                        <i class="fe fe-check text-white"></i>
                                    </div>
                                    <div class="timeline-content">
                                        <h6 class="timeline-title">Day 1: Welcome & Orientation</h6>
                                        <p class="text-muted">Company overview, policies, and team introductions</p>
                                        <div class="timeline-meta">
                                            <span class="badge badge-success">Completed</span>
                                            <small class="text-muted ml-2">August 25, 2025</small>
                                        </div>
                                    </div>
                                </div>

                                <div class="timeline-item">
                                    <div class="timeline-marker bg-warning">
                                        <i class="fe fe-clock text-white"></i>
                                    </div>
                                    <div class="timeline-content">
                                        <h6 class="timeline-title">Day 2-3: System Training</h6>
                                        <p class="text-muted">HR systems, tools, and workflow training</p>
                                        <div class="timeline-meta">
                                            <span class="badge badge-warning">In Progress</span>
                                            <small class="text-muted ml-2">August 26-27, 2025</small>
                                        </div>
                                    </div>
                                </div>

                                <div class="timeline-item">
                                    <div class="timeline-marker bg-secondary">
                                        <i class="fe fe-calendar text-white"></i>
                                    </div>
                                    <div class="timeline-content">
                                        <h6 class="timeline-title">Day 4: Department Integration</h6>
                                        <p class="text-muted">Meet your team and understand department processes</p>
                                        <div class="timeline-meta">
                                            <span class="badge badge-secondary">Upcoming</span>
                                            <small class="text-muted ml-2">August 28, 2025</small>
                                        </div>
                                    </div>
                                </div>

                                <div class="timeline-item">
                                    <div class="timeline-marker bg-info">
                                        <i class="fe fe-users text-white"></i>
                                    </div>
                                    <div class="timeline-content">
                                        <h6 class="timeline-title">Day 5: Shadow & Practice</h6>
                                        <p class="text-muted">Shadow experienced team members and practice tasks</p>
                                        <div class="timeline-meta">
                                            <span class="badge badge-info">Scheduled</span>
                                            <small class="text-muted ml-2">August 29, 2025</small>
                                        </div>
                                    </div>
                                </div>

                                <div class="timeline-item">
                                    <div class="timeline-marker bg-primary">
                                        <i class="fe fe-award text-white"></i>
                                    </div>
                                    <div class="timeline-content">
                                        <h6 class="timeline-title">Week 2: Independent Work</h6>
                                        <p class="text-muted">Begin independent work with supervision</p>
                                        <div class="timeline-meta">
                                            <span class="badge badge-primary">Planned</span>
                                            <small class="text-muted ml-2">September 1-5, 2025</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h5 class="card-title">Quick Actions</h5>
                                    <div class="d-grid gap-2">
                                        <a href="#" class="btn btn-outline-primary btn-sm">
                                            <i class="fe fe-calendar mr-1"></i> View Full Calendar
                                        </a>
                                        <a href="#" class="btn btn-outline-success btn-sm">
                                            <i class="fe fe-download mr-1"></i> Download Schedule
                                        </a>
                                        <a href="#" class="btn btn-outline-info btn-sm">
                                            <i class="fe fe-mail mr-1"></i> Contact HR
                                        </a>
                                    </div>

                                    <hr>

                                    <h6>Today's Agenda</h6>
                                    <div class="list-group list-group-flush">
                                        <div class="list-group-item px-0">
                                            <div class="d-flex justify-content-between">
                                                <span>System Training</span>
                                                <small class="text-muted">9:00 AM</small>
                                            </div>
                                        </div>
                                        <div class="list-group-item px-0">
                                            <div class="d-flex justify-content-between">
                                                <span>Lunch Break</span>
                                                <small class="text-muted">12:00 PM</small>
                                            </div>
                                        </div>
                                        <div class="list-group-item px-0">
                                            <div class="d-flex justify-content-between">
                                                <span>Workflow Practice</span>
                                                <small class="text-muted">2:00 PM</small>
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

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="header-title">Training Modules</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="card border-success">
                                <div class="card-body text-center">
                                    <i class="fe fe-check-circle text-success" style="font-size: 3rem;"></i>
                                    <h6 class="mt-2">Company Policies</h6>
                                    <p class="text-muted small">Employee handbook and company guidelines</p>
                                    <span class="badge badge-success">100% Complete</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card border-warning">
                                <div class="card-body text-center">
                                    <i class="fe fe-clock text-warning" style="font-size: 3rem;"></i>
                                    <h6 class="mt-2">HR Systems</h6>
                                    <p class="text-muted small">Time tracking and HR portal training</p>
                                    <span class="badge badge-warning">60% Complete</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card border-secondary">
                                <div class="card-body text-center">
                                    <i class="fe fe-calendar text-secondary" style="font-size: 3rem;"></i>
                                    <h6 class="mt-2">Department Processes</h6>
                                    <p class="text-muted small">Workflow and standard operating procedures</p>
                                    <span class="badge badge-secondary">0% Complete</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('styles')
    <style>
        .timeline {
            position: relative;
            padding-left: 30px;
        }

        .timeline::before {
            content: '';
            position: absolute;
            left: 15px;
            top: 0;
            bottom: 0;
            width: 2px;
            background: #e9ecef;
        }

        .timeline-item {
            position: relative;
            margin-bottom: 30px;
        }

        .timeline-marker {
            position: absolute;
            left: -22px;
            top: 0;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .timeline-content {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            border-left: 4px solid #007bff;
        }

        .timeline-title {
            margin-bottom: 10px;
            color: #495057;
        }

        .timeline-meta {
            margin-top: 15px;
        }
    </style>
@endsection