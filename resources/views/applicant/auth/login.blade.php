@extends('layouts.auth')

@section('title', 'Login - HR1 Applicant Portal')

@section('content')
    <div class="text-center w-75 m-auto">
        <a href="{{ route('landing') }}">
            <span><img src="{{ asset('assets/images/logo-dark.png') }}" alt="" height="22"></span>
        </a>
        <p class="text-muted mb-4 mt-3">Enter your email address and password to access your account.</p>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('applicant.login.post') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="email" class="form-label">Email address</label>
            <input class="form-control" type="email" id="email" name="email" placeholder="Enter your email"
                value="{{ old('email') }}" required>
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <div class="input-group input-group-merge">
                <input type="password" id="password" name="password" class="form-control" placeholder="Enter your password"
                    required>
                <div class="input-group-text" data-password="false">
                    <span class="password-eye"></span>
                </div>
            </div>
        </div>

        <div class="mb-3 mb-0 text-center">
            <button class="btn btn-primary" type="submit"> Log In </button>
        </div>
    </form>

    <div class="text-center">
        <p class="text-muted">Don't have an account? <a href="{{ route('applicant.register') }}"
                class="text-primary ms-1"><b>Sign Up</b></a></p>
    </div>
@endsection