@extends('layouts.applicant')

@section('title', 'Documents')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Document Management</h4>
                        <p class="card-subtitle">Upload and manage your documents</p>
                    </div>
                    <div class="card-body">
                        <!-- Upload Section -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <h5>Upload Documents</h5>
                                <form action="{{ route('applicant.documents.upload') }}" method="POST"
                                    enctype="multipart/form-data">
                                    @csrf
                                    <div class="form-group">
                                        <label for="document_type">Document Type</label>
                                        <select name="document_type" id="document_type" class="form-control" required>
                                            <option value="">Select Document Type</option>
                                            <option value="resume">Resume/CV</option>
                                            <option value="id_proof">ID Proof</option>
                                            <option value="address_proof">Address Proof</option>
                                            <option value="education_certificates">Education Certificates</option>
                                            <option value="experience_certificates">Experience Certificates</option>
                                            <option value="other">Other</option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label for="documents">Select Files</label>
                                        <input type="file" name="documents[]" id="documents" class="form-control" multiple
                                            required>
                                        <small class="form-text text-muted">Supported formats: PDF, DOC, DOCX, JPG, JPEG,
                                            PNG (Max 10MB each)</small>
                                    </div>
                                    <button type="submit" class="btn btn-primary">Upload Documents</button>
                                </form>
                            </div>
                        </div>

                        <!-- Documents List -->
                        <div class="row">
                            <div class="col-12">
                                <h5>Your Documents</h5>
                                @if(count($documents) > 0)
                                    <div class="table-responsive">
                                        <table class="table table-hover">
                                            <thead>
                                                <tr>
                                                    <th>Document Name</th>
                                                    <th>Size</th>
                                                    <th>Uploaded At</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($documents as $document)
                                                    <tr>
                                                        <td>{{ $document['name'] }}</td>
                                                        <td>{{ number_format($document['size'] / 1024, 2) }} KB</td>
                                                        <td>{{ \Carbon\Carbon::createFromTimestamp($document['uploaded_at'])->format('M d, Y H:i') }}
                                                        </td>
                                                        <td>
                                                            <a href="{{ Storage::url($document['path']) }}"
                                                                class="btn btn-sm btn-outline-primary" target="_blank">View</a>
                                                            <form
                                                                action="{{ route('applicant.documents.destroy', basename($document['path'])) }}"
                                                                method="POST" class="d-inline">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="btn btn-sm btn-outline-danger"
                                                                    onclick="return confirm('Are you sure you want to delete this document?')">Delete</button>
                                                            </form>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @else
                                    <div class="text-center py-4">
                                        <i class="fe fe-folder fe-48 text-muted"></i>
                                        <h5 class="mt-3">No Documents Uploaded</h5>
                                        <p class="text-muted">Upload your documents using the form above.</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection






