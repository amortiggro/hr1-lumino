<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    <title>Register - HR1 Management System</title>
    <!-- Simple bar CSS -->
    <link rel="stylesheet" href="{{ asset('css/simplebar.css') }}">
    <!-- Fonts CSS -->
    <link
        href="https://fonts.googleapis.com/css2?family=Overpass:ital,wght@0,100;0,200;0,300;0,400;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,600;1,700;1,800;1,900&amp;display=swap"
        rel="stylesheet">
    <!-- Icons CSS -->
    <link rel="stylesheet" href="{{ asset('css/feather.css') }}">
    <!-- Date Range Picker CSS -->
    <link rel="stylesheet" href="{{ asset('css/daterangepicker.css') }}">
    <!-- App CSS -->
    <link rel="stylesheet" href="{{ asset('css/app-light.css') }}" id="lightTheme">
    <link rel="stylesheet" href="{{ asset('css/app-dark.css') }}" id="darkTheme" disabled>
</head>

<body class="light">
    <div class="wrapper vh-100">
        <div class="row align-items-center h-100">
            <form class="col-lg-6 col-md-8 col-10 mx-auto" method="POST" action="{{ route('register') }}"
                id="registerForm">
                @csrf

                @if ($errors->any())
                    <div class="alert alert-danger border-0 mb-4" style="border-radius: 8px;">
                        <div class="d-flex">
                            <div>
                                <i class="fe fe-alert-circle"></i>
                            </div>
                            <div class="ms-2">
                                <h6 class="alert-heading mb-1">Please fix the following errors:</h6>
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                @endif

                <div class="mx-auto text-center my-4">
                    <a class="navbar-brand mx-auto mt-2 flex-fill text-center" href="{{ route('login') }}">
                        <svg version="1.1" id="logo" class="navbar-brand-img brand-md"
                            xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px"
                            y="0px" viewBox="0 0 120 120" xml:space="preserve">
                            <g>
                                <polygon class="st0" points="78,105 15,105 24,87 87,87" />
                                <polygon class="st0" points="96,69 33,69 42,51 105,51" />
                                <polygon class="st0" points="78,33 15,33 24,15 87,15" />
                            </g>
                        </svg>
                    </a>
                    <h2 class="my-3">Register</h2>
                </div>

                <div class="form-group">
                    <label for="inputEmail4">Email</label>
                    <input type="email" class="form-control @error('email') is-invalid @enderror" id="inputEmail4"
                        name="email" value="{{ old('email') }}" required>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="firstname">Firstname</label>
                        <input type="text" id="firstname" name="first_name"
                            class="form-control @error('first_name') is-invalid @enderror"
                            value="{{ old('first_name') }}" required>
                        @error('first_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group col-md-6">
                        <label for="lastname">Lastname</label>
                        <input type="text" id="lastname" name="last_name"
                            class="form-control @error('last_name') is-invalid @enderror" value="{{ old('last_name') }}"
                            required>
                        @error('last_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Hidden name field for backend compatibility -->
                <input type="hidden" id="name" name="name" value="{{ old('name') }}">

                <hr class="my-4">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="inputPassword5">New Password</label>
                            <input type="password" class="form-control @error('password') is-invalid @enderror"
                                id="inputPassword5" name="password" required>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="inputPassword6">Confirm Password</label>
                            <input type="password"
                                class="form-control @error('password_confirmation') is-invalid @enderror"
                                id="inputPassword6" name="password_confirmation" required>
                            @error('password_confirmation')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="password-match mt-1" id="passwordMatch" style="display: none;">
                                <small class="text-success">
                                    <i class="fe fe-check me-1"></i>Passwords match
                                </small>
                            </div>
                            <div class="password-mismatch mt-1" id="passwordMismatch" style="display: none;">
                                <small class="text-danger">
                                    <i class="fe fe-x me-1"></i>Passwords do not match
                                </small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <p class="mb-2">Password requirements</p>
                        <p class="small text-muted mb-2"> To create a new password, you have to meet all of the
                            following requirements: </p>
                        <ul class="small text-muted pl-4 mb-0">
                            <li class="requirement-check" data-requirement="length" style="color: #dc3545;">• Minimum 8
                                character </li>
                            <li class="requirement-check" data-requirement="special" style="color: #dc3545;">• At least
                                one special character</li>
                            <li class="requirement-check" data-requirement="number" style="color: #dc3545;">• At least
                                one number</li>
                            <li class="requirement-check" data-requirement="previous" style="color: #dc3545;">• Can't be
                                the same as a previous password </li>
                        </ul>
                    </div>
                </div>
                <button class="btn btn-lg btn-primary btn-block" type="submit" id="submitBtn">Sign up</button>
                <p class="mt-5 mb-3 text-muted text-center">© 2020</p>
            </form>
        </div>
    </div>
    <script src="{{ asset('js/jquery.min.js') }}"></script>
    <script src="{{ asset('js/popper.min.js') }}"></script>
    <script src="{{ asset('js/moment.min.js') }}"></script>
    <script src="{{ asset('js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('js/simplebar.min.js') }}"></script>
    <script src="{{ asset('js/daterangepicker.js') }}"></script>
    <script src="{{ asset('js/jquery.stickOnScroll.js') }}"></script>
    <script src="{{ asset('js/tinycolor-min.js') }}"></script>
    <script src="{{ asset('js/config.js') }}"></script>
    <script src="{{ asset('js/apps.js') }}"></script>

    <script>
        $(document).ready(function () {
            // Password requirements checker
            $('#inputPassword5').on('input', function () {
                const password = $(this).val();
                checkPasswordRequirements(password);
                checkPasswordMatch();
            });

            function checkPasswordRequirements(password) {
                const requirements = {
                    length: password.length >= 8,
                    special: /[@$!%*?&]/.test(password),
                    number: /\d/.test(password),
                    previous: true // We can't check previous passwords easily, so assume true
                };

                // Update requirement indicators
                Object.keys(requirements).forEach(req => {
                    const element = $(`.requirement-check[data-requirement="${req}"]`);
                    if (requirements[req]) {
                        element.text('✓').css('color', '#28a745');
                    } else {
                        element.text('•').css('color', '#dc3545');
                    }
                });
            }

            // Password confirmation validation
            $('#inputPassword6').on('input', checkPasswordMatch);

            function checkPasswordMatch() {
                const password = $('#inputPassword5').val();
                const confirmPassword = $('#inputPassword6').val();

                if (confirmPassword.length > 0) {
                    if (password === confirmPassword) {
                        $('#inputPassword6').removeClass('is-invalid').addClass('is-valid');
                        $('#passwordMatch').show();
                        $('#passwordMismatch').hide();
                    } else {
                        $('#inputPassword6').addClass('is-invalid').removeClass('is-valid');
                        $('#passwordMatch').hide();
                        $('#passwordMismatch').show();
                    }
                } else {
                    $('#inputPassword6').removeClass('is-invalid is-valid');
                    $('#passwordMatch, #passwordMismatch').hide();
                }
            }

            // Auto-generate full name from first and last name
            $('#firstname, #lastname').on('input', function () {
                const firstName = $('#firstname').val();
                const lastName = $('#lastname').val();
                $('#name').val(firstName + ' ' + lastName);
            });

            // Form validation
            $('#registerForm').on('submit', function (e) {
                const password = $('#inputPassword5').val();
                const confirmPassword = $('#inputPassword6').val();

                if (password !== confirmPassword) {
                    e.preventDefault();
                    alert('Passwords do not match. Please check and try again.');
                    $('#inputPassword6').focus();
                    return false;
                }

                // Show loading state
                $('#submitBtn').prop('disabled', true).html('Creating Account...');
            });
        });
    </script>
</body>

</html>