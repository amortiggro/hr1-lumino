@extends('layouts.base')

@section('title', 'Applicant Portal - HR1 Recruitment System')
@section('description', 'Applicant Portal - HR1 Recruitment System')
@section('search_placeholder', 'Search jobs...')
@section('logo_link', '{{ route("applicant.dashboard") }}')

@section('user_dropdown_items')
    <a class="dropdown-item" href="{{ route('applicant.profile.show') }}">
        <i class="fe fe-user mr-2"></i>Profile Settings
    </a>
    <a class="dropdown-item" href="{{ route('applicant.settings.index') }}">
        <i class="fe fe-settings mr-2"></i>System Settings
    </a>
@endsection

@section('sidebar_content')
    <ul class="navbar-nav flex-fill w-100 mb-2">
        <li class="nav-item {{ request()->routeIs('applicant.dashboard') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('applicant.dashboard') }}">
                <i class="fe fe-home fe-16"></i>
                <span class="ml-3 item-text">Dashboard</span><span class="sr-only">(current)</span>
            </a>
        </li>
    </ul>

    <p class="text-muted nav-heading mt-4 mb-1">
        <span>Job Management</span>
    </p>
    <ul class="navbar-nav flex-fill w-100 mb-2">
        <li class="nav-item {{ request()->routeIs('applicant.jobs.*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('applicant.jobs.index') }}">
                <i class="fe fe-search fe-16"></i>
                <span class="ml-3 item-text">Browse Jobs</span>
            </a>
        </li>
        <li class="nav-item {{ request()->routeIs('applicant.applications.*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('applicant.applications.index') }}">
                <i class="fe fe-file-text fe-16"></i>
                <span class="ml-3 item-text">My Applications</span>
            </a>
        </li>
    </ul>

    <p class="text-muted nav-heading mt-4 mb-1">
        <span>Application Management</span>
    </p>
    <ul class="navbar-nav flex-fill w-100 mb-2">
        <li class="nav-item {{ request()->routeIs('applicant.screening.*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('applicant.screening.index') }}">
                <i class="fe fe-check-circle fe-16"></i>
                <span class="ml-3 item-text">Screening Results</span>
            </a>
        </li>
        <li class="nav-item {{ request()->routeIs('applicant.interviews.*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('applicant.interviews.index') }}">
                <i class="fe fe-calendar fe-16"></i>
                <span class="ml-3 item-text">Interview Schedule</span>
            </a>
        </li>
    </ul>

    <p class="text-muted nav-heading mt-4 mb-1">
        <span>Profile & Documents</span>
    </p>
    <ul class="navbar-nav flex-fill w-100 mb-2">
        <li class="nav-item {{ request()->routeIs('applicant.profile.*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('applicant.profile.show') }}">
                <i class="fe fe-user fe-16"></i>
                <span class="ml-3 item-text">My Profile</span>
            </a>
        </li>
        <li class="nav-item {{ request()->routeIs('applicant.documents.*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('applicant.documents.index') }}">
                <i class="fe fe-folder fe-16"></i>
                <span class="ml-3 item-text">Documents</span>
            </a>
        </li>
        <li class="nav-item {{ request()->routeIs('applicant.resume.*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('applicant.resume.index') }}">
                <i class="fe fe-file fe-16"></i>
                <span class="ml-3 item-text">Resume & CV</span>
            </a>
        </li>
    </ul>

    <p class="text-muted nav-heading mt-4 mb-1">
        <span>Onboarding & Training</span>
    </p>
    <ul class="navbar-nav flex-fill w-100 mb-2">
        <li class="nav-item {{ request()->routeIs('applicant.onboarding.*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('applicant.onboarding.index') }}">
                <i class="fe fe-log-in fe-16"></i>
                <span class="ml-3 item-text">Onboarding</span>
            </a>
        </li>
        <li class="nav-item {{ request()->routeIs('applicant.training.*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('applicant.training.index') }}">
                <i class="fe fe-book fe-16"></i>
                <span class="ml-3 item-text">Training</span>
            </a>
        </li>
        <li class="nav-item {{ request()->routeIs('applicant.orientation.*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('applicant.orientation.index') }}">
                <i class="fe fe-users fe-16"></i>
                <span class="ml-3 item-text">Orientation</span>
            </a>
        </li>
    </ul>

    <p class="text-muted nav-heading mt-4 mb-1" style="display: block !important; visibility: visible !important;">
        <span>Account</span>
    </p>
    <ul class="navbar-nav flex-fill w-100 mb-2" style="display: block !important;">
        <li class="nav-item {{ request()->routeIs('applicant.profile-settings.*') ? 'active' : '' }}"
            style="display: list-item !important;">
            <a class="nav-link" href="{{ route('applicant.profile-settings.index') }}"
                style="display: flex !important; visibility: visible !important;">
                <i class="fe fe-user mr-2"></i>
                <span class="ml-3 item-text">Profile Settings</span>
            </a>
        </li>
        <li class="nav-item {{ request()->routeIs('applicant.settings.*') ? 'active' : '' }}"
            style="display: list-item !important;">
            <a class="nav-link" href="{{ route('applicant.settings.index') }}"
                style="display: flex !important; visibility: visible !important;">
                <i class="fe fe-bell fe-16"></i>
                <span class="ml-3 item-text">Notifications</span>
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