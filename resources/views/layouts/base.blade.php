<!doctype html>
<html lang="en">

@php
    use Illuminate\Support\Facades\Storage;
@endphp

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="@yield('description', 'HR1 Recruitment System')">
    <meta name="author" content="HR1 Team">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    <title>@yield('title', 'HR1 Recruitment System')</title>

    <!-- Simple bar CSS -->
    <link rel="stylesheet" href="{{ asset('css/simplebar.css') }}">
    <!-- Fonts CSS -->
    <link
        href="https://fonts.googleapis.com/css2?family=Overpass:ital,wght@0,100;0,200;0,300;0,400;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,600;1,700;1,800;1,900&amp;display=swap"
        rel="stylesheet">
    <!-- Icons CSS -->
    <link rel="stylesheet" href="{{ asset('css/feather.css') }}">
    <link rel="stylesheet" href="{{ asset('css/select2.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dropzone.css') }}">
    <link rel="stylesheet" href="{{ asset('css/uppy.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/jquery.steps.css') }}">
    <link rel="stylesheet" href="{{ asset('css/jquery.timepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('css/quill.snow.css') }}">
    <!-- Date Range Picker CSS -->
    <link rel="stylesheet" href="{{ asset('css/daterangepicker.css') }}">
    <!-- FullCalendar CSS -->
    <link rel="stylesheet" href="{{ asset('css/fullcalendar.css') }}">
    <!-- App CSS -->
    <link rel="stylesheet" href="{{ asset('css/app-light.css') }}" id="lightTheme">
    <link rel="stylesheet" href="{{ asset('css/app-dark.css') }}" id="darkTheme" disabled>

    <!-- Unified Styles -->
    <style>
        /* Essential fixes only - no !important overrides */
        body {
            transition: none;
        }

        * {
            transition: none;
        }

        /* Fix text wrapping alignment in navigation */
        .nav-link .item-text {
            display: inline-block;
            word-wrap: break-word;
            white-space: normal;
            line-height: 1.2;
        }

        /* Ensure sub-menu items align properly with wrapped text */
        .collapse .nav-link .item-text {
            margin-left: 1rem;
        }

        /* Fix main menu text wrapping */
        .dropdown-toggle .item-text {
            text-indent: 0;
            padding-left: 0;
        }

        /* Custom Checkbox Styling for tinydash theme */
        .form-check-input {
            width: 18px;
            height: 18px;
            margin-top: 0;
            background-color: #2c3e50;
            border: 2px solid #34495e;
            border-radius: 4px;
            position: relative;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .form-check-input:checked {
            background-color: #3498db;
            border-color: #3498db;
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 20 20'%3e%3cpath fill='none' stroke='%23fff' stroke-linecap='round' stroke-linejoin='round' stroke-width='3' d='m6 10 3 3 6-6'/%3e%3c/svg%3e");
            background-size: 12px;
            background-position: center;
            background-repeat: no-repeat;
        }

        .form-check-input:focus {
            box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.25);
            border-color: #3498db;
        }

        .form-check-input:hover:not(:checked) {
            border-color: #5dade2;
            background-color: #34495e;
        }

        .form-check-label {
            cursor: pointer;
            font-weight: 500;
            color: #ecf0f1;
            margin-left: 8px;
        }

        /* Dark theme specific checkbox adjustments */
        .form-check-input {
            filter: brightness(1.1);
        }

        .form-check-input:checked {
            filter: brightness(1.2);
        }

        /* Ensure logout buttons are clickable and modal styling */
        #sidebarLogoutBtn,
        #logoutBtn {
            cursor: pointer;
            pointer-events: auto;
            z-index: 1000;
            position: relative;
        }

        #sidebarLogoutBtn:hover,
        #logoutBtn:hover {
            background-color: rgba(0, 0, 0, 0.1);
        }

        /* Ensure dropdown items are clickable */
        .dropdown-item {
            cursor: pointer;
            pointer-events: auto;
        }

        /* Ensure nav links are clickable */
        .nav-link {
            cursor: pointer;
            pointer-events: auto;
        }

        /* Fix sidebar navigation clickability */
        .sidebar-left a {
            pointer-events: auto;
            cursor: pointer;
        }

        /* Ensure Account section is always visible */
        .nav-heading {
            display: block !important;
            visibility: visible !important;
        }

        /* Ensure settings links are visible */
        .navbar-nav .nav-item .nav-link {
            display: flex !important;
            align-items: center;
            visibility: visible !important;
        }

        /* Force sidebar to be visible on larger screens */
        @media (min-width: 992px) {
            .sidebar-left {
                display: block !important;
            }
        }

        /* Force Account section visibility */
        .sidebar-left .nav-heading:last-of-type,
        .sidebar-left .navbar-nav:last-of-type {
            display: block !important;
            visibility: visible !important;
            opacity: 1 !important;
        }

        /* Make sure nav items in Account section are visible */
        .sidebar-left .navbar-nav:last-of-type .nav-item {
            display: list-item !important;
            visibility: visible !important;
        }

        .sidebar-left .navbar-nav:last-of-type .nav-item .nav-link {
            display: flex !important;
            visibility: visible !important;
            color: inherit !important;
        }

        /* Card spacing improvements */
        .card {
            margin-bottom: 1.5rem !important;
        }

        /* Add spacing between cards in the same row */
        .row .col-md-3 .card,
        .row .col-md-6 .card,
        .row .col-lg-4 .card,
        .row .col-lg-6 .card,
        .row .col-lg-8 .card {
            margin-bottom: 1.5rem !important;
        }

        /* Ensure proper spacing for nested cards */
        .card .card {
            margin-bottom: 1rem !important;
        }

        /* Add spacing between different sections */
        .row+.row {
            margin-top: 1rem;
        }

        /* Improve spacing for statistics cards */
        .row .col-md-3:not(:last-child) .card,
        .row .col-md-6:not(:last-child) .card,
        .row .col-lg-4:not(:last-child) .card,
        .row .col-lg-6:not(:last-child) .card,
        .row .col-lg-8:not(:last-child) .card {
            margin-right: 0.75rem;
        }

        /* Responsive spacing adjustments */
        @media (max-width: 768px) {
            .card {
                margin-bottom: 1rem !important;
            }

            .row .col-md-3 .card,
            .row .col-md-6 .card,
            .row .col-lg-4 .card,
            .row .col-lg-6 .card,
            .row .col-lg-8 .card {
                margin-bottom: 1rem !important;
            }
        }

        /* Enhanced modal styling with animations */
        #logoutModal {
            z-index: 9999;
        }

        #logoutModal.show {
            display: block;
        }

        /* Ensure header avatar is a perfect circle */
        #headerProfilePic {
            width: 36px;
            height: 36px;
            border-radius: 50% !important;
            object-fit: cover;
        }
    </style>

    @yield('styles')
    @stack('styles')

</head>

<body class="vertical light">
    <div class="wrapper">
        <!-- Top Navigation -->
        <nav class="topnav navbar navbar-light">
            <button type="button" class="navbar-toggler text-muted mt-2 p-0 mr-3 collapseSidebar">
                <i class="fe fe-menu navbar-toggler-icon"></i>
            </button>
            <form class="form-inline mr-auto searchform text-muted">
                <input class="form-control mr-sm-2 bg-transparent border-0 pl-4 text-muted" type="search"
                    placeholder="@yield('search_placeholder', 'Type something...')" aria-label="Search">
            </form>
            <ul class="nav">
                <li class="nav-item">
                    <a class="nav-link text-muted my-2" href="#" id="modeSwitcher" data-mode="light">
                        <i class="fe fe-sun fe-16"></i>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-muted my-2" href="#" data-toggle="modal" data-target=".modal-shortcut">
                        <span class="fe fe-grid-3 fe-16"></span>
                    </a>
                </li>
                <li class="nav-item nav-notif">
                    <a class="nav-link text-muted my-2" href="#" data-toggle="modal" data-target=".modal-notif">
                        <span class="fe fe-bell fe-16"></span>
                        <span class="dot dot-md bg-success"></span>
                    </a>
                </li>
                @php
                    $currentUser = \Illuminate\Support\Facades\Auth::user() ?: \Illuminate\Support\Facades\Auth::guard('applicant')->user();
                @endphp
                @if($currentUser)
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle text-muted pr-0" href="#" id="navbarDropdownMenuLink"
                            role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <span class="avatar avatar-sm mt-2">
                                <img src="{{ $currentUser->profile_picture ? Storage::url($currentUser->profile_picture) : asset('assets/avatars/face-1.jpg') }}"
                                    alt="..." class="avatar-img rounded-circle" id="headerProfilePic">
                            </span>
                        </a>
                        <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdownMenuLink">
                            @yield('user_dropdown_items')
                            <div class="dropdown-divider"></div>
                            <button type="button" class="dropdown-item" id="logoutBtn">
                                <i class="fe fe-log-out mr-2"></i>Logout
                            </button>
                        </div>
                    </li>
                @else
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('login') }}">Login</a>
                    </li>
                @endif
            </ul>
        </nav>

        <!-- Sidebar -->
        <aside class="sidebar-left border-right bg-white shadow" id="leftSidebar" data-simplebar>
            <a href="#" class="btn collapseSidebar toggle-btn d-lg-none text-muted ml-2 mt-3" data-toggle="toggle">
                <i class="fe fe-x"><span class="sr-only"></span></i>
            </a>
            <nav class="vertnav navbar navbar-light">
                <!-- Logo -->
                <div class="w-100 mb-4 d-flex">
                    <a class="navbar-brand mx-auto mt-2 flex-fill text-center" href="@yield('logo_link', '#')">
                        <svg version="1.1" id="logo" class="navbar-brand-img brand-sm"
                            xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px"
                            y="0px" viewBox="0 0 120 120" xml:space="preserve">
                            <g>
                                <polygon class="st0" points="78,105 15,105 24,87 87,87 	" />
                                <polygon class="st0" points="96,69 33,69 42,51 105,51 	" />
                                <polygon class="st0" points="78,33 15,33 24,15 87,15 	" />
                            </g>
                        </svg>
                    </a>
                </div>

                <!-- Navigation Content -->
                @yield('sidebar_content')
            </nav>
        </aside>

        <!-- Main Content -->
        <main role="main" class="main-content">
            <div class="container-fluid">
                @yield('content')
            </div> <!-- .container-fluid -->

            <!-- Modals -->
            @yield('modals')
        </main> <!-- main -->
    </div> <!-- .wrapper -->

    <!-- Scripts -->
    <script src="{{ asset('js/jquery.min.js') }}"></script>
    <script src="{{ asset('js/popper.min.js') }}"></script>
    <script src="{{ asset('js/moment.min.js') }}"></script>
    <script src="{{ asset('js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('js/simplebar.min.js') }}"></script>
    <script src="{{ asset('js/daterangepicker.js') }}"></script>
    <script src="{{ asset('js/jquery.stickOnScroll.js') }}"></script>
    <script src="{{ asset('js/tinycolor-min.js') }}"></script>
    <script src="{{ asset('js/config.js') }}"></script>
    <script src="{{ asset('js/d3.min.js') }}"></script>
    <script src="{{ asset('js/topojson.min.js') }}"></script>
    <script src="{{ asset('js/datamaps.all.min.js') }}"></script>
    <script src="{{ asset('js/datamaps-zoomto.js') }}"></script>
    <script src="{{ asset('js/datamaps.custom.js') }}"></script>
    <script src="{{ asset('js/Chart.min.js') }}"></script>
    <script src="{{ asset('js/gauge.min.js') }}"></script>
    <script src="{{ asset('js/jquery.sparkline.min.js') }}"></script>
    <script src="{{ asset('js/apexcharts.min.js') }}"></script>
    <script src="{{ asset('js/apexcharts.custom.js') }}"></script>
    <script src="{{ asset('js/jquery.mask.min.js') }}"></script>
    <script src="{{ asset('js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('js/select2.min.js') }}"></script>
    <script src="{{ asset('js/jquery.steps.min.js') }}"></script>
    <script src="{{ asset('js/jquery.validate.min.js') }}"></script>
    <script src="{{ asset('js/jquery.timepicker.js') }}"></script>
    <script src="{{ asset('js/dropzone.min.js') }}"></script>
    <script src="{{ asset('js/uppy.min.js') }}"></script>
    <script src="{{ asset('js/quill.min.js') }}"></script>
    <script src="{{ asset('js/fullcalendar.js') }}"></script>
    <script src="{{ asset('js/fullcalendar.custom.js') }}"></script>
    <script src="{{ asset('js/apps.js') }}"></script>

    <!-- Unified JavaScript -->
    <script>
        $(document).ready(function () {
            console.log('Unified layout script loaded');

            // Remove any existing event handlers first
            $('#logoutBtn').off('click');
            $('#sidebarLogoutBtn').off('click');
            $('[data-target="#logoutModal"]').off('click');

            // Handle logout modal with debugging
            $('#logoutBtn').on('click', function (e) {
                console.log('Logout button clicked');
                e.preventDefault();
                e.stopPropagation();
                e.stopImmediatePropagation();

                // Prevent dropdown from closing
                e.stopPropagation();

                // Close the dropdown manually first
                $('.dropdown-menu').removeClass('show');
                $('.dropdown-toggle').attr('aria-expanded', 'false');

                // Small delay to ensure dropdown is closed before showing modal
                setTimeout(function () {
                    try {
                        $('#logoutModal').modal('show');
                        console.log('Modal show called');
                    } catch (error) {
                        console.error('Modal error:', error);
                        // Fallback to confirm dialog
                        if (confirm('Are you sure you want to logout?')) {
                            // Create and submit logout form
                            var form = document.createElement('form');
                            form.method = 'POST';
                            form.action = '{{ route("logout") }}';

                            var csrfToken = document.createElement('input');
                            csrfToken.type = 'hidden';
                            csrfToken.name = '_token';
                            csrfToken.value = '{{ csrf_token() }}';

                            form.appendChild(csrfToken);
                            document.body.appendChild(form);
                            form.submit();
                        }
                    }
                }, 100);

                return false;
            });

            // Handle sidebar logout button
            $('#sidebarLogoutBtn').on('click', function (e) {
                console.log('Sidebar logout button clicked');
                e.preventDefault();
                e.stopPropagation();
                e.stopImmediatePropagation();

                // Show logout confirmation modal
                $('#logoutModal').modal('show');
                return false;
            });

            // Alternative handler using data attributes
            $('[data-target="#logoutModal"]').on('click', function (e) {
                console.log('Data target clicked');
                e.preventDefault();
                e.stopPropagation();
                e.stopImmediatePropagation();
                $('#logoutModal').modal('show');
                return false;
            });

            // Fix dropdown functionality for Bootstrap collapse
            $('.dropdown-toggle[data-toggle="collapse"]').on('click', function (e) {
                e.preventDefault();
                e.stopPropagation();

                var $this = $(this);
                var targetId = $this.attr('href');
                var $target = $(targetId);

                // Close other dropdowns
                $('.collapse').not($target).collapse('hide');

                // Toggle current dropdown
                $target.collapse('toggle');

                // Update aria-expanded
                var isExpanded = $target.hasClass('show');
                $this.attr('aria-expanded', isExpanded);
            });

            // Handle regular navigation links (not dropdowns)
            $('.sidebar-left a:not(.dropdown-toggle)').on('click', function (e) {
                var href = $(this).attr('href');
                if (href && href !== '#' && !$(this).hasClass('dropdown-toggle')) {
                    window.location.href = href;
                }
            });

            // Close dropdowns when clicking outside
            $(document).on('click', function (e) {
                if (!$(e.target).closest('.nav-item.dropdown').length) {
                    $('.collapse').collapse('hide');
                    $('.dropdown-toggle').attr('aria-expanded', 'false');
                }
            });

            // Make header icons clickable
            $('.topnav .nav-link:not(.dropdown-toggle)').on('click', function (e) {
                e.preventDefault();
                e.stopPropagation();

                // Handle notification bell
                if ($(this).find('.fe-bell').length) {
                    $('.modal-notif').modal('show');
                }

                // Handle grid icon
                if ($(this).find('.fe-grid-3').length) {
                    $('.modal-shortcut').modal('show');
                }

                // Handle sun icon
                if ($(this).find('.fe-sun').length) {
                    // Toggle theme
                    var currentMode = $(this).data('mode');
                    var newMode = currentMode === 'light' ? 'dark' : 'light';
                    $(this).data('mode', newMode);
                    // Add your theme toggle logic here
                }
            });

            // Handle logout form submission with loading animation
            $('#logoutModal form').on('submit', function (e) {
                // Show loading animation on logout button
                $('#logoutSubmitBtn').addClass('btn-loading');
                $('#logoutSubmitBtn').prop('disabled', true);

                // Disable cancel button during logout
                $('.btn-secondary[data-dismiss="modal"]').prop('disabled', true);

                // Optional: Add a small delay to show the loading animation
                setTimeout(function () {
                    // The form will submit naturally after this
                }, 800);
            });

            // Sidebar toggle functionality
            $('.collapseSidebar').on('click', function () {
                $('.sidebar-left').toggleClass('collapsed');
            });

            // Mode switcher
            $('#modeSwitcher').on('click', function () {
                const currentMode = $(this).data('mode');
                const newMode = currentMode === 'light' ? 'dark' : 'light';

                $(this).data('mode', newMode);

                if (newMode === 'dark') {
                    $('#lightTheme').prop('disabled', true);
                    $('#darkTheme').prop('disabled', false);
                    $(this).find('i').removeClass('fe-sun').addClass('fe-moon');
                } else {
                    $('#lightTheme').prop('disabled', false);
                    $('#darkTheme').prop('disabled', true);
                    $(this).find('i').removeClass('fe-moon').addClass('fe-sun');
                }
            });

            // Initialize feather icons
            if (typeof feather !== 'undefined') {
                feather.replace();
            }
        });
    </script>

    <!-- Logout Confirmation Modal -->
    <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="logoutModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="logoutModalLabel">
                        <i class="fe fe-log-out mr-2 text-danger"></i>Confirm Logout
                    </h5>
                    <button type="button" class="close text-light" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="text-center">
                        <div class="mb-3">
                            <i class="fe fe-log-out text-danger" style="font-size: 3rem;"></i>
                        </div>
                        <h6 class="mb-2">Are you sure you want to logout?</h6>
                        <p class="text-muted mb-0">You will need to login again to access your account.</p>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        <i class="fe fe-x mr-1"></i>Cancel
                    </button>
                    <form method="POST" action="{{ route('logout') }}" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-danger" id="logoutSubmitBtn">
                            <i class="fe fe-log-out mr-1"></i>Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Notification Modal -->
    <div class="modal fade modal-notif modal-slide" tabindex="-1" role="dialog" aria-labelledby="defaultModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-sm" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="defaultModalLabel">Notifications</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="list-group list-group-flush my-n3">
                        <div class="list-group-item bg-transparent">
                            <div class="row align-items-center">
                                <div class="col-auto">
                                    <span class="fe fe-box fe-24"></span>
                                </div>
                                <div class="col">
                                    <small><strong>Package has uploaded successfull</strong></small>
                                    <div class="my-0 text-muted small">Package is zipped and uploaded</div>
                                    <small class="badge badge-pill badge-light text-muted">1m ago</small>
                                </div>
                            </div>
                        </div>
                        <div class="list-group-item bg-transparent">
                            <div class="row align-items-center">
                                <div class="col-auto">
                                    <span class="fe fe-download fe-24"></span>
                                </div>
                                <div class="col">
                                    <small><strong>Widgets are updated successfull</strong></small>
                                    <div class="my-0 text-muted small">Just create new layout Index, form, table</div>
                                    <small class="badge badge-pill badge-light text-muted">2m ago</small>
                                </div>
                            </div>
                        </div>
                        <div class="list-group-item bg-transparent">
                            <div class="row align-items-center">
                                <div class="col-auto">
                                    <span class="fe fe-inbox fe-24"></span>
                                </div>
                                <div class="col">
                                    <small><strong>Notifications have been sent</strong></small>
                                    <div class="my-0 text-muted small">Fusce dapibus, tellus ac cursus commodo</div>
                                    <small class="badge badge-pill badge-light text-muted">30m ago</small>
                                </div>
                            </div>
                        </div>
                        <div class="list-group-item bg-transparent">
                            <div class="row align-items-center">
                                <div class="col-auto">
                                    <span class="fe fe-link fe-24"></span>
                                </div>
                                <div class="col">
                                    <small><strong>Link was attached to menu</strong></small>
                                    <div class="my-0 text-muted small">New layout has been attached to the menu</div>
                                    <small class="badge badge-pill badge-light text-muted">1h ago</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-block" data-dismiss="modal">Clear All</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Shortcut Modal -->
    <div class="modal fade modal-shortcut modal-slide" tabindex="-1" role="dialog" aria-labelledby="defaultModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="defaultModalLabel">Shortcuts</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body px-5">
                    <div class="row align-items-center">
                        <div class="col-6 text-center">
                            <div class="squircle bg-success justify-content-center">
                                <i class="fe fe-cpu fe-32 align-self-center text-white"></i>
                            </div>
                            <p>Control area</p>
                        </div>
                        <div class="col-6 text-center">
                            <div class="squircle bg-primary justify-content-center">
                                <i class="fe fe-activity fe-32 align-self-center text-white"></i>
                            </div>
                            <p>Activity</p>
                        </div>
                    </div>
                    <div class="row align-items-center">
                        <div class="col-6 text-center">
                            <div class="squircle bg-primary justify-content-center">
                                <i class="fe fe-droplet fe-32 align-self-center text-white"></i>
                            </div>
                            <p>Droplet</p>
                        </div>
                        <div class="col-6 text-center">
                            <div class="squircle bg-primary justify-content-center">
                                <i class="fe fe-upload-cloud fe-32 align-self-center text-white"></i>
                            </div>
                            <p>Upload</p>
                        </div>
                    </div>
                    <div class="row align-items-center">
                        <div class="col-6 text-center">
                            <div class="squircle bg-primary justify-content-center">
                                <i class="fe fe-users fe-32 align-self-center text-white"></i>
                            </div>
                            <p>Users</p>
                        </div>
                        <div class="col-6 text-center">
                            <div class="squircle bg-primary justify-content-center">
                                <i class="fe fe-settings fe-32 align-self-center text-white"></i>
                            </div>
                            <p>Settings</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @yield('scripts')
    @stack('scripts')

    <!-- Global site tag (gtag.js) - Google Analytics -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=UA-56159088-1"></script>
    <script>
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }
        gtag('js', new Date());
        gtag('config', 'UA-56159088-1');
    </script>
</body>

</html>