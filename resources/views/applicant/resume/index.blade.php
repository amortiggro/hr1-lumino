@extends('layouts.applicant')

@section('title', 'Resume & CV')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Resume & CV Management</h4>
                    <p class="card-subtitle">Upload and manage your resume/CV</p>
                </div>
                <div class="card-body">
                    @if($profile && $profile->resume)
                        <div class="row">
                            <div class="col-md-6">
                                <h5>Current Resume</h5>
                                <div class="card">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <i class="fe fe-file-text fe-24 text-primary mr-3"></i>
                                            <div>
                                                <h6 class="mb-1">Resume/CV</h6>
                                                <p class="text-muted mb-0">Uploaded on {{ \Carbon\Carbon::parse($profile->updated_at)->format('M d, Y H:i') }}</p>
                                            </div>
                                        </div>
                                        <div class="mt-3">
                                            <a href="{{ Storage::url($profile->resume) }}" 
                                               class="btn btn-primary" target="_blank">
                                                <i class="fe fe-eye"></i> View Resume
                                            </a>
                                            <form action="{{ route('applicant.resume.destroy', basename($profile->resume)) }}" 
                                                  method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger" 
                                                        onclick="return confirm('Are you sure you want to delete your resume?')">
                                                    <i class="fe fe-trash-2"></i> Delete
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    <div class="row mt-4">
                        <div class="col-md-6">
                            <h5>{{ $profile && $profile->resume ? 'Update Resume' : 'Upload Resume' }}</h5>
                            <form action="{{ route('applicant.resume.upload') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="form-group">
                                    <label for="resume">Select Resume/CV File</label>
                                    <input type="file" name="resume" id="resume" class="form-control" 
                                           accept=".pdf,.doc,.docx" required>
                                    <small class="form-text text-muted">Supported formats: PDF, DOC, DOCX (Max 10MB)</small>
                                </div>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fe fe-upload"></i> {{ $profile && $profile->resume ? 'Update Resume' : 'Upload Resume' }}
                                </button>
                            </form>
                        </div>
                    </div>

                    @if(!$profile || !$profile->resume)
                        <div class="row mt-4">
                            <div class="col-12">
                                <div class="alert alert-info">
                                    <i class="fe fe-info"></i>
                                    <strong>Tip:</strong> Upload your resume/CV to improve your job application chances. 
                                    Make sure your resume is up-to-date and highlights your relevant skills and experience.
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection






