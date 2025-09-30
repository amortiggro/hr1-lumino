<!doctype html>
<html lang="en">

@php
    use Illuminate\Support\Facades\Storage;
@endphp


<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    <title>@yield('title', 'HR1 Recruitment System - E-Commerce Management')</title>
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
    <!-- App CSS -->
    <link rel="stylesheet" href="{{ asset('css/app-light.css') }}" id="lightTheme">
    <link rel="stylesheet" href="{{ asset('css/app-dark.css') }}" id="darkTheme" disabled>
    <link rel="stylesheet" href="{{ asset('css/feather.css') }}">
    <link rel="stylesheet" href="{{ asset('css/simplebar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/daterangepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dropzone.css') }}">
    <link rel="stylesheet" href="{{ asset('css/jquery.steps.css') }}">
    <link rel="stylesheet" href="{{ asset('css/jquery.timepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('css/quill.snow.css') }}">
    <link rel="stylesheet" href="{{ asset('css/select2.css') }}">
    <link rel="stylesheet" href="{{ asset('css/uppy.min.css') }}">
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
    </style>
    @yield('styles')

    <!-- Ensure logout buttons are clickable and modal styling -->
    <style>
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

        /* Enhanced modal styling with animations */
        #logoutModal {
            z-index: 9999;
        }

        #logoutModal.show {
            display: block;
        }
    </style>
</head>

<body class="vertical light">
    <div class="wrapper">
        <nav class="topnav navbar navbar-light">
            <button type="button" class="navbar-toggler text-muted mt-2 p-0 mr-3 collapseSidebar">
                <i class="fe fe-menu navbar-toggler-icon"></i>
            </button>
            <form class="form-inline mr-auto searchform text-muted">
                <input class="form-control mr-sm-2 bg-transparent border-0 pl-4 text-muted" type="search"
                    placeholder="Type something..." aria-label="Search">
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
                @auth
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle text-muted pr-0" href="#" id="navbarDropdownMenuLink"
                            role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <span class="avatar avatar-sm mt-2">
                                <img src="{{ auth()->user() && auth()->user()->profile_picture ? Storage::url(auth()->user()->profile_picture) : asset('assets/avatars/face-1.jpg') }}"
                                    alt="..." class="avatar-img rounded-circle" id="headerProfilePic">
                            </span>
                        </a>
                        <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdownMenuLink">
                            <a class="dropdown-item" href="#">Settings</a>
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
                @endauth
            </ul>
        </nav>
        <aside class="sidebar-left border-right bg-white shadow" id="leftSidebar" data-simplebar>
            <a href="#" class="btn collapseSidebar toggle-btn d-lg-none text-muted ml-2 mt-3" data-toggle="toggle">
                <i class="fe fe-x"><span class="sr-only"></span></i>
            </a>
            <nav class="vertnav navbar navbar-light">
                <!-- nav bar -->
                <div class="w-100 mb-4 d-flex">
                    <a class="navbar-brand mx-auto mt-2 flex-fill text-center" href="{{ route('admin.dashboard') }}">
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
                <ul class="navbar-nav flex-fill w-100 mb-2">
                    <li class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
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
                        <a href="#applicant-management" data-toggle="collapse" aria-expanded="false"
                            class="dropdown-toggle nav-link">
                            <i class="fe fe-user-plus fe-16"></i>
                            <span class="ml-3 item-text">Applicant Management</span>
                        </a>
                        <ul class="collapse list-unstyled pl-4 w-100" id="applicant-management">
                            <li class="nav-item">
                                <a class="nav-link pl-0" href="{{ route('admin.applications.index') }}"><span
                                        class="ml-3 item-text">Application Intake</span></a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link pl-0" href="{{ route('admin.candidates.index') }}"><span
                                        class="ml-3 item-text">Candidate Profiles</span></a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link pl-0" href="{{ route('admin.compliance.index') }}"><span
                                        class="ml-3 item-text">Screening</span></a>
                            </li>
                        </ul>
                    </li>
                </ul>
                <ul class="navbar-nav flex-fill w-100 mb-2">
                    <li class="nav-item dropdown">
                        <a href="#recruitment-management" data-toggle="collapse" aria-expanded="false"
                            class="dropdown-toggle nav-link">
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
                            <li class="nav-item">
                                <a class="nav-link pl-0" href="{{ route('admin.approvals.index') }}">
                                    <span class="ml-3 item-text">Hiring Decisions</span>
                                </a>
                            </li>
                        </ul>
                    </li>
                </ul>
                <ul class="navbar-nav flex-fill w-100 mb-2">
                    <li class="nav-item dropdown">
                        <a href="#new-hire-onboarding" data-toggle="collapse" aria-expanded="false"
                            class="dropdown-toggle nav-link">
                            <i class="fe fe-log-in fe-16"></i>
                            <span class="ml-3 item-text">New Hire Onboarding</span>
                        </a>
                        <ul class="collapse list-unstyled pl-4 w-100" id="new-hire-onboarding">
                            <li class="nav-item">
                                <a class="nav-link pl-0" href="{{ route('admin.pre-boarding.index') }}"><span
                                        class="ml-3 item-text">Pre-boarding Task</span></a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link pl-0" href="{{ route('admin.ai-scheduler.index') }}"><span
                                        class="ml-3 item-text">AI-based Onboarding Scheduler</span></a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link pl-0" href="{{ route('admin.orientation.index') }}"><span
                                        class="ml-3 item-text">Orientation & Training Tracking</span></a>
                            </li>
                        </ul>
                    </li>
                </ul>
                <ul class="navbar-nav flex-fill w-100 mb-2">
                    <li class="nav-item dropdown">
                        <a href="#performance-management" data-toggle="collapse" aria-expanded="false"
                            class="dropdown-toggle nav-link">
                            <i class="fe fe-trending-up fe-16"></i>
                            <span class="ml-3 item-text">Performance Management</span>
                        </a>
                        <ul class="collapse list-unstyled pl-4 w-100" id="performance-management">
                            <li class="nav-item">
                                <a class="nav-link pl-0" href="{{ route('admin.probation-goals.index') }}"><span
                                        class="ml-3 item-text">Probation Goal Setting</span></a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link pl-0" href="{{ route('admin.performance-monitoring.index') }}"><span
                                        class="ml-3 item-text">Early Performance Monitoring</span></a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link pl-0" href="{{ route('admin.performance-monitoring.index') }}"><span
                                        class="ml-3 item-text">Probation Review & Outcomes</span></a>
                            </li>
                        </ul>
                    </li>
                </ul>
                <ul class="navbar-nav flex-fill w-100 mb-2">
                    <li class="nav-item dropdown">
                        <a href="#social-recognition" data-toggle="collapse" aria-expanded="false"
                            class="dropdown-toggle nav-link">
                            <i class="fe fe-award fe-16"></i>
                            <span class="ml-3 item-text">Social Recognition</span>
                        </a>
                        <ul class="collapse list-unstyled pl-4 w-100" id="social-recognition">
                            <li class="nav-item">
                                <a class="nav-link pl-0"
                                    href="{{ route('admin.social-recognition.milestone-badges.index') }}"><span
                                        class="ml-3 item-text">Milestone Badges</span></a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link pl-0"
                                    href="{{ route('admin.social-recognition.peer-recognition.index') }}"><span
                                        class="ml-3 item-text">Peer Recognition</span></a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link pl-0"
                                    href="{{ route('admin.social-recognition.analytics.index') }}"><span
                                        class="ml-3 item-text">Analytics</span></a>
                            </li>
                        </ul>
                    </li>
                </ul>
                <p class="text-muted nav-heading mt-4 mb-1">
                    <span>Account</span>
                </p>
                <ul class="navbar-nav flex-fill w-100 mb-2">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.settings.index') }}">
                            <i class="fe fe-settings fe-16"></i>
                            <span class="ml-3 item-text">System Settings</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.profile-settings') }}">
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
            </nav>
        </aside>
        <main role="main" class="main-content">
            <div class="container-fluid">
                @yield('content')
            </div> <!-- .container-fluid -->
            <div class="modal fade modal-notif modal-slide" tabindex="-1" role="dialog"
                aria-labelledby="defaultModalLabel" aria-hidden="true">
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
                                            <div class="my-0 text-muted small">Just create new layout Index, form, table
                                            </div>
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
                                            <div class="my-0 text-muted small">Fusce dapibus, tellus ac cursus commodo
                                            </div>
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
                                            <div class="my-0 text-muted small">New layout has been attached to the menu
                                            </div>
                                            <small class="badge badge-pill badge-light text-muted">1h ago</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary btn-block" data-dismiss="modal">Clear
                                All</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal fade modal-shortcut modal-slide" tabindex="-1" role="dialog"
                aria-labelledby="defaultModalLabel" aria-hidden="true">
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
    <script>
        /* ChartJS
         * -------
         * Here we will create a few charts using ChartJS
         */
        'use strict';
        var daterangepicker = $('.daterangepicker').length;
        if (typeof daterangepicker !== 'undefined') {
            $('.daterangepicker').daterangepicker({
                timePicker: true,
                startDate: moment().startOf('hour'),
                endDate: moment().startOf('hour').add(32, 'hour'),
                locale: {
                    format: 'M/DD hh:mm A'
                }
            });
        }
        var start = moment().subtract(29, 'days');
        var end = moment();

        function cb(start, end) {
            $('#reportrange span').html(start.format('MMMM D, YYYY') + ' - ' + end.format('MMMM D, YYYY'));
        }
        $('#reportrange').daterangepicker({
            startDate: start,
            endDate: end,
            ranges: {
                'Today': [moment(), moment()],
                'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
                'Last 7 Days': [moment().subtract(6, 'days'), moment()],
                'Last 30 Days': [moment().subtract(29, 'days'), moment()],
                'This Month': [moment().startOf('month'), moment().endOf('month')],
                'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
            }
        }, cb);
        cb(start, end);
        $('.input-placeholder').mask("00/00/0000", {
            placeholder: "__/__/____"
        });
        $('.input-zip').mask('00000-000', {
            placeholder: "____-___"
        });
        $('.input-money').mask("#.##0,00", {
            reverse: true
        });
        $('.input-phoneus').mask('(000) 000-0000');
        $('.input-mixed').mask('AAA 000-S0S');
        $('.input-ip').mask('0ZZ.0ZZ.0ZZ.0ZZ', {
            translation: {
                'Z': {
                    pattern: /[0-9]/,
                    optional: true
                }
            },
            placeholder: "___.___.___.___"
        });
        // editor
        var editor = document.getElementById('editor');
        if (editor) {
            var toolbarOptions = [
                [{
                    'font': []
                }],
                [{
                    'header': [1, 2, 3, 4, 5, 6, false]
                }],
                ['bold', 'italic', 'underline', 'strike'],
                ['blockquote', 'code-block'],
                [{
                    'header': 1
                },
                {
                    'header': 2
                }
                ],
                [{
                    'list': 'ordered'
                },
                {
                    'list': 'bullet'
                }
                ],
                [{
                    'script': 'sub'
                },
                {
                    'script': 'super'
                }
                ],
                [{
                    'indent': '-1'
                },
                {
                    'indent': '+1'
                }
                ], // outdent/indent
                [{
                    'direction': 'rtl'
                }], // text direction
                [{
                    'color': []
                },
                {
                    'background': []
                }
                ], // dropdown with defaults from theme
                [{
                    'align': []
                }],
                ['clean'] // remove formatting button
            ];
            var quill = new Quill(editor, {
                modules: {
                    toolbar: toolbarOptions
                },
                theme: 'snow'
            });
        }
        // Example starter JavaScript for disabling form submissions if there are invalid fields
        (function () {
            'use strict';
            window.addEventListener('load', function () {
                // Fetch all the forms we want to apply custom Bootstrap validation styles to
                var forms = document.getElementsByClassName('needs-validation');
                // Loop over them and prevent submission
                var validation = Array.prototype.filter.call(forms, function (form) {
                    form.addEventListener('submit', function (event) {
                        if (form.checkValidity() === false) {
                            event.preventDefault();
                            event.stopPropagation();
                        }
                        form.classList.add('was-validated');
                    }, false);
                });
            }, false);
        })();
    </script>
    <!-- Essential JavaScript files only -->
    <script src="{{ asset('js/jquery.min.js') }}"></script>
    <script src="{{ asset('js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('js/popper.min.js') }}"></script>
    <script src="{{ asset('js/simplebar.min.js') }}"></script>
    <script src="{{ asset('js/moment.min.js') }}"></script>
    <script src="{{ asset('js/daterangepicker.js') }}"></script>
    <script src="{{ asset('js/tinycolor-min.js') }}"></script>
    <script src="{{ asset('js/jquery.stickOnScroll.js') }}"></script>
    <script src="{{ asset('js/apps.js') }}"></script>
    @yield('scripts')

    <!-- Modal JavaScript -->
    <script>
        $(document).ready(function () {
            console.log('Modal script loaded');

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

            // Check if modal exists
            if ($('#logoutModal').length) {
                console.log('Modal element found');
            } else {
                console.error('Modal element not found');
            }

            // Check if Bootstrap modal is available
            if (typeof $.fn.modal !== 'undefined') {
                console.log('Bootstrap modal available');
            } else {
                console.error('Bootstrap modal not available');
            }

            // Test if sidebar logout button exists and is clickable
            if ($('#sidebarLogoutBtn').length) {
                console.log('Sidebar logout button found');
                $('#sidebarLogoutBtn').css('cursor', 'pointer');

                // Button is working - no test needed
            } else {
                console.error('Sidebar logout button not found');
            }

            // Test if top logout button exists
            if ($('#logoutBtn').length) {
                console.log('Top logout button found');
            } else {
                console.error('Top logout button not found');
            }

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

            // Simple fix for sidebar navigation
            $('.sidebar-left a').on('click', function (e) {
                var href = $(this).attr('href');
                if (href && href !== '#') {
                    window.location.href = href;
                }
            });

            // Make header icons clickable
            $('.topnav .nav-link').on('click', function (e) {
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