@extends('layouts.app')

@section('title', 'Dashboard - HR1 System')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Welcome to HR1 System</h4>
                </div>
                <div class="card-body">
                    @if(Auth::check())
                        <div class="alert alert-info">
                            <h5>Hello, {{ Auth::user()->name }}!</h5>
                            <p>Your role: <strong>{{ ucfirst(str_replace('_', ' ', Auth::user()->role)) }}</strong></p>
                        </div>
                        
                        <div class="row">
                            @if(Auth::user()->isAdmin())
                                <div class="col-md-6">
                                    <div class="card bg-primary text-white">
                                        <div class="card-body">
                                            <h5 class="card-title">Admin Portal</h5>
                                            <p class="card-text">Access administrative functions and system management.</p>
                                            <a href="{{ route('admin.dashboard') }}" class="btn btn-light">Go to Admin Portal</a>
                                        </div>
                                    </div>
                                </div>
                            @endif
                            
                            @if(Auth::user()->isHrStaff())
                                <div class="col-md-6">
                                    <div class="card bg-success text-white">
                                        <div class="card-body">
                                            <h5 class="card-title">HR Staff Portal</h5>
                                            <p class="card-text">Manage applicants, screening, and HR processes.</p>
                                            <a href="{{ route('hr-staff.dashboard') }}" class="btn btn-light">Go to HR Staff Portal</a>
                                        </div>
                                    </div>
                                </div>
                            @endif
                            
                            <div class="col-md-6">
                                <div class="card bg-info text-white">
                                    <div class="card-body">
                                        <h5 class="card-title">Public Jobs</h5>
                                        <p class="card-text">View available job positions and opportunities.</p>
                                        <a href="{{ route('home') }}" class="btn btn-light">View Jobs</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="text-center">
                            <h5>Please log in to access your portal</h5>
                            <a href="{{ route('login') }}" class="btn btn-primary">Login</a>
                            <a href="{{ route('register') }}" class="btn btn-secondary">Register</a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection


