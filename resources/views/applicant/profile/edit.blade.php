@extends('layouts.applicant')

@section('title', 'Edit Profile - HR1 Applicant Portal')

@section('content')
    <div class="row mb-4">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('applicant.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('applicant.profile.show') }}">Profile</a></li>
                        <li class="breadcrumb-item active">Edit Profile</li>
                    </ol>
                </div>
                <h4 class="page-title">Edit Profile</h4>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <form action="{{ route('applicant.profile.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <!-- Personal Information -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="fe fe-user mr-2"></i>Personal Information
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="name" class="form-label">Full Name <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" id="name"
                                        name="name" value="{{ old('name', $applicant->name) }}" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="email" class="form-label">Email Address <span
                                            class="text-danger">*</span></label>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror" id="email"
                                        name="email" value="{{ old('email', $applicant->email) }}" required>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="phone" class="form-label">Phone Number</label>
                                    <input type="tel" class="form-control @error('phone') is-invalid @enderror" id="phone"
                                        name="phone" value="{{ old('phone', $applicant->phone) }}">
                                    @error('phone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="address" class="form-label">Address</label>
                                    <textarea class="form-control @error('address') is-invalid @enderror" id="address"
                                        name="address" rows="2">{{ old('address', $applicant->address) }}</textarea>
                                    @error('address')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Professional Information -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="fe fe-briefcase mr-2"></i>Professional Information
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="form-group mb-3">
                            <label for="summary" class="form-label">Professional Summary</label>
                            <textarea class="form-control @error('summary') is-invalid @enderror" id="summary"
                                name="summary" rows="4"
                                placeholder="Brief overview of your professional background and career objectives">{{ old('summary', $profile->summary ?? '') }}</textarea>
                            @error('summary')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="skills" class="form-label">Skills</label>
                            <textarea class="form-control @error('skills') is-invalid @enderror" id="skills" name="skills"
                                rows="3"
                                placeholder="List your key skills and competencies">{{ old('skills', $profile->skills ?? '') }}</textarea>
                            @error('skills')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="education" class="form-label">Education</label>
                            <textarea class="form-control @error('education') is-invalid @enderror" id="education"
                                name="education" rows="3"
                                placeholder="Your educational background, degrees, and certifications">{{ old('education', $profile->education ?? '') }}</textarea>
                            @error('education')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="experience" class="form-label">Work Experience</label>
                            <textarea class="form-control @error('experience') is-invalid @enderror" id="experience"
                                name="experience" rows="4"
                                placeholder="Your work history, roles, and achievements">{{ old('experience', $profile->experience ?? '') }}</textarea>
                            @error('experience')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="linkedin_url" class="form-label">LinkedIn Profile URL</label>
                                    <input type="url" class="form-control @error('linkedin_url') is-invalid @enderror"
                                        id="linkedin_url" name="linkedin_url"
                                        value="{{ old('linkedin_url', $profile->linkedin_url ?? '') }}"
                                        placeholder="https://linkedin.com/in/yourprofile">
                                    @error('linkedin_url')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="portfolio_url" class="form-label">Portfolio URL</label>
                                    <input type="url" class="form-control @error('portfolio_url') is-invalid @enderror"
                                        id="portfolio_url" name="portfolio_url"
                                        value="{{ old('portfolio_url', $profile->portfolio_url ?? '') }}"
                                        placeholder="https://yourportfolio.com">
                                    @error('portfolio_url')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Documents -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="fe fe-file mr-2"></i>Documents
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="resume" class="form-label">Resume/CV</label>
                                    <input type="file" class="form-control @error('resume') is-invalid @enderror"
                                        id="resume" name="resume" accept=".pdf,.doc,.docx">
                                    <small class="form-text text-muted">Accepted formats: PDF, DOC, DOCX (Max: 2MB)</small>
                                    @error('resume')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    @if($profile && $profile->resume)
                                        <div class="mt-2">
                                            <small class="text-muted">Current: </small>
                                            <a href="{{ Storage::url($profile->resume) }}" target="_blank" class="text-primary">
                                                View Current Resume
                                            </a>
                                        </div>
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="cover_letter" class="form-label">Cover Letter</label>
                                    <input type="file" class="form-control @error('cover_letter') is-invalid @enderror"
                                        id="cover_letter" name="cover_letter" accept=".pdf,.doc,.docx">
                                    <small class="form-text text-muted">Accepted formats: PDF, DOC, DOCX (Max: 2MB)</small>
                                    @error('cover_letter')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    @if($profile && $profile->cover_letter)
                                        <div class="mt-2">
                                            <small class="text-muted">Current: </small>
                                            <a href="{{ Storage::url($profile->cover_letter) }}" target="_blank"
                                                class="text-primary">
                                                View Current Cover Letter
                                            </a>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Submit Buttons -->
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('applicant.profile.show') }}" class="btn btn-secondary">
                                <i class="fe fe-arrow-left mr-1"></i>Cancel
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fe fe-save mr-1"></i>Save Changes
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Tips -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fe fe-info mr-2"></i>Profile Tips
                    </h5>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled mb-0">
                        <li class="mb-2">
                            <i class="fe fe-check text-success mr-2"></i>
                            Keep your information up-to-date
                        </li>
                        <li class="mb-2">
                            <i class="fe fe-check text-success mr-2"></i>
                            Upload a professional resume
                        </li>
                        <li class="mb-2">
                            <i class="fe fe-check text-success mr-2"></i>
                            Include relevant skills and experience
                        </li>
                        <li class="mb-2">
                            <i class="fe fe-check text-success mr-2"></i>
                            Add links to your professional profiles
                        </li>
                        <li class="mb-0">
                            <i class="fe fe-check text-success mr-2"></i>
                            Write a compelling professional summary
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Current Profile Status -->
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Profile Completion</h5>
                </div>
                <div class="card-body">
                    @php
                        $completion = 0;
                        $total = 8;

                        if ($applicant->name)
                            $completion++;
                        if ($applicant->email)
                            $completion++;
                        if ($applicant->phone)
                            $completion++;
                        if ($applicant->address)
                            $completion++;
                        if ($profile && $profile->summary)
                            $completion++;
                        if ($profile && $profile->skills)
                            $completion++;
                        if ($profile && $profile->resume)
                            $completion++;
                        if ($profile && $profile->experience)
                            $completion++;

                        $percentage = round(($completion / $total) * 100);
                    @endphp

                    <div class="text-center mb-3">
                        <h4 class="text-primary mb-1">{{ $percentage }}%</h4>
                        <p class="text-muted mb-0">Complete</p>
                    </div>

                    <div class="progress mb-3">
                        <div class="progress-bar" role="progressbar" style="width: {{ $percentage }}%"></div>
                    </div>

                    <small class="text-muted">
                        {{ $completion }} of {{ $total }} sections completed
                    </small>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        $(document).ready(function () {
            // Auto-resize textareas
            $('textarea').on('input', function () {
                this.style.height = 'auto';
                this.style.height = (this.scrollHeight) + 'px';
            });

            // File size validation
            $('input[type="file"]').on('change', function () {
                const file = this.files[0];
                const maxSize = 2 * 1024 * 1024; // 2MB

                if (file && file.size > maxSize) {
                    alert('File size must be less than 2MB');
                    this.value = '';
                }
            });
        });
    </script>
@endsection






