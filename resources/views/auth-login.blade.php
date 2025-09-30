@extends('layouts.auth')

@section('title', 'Login - HR1 Management System')

@section('content')
    <div class="row align-items-center h-100">
        <form class="col-lg-3 col-md-4 col-10 mx-auto text-center" method="POST" action="{{ route('login') }}"
            id="loginForm">
            @csrf
            <a class="navbar-brand mx-auto mt-2 flex-fill text-center" href="{{ route('landing') }}">
                <svg version="1.1" id="logo" class="navbar-brand-img brand-md" xmlns="http://www.w3.org/2000/svg"
                    xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="0 0 120 120" xml:space="preserve">
                    <g>
                        <polygon class="st0" points="78,105 15,105 24,87 87,87 	" />
                        <polygon class="st0" points="96,69 33,69 42,51 105,51 	" />
                        <polygon class="st0" points="78,33 15,33 24,15 87,15 	" />
                    </g>
                </svg>
            </a>
            <h1 class="h6 mb-3">Sign in to HR1</h1>
            <p class="text-muted mb-3"><small>Admin • HR Staff • Applicants</small></p>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <div class="form-group">
                <label for="inputEmail" class="sr-only">Email address</label>
                <input type="email" id="inputEmail" name="email"
                    class="form-control form-control-lg @error('email') is-invalid @enderror" placeholder="Email address"
                    value="{{ old('email') }}" required autofocus>
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="form-group">
                <label for="inputPassword" class="sr-only">Password</label>
                <input type="password" id="inputPassword" name="password"
                    class="form-control form-control-lg @error('password') is-invalid @enderror" placeholder="Password"
                    required>
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="checkbox mb-3">
                <label>
                    <input type="checkbox" name="remember" value="1"> Stay logged in </label>
            </div>
            <button class="btn btn-lg btn-primary btn-block" type="submit" id="loginBtn">
                <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                Let me in
            </button>

            <div class="text-center mt-3">
                <p class="mb-0">Don't have an account? <a href="{{ route('register') }}">Register here</a></p>
            </div>

            <p class="mt-5 mb-3 text-muted">© 2024</p>
        </form>
    </div>
@endsection

@section('scripts')
    <script>
        $(document).ready(function () {
            // Form submission
            $('#loginForm').on('submit', function (e) {
                // Show loading state
                const btn = $('#loginBtn');
                const spinner = btn.find('.spinner-border');
                btn.prop('disabled', true);
                spinner.removeClass('d-none');
                btn.find('span:not(.spinner-border)').text('Signing in...');
            });
        });
    </script>
@endsection