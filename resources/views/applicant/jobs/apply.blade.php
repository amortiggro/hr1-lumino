@extends('layouts.applicant')

@section('title', 'Apply for ' . $job->job_title . ' - CareerHub')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="page-title-box">
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="{{ route('applicant.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('applicant.jobs.index') }}">Jobs</a></li>
                            <li class="breadcrumb-item"><a
                                    href="{{ route('applicant.jobs.show', $job) }}">{{ $job->job_title }}</a></li>
                            <li class="breadcrumb-item active">Apply</li>
                        </ol>
                    </div>
                    <h4 class="page-title">Apply for {{ $job->job_title }}</h4>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header">
                        <h4 class="header-title">Application Form</h4>
                        <p class="text-muted mb-0">Please fill out the form below to apply for this position</p>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('applicant.jobs.apply', $job) }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="first_name" class="form-label">First Name</label>
                                        <input type="text" class="form-control" id="first_name" name="first_name"
                                            value="{{ auth()->user()->first_name }}" readonly>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="last_name" class="form-label">Last Name</label>
                                        <input type="text" class="form-control" id="last_name" name="last_name"
                                            value="{{ auth()->user()->last_name }}" readonly>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="email" class="form-label">Email Address</label>
                                        <input type="email" class="form-control" id="email" name="email"
                                            value="{{ auth()->user()->email }}" readonly>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="phone" class="form-label">Phone Number <span
                                                class="text-danger">*</span></label>
                                        <input type="tel" class="form-control @error('phone') is-invalid @enderror"
                                            id="phone" name="phone" value="{{ old('phone', auth()->user()->phone) }}"
                                            required>
                                        @error('phone')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="cover_letter" class="form-label">Cover Letter <span
                                        class="text-danger">*</span></label>
                                <textarea class="form-control @error('cover_letter') is-invalid @enderror" id="cover_letter"
                                    name="cover_letter" rows="6"
                                    placeholder="Tell us why you're interested in this position and why you'd be a great fit..."
                                    required>{{ old('cover_letter') }}</textarea>
                                <div class="form-text">Minimum 100 characters. Explain your interest in the position and
                                    relevant experience.</div>
                                @error('cover_letter')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="resume" class="form-label">Resume/CV <span class="text-danger">*</span></label>
                                <div class="custom-file-upload @error('resume') is-invalid @enderror"
                                    id="fileUploadContainer">
                                    <div class="file-upload-area" id="fileUploadArea">
                                        <div class="file-upload-content">
                                            <i class="fe fe-upload file-upload-icon"></i>
                                            <h6 class="file-upload-title">Drop your resume here</h6>
                                            <p class="file-upload-subtitle">or click to browse files</p>
                                            <div class="file-upload-formats">
                                                <span class="format-badge">PDF</span>
                                                <span class="format-badge">DOC</span>
                                                <span class="format-badge">DOCX</span>
                                            </div>
                                            <p class="file-upload-size">Max file size: 5MB</p>
                                        </div>
                                        <input type="file" class="file-input @error('resume') is-invalid @enderror"
                                            id="resume" name="resume" accept=".pdf,.doc,.docx" required>
                                    </div>
                                    <div class="file-preview" id="filePreview" style="display: none;">
                                        <div class="file-info">
                                            <i class="fe fe-file-text file-icon"></i>
                                            <div class="file-details">
                                                <span class="file-name" id="fileName"></span>
                                                <span class="file-size" id="fileSize"></span>
                                            </div>
                                            <button type="button" class="file-remove" id="fileRemove">
                                                <i class="fe fe-x"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                @error('resume')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="d-flex justify-content-between">
                                <a href="{{ route('applicant.jobs.show', $job) }}" class="btn btn-secondary">
                                    <i class="fe fe-arrow-left me-2"></i>Back to Job
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fe fe-send me-2"></i>Submit Application
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="header-title">Job Summary</h5>
                    </div>
                    <div class="card-body">
                        <h6 class="text-primary">{{ $job->job_title }}</h6>
                        <p class="text-muted mb-3">{{ $job->department }}</p>

                        <div class="mb-3">
                            <strong>Location:</strong>
                            <p class="mb-1">{{ $job->location }}</p>
                        </div>

                        <div class="mb-3">
                            <strong>Employment Type:</strong>
                            <p class="mb-1">{{ ucfirst($job->employment_type ?? 'Full-time') }}</p>
                        </div>

                        @if($job->experience_level)
                            <div class="mb-3">
                                <strong>Experience Level:</strong>
                                <p class="mb-1">{{ $job->experience_level }}</p>
                            </div>
                        @endif


                        <div class="mb-3">
                            <strong>Posted:</strong>
                            <p class="mb-1">{{ $job->created_at ? $job->created_at->format('M d, Y') : 'Recently' }}</p>
                        </div>

                        <hr>

                        <div class="alert alert-info">
                            <i class="fe fe-info me-2"></i>
                            <strong>Application Tips:</strong>
                            <ul class="mb-0 mt-2">
                                <li>Make sure your resume is up-to-date</li>
                                <li>Write a compelling cover letter</li>
                                <li>Highlight relevant experience</li>
                                <li>Proofread before submitting</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        // Character counter for cover letter
        document.getElementById('cover_letter').addEventListener('input', function () {
            const length = this.value.length;
            const minLength = 100;

            if (length < minLength) {
                this.classList.add('is-invalid');
            } else {
                this.classList.remove('is-invalid');
            }
        });

        // File size validation
        document.getElementById('resume').addEventListener('change', function () {
            const file = this.files[0];
            const maxSize = 5 * 1024 * 1024; // 5MB

            if (file && file.size > maxSize) {
                alert('File size must be less than 5MB');
                this.value = '';
            }
        });
    </script>
@endsection