@extends('layouts.admin')

@section('title', 'Job Requisition & Posting - HR1 System')

@section('content')
    <div class="container-fluid">
        <!-- Header with Job Posting Theme -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card bg-gradient-dark text-white">
                    <div class="card-body py-4">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <h2 class="mb-2">
                                    <i class="fe fe-briefcase mr-3"></i>
                                    Job Requisition & Posting Center
                                </h2>
                                <p class="mb-0 opacity-75">Manage HR Staff job requisitions and monitor all available
                                    positions</p>
                            </div>
                            <div class="col-md-4 text-right">
                                <div class="job-summary">
                                    <div class="job-overview">
                                        <div class="job-stat">
                                            <span class="job-number">{{ $stats['total_requests'] }}</span>
                                            <span class="job-label">Total Requests</span>
                                        </div>
                                        <div class="job-stat">
                                            <span class="job-number">{{ $stats['pending_requests'] }}</span>
                                            <span class="job-label">Pending</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Success/Error Messages -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fe fe-check-circle mr-2"></i>
                {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fe fe-alert-circle mr-2"></i>
                {{ session('error') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        <!-- Job Metrics -->
        <div class="row mb-4">
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="job-card active">
                    <div class="job-icon">
                        <i class="fe fe-file-text"></i>
                    </div>
                    <div class="job-content">
                        <h3>{{ $stats['total_requests'] }}</h3>
                        <p>Total Requests</p>
                        <div class="job-progress">
                            <div class="progress">
                                <div class="progress-bar bg-dark" style="width: 85%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="job-card pending">
                    <div class="job-icon">
                        <i class="fe fe-clock"></i>
                    </div>
                    <div class="job-content">
                        <h3>{{ $stats['pending_requests'] }}</h3>
                        <p>Pending Requisitions</p>
                        <div class="job-progress">
                            <div class="progress">
                                <div class="progress-bar bg-warning" style="width: 45%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="job-card applications">
                    <div class="job-icon">
                        <i class="fe fe-check-circle"></i>
                    </div>
                    <div class="job-content">
                        <h3>{{ $stats['approved_requests'] }}</h3>
                        <p>Approved Requests</p>
                        <div class="job-progress">
                            <div class="progress">
                                <div class="progress-bar bg-info" style="width: 78%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="job-card departments">
                    <div class="job-icon">
                        <i class="fe fe-x-circle"></i>
                    </div>
                    <div class="job-content">
                        <h3>{{ $stats['rejected_requests'] }}</h3>
                        <p>Rejected Requests</p>
                        <div class="job-progress">
                            <div class="progress">
                                <div class="progress-bar bg-success" style="width: 65%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="row">
            <!-- Job Requisitions Dashboard -->
            <div class="col-lg-8 mb-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">
                                <i class="fe fe-briefcase mr-2 text-dark"></i>
                                HR Staff Job Requisitions
                            </h5>
                            <div class="d-flex align-items-center">
                                <div class="form-check me-3">
                                    <input class="form-check-input" type="checkbox" id="select-all">
                                    <label class="form-check-label" for="select-all">
                                        Select All
                                    </label>
                                </div>
                                <div class="btn-group" role="group">
                                    <a href="/admin/job-requisitions?status=all" 
                                       class="btn btn-outline-dark btn-sm {{ $status === 'all' ? 'active' : '' }}">All</a>
                                    <a href="/admin/job-requisitions?status=pending" 
                                       class="btn btn-outline-warning btn-sm {{ $status === 'pending' ? 'active' : '' }}">Pending</a>
                                    <a href="/admin/job-requisitions?status=approved" 
                                       class="btn btn-outline-success btn-sm {{ $status === 'approved' ? 'active' : '' }}">Approved</a>
                                    <a href="/admin/job-requisitions?status=rejected" 
                                       class="btn btn-outline-danger btn-sm {{ $status === 'rejected' ? 'active' : '' }}">Rejected</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="job-list">
                            @forelse($requisitions as $requisition)
                                <div class="job-item {{ $requisition->status }}" data-status="{{ $requisition->status }}">
                                    <div class="job-header">
                                        <div class="job-info">
                                            <div class="d-flex align-items-center">
                                                <div class="form-check me-3">
                                                    <input class="form-check-input requisition-checkbox" type="checkbox"
                                                        value="{{ $requisition->id }}" id="requisition-{{ $requisition->id }}">
                                                </div>
                                                <div>
                                                    <div class="job-department">
                                                        <i class="fe fe-layers"></i>
                                                        <span>{{ $requisition->department }}</span>
                                                    </div>
                                                    <div class="job-title">
                                                        <h6>{{ $requisition->title }}</h6>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="job-status">
                                            <span class="status-badge {{ $requisition->status }}">
                                                {{ ucfirst($requisition->status) }}
                                            </span>
                                        </div>
                                    </div>

                                    <div class="job-body">
                                        <div class="job-details">
                                            <div class="detail-item">
                                                <i class="fe fe-user mr-1"></i>
                                                <span>{{ $requisition->hrStaff->name ?? 'N/A' }}</span>
                                            </div>
                                            <div class="detail-item">
                                                <i class="fe fe-briefcase mr-1"></i>
                                                <span>{{ ucfirst($requisition->position_type) }}</span>
                                            </div>
                                            <div class="detail-item">
                                                <i class="fe fe-calendar mr-1"></i>
                                                <span>Submitted: {{ $requisition->submitted_at->format('M d, Y') }}</span>
                                            </div>
                                            <div class="detail-item">
                                                <i class="fe fe-alert-triangle mr-1"></i>
                                                <span>{{ ucfirst($requisition->urgency) }} urgency</span>
                                            </div>
                                            <div class="detail-item">
                                                <i class="fe fe-map-pin mr-1"></i>
                                                <span>{{ $requisition->location ?? 'N/A' }}</span>
                                            </div>
                                            <div class="detail-item">
                                                <i class="fe fe-users mr-1"></i>
                                                <span>{{ $requisition->number_of_positions ?? 1 }} position(s)</span>
                                            </div>
                                        </div>

                                        <div class="job-description">
                                            <p>{{ Str::limit($requisition->job_description ?? $requisition->justification, 200) }}
                                            </p>
                                        </div>

                                        <div class="job-requirements">
                                            <div class="requirements-header">
                                                <h6>Requirements:</h6>
                                            </div>
                                            <div class="requirements-list">
                                                <span class="requirement-tag">{{ ucfirst($requisition->position_type) }}</span>
                                                <span class="requirement-tag">{{ $requisition->department }}</span>
                                                <span class="requirement-tag">{{ ucfirst($requisition->urgency) }}
                                                    priority</span>
                                                @if($requisition->salary_min && $requisition->salary_max)
                                                    <span
                                                        class="requirement-tag">${{ number_format($requisition->salary_min, 0) }}-{{ number_format($requisition->salary_max, 0) }}</span>
                                                @endif
                                                @if($requisition->budget_range)
                                                    <span
                                                        class="requirement-tag">${{ number_format($requisition->budget_range, 0) }}</span>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="job-meta">
                                            <div class="meta-item">
                                                <i class="fe fe-user mr-1"></i>
                                                <span>Requested by: {{ $requisition->hrStaff->name ?? 'N/A' }}</span>
                                            </div>
                                            <div class="meta-item">
                                                <i class="fe fe-calendar mr-1"></i>
                                                <span>Submitted: {{ $requisition->submitted_at->format('M d, Y') }}</span>
                                            </div>
                                            <div class="meta-item">
                                                <i class="fe fe-clock mr-1"></i>
                                                <span>{{ $requisition->submitted_at->diffForHumans() }}</span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="job-footer">
                                        <div class="btn-group w-100" role="group">
                                            <button class="btn btn-sm btn-outline-primary"
                                                onclick="viewRequisition({{ $requisition->id }})">
                                                <i class="fe fe-eye"></i> View
                                            </button>
                                            @if($requisition->status === 'pending')
                                                <form action="/admin/job-requisitions/{{ $requisition->id }}/approve" method="POST"
                                                    style="display: inline;" id="approveForm{{ $requisition->id }}">
                                                    @csrf
                                                    <input type="hidden" name="create_job_posting" value="1">
                                                    <input type="hidden" name="approval_notes" value="Approved by admin">
                                                    <button type="submit" class="btn btn-sm btn-outline-success"
                                                        onclick="return confirmApproval({{ $requisition->id }})">
                                                        <i class="fe fe-check"></i> Approve
                                                    </button>
                                                </form>
                                                <form action="/admin/job-requisitions/{{ $requisition->id }}/reject" method="POST"
                                                    style="display: inline;" id="rejectForm{{ $requisition->id }}">
                                                    @csrf
                                                    <input type="hidden" name="admin_notes" value="Rejected by admin">
                                                    <button type="submit" class="btn btn-sm btn-outline-danger"
                                                        onclick="return confirm('Are you sure you want to reject this job requisition?')">
                                                        <i class="fe fe-x"></i> Reject
                                                    </button>
                                                </form>
                                            @endif
                                            @if($requisition->status === 'approved')
                                                @if($requisition->createdJob)
                                                    <button class="btn btn-sm btn-outline-info" disabled>
                                                        <i class="fe fe-check"></i> Job Created
                                                    </button>
                                                @else
                                                    <button class="btn btn-sm btn-outline-info"
                                                        onclick="createJobPosting({{ $requisition->id }})">
                                                        <i class="fe fe-upload"></i> Create Job
                                                    </button>
                                                @endif
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center py-5">
                                    <div class="empty-state">
                                        <i class="fe fe-briefcase fe-48 text-muted mb-3"></i>
                                        <h5>No job requisitions available</h5>
                                        <p class="text-muted">Job requisitions will appear here once submitted by HR staff.</p>
                                    </div>
                                </div>
                            @endforelse
                        </div>

                        <!-- Pagination -->
                        <div class="d-flex justify-content-center mt-4">
                            {{ $requisitions->links() }}
                        </div>
                    </div>
                </div>
            </div>

            <!-- Job Management -->
            <div class="col-lg-4 mb-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0">
                        <h6 class="mb-0">
                            <i class="fe fe-settings mr-2 text-primary"></i>
                            Job Actions
                        </h6>
                    </div>
                    <div class="card-body">
                        <a class="btn btn-dark btn-block mb-3" href="{{ route('admin.job-requisitions.create') }}">
                            <i class="fe fe-plus mr-2"></i>Create Requisition
                        </a>
                        <button class="btn btn-outline-primary btn-block mb-3 bulk-action-btn" onclick="bulkApprove()"
                            disabled>
                            <i class="fe fe-check mr-2"></i>Bulk Approve
                        </button>
                        <button class="btn btn-outline-info btn-block mb-3 bulk-action-btn" onclick="bulkPost()" disabled>
                            <i class="fe fe-upload mr-2"></i>Bulk Post
                        </button>
                        <a class="btn btn-outline-dark btn-block"
                            href="{{ url('/admin/job-requisitions/export?status=all') }}">
                            <i class="fe fe-download mr-2"></i>Export Report
                        </a>
                    </div>
                </div>

                <!-- Department Overview -->
                <div class="card border-0 shadow-sm mt-4">
                    <div class="card-header bg-white border-0">
                        <h6 class="mb-0">
                            <i class="fe fe-layers mr-2 text-success"></i>
                            Department Overview
                        </h6>
                    </div>
                    <div class="card-body">
                        @php
                            $departments = $requisitions->groupBy('department');
                        @endphp
                        @foreach($departments->take(3) as $department => $deptRequisitions)
                            <div class="department-item">
                                <div class="department-icon">
                                    <i class="fe fe-briefcase"></i>
                                </div>
                                <div class="department-content">
                                    <div class="department-name">{{ $department }}</div>
                                    <div class="department-stats">
                                        <span class="stat-item">{{ $deptRequisitions->count() }} requests</span>
                                        <span class="stat-item">{{ $deptRequisitions->where('status', 'pending')->count() }}
                                            pending</span>
                                    </div>
                                </div>
                                <div class="department-progress">
                                    <div class="progress-ring">
                                        <svg width="40" height="40">
                                            <circle cx="20" cy="20" r="15" fill="none" stroke="#e9ecef" stroke-width="3" />
                                            <circle cx="20" cy="20" r="15" fill="none" stroke="#28a745" stroke-width="3"
                                                stroke-dasharray="{{ ($deptRequisitions->where('status', 'approved')->count() / $deptRequisitions->count()) * 100 }} 100"
                                                stroke-dashoffset="0" transform="rotate(-90 20 20)" />
                                        </svg>
                                        <span
                                            class="progress-text">{{ round(($deptRequisitions->where('status', 'approved')->count() / $deptRequisitions->count()) * 100) }}%</span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Job Analytics -->
                <div class="card border-0 shadow-sm mt-4">
                    <div class="card-header bg-white border-0">
                        <h6 class="mb-0">
                            <i class="fe fe-bar-chart-2 mr-2 text-info"></i>
                            Job Analytics
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="analytics-item">
                            <div class="analytics-label">Average Time to Review</div>
                            <div class="analytics-value">2.5 days</div>
                        </div>

                        <div class="analytics-item">
                            <div class="analytics-label">Approval Rate</div>
                            <div class="analytics-value">
                                {{ $stats['total_requests'] > 0 ? round(($stats['approved_requests'] / $stats['total_requests']) * 100) : 0 }}%
                            </div>
                        </div>

                        <div class="analytics-item">
                            <div class="analytics-label">Pending Requests</div>
                            <div class="analytics-value">{{ $stats['pending_requests'] }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
    <script>     function viewRequisition(requisitionId) {         window.location.href = `/admin/job-requisitions/${requisitionId}`;     }
         function confirmApproval(requisitionId) {         if (confirm('Are you sure you want to approve this job requisition? This will automatically create a job posting.')) {             const button = document.querySelector(`#approveForm${requisitionId} button[type="submit"]`);             if (button) {                 const originalText = button.innerHTML;                 button.innerHTML = '<i class="fe fe-loader fe-spin"></i> Approving...';                 button.disabled = true;             }             document.getElementById(`approveForm${requisitionId}`).submit();             return true;         }         return false;     }
         function createJobPosting(requisitionId) {         if (confirm('Job postings are created on approval. View this requisition details?')) {             window.location.href = `/admin/job-requisitions/${requisitionId}`;         }     }
         function createRequisition() {         window.location.href = "{{ route('admin.job-requisitions.create') }}";     }
         function bulkApprove() {         const selectedRequisitions = Array.from(document.querySelectorAll('.requisition-checkbox:checked')).map(cb => cb.value);         if (selectedRequisitions.length === 0) {             alert('Please select at least one requisition to approve.');             return;         }         if (!confirm(`Approve ${selectedRequisitions.length} requisition(s)? Jobs will be created automatically.`)) return;
             const form = document.createElement('form');         form.method = 'POST';         form.action = '/admin/job-requisitions/bulk-approve';
             const token = document.createElement('input');         token.type = 'hidden';         token.name = '_token';         token.value = '{{ csrf_token() }}';         form.appendChild(token);
             selectedRequisitions.forEach(id => {             const input = document.createElement('input');             input.type = 'hidden';             input.name = 'requisition_ids[]';             input.value = id;             form.appendChild(input);         });
             document.body.appendChild(form);         form.submit();     }
         function bulkPost() {         const selectedRequisitions = Array.from(document.querySelectorAll('.requisition-checkbox:checked')).map(cb => cb.value);         if (selectedRequisitions.length === 0) {             alert('Please select at least one approved requisition to create job postings.');             return;         }         if (!confirm(`Create job postings for ${selectedRequisitions.length} approved requisition(s)?`)) return;
             const form = document.createElement('form');         form.method = 'POST';         form.action = '/admin/job-requisitions/bulk-create-jobs';
             const token = document.createElement('input');         token.type = 'hidden';         token.name = '_token';         token.value = '{{ csrf_token() }}';         form.appendChild(token);
             selectedRequisitions.forEach(id => {             const input = document.createElement('input');             input.type = 'hidden';             input.name = 'requisition_ids[]';             input.value = id;             form.appendChild(input);         });
             document.body.appendChild(form);         form.submit();     }
         function exportReport() {         const active = document.querySelector('.btn-group .btn.active');         const status = active ? active.textContent.trim().toLowerCase() : 'all';         window.location.href = `/admin/job-requisitions/export?status=${encodeURIComponent(status)}`;     }
         function toggleSelectAll() {         const isChecked = document.getElementById('select-all').checked;         document.querySelectorAll('.requisition-checkbox').forEach(cb => cb.checked = isChecked);         updateBulkActions();     }
         function updateBulkActions() {         const selectedCount = document.querySelectorAll('.requisition-checkbox:checked').length;         const disabled = selectedCount === 0;         document.querySelectorAll('.bulk-action-btn').forEach(btn => {             if (!btn.dataset.originalText) btn.dataset.originalText = btn.textContent;             btn.disabled = disabled;             btn.textContent = disabled ? btn.dataset.originalText : `${btn.dataset.originalText} (${selectedCount})`;         });     }
         document.addEventListener('DOMContentLoaded', function () {         // Ensure scripts are loaded and buttons are clickable         document.getElementById('select-all')?.addEventListener('change', toggleSelectAll);         document.querySelectorAll('.requisition-checkbox').forEach(cb => cb.addEventListener('change', updateBulkActions));         updateBulkActions();     });
    </script>
@endpush

@push('styles')
    <style>
        .bg-gradient-dark {
            background: linear-gradient(135deg, #343a40 0%, #212529 100%);
        }

        .job-summary {
            text-align: center;
        }

        .job-overview {
            display: flex;
            justify-content: space-around;
        }

        .job-stat {
            text-align: center;
        }

        .job-number {
            font-size: 1.5rem;
            font-weight: bold;
            display: block;
        }

        .job-label {
            font-size: 0.75rem;
            opacity: 0.8;
        }

        .job-card {
            background: white;
            border-radius: 1rem;
            padding: 1.5rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            transition: transform 0.2s;
            height: 100%;
            border-left: 4px solid;
        }

        .job-card:hover {
            transform: translateY(-4px);
        }

        .job-card.active {
            border-left-color: #343a40;
        }

        .job-card.pending {
            border-left-color: #ffc107;
        }

        .job-card.applications {
            border-left-color: #17a2b8;
        }

        .job-card.departments {
            border-left-color: #28a745;
        }

        .job-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 1rem;
        }

        .job-card.active .job-icon {
            background: #e9ecef;
            color: #343a40;
        }

        .job-card.pending .job-icon {
            background: #fff3cd;
            color: #ffc107;
        }

        .job-card.applications .job-icon {
            background: #d1ecf1;
            color: #17a2b8;
        }

        .job-card.departments .job-icon {
            background: #d4edda;
            color: #28a745;
        }

        .job-content h3 {
            font-size: 2rem;
            font-weight: bold;
            margin-bottom: 0.5rem;
        }

        .job-progress {
            margin-top: 1rem;
        }

        .job-list {
            display: grid;
            gap: 1rem;
        }

        .job-item {
            background: white;
            border: 1px solid #e9ecef;
            border-radius: 0.75rem;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .job-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .job-item.approved {
            border-left: 4px solid #28a745;
        }

        .job-item.pending {
            border-left: 4px solid #ffc107;
        }

        .job-item.rejected {
            border-left: 4px solid #dc3545;
        }

        .job-header {
            padding: 1rem;
            background: #f8f9fa;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .job-info {
            flex: 1;
        }

        .job-department {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.875rem;
            color: #6c757d;
            margin-bottom: 0.5rem;
        }

        .job-title h6 {
            font-weight: bold;
            margin-bottom: 0;
            color: #343a40;
        }

        .status-badge {
            padding: 0.25rem 0.75rem;
            border-radius: 1rem;
            font-size: 0.75rem;
            font-weight: bold;
        }

        .status-badge.pending {
            background: #fff3cd;
            color: #856404;
        }

        .status-badge.approved {
            background: #d4edda;
            color: #155724;
        }

        .status-badge.rejected {
            background: #f8d7da;
            color: #721c24;
        }

        .job-body {
            padding: 1rem;
        }

        .job-details {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 0.5rem;
            margin-bottom: 1rem;
        }

        .detail-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.875rem;
            color: #6c757d;
        }

        .job-description {
            background: #f8f9fa;
            padding: 0.75rem;
            border-radius: 0.5rem;
            font-size: 0.875rem;
            color: #495057;
            margin-bottom: 1rem;
        }

        .job-requirements {
            margin-bottom: 1rem;
        }

        .requirements-header h6 {
            font-weight: bold;
            margin-bottom: 0.5rem;
            color: #343a40;
        }

        .requirements-list {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
        }

        .requirement-tag {
            background: #e9ecef;
            color: #495057;
            padding: 0.25rem 0.5rem;
            border-radius: 0.25rem;
            font-size: 0.75rem;
            font-weight: 500;
        }

        .job-meta {
            display: flex;
            justify-content: space-between;
            font-size: 0.75rem;
            color: #6c757d;
            margin-bottom: 1rem;
        }

        .job-footer {
            padding: 1rem;
            background: #f8f9fa;
            border-top: 1px solid #e9ecef;
        }

        .department-item {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1rem;
            border-bottom: 1px solid #e9ecef;
        }

        .department-item:last-child {
            border-bottom: none;
        }

        .department-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #e9ecef;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            color: #6c757d;
        }

        .department-content {
            flex: 1;
        }

        .department-name {
            font-weight: 500;
            font-size: 0.875rem;
            margin-bottom: 0.25rem;
        }

        .department-stats {
            display: flex;
            gap: 1rem;
            font-size: 0.75rem;
            color: #6c757d;
        }

        .progress-ring {
            position: relative;
            display: inline-block;
        }

        .progress-text {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            font-weight: bold;
            font-size: 0.75rem;
        }

        .analytics-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.75rem 0;
            border-bottom: 1px solid #e9ecef;
        }

        .analytics-item:last-child {
            border-bottom: none;
        }

        .analytics-label {
            font-size: 0.875rem;
            color: #6c757d;
        }

        .analytics-value {
            font-weight: bold;
            color: #343a40;
        }

        .empty-state {
            color: #6c757d;
        }

        .opacity-75 {
            opacity: 0.75;
        }
    </style>
@endpush