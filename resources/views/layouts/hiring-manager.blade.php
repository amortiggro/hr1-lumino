@extends('layouts.base')

@section('title', 'Hiring Manager Portal - HR1 Recruitment System')
@section('description', 'Hiring Manager Portal - HR1 Recruitment System')
@section('search_placeholder', 'Search Hiring Manager tools...')
@section('logo_link', '{{ route("hiring-manager.dashboard") }}')

@section('user_dropdown_items')
    <a class="dropdown-item" href="{{ route('hiring-manager.profile-settings') }}">
        <i class="fe fe-user mr-2"></i>Profile Settings
    </a>
    <a class="dropdown-item" href="#" data-toggle="modal" data-target=".modal-notif">
        <i class="fe fe-bell mr-2"></i>Notifications
    </a>
@endsection

@section('sidebar_content')
    <ul class="navbar-nav flex-fill w-100 mb-2">
        <li class="nav-item {{ request()->routeIs('hiring-manager.dashboard') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('hiring-manager.dashboard') }}">
                <i class="fe fe-home fe-16"></i>
                <span class="ml-3 item-text">Dashboard</span><span class="sr-only">(current)</span>
            </a>
        </li>
    </ul>

    <p class="text-muted nav-heading mt-4 mb-1">
        <span>Hiring Manager</span>
    </p>
    <ul class="navbar-nav flex-fill w-100 mb-2">
        <li class="nav-item {{ request()->routeIs('hiring-manager.requisitions.*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('hiring-manager.requisitions.index') }}">
                <i class="fe fe-file-text fe-16"></i>
                <span class="ml-3 item-text">Job Requisitions</span>
            </a>
        </li>
        <li class="nav-item {{ request()->routeIs('hiring-manager.suggestions.*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('hiring-manager.suggestions.index') }}">
                <i class="fe fe-briefcase fe-16"></i>
                <span class="ml-3 item-text">Job Suggestions</span>
            </a>
        </li>
        <li class="nav-item {{ request()->routeIs('hiring-manager.reports.*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('hiring-manager.reports.index') }}">
                <i class="fe fe-user-check fe-16"></i>
                <span class="ml-3 item-text">Applicant Reports</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="#" data-toggle="modal" data-target=".modal-notif">
                <i class="fe fe-bell fe-16"></i>
                <span class="ml-3 item-text">Notifications</span>
            </a>
        </li>
    </ul>

    <p class="text-muted nav-heading mt-4 mb-1">
        <span>Account</span>
    </p>
    <ul class="navbar-nav flex-fill w-100 mb-2">
        <li class="nav-item">
            <a class="nav-link" href="{{ route('hiring-manager.profile-settings') }}">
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

