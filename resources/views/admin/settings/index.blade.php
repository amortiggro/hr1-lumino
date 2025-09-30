@extends('layouts.admin')

@section('title', 'Settings')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card shadow border-0">
                <div class="card-header">
                    <h4 class="card-title mb-0">
                        <i class="fe fe-settings mr-2"></i>System Settings
                    </h4>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible" role="alert">
                            <div class="d-flex">
                                <div>
                                    <i class="fe fe-check-circle"></i>
                                </div>
                                <div>
                                    {{ session('success') }}
                                </div>
                            </div>
                            <a href="#" class="btn-close" data-bs-dismiss="alert" aria-label="close"></a>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible" role="alert">
                            <div class="d-flex">
                                <div>
                                    <i class="fe fe-alert-circle"></i>
                                </div>
                                <div>
                                    {{ session('error') }}
                                </div>
                            </div>
                            <a href="#" class="btn-close" data-bs-dismiss="alert" aria-label="close"></a>
                        </div>
                    @endif

                    <form action="{{ route('admin.settings.update') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="site_name" class="form-label">Site Name</label>
                                    <input type="text" class="form-control @error('site_name') is-invalid @enderror"
                                        id="site_name" name="site_name"
                                        value="{{ old('site_name', 'HR1 Recruitment System') }}"
                                        placeholder="Enter site name">
                                    @error('site_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="contact_email" class="form-label">Contact Email</label>
                                    <input type="email" class="form-control @error('contact_email') is-invalid @enderror"
                                        id="contact_email" name="contact_email"
                                        value="{{ old('contact_email', 'admin@hr1.com') }}"
                                        placeholder="Enter contact email">
                                    @error('contact_email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="form-group mb-3">
                            <label for="site_description" class="form-label">Site Description</label>
                            <textarea class="form-control @error('site_description') is-invalid @enderror"
                                id="site_description" name="site_description" rows="3"
                                placeholder="Enter site description">{{ old('site_description', 'Professional HR Recruitment System') }}</textarea>
                            @error('site_description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="timezone" class="form-label">Timezone</label>
                                    <select class="form-control @error('timezone') is-invalid @enderror" id="timezone"
                                        name="timezone">
                                        <option value="UTC" {{ old('timezone') == 'UTC' ? 'selected' : '' }}>UTC</option>
                                        <option value="America/New_York" {{ old('timezone') == 'America/New_York' ? 'selected' : '' }}>Eastern Time</option>
                                        <option value="America/Chicago" {{ old('timezone') == 'America/Chicago' ? 'selected' : '' }}>Central Time</option>
                                        <option value="America/Denver" {{ old('timezone') == 'America/Denver' ? 'selected' : '' }}>Mountain Time</option>
                                        <option value="America/Los_Angeles" {{ old('timezone') == 'America/Los_Angeles' ? 'selected' : '' }}>Pacific Time</option>
                                    </select>
                                    @error('timezone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="date_format" class="form-label">Date Format</label>
                                    <select class="form-control @error('date_format') is-invalid @enderror" id="date_format"
                                        name="date_format">
                                        <option value="Y-m-d" {{ old('date_format') == 'Y-m-d' ? 'selected' : '' }}>YYYY-MM-DD
                                        </option>
                                        <option value="m/d/Y" {{ old('date_format') == 'm/d/Y' ? 'selected' : '' }}>MM/DD/YYYY
                                        </option>
                                        <option value="d/m/Y" {{ old('date_format') == 'd/m/Y' ? 'selected' : '' }}>DD/MM/YYYY
                                        </option>
                                    </select>
                                    @error('date_format')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="applications_per_page" class="form-label">Applications Per Page</label>
                                    <input type="number"
                                        class="form-control @error('applications_per_page') is-invalid @enderror"
                                        id="applications_per_page" name="applications_per_page"
                                        value="{{ old('applications_per_page', 20) }}" min="5" max="100">
                                    @error('applications_per_page')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="auto_archive_days" class="form-label">Auto Archive After (Days)</label>
                                    <input type="number"
                                        class="form-control @error('auto_archive_days') is-invalid @enderror"
                                        id="auto_archive_days" name="auto_archive_days"
                                        value="{{ old('auto_archive_days', 90) }}" min="30" max="365">
                                    @error('auto_archive_days')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="form-group mb-3">
                            <div class="form-check form-switch">
                                <input type="checkbox" class="form-check-input" id="email_notifications"
                                    name="email_notifications" value="1" {{ old('email_notifications') ? 'checked' : '' }}>
                                <label class="form-check-label" for="email_notifications">
                                    <i class="fe fe-mail mr-2"></i>Enable Email Notifications
                                </label>
                            </div>
                        </div>

                        <div class="form-group mb-4">
                            <div class="form-check form-switch">
                                <input type="checkbox" class="form-check-input" id="maintenance_mode"
                                    name="maintenance_mode" value="1" {{ old('maintenance_mode') ? 'checked' : '' }}>
                                <label class="form-check-label" for="maintenance_mode">
                                    <i class="fe fe-tool mr-2"></i>Maintenance Mode
                                </label>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
                                <i class="fe fe-x mr-2"></i>Cancel
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fe fe-save mr-2"></i>Save Settings
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <style>
        /* Enhanced form styling for tinydash theme */
        .form-control {
            border-radius: 6px;
            border: 1px solid #34495e;
            background-color: #2c3e50;
            color: #ecf0f1;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: #3498db;
            box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.25);
            background-color: #34495e;
            color: #ecf0f1;
        }

        .form-control::placeholder {
            color: #95a5a6;
        }

        .form-label {
            color: #ecf0f1;
            font-weight: 500;
            margin-bottom: 0.5rem;
        }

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
        }

        .form-check-label {
            color: #ecf0f1;
            cursor: pointer;
            font-weight: 400;
            margin-left: 0.5rem;
        }

        .btn {
            border-radius: 6px;
            font-weight: 500;
            transition: all 0.3s ease;
            border: none;
        }

        .btn-primary {
            background: linear-gradient(135deg, #3498db 0%, #2980b9 100%);
            color: white;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #2980b9 0%, #3498db 100%);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(52, 152, 219, 0.3);
        }

        .btn-secondary {
            background: linear-gradient(135deg, #95a5a6 0%, #7f8c8d 100%);
            color: white;
        }

        .btn-secondary:hover {
            background: linear-gradient(135deg, #7f8c8d 0%, #95a5a6 100%);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(149, 165, 166, 0.3);
        }

        .alert {
            border-radius: 8px;
            border: none;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .alert-success {
            background: linear-gradient(135deg, #27ae60 0%, #2ecc71 100%);
            color: white;
        }

        .alert-danger {
            background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);
            color: white;
        }

        .card {
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }

        .card-header {
            background: linear-gradient(135deg, #34495e 0%, #2c3e50 100%);
            border-bottom: 1px solid #34495e;
            border-radius: 12px 12px 0 0;
        }

        .card-title {
            color: #ecf0f1;
            font-weight: 600;
        }

        .card-body {
            background-color: #2c3e50;
            border-radius: 0 0 12px 12px;
        }

        .gap-2 {
            gap: 0.5rem;
        }
    </style>

    <script>
        $(document).ready(function () {
            // Form validation
            $('form').on('submit', function () {
                let isValid = true;

                // Clear previous errors
                $('.is-invalid').removeClass('is-invalid');
                $('.invalid-feedback').remove();

                // Validate required fields
                $('input[required], select[required], textarea[required]').each(function () {
                    if (!$(this).val()) {
                        $(this).addClass('is-invalid');
                        $(this).after('<div class="invalid-feedback">This field is required.</div>');
                        isValid = false;
                    }
                });

                // Validate email
                const email = $('#contact_email').val();
                if (email && !isValidEmail(email)) {
                    $('#contact_email').addClass('is-invalid');
                    $('#contact_email').after('<div class="invalid-feedback">Please enter a valid email address.</div>');
                    isValid = false;
                }

                // Validate numbers
                const applicationsPerPage = $('#applications_per_page').val();
                if (applicationsPerPage && (applicationsPerPage < 5 || applicationsPerPage > 100)) {
                    $('#applications_per_page').addClass('is-invalid');
                    $('#applications_per_page').after('<div class="invalid-feedback">Applications per page must be between 5 and 100.</div>');
                    isValid = false;
                }

                const autoArchiveDays = $('#auto_archive_days').val();
                if (autoArchiveDays && (autoArchiveDays < 30 || autoArchiveDays > 365)) {
                    $('#auto_archive_days').addClass('is-invalid');
                    $('#auto_archive_days').after('<div class="invalid-feedback">Auto archive days must be between 30 and 365.</div>');
                    isValid = false;
                }

                return isValid;
            });

            function isValidEmail(email) {
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                return emailRegex.test(email);
            }

            // Auto-save indicator
            let autoSaveTimeout;
            $('input, select, textarea').on('input change', function () {
                clearTimeout(autoSaveTimeout);
                autoSaveTimeout = setTimeout(function () {
                    // Show "unsaved changes" indicator
                    if (!$('#unsavedIndicator').length) {
                        $('body').append('<div id="unsavedIndicator" class="position-fixed top-0 end-0 m-3 p-2 bg-warning text-dark rounded" style="z-index: 9999;">Unsaved changes</div>');
                    }
                }, 1000);
            });

            // Clear indicator on form submit
            $('form').on('submit', function () {
                $('#unsavedIndicator').remove();
            });
        });
    </script>
@endsection