@extends('layouts.auth')

@section('title', 'Register - HR1 Applicant Portal')

@section('styles')
    <style>
        /* Make form fields visible in light mode */
        .form-control {
            background-color: #fff !important;
            border: 1px solid #ced4da !important;
            color: #495057 !important;
        }
        
        .form-control:focus {
            background-color: #fff !important;
            border-color: #80bdff !important;
            color: #495057 !important;
            box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25) !important;
        }
        
        .form-control::placeholder {
            color: #6c757d !important;
        }
        
        /* Ensure labels are visible */
        label {
            color: #495057 !important;
            font-weight: 500 !important;
        }
        
        /* Make password requirements visible */
        .text-muted {
            color: #6c757d !important;
        }
        
        /* Style for requirement validation */
        .requirement.valid {
            color: #28a745 !important;
        }
        
        .requirement.invalid {
            color: #6c757d !important;
        }
    </style>
@endsection

@section('content')
    <div class="wrapper vh-100">
        <div class="row align-items-center h-100">
            <form class="col-lg-6 col-md-8 col-10 mx-auto" method="POST" action="{{ route('applicant.register.post') }}">
                @csrf
                <div class="mx-auto text-center my-4">
                    <a class="navbar-brand mx-auto mt-2 flex-fill text-center" href="{{ route('landing') }}">
                        <svg version="1.1" id="logo" class="navbar-brand-img brand-md" xmlns="http://www.w3.org/2000/svg"
                            xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="0 0 120 120"
                            xml:space="preserve">
                            <g>
                                <polygon class="st0" points="78,105 15,105 24,87 87,87 	" />
                                <polygon class="st0" points="96,69 33,69 42,51 105,51 	" />
                                <polygon class="st0" points="78,33 15,33 24,15 87,15 	" />
                            </g>
                        </svg>
                    </a>
                    <h2 class="my-3">Register</h2>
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

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email"
                        value="{{ old('email') }}" placeholder="Enter your email" required>
                    @error('email')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="firstname">Firstname</label>
                        <input type="text" id="firstname" name="firstname"
                            class="form-control @error('firstname') is-invalid @enderror" value="{{ old('firstname') }}" 
                            placeholder="Enter your first name" required>
                        @error('firstname')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group col-md-6">
                        <label for="lastname">Lastname</label>
                        <input type="text" id="lastname" name="lastname"
                            class="form-control @error('lastname') is-invalid @enderror" value="{{ old('lastname') }}" 
                            placeholder="Enter your last name" required>
                        @error('lastname')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Additional fields for applicant registration -->
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="phone">Phone Number</label>
                        <input type="tel" id="phone" name="phone"
                            class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone') }}" 
                            placeholder="Enter your phone number">
                        @error('phone')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group col-md-6">
                        <label for="address">Address</label>
                        <input type="text" id="address" name="address"
                            class="form-control @error('address') is-invalid @enderror" value="{{ old('address') }}" 
                            placeholder="Enter your address">
                        @error('address')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <hr class="my-4">

                <div class="row mb-4">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="password">New Password</label>
                            <input type="password" class="form-control @error('password') is-invalid @enderror"
                                id="password" name="password" placeholder="Create a password" required>
                            @error('password')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="password_confirmation">Confirm Password</label>
                            <input type="password" class="form-control @error('password_confirmation') is-invalid @enderror"
                                id="password_confirmation" name="password_confirmation" placeholder="Confirm your password" required>
                            @error('password_confirmation')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <p class="mb-2">Password requirements</p>
                        <p class="small text-muted mb-2">To create a new password, you have to meet all of the following
                            requirements:</p>
                        <ul class="small text-muted pl-4 mb-0" id="password-requirements">
                            <li class="requirement" data-requirement="length">Minimum 8 character</li>
                            <li class="requirement" data-requirement="special">At least one special character</li>
                            <li class="requirement" data-requirement="number">At least one number</li>
                            <li class="requirement" data-requirement="previous">Can't be the same as a previous password
                            </li>
                        </ul>
                    </div>
                </div>

                <button class="btn btn-lg btn-primary btn-block" type="submit">Sign up</button>
                <p class="mt-5 mb-3 text-muted text-center">© {{ date('Y') }}</p>
            </form>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        $(document).ready(function () {
            // Password requirements checker
            $('#password').on('input', function () {
                const password = $(this).val();
                checkPasswordRequirements(password);
            });

            function checkPasswordRequirements(password) {
                const requirements = {
                    length: password.length >= 8,
                    special: /[!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?]/.test(password),
                    number: /\d/.test(password),
                    previous: true // This would need backend validation in real implementation
                };

                Object.keys(requirements).forEach(req => {
                    const element = $(`.requirement[data-requirement="${req}"]`);
                    if (requirements[req]) {
                        element.removeClass('invalid').addClass('valid');
                    } else {
                        element.removeClass('valid').addClass('invalid');
                    }
                });
            }

            // Form validation
            $('form').on('submit', function (e) {
                const password = $('#password').val();
                const confirmPassword = $('#password_confirmation').val();

                if (password !== confirmPassword) {
                    e.preventDefault();
                    alert('Passwords do not match. Please check and try again.');
                    $('#password_confirmation').focus();
                    return false;
                }
            });

            // Auto-populate name field from firstname and lastname
            $('#firstname, #lastname').on('input', function () {
                const firstname = $('#firstname').val();
                const lastname = $('#lastname').val();

                // Create a hidden name field or update existing name value for backend
                if (!$('input[name="name"]').length) {
                    $('<input>').attr({
                        type: 'hidden',
                        name: 'name',
                        value: firstname + ' ' + lastname
                    }).appendTo('form');
                } else {
                    $('input[name="name"]').val(firstname + ' ' + lastname);
                }
            });

            // Phone number formatting
            $('#phone').on('input', function() {
                let value = $(this).val().replace(/\D/g, '');
                if (value.length >= 6) {
                    value = value.replace(/(\d{3})(\d{3})(\d+)/, '($1) $2-$3');
                } else if (value.length >= 3) {
                    value = value.replace(/(\d{3})(\d+)/, '($1) $2');
                }
                $(this).val(value);
            });
        });
    </script>
@endsection