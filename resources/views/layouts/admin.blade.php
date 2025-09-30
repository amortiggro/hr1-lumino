@extends('layouts.base')

@section('title', 'Admin Portal - HR1 Recruitment System')
@section('description', 'HR Management System - Admin Portal')
@section('search_placeholder', 'Search admin functions...')
@section('logo_link', '{{ route("admin.dashboard") }}')

@section('user_dropdown_items')
    <a class="dropdown-item" href="{{ route('admin.profile-settings') }}">
        <i class="fe fe-user mr-2"></i>Profile Settings
    </a>
    <a class="dropdown-item" href="{{ route('admin.settings.index') }}">
        <i class="fe fe-settings mr-2"></i>System Settings
    </a>
@endsection

@section('sidebar_content')
    <ul class="navbar-nav flex-fill w-100 mb-2">
        <li class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('admin.dashboard') }}">
                <i class="fe fe-home fe-16"></i>
                <span class="ml-3 item-text">Dashboard</span><span class="sr-only">(current)</span>
            </a>
        </li>
    </ul>

    <p class="text-muted nav-heading mt-4 mb-1">
        <span>HR Management</span>
    </p>
    <ul class="navbar-nav flex-fill w-100 mb-2">
        <li class="nav-item dropdown">
            <a href="#applicant-management" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle nav-link">
                <i class="fe fe-user-plus fe-16"></i>
                <span class="ml-3 item-text">Applicant Management</span>
            </a>
            <ul class="collapse list-unstyled pl-4 w-100" id="applicant-management">
                <li class="nav-item">
                    <a class="nav-link pl-0" href="{{ route('admin.application-intake.index') }}"><span
                            class="ml-3 item-text">Application Intake</span></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link pl-0" href="{{ route('admin.candidate-profiles.index') }}"><span
                            class="ml-3 item-text">Candidate Profiles</span></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link pl-0" href="{{ route('admin.screening.index') }}"><span
                            class="ml-3 item-text">Screening</span></a>
                </li>
            </ul>
        </li>
    </ul>
    <ul class="navbar-nav flex-fill w-100 mb-2">
        <li class="nav-item dropdown">
            <a href="#recruitment-management" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle nav-link">
                <i class="fe fe-briefcase fe-16"></i>
                <span class="ml-3 item-text">Recruitment Management</span>
            </a>
            <ul class="collapse list-unstyled pl-4 w-100" id="recruitment-management">
                <li class="nav-item">
                    <a class="nav-link pl-0" href="{{ route('admin.job-requisitions.index') }}"><span
                            class="ml-3 item-text">Job Requisition & Posting</span></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link pl-0" href="{{ route('admin.interviews.index') }}"><span
                            class="ml-3 item-text">Interview Management & Scheduling</span></a>
                </li>
                <li class="nav-item {{ request()->routeIs('admin.job-suggestions.*') ? 'active' : '' }}">
                    <a class="nav-link pl-0" href="{{ route('admin.job-suggestions.index') }}"><span
                            class="ml-3 item-text">HM Job Suggestions</span></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link pl-0" href="{{ route('admin.hiring-decisions.index') }}">
                        <span class="ml-3 item-text">Hiring Decision (Approval)</span>
                    </a>
                </li>
            </ul>
        </li>
    </ul>
    <ul class="navbar-nav flex-fill w-100 mb-2">
        <li class="nav-item dropdown">
            <a href="#new-hire-onboarding" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle nav-link">
                <i class="fe fe-log-in fe-16"></i>
                <span class="ml-3 item-text">New Hire Onboarding</span>
            </a>
            <ul class="collapse list-unstyled pl-4 w-100" id="new-hire-onboarding">
                <li class="nav-item">
                    <a class="nav-link pl-0" href="{{ route('admin.pre-boarding.index') }}"><span
                            class="ml-3 item-text">Pre-boarding Task (Verification)</span></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link pl-0" href="{{ route('admin.orientation.index') }}"><span
                            class="ml-3 item-text">Orientation & Training Tracking</span></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link pl-0" href="{{ route('admin.onboarding-scheduler.index') }}"><span
                            class="ml-3 item-text">AI-Based Onboarding Scheduler</span></a>
                </li>
            </ul>
        </li>
    </ul>
    <ul class="navbar-nav flex-fill w-100 mb-2">
        <li class="nav-item dropdown">
            <a href="#performance-management" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle nav-link">
                <i class="fe fe-trending-up fe-16"></i>
                <span class="ml-3 item-text">Performance Management</span>
            </a>
            <ul class="collapse list-unstyled pl-4 w-100" id="performance-management">
                <li class="nav-item">
                    <a class="nav-link pl-0" href="{{ route('admin.probation-goals.index') }}"><span
                            class="ml-3 item-text">Probation Goal Settings</span></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link pl-0" href="{{ route('admin.performance-monitoring.index') }}"><span
                            class="ml-3 item-text">Early Performance Monitoring</span></a>
                </li>
            </ul>
        </li>
    </ul>
    <ul class="navbar-nav flex-fill w-100 mb-2">
        <li class="nav-item dropdown">
            <a href="#social-recognition" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle nav-link">
                <i class="fe fe-award fe-16"></i>
                <span class="ml-3 item-text">Social Recognition</span>
            </a>
            <ul class="collapse list-unstyled pl-4 w-100" id="social-recognition">
                <li class="nav-item">
                    <a class="nav-link pl-0" href="{{ route('admin.social-recognition.milestone-badges.index') }}"><span
                            class="ml-3 item-text">Milestone Badges</span></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link pl-0" href="{{ route('admin.social-recognition.peer-recognition.index') }}"><span
                            class="ml-3 item-text">Peer Recognition</span></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link pl-0" href="{{ route('admin.social-recognition.analytics.index') }}"><span
                            class="ml-3 item-text">Analytics</span></a>
                </li>
            </ul>
        </li>
    </ul>
    <p class="text-muted nav-heading mt-4 mb-1" style="display: block !important; visibility: visible !important;">
        <span>Account</span>
    </p>
    <ul class="navbar-nav flex-fill w-100 mb-2" style="display: block !important;">
        <li class="nav-item" style="display: list-item !important;">
            <a class="nav-link" href="{{ route('admin.settings.index') }}"
                style="display: flex !important; visibility: visible !important;">
                <i class="fe fe-settings fe-16"></i>
                <span class="ml-3 item-text">System Settings</span>
            </a>
        </li>
        <li class="nav-item" style="display: list-item !important;">
            <a class="nav-link" href="{{ route('admin.profile-settings') }}"
                style="display: flex !important; visibility: visible !important;">
                <i class="fe fe-user fe-16"></i>
                <span class="ml-3 item-text">Profile Settings</span>
            </a>
        </li>
        <li class="nav-item" style="display: list-item !important;">
            <a class="nav-link" href="#" id="sidebarLogoutBtn"
                style="display: flex !important; visibility: visible !important;">
                <i class="fe fe-log-out fe-16"></i>
                <span class="ml-3 item-text">Logout</span>
            </a>
        </li>
    </ul>
@endsection