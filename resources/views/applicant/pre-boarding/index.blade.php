@extends('layouts.applicant')

@section('title', 'Pre-Boarding Tasks - Applicant Portal')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <h4 class="page-title">Pre-Boarding Tasks</h4>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="header-title">Required Documents & Tasks</h4>
                    <p class="text-muted mb-0">Complete these tasks to finalize your onboarding process</p>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h5 class="mb-3">Document Upload</h5>
                            <div class="list-group">
                                <div class="list-group-item d-flex justify-content-between align-items-center">
                                    <div>
                                        <i class="fe fe-file-text text-primary mr-2"></i>
                                        <strong>Government ID</strong>
                                        <small class="d-block text-muted">Passport, Driver's License, or National ID</small>
                                    </div>
                                    <span class="badge badge-success">Completed</span>
                                </div>
                                <div class="list-group-item d-flex justify-content-between align-items-center">
                                    <div>
                                        <i class="fe fe-file-text text-warning mr-2"></i>
                                        <strong>Educational Certificates</strong>
                                        <small class="d-block text-muted">Degree certificates and transcripts</small>
                                    </div>
                                    <span class="badge badge-warning">Pending</span>
                                </div>
                                <div class="list-group-item d-flex justify-content-between align-items-center">
                                    <div>
                                        <i class="fe fe-file-text text-secondary mr-2"></i>
                                        <strong>Professional Certifications</strong>
                                        <small class="d-block text-muted">Relevant professional licenses</small>
                                    </div>
                                    <span class="badge badge-secondary">Not Started</span>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <h5 class="mb-3">Contract & Forms</h5>
                            <div class="list-group">
                                <div class="list-group-item d-flex justify-content-between align-items-center">
                                    <div>
                                        <i class="fe fe-file-text text-success mr-2"></i>
                                        <strong>Employment Contract</strong>
                                        <small class="d-block text-muted">Review and sign your contract</small>
                                    </div>
                                    <span class="badge badge-success">Completed</span>
                                </div>
                                <div class="list-group-item d-flex justify-content-between align-items-center">
                                    <div>
                                        <i class="fe fe-file-text text-warning mr-2"></i>
                                        <strong>Tax Forms</strong>
                                        <small class="d-block text-muted">Complete W-4 or equivalent</small>
                                    </div>
                                    <span class="badge badge-warning">Pending</span>
                                </div>
                                <div class="list-group-item d-flex justify-content-between align-items-center">
                                    <div>
                                        <i class="fe fe-file-text text-secondary mr-2"></i>
                                        <strong>Emergency Contact</strong>
                                        <small class="d-block text-muted">Provide emergency contact details</small>
                                    </div>
                                    <span class="badge badge-secondary">Not Started</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="text-center">
                                <button type="button" class="btn btn-primary btn-lg" data-toggle="modal"
                                    data-target="#uploadDocumentModal">
                                    <i class="fe fe-upload mr-2"></i> Upload Documents
                                </button>
                                <a href="#" class="btn btn-outline-primary btn-lg ml-2">
                                    <i class="fe fe-file-text mr-2"></i> Complete Forms
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="header-title">Progress Overview</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 text-center">
                            <div class="mb-3">
                                <div class="avatar avatar-lg mx-auto mb-3">
                                    <span class="avatar-title bg-success rounded-circle">
                                        <i class="fe fe-check"></i>
                                    </span>
                                </div>
                                <h6>Completed</h6>
                                <h3 class="text-success">2</h3>
                                <p class="text-muted">Tasks Done</p>
                            </div>
                        </div>
                        <div class="col-md-3 text-center">
                            <div class="mb-3">
                                <div class="avatar avatar-lg mx-auto mb-3">
                                    <span class="avatar-title bg-warning rounded-circle">
                                        <i class="fe fe-clock"></i>
                                    </span>
                                </div>
                                <h6>Pending</h6>
                                <h3 class="text-warning">2</h3>
                                <p class="text-muted">In Progress</p>
                            </div>
                        </div>
                        <div class="col-md-3 text-center">
                            <div class="mb-3">
                                <div class="avatar avatar-lg mx-auto mb-3">
                                    <span class="avatar-title bg-secondary rounded-circle">
                                        <i class="fe fe-x"></i>
                                    </span>
                                </div>
                                <h6>Not Started</h6>
                                <h3 class="text-secondary">2</h3>
                                <p class="text-muted">Awaiting Action</p>
                            </div>
                        </div>
                        <div class="col-md-3 text-center">
                            <div class="mb-3">
                                <div class="avatar avatar-lg mx-auto mb-3">
                                    <span class="avatar-title bg-info rounded-circle">
                                        <i class="fe fe-percent"></i>
                                    </span>
                                </div>
                                <h6>Overall</h6>
                                <h3 class="text-info">33%</h3>
                                <p class="text-muted">Complete</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Upload Document Modal -->
    <div class="modal fade" id="uploadDocumentModal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Upload Document</h5>
                    <button type="button" class="close" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <form action="{{ route('applicant.pre-boarding.upload-document') }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group mb-3">
                            <label for="document_type">Document Type <span class="text-danger">*</span></label>
                            <select class="form-control" id="document_type" name="document_type" required>
                                <option value="">Select document type</option>
                                <option value="government_id">Government ID</option>
                                <option value="educational_certificate">Educational Certificate</option>
                                <option value="professional_certification">Professional Certification</option>
                                <option value="contract">Employment Contract</option>
                                <option value="tax_form">Tax Form</option>
                                <option value="emergency_contact">Emergency Contact Form</option>
                            </select>
                        </div>

                        <div class="form-group mb-3">
                            <label for="document_file">Document File <span class="text-danger">*</span></label>
                            <div class="custom-file-upload" id="documentUploadContainer">
                                <div class="file-upload-area" id="documentUploadArea">
                                    <div class="file-upload-content">
                                        <i class="fe fe-upload file-upload-icon"></i>
                                        <h6 class="file-upload-title">Drop your document here</h6>
                                        <p class="file-upload-subtitle">or click to browse files</p>
                                        <div class="file-upload-formats">
                                            <span class="format-badge">PDF</span>
                                            <span class="format-badge">DOC</span>
                                            <span class="format-badge">DOCX</span>
                                            <span class="format-badge">JPG</span>
                                            <span class="format-badge">PNG</span>
                                        </div>
                                        <p class="file-upload-size">Max file size: 5MB</p>
                                    </div>
                                    <input type="file" class="file-input" id="document_file" name="file"
                                        accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" required>
                                </div>
                                <div class="file-preview" id="documentFilePreview" style="display: none;">
                                    <div class="file-info">
                                        <i class="fe fe-file-text file-icon"></i>
                                        <div class="file-details">
                                            <span class="file-name" id="documentFileName"></span>
                                            <span class="file-size" id="documentFileSize"></span>
                                        </div>
                                        <button type="button" class="file-remove" id="documentFileRemove">
                                            <i class="fe fe-x"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group mb-3">
                            <label for="description">Description (Optional)</label>
                            <textarea class="form-control" id="description" name="description" rows="3"
                                placeholder="Add any additional notes about this document..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fe fe-upload mr-2"></i> Upload Document
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection