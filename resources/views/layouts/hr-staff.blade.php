@extends('layouts.base')

@section('title', 'HR Staff Portal - HR1 Recruitment System')
@section('description', 'HR Staff Portal - HR1 Recruitment System')
@section('search_placeholder', 'Search HR functions...')
@section('logo_link', '{{ route("hr-staff.dashboard") }}')

@section('user_dropdown_items')
    <a class="dropdown-item" href="{{ route('hr-staff.profile-settings') }}">
        <i class="fe fe-user mr-2"></i>Profile Settings
    </a>
@endsection

@section('sidebar_content')
    <ul class="navbar-nav flex-fill w-100 mb-2">
        <li class="nav-item {{ request()->routeIs('hr-staff.dashboard') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('hr-staff.dashboard') }}">
                <i class="fe fe-home fe-16"></i>
                <span class="ml-3 item-text">Dashboard</span><span class="sr-only">(current)</span>
            </a>
        </li>
    </ul>

    <p class="text-muted nav-heading mt-4 mb-1">
        <span>HR Staff Management</span>
    </p>
    <ul class="navbar-nav flex-fill w-100 mb-2">
        <li class="nav-item {{ request()->routeIs('hr-staff.application-intake.*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('hr-staff.application-intake.index') }}">
                <i class="fe fe-users fe-16"></i>
                <span class="ml-3 item-text">Application Intake</span>
            </a>
        </li>
        <li class="nav-item {{ request()->routeIs('hr-staff.screening.*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('hr-staff.screening.index') }}">
                <i class="fe fe-check-circle fe-16"></i>
                <span class="ml-3 item-text">Screening & Review</span>
            </a>
        </li>
        <li class="nav-item {{ request()->routeIs('hr-staff.interview-support.*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('hr-staff.interview-support.index') }}">
                <i class="fe fe-calendar fe-16"></i>
                <span class="ml-3 item-text">Interview Support</span>
            </a>
        </li>
        <li class="nav-item {{ request()->routeIs('hr-staff.candidate-profiles.*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('hr-staff.candidate-profiles.index') }}">
                <i class="fe fe-user-check fe-16"></i>
                <span class="ml-3 item-text">Candidate Profiles</span>
            </a>
        </li>
        <li class="nav-item {{ request()->routeIs('hr-staff.pre-boarding-assistance.*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('hr-staff.pre-boarding-assistance.index') }}">
                <i class="fe fe-clipboard fe-16"></i>
                <span class="ml-3 item-text">Pre-Boarding Assistance</span>
            </a>
        </li>
        <li class="nav-item {{ request()->routeIs('hr-staff.orientation-tracking.*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('hr-staff.orientation-tracking.index') }}">
                <i class="fe fe-book fe-16"></i>
                <span class="ml-3 item-text">Orientation Tracking</span>
            </a>
        </li>
        <li class="nav-item {{ request()->routeIs('hr-staff.job-requisition.*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('hr-staff.job-requisition.index') }}">
                <i class="fe fe-briefcase fe-16"></i>
                <span class="ml-3 item-text">Job Requisition</span>
            </a>
        </li>
    </ul>

    <p class="text-muted nav-heading mt-4 mb-1">
        <span>Account</span>
    </p>
    <ul class="navbar-nav flex-fill w-100 mb-2">
        <li class="nav-item">
            <a class="nav-link" href="{{ route('hr-staff.profile-settings') }}">
                <i class="fe fe-user fe-16"></i>
                <span class="ml-3 item-text">Profile Settings</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="#" id="sidebarLogoutBtn">
                <i class="fe fe-log-out fe-16"></i>
                <span class="ml-3 item-text">Logout</span>
            </a>
        </li>
    </ul>
@endsection