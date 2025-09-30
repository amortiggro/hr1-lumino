@extends('layouts.admin')

@section('content')
    <div class="container-fluid">
        <!-- Simple Header -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h2 class="page-title mb-1">Peer Recognition</h2>
                        <p class="text-muted mb-0">Recognize and celebrate team achievements</p>
                    </div>
                    <button class="btn btn-primary" data-toggle="modal" data-target="#giveRecognitionModal">
                        <i class="fe fe-heart me-2"></i>Give Recognition
                    </button>
                </div>
            </div>
        </div>

        <!-- Simple Stats -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center">
                        <div class="avatar-md mx-auto mb-3">
                            <span class="avatar-title bg-soft-primary text-primary rounded-circle">
                                <i class="fe fe-heart text-primary"></i>
                            </span>
                        </div>
                        <h4 class="mb-1">{{ $stats['total_recognitions'] ?? 24 }}</h4>
                        <p class="text-muted mb-0">Total Recognition</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center">
                        <div class="avatar-sm mx-auto mb-3">
                            <span class="avatar-title bg-soft-success rounded-circle">
                                <i class="fe fe-check-circle text-success"></i>
                            </span>
                        </div>
                        <h4 class="mb-1">{{ $stats['approved_recognitions'] ?? 18 }}</h4>
                        <p class="text-muted mb-0">Approved</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center">
                        <div class="avatar-sm mx-auto mb-3">
                            <span class="avatar-title bg-soft-warning rounded-circle">
                                <i class="fe fe-clock text-warning"></i>
                            </span>
                        </div>
                        <h4 class="mb-1">{{ $stats['pending_recognitions'] ?? 6 }}</h4>
                        <p class="text-muted mb-0">Pending</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center">
                        <div class="avatar-sm mx-auto mb-3">
                            <span class="avatar-title bg-soft-info rounded-circle">
                                <i class="fe fe-users text-info"></i>
                            </span>
                        </div>
                        <h4 class="mb-1">{{ $stats['active_users'] ?? 12 }}</h4>
                        <p class="text-muted mb-0">Active Users</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recognition List -->
        <div class="row">
            @forelse($recognitions as $recognition)
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="d-flex align-items-start mb-3">
                                <div class="avatar-sm me-3">
                                    <span class="avatar-title bg-soft-primary rounded-circle">
                                        <i class="fe fe-user text-primary"></i>
                                    </span>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="mb-1">{{ $recognition['sender']['name'] ?? 'Unknown' }}</h6>
                                    <small class="text-muted">to {{ $recognition['recipient']['name'] ?? 'Unknown' }}</small>
                                </div>
                                <span
                                    class="badge badge-{{ $recognition['status'] === 'approved' ? 'success' : ($recognition['status'] === 'pending' ? 'warning' : 'secondary') }} px-3 py-2">
                                    {{ ucfirst($recognition['status']) }}
                                </span>
                            </div>

                            <p class="text-muted mb-3">{{ Str::limit($recognition['message'], 120) }}</p>

                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-muted">{{ $recognition['created_at']->format('M d, Y') }}</small>
                                <div class="btn-group">
                                    @if($recognition['status'] === 'pending')
                                        <button class="btn btn-outline-success btn-sm"
                                            onclick="approveRecognition({{ $recognition['id'] }})">
                                            <i class="fe fe-check me-1"></i>Approve
                                        </button>
                                    @endif
                                    <button class="btn btn-outline-danger btn-sm"
                                        onclick="deleteRecognition({{ $recognition['id'] }})">
                                        <i class="fe fe-trash-2 me-1"></i>Delete
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body text-center py-5">
                            <div class="avatar-lg mx-auto mb-3">
                                <span class="avatar-title bg-soft-secondary rounded-circle">
                                    <i class="fe fe-heart text-secondary" style="font-size: 2rem;"></i>
                                </span>
                            </div>
                            <h5 class="mb-2">No Recognition Found</h5>
                            <p class="text-muted mb-3">Start by giving recognition to your team members</p>
                            <button class="btn btn-primary" data-toggle="modal" data-target="#giveRecognitionModal">
                                <i class="fe fe-heart me-2"></i>Give Recognition
                            </button>
                        </div>
                    </div>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Give Recognition Modal -->
    <div class="modal fade" id="giveRecognitionModal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content border-0 shadow">
                <div class="modal-header border-0">
                    <h5 class="modal-title">Give Recognition</h5>
                    <button type="button" class="close" data-dismiss="modal">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ route('admin.social-recognition.peer-recognition.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group mb-3">
                            <label class="form-label">From</label>
                            <select class="form-control" name="sender_id" required>
                                <option value="">Select sender</option>
                                @foreach($users as $user)
                                    <option value="{{ $user['id'] }}">{{ $user['name'] }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group mb-3">
                            <label class="form-label">To</label>
                            <select class="form-control" name="recipient_id" required>
                                <option value="">Select recipient</option>
                                @foreach($users as $user)
                                    <option value="{{ $user['id'] }}">{{ $user['name'] }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group mb-3">
                            <label class="form-label">Message</label>
                            <textarea class="form-control" name="message" rows="4"
                                placeholder="Write your recognition message..." required></textarea>
                        </div>
                        <div class="form-group mb-3">
                            <label class="form-label">Status</label>
                            <select class="form-control" name="status" required>
                                <option value="pending">Pending</option>
                                <option value="approved">Approved</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer border-0">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Send Recognition</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .avatar-sm {
            width: 3rem;
            height: 3rem;
        }

        .avatar-lg {
            width: 5rem;
            height: 5rem;
        }

        .avatar-title {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            height: 100%;
            font-size: 1.25rem;
        }

        .bg-soft-primary {
            background-color: rgba(27, 104, 255, 0.1) !important;
        }

        .bg-soft-success {
            background-color: rgba(58, 210, 159, 0.1) !important;
        }

        .bg-soft-warning {
            background-color: rgba(238, 163, 3, 0.1) !important;
        }

        .bg-soft-info {
            background-color: rgba(23, 162, 184, 0.1) !important;
        }

        .bg-soft-secondary {
            background-color: rgba(108, 117, 125, 0.1) !important;
        }

        .card {
            transition: all 0.2s ease;
        }

        .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15) !important;
        }

        .form-control {
            background-color: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: #fff;
        }

        .form-control:focus {
            background-color: rgba(255, 255, 255, 0.15);
            border-color: #007bff;
            color: #fff;
            box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
        }

        .form-control::placeholder {
            color: rgba(255, 255, 255, 0.6);
        }

        .form-label {
            color: #e9ecef;
            font-weight: 500;
            margin-bottom: 0.5rem;
        }

        .btn-group .btn {
            border-radius: 0.375rem !important;
        }

        .btn-group .btn:first-child {
            border-top-right-radius: 0 !important;
            border-bottom-right-radius: 0 !important;
        }

        .btn-group .btn:last-child {
            border-top-left-radius: 0 !important;
            border-bottom-left-radius: 0 !important;
        }
    </style>
@endpush

@push('scripts')
    <script>
        function approveRecognition(id) {
            console.log('Approving recognition:', id);

            if (confirm('Approve this peer recognition?')) {
                // Show loading state
                const btn = event.target;
                const originalText = btn.innerHTML;
                btn.innerHTML = '<i class="fe fe-loader fe-spin"></i> Approving...';
                btn.disabled = true;

                fetch(`/admin/social-recognition/peer-recognition/${id}/approve`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                    }
                })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            alert('Recognition approved successfully!');
                            location.reload();
                        } else {
                            alert('Error: ' + (data.message || 'Failed to approve recognition'));
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Error approving recognition: ' + error.message);
                    })
                    .finally(() => {
                        btn.innerHTML = originalText;
                        btn.disabled = false;
                    });
            }
        }

        function deleteRecognition(id) {
            console.log('Deleting recognition:', id);

            if (confirm('Are you sure you want to delete this recognition? This action cannot be undone.')) {
                // Show loading state
                const btn = event.target;
                const originalText = btn.innerHTML;
                btn.innerHTML = '<i class="fe fe-loader fe-spin"></i> Deleting...';
                btn.disabled = true;

                fetch(`/admin/social-recognition/peer-recognition/${id}/delete`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                    }
                })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            alert('Recognition deleted successfully!');
                            location.reload();
                        } else {
                            alert('Error: ' + (data.message || 'Failed to delete recognition'));
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Error deleting recognition: ' + error.message);
                    })
                    .finally(() => {
                        btn.innerHTML = originalText;
                        btn.disabled = false;
                    });
            }
        }

        // Handle recognition form submission
        document.getElementById('recognitionForm').addEventListener('submit', function (e) {
            e.preventDefault();

            const formData = new FormData(this);
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.textContent;

            submitBtn.textContent = 'Submitting...';
            submitBtn.disabled = true;

            fetch('/admin/social-recognition/peer-recognition', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                }
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Recognition submitted successfully!');
                        $('#recognitionModal').modal('hide');
                        location.reload();
                    } else {
                        alert('Error: ' + (data.message || 'Failed to submit recognition'));
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error submitting recognition');
                })
                .finally(() => {
                    submitBtn.textContent = originalText;
                    submitBtn.disabled = false;
                });
        });
    </script>
@endpush