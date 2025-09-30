@extends('layouts.admin')

@section('title', 'Candidate Profiles - HR1 System')

@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-end mb-3">
            <a href="{{ route('admin.settings.index') }}" class="btn btn-outline-secondary btn-sm mr-2">
                <i class="fe fe-settings mr-1"></i> System Settings
            </a>
            <a href="{{ route('admin.profile-settings') }}" class="btn btn-outline-secondary btn-sm">
                <i class="fe fe-user mr-1"></i> Profile Settings
            </a>
        </div>
        <!-- Header with Profile Theme -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card bg-gradient-secondary text-white">
                    <div class="card-body py-4">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <h2 class="mb-2">
                                    <i class="fe fe-user-check mr-3"></i>
                                    Candidate Profile Center
                                </h2>
                                <p class="mb-0 opacity-75">AI-powered candidate ranking and profile generation</p>
                            </div>
                            <div class="col-md-4 text-right">
                                <div class="profile-summary">
                                    <div class="profile-overview">
                                        <div class="profile-stat">
                                            <span class="profile-number">4.2</span>
                                            <span class="profile-label">Avg Rating</span>
                                        </div>
                                        <div class="profile-stat">
                                            <span class="profile-number">89</span>
                                            <span class="profile-label">Profiles</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Profile Metrics -->
        <div class="row mb-4">
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="profile-card top">
                    <div class="profile-icon">
                        <i class="fe fe-award"></i>
                    </div>
                    <div class="profile-content">
                        <h3>{{ $stats['top_candidates'] ?? 12 }}</h3>
                        <p>Top Candidates</p>
                        <div class="profile-progress">
                            <div class="progress">
                                <div class="progress-bar bg-warning" style="width: 85%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="profile-card generated">
                    <div class="profile-icon">
                        <i class="fe fe-user-plus"></i>
                    </div>
                    <div class="profile-content">
                        <h3>{{ $stats['generated'] ?? 89 }}</h3>
                        <p>Profiles Generated</p>
                        <div class="profile-progress">
                            <div class="progress">
                                <div class="progress-bar bg-success" style="width: 92%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="profile-card pending">
                    <div class="profile-icon">
                        <i class="fe fe-clock"></i>
                    </div>
                    <div class="profile-content">
                        <h3>{{ $stats['pending'] ?? 15 }}</h3>
                        <p>Pending Generation</p>
                        <div class="profile-progress">
                            <div class="progress">
                                <div class="progress-bar bg-info" style="width: 35%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="profile-card assigned">
                    <div class="profile-icon">
                        <i class="fe fe-users"></i>
                    </div>
                    <div class="profile-content">
                        <h3>{{ $stats['assigned'] ?? 67 }}</h3>
                        <p>Assigned to HR</p>
                        <div class="profile-progress">
                            <div class="progress">
                                <div class="progress-bar bg-primary" style="width: 78%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="row">
            <!-- Candidate Profiles Dashboard -->
            <div class="col-lg-8 mb-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">
                                <i class="fe fe-user-check mr-2 text-secondary"></i>
                                Candidate Profiles
                            </h5>
                            <div class="btn-group" role="group">
                                <button type="button" class="btn btn-outline-secondary btn-sm active">All</button>
                                <button type="button" class="btn btn-outline-warning btn-sm">Top Rated</button>
                                <button type="button" class="btn btn-outline-info btn-sm">Recent</button>
                                <button type="button" class="btn btn-outline-primary btn-sm">Assigned</button>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="profile-list">
                            @forelse($candidates as $candidate)
                                <div class="profile-item {{ $candidate->ranking_tier ?? 'silver' }}">
                                    <div class="profile-header">
                                        <div class="candidate-info">
                                            <div class="candidate-avatar">
                                                <i class="fe fe-user"></i>
                                            </div>
                                            <div class="candidate-details">
                                                <h6 class="candidate-name">{{ $candidate->user->name ?? 'Unknown Candidate' }}
                                                </h6>
                                                <span
                                                    class="candidate-position">{{ $candidate->user->position_applied ?? 'Software Developer' }}</span>
                                            </div>
                                        </div>
                                        <div class="profile-ranking">
                                            <div class="ranking-badge {{ $candidate->ranking_tier ?? 'silver' }}">
                                                <i class="fe fe-star"></i>
                                                {{ ucfirst($candidate->ranking_tier ?? 'silver') }}
                                            </div>
                                            <div class="ranking-score">
                                                <span class="score-number">{{ $candidate->overall_rank ?? '85' }}</span>
                                                <span class="score-label">/100</span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="profile-body">
                                        <div class="profile-skills">
                                            <div class="skill-item">
                                                <span class="skill-label">Experience</span>
                                                <div class="skill-bar">
                                                    <div class="skill-progress"
                                                        style="width: {{ $candidate->experience_score ?? 85 }}%"></div>
                                                </div>
                                                <span class="skill-score">{{ $candidate->experience_score ?? 85 }}%</span>
                                            </div>
                                            <div class="skill-item">
                                                <span class="skill-label">Skills</span>
                                                <div class="skill-bar">
                                                    <div class="skill-progress"
                                                        style="width: {{ $candidate->skill_score ?? 78 }}%"></div>
                                                </div>
                                                <span class="skill-score">{{ $candidate->skill_score ?? 78 }}%</span>
                                            </div>
                                            <div class="skill-item">
                                                <span class="skill-label">Education</span>
                                                <div class="skill-bar">
                                                    <div class="skill-progress"
                                                        style="width: {{ $candidate->education_score ?? 92 }}%"></div>
                                                </div>
                                                <span class="skill-score">{{ $candidate->education_score ?? 92 }}%</span>
                                            </div>
                                        </div>

                                        <div class="profile-meta">
                                            <div class="meta-item">
                                                <i class="fe fe-calendar mr-1"></i>
                                                <span>Applied:
                                                    {{ $candidate->user->created_at ? $candidate->user->created_at->format('Y-m-d') : '2024-01-15' }}</span>
                                            </div>
                                            <div class="meta-item">
                                                <i class="fe fe-user mr-1"></i>
                                                <span>HR Staff:
                                                    {{ $candidate->assigned_hr_staff ? implode(', ', $candidate->assigned_hr_staff) : 'Not Assigned' }}</span>
                                            </div>
                                            <div class="meta-item">
                                                <i class="fe fe-tag mr-1"></i>
                                                <span>Status: {{ $candidate->user->status ?? 'Active' }}</span>
                                            </div>
                                        </div>

                                        <div class="profile-summary">
                                            <p>{{ $candidate->profile_summary ?? 'Strong technical background with 5+ years of experience in web development. Excellent problem-solving skills and team collaboration abilities.' }}
                                            </p>
                                        </div>
                                    </div>

                                    <div class="profile-footer">
                                        <div class="btn-group w-100" role="group">
                                            <button class="btn btn-sm btn-outline-primary"
                                                onclick="viewProfile({{ $candidate->user_id ?? 1 }})">
                                                <i class="fe fe-eye"></i> View
                                            </button>
                                            <button class="btn btn-sm btn-outline-success"
                                                onclick="generateProfile({{ $candidate->user_id ?? 1 }})">
                                                <i class="fe fe-refresh-cw"></i> Generate
                                            </button>
                                            <button class="btn btn-sm btn-outline-warning"
                                                onclick="assignToHr({{ $candidate->user_id ?? 1 }})">
                                                <i class="fe fe-user-plus"></i> Assign
                                            </button>
                                            <button class="btn btn-sm btn-outline-info"
                                                onclick="updateRanking({{ $candidate->id ?? 1 }})">
                                                <i class="fe fe-star"></i> Rank
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center py-5">
                                    <div class="empty-state">
                                        <i class="fe fe-user-check fe-48 text-muted mb-3"></i>
                                        <h5>No candidate profiles available</h5>
                                        <p class="text-muted">Profiles will be generated automatically for new applicants.</p>
                                    </div>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

            <!-- Profile Management -->
            <div class="col-lg-4 mb-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0">
                        <h6 class="mb-0">
                            <i class="fe fe-settings mr-2 text-primary"></i>
                            Profile Actions
                        </h6>
                    </div>
                    <div class="card-body">
                        <button class="btn btn-secondary btn-block mb-3">
                            <i class="fe fe-refresh-cw mr-2"></i>Generate All Profiles
                        </button>
                        <button class="btn btn-outline-primary btn-block mb-3">
                            <i class="fe fe-users mr-2"></i>Bulk Assign
                        </button>
                        <button class="btn btn-outline-warning btn-block mb-3">
                            <i class="fe fe-star mr-2"></i>Update Rankings
                        </button>
                        <button class="btn btn-outline-info btn-block">
                            <i class="fe fe-download mr-2"></i>Export Profiles
                        </button>
                    </div>
                </div>

                <!-- Top Candidates -->
                <div class="card border-0 shadow-sm mt-4">
                    <div class="card-header bg-white border-0">
                        <h6 class="mb-0">
                            <i class="fe fe-award mr-2 text-warning"></i>
                            Top Candidates
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="top-candidate-item">
                            <div class="candidate-rank">
                                <span class="rank-number">1</span>
                            </div>
                            <div class="candidate-avatar">
                                <i class="fe fe-user"></i>
                            </div>
                            <div class="candidate-content">
                                <div class="candidate-name">John Doe</div>
                                <div class="candidate-position">Software Developer</div>
                                <div class="candidate-score">Score: 95/100</div>
                            </div>
                            <div class="candidate-tier">
                                <i class="fe fe-star text-warning"></i>
                            </div>
                        </div>

                        <div class="top-candidate-item">
                            <div class="candidate-rank">
                                <span class="rank-number">2</span>
                            </div>
                            <div class="candidate-avatar">
                                <i class="fe fe-user"></i>
                            </div>
                            <div class="candidate-content">
                                <div class="candidate-name">Jane Smith</div>
                                <div class="candidate-position">UX Designer</div>
                                <div class="candidate-score">Score: 92/100</div>
                            </div>
                            <div class="candidate-tier">
                                <i class="fe fe-star text-warning"></i>
                            </div>
                        </div>

                        <div class="top-candidate-item">
                            <div class="candidate-rank">
                                <span class="rank-number">3</span>
                            </div>
                            <div class="candidate-avatar">
                                <i class="fe fe-user"></i>
                            </div>
                            <div class="candidate-content">
                                <div class="candidate-name">Mike Wilson</div>
                                <div class="candidate-position">Product Manager</div>
                                <div class="candidate-score">Score: 89/100</div>
                            </div>
                            <div class="candidate-tier">
                                <i class="fe fe-star text-warning"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Ranking Analytics -->
                <div class="card border-0 shadow-sm mt-4">
                    <div class="card-header bg-white border-0">
                        <h6 class="mb-0">
                            <i class="fe fe-bar-chart-2 mr-2 text-info"></i>
                            Ranking Analytics
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="analytics-item">
                            <div class="analytics-label">Average Score</div>
                            <div class="analytics-value">82.5</div>
                        </div>

                        <div class="analytics-item">
                            <div class="analytics-label">Top Tier %</div>
                            <div class="analytics-value">15%</div>
                        </div>

                        <div class="analytics-item">
                            <div class="analytics-label">Profile Accuracy</div>
                            <div class="analytics-value">94%</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Profile Modal -->
    <div class="modal fade" id="profileModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-gradient-secondary text-white">
                    <h5 class="modal-title">
                        <i class="fe fe-user-check mr-2"></i>
                        Candidate Profile
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <div class="modal-body" id="profileModalBody">
                    <!-- Content will be loaded here by JavaScript -->
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        <i class="fe fe-x mr-1"></i>Cancel
                    </button>
                    <button type="submit" class="btn btn-secondary">
                        <i class="fe fe-save mr-1"></i>Save Profile
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Assign Modal -->
    <div class="modal fade" id="assignModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-gradient-secondary text-white">
                    <h5 class="modal-title">
                        <i class="fe fe-user-plus mr-2"></i>
                        Assign Candidate to HR
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <form id="assignForm" method="POST">
                    @csrf
                    <div class="modal-body">
                        <input type="hidden" name="candidate_id" id="candidate_id">
                        <div class="form-group">
                            <label class="font-weight-bold">
                                <i class="fe fe-user mr-1"></i>Assigned HR Staff
                            </label>
                            <select name="hr_staff_id" class="form-control" required>
                                <option value="">Select HR Staff</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">
                            <i class="fe fe-x mr-1"></i>Cancel
                        </button>
                        <button type="submit" class="btn btn-secondary">
                            <i class="fe fe-save mr-1"></i>Assign
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
    <script>
        function viewProfile(candidateId) {
            console.log('Viewing profile for candidate:', candidateId);

            // Show loading modal
            $('#profileModal').modal('show');
            $('#profileModalBody').html('<div class="text-center"><i class="fe fe-loader fe-spin"></i> Loading profile...</div>');

            // Fetch candidate profile data
            fetch(`/admin/candidate-profiles/${candidateId}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const candidate = data.candidate;
                        $('#profileModalBody').html(`
                                    <div class="row">
                                        <div class="col-md-6">
                                            <h6 class="text-muted">Personal Information</h6>
                                            <p><strong>Name:</strong> ${candidate.first_name} ${candidate.last_name}</p>
                                            <p><strong>Email:</strong> ${candidate.email}</p>
                                            <p><strong>Phone:</strong> ${candidate.phone || 'N/A'}</p>
                                            <p><strong>Location:</strong> ${candidate.location || 'N/A'}</p>
                                        </div>
                                        <div class="col-md-6">
                                            <h6 class="text-muted">Professional Details</h6>
                                            <p><strong>Experience:</strong> ${candidate.years_experience || 'N/A'} years</p>
                                            <p><strong>Education:</strong> ${candidate.education_level || 'N/A'}</p>
                                            <p><strong>Skills:</strong> ${candidate.skills || 'N/A'}</p>
                                            <p><strong>Status:</strong> <span class="badge badge-${candidate.status === 'active' ? 'success' : 'secondary'}">${candidate.status}</span></p>
                                        </div>
                                    </div>
                                    <hr>
                                    <h6 class="text-muted">Profile Summary</h6>
                                    <div class="bg-light p-3 rounded">
                                        <p>${candidate.profile_summary || 'No summary available'}</p>
                                    </div>
                                `);
                    } else {
                        $('#profileModalBody').html('<div class="alert alert-danger">Error loading profile</div>');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    $('#profileModalBody').html('<div class="alert alert-danger">Error loading profile</div>');
                });
        }

        function generateProfile(candidateId) {
            console.log('Generating profile for candidate:', candidateId);

            if (confirm('Generate AI-powered profile analysis for this candidate?')) {
                // Show loading state
                const btn = event.target;
                const originalText = btn.innerHTML;
                btn.innerHTML = '<i class="fe fe-loader fe-spin"></i> Generating...';
                btn.disabled = true;

                fetch(`/admin/candidate-profiles/${candidateId}/generate`, {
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
                            alert('Profile generated successfully!');
                            location.reload();
                        } else {
                            alert('Error: ' + (data.message || 'Failed to generate profile'));
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Error generating profile: ' + error.message);
                    })
                    .finally(() => {
                        btn.innerHTML = originalText;
                        btn.disabled = false;
                    });
            }
        }

        function assignToHr(candidateId) {
            console.log('Assigning candidate to HR:', candidateId);

            // Show assignment modal
            $('#assignModal').modal('show');
            document.getElementById('candidate_id').value = candidateId;

            // Set form action to assign endpoint
            const form = document.getElementById('assignForm');
            form.action = '{{ route('admin.candidate-profiles.assign') }}';

            // Load available HR staff
            fetch('{{ route('admin.hr-staff.list') }}')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const select = document.getElementById('hr_staff_id');
                        select.innerHTML = '<option value="">Select HR Staff...</option>';
                        data.hr_staff.forEach(staff => {
                            select.innerHTML += `<option value="${staff.id}">${staff.name} (${staff.department})</option>`;
                        });
                    }
                })
                .catch(error => {
                    console.error('Error loading HR staff:', error);
                });
        }

        function updateRanking(candidateId) {
            console.log('Updating ranking for candidate:', candidateId);

            const newRanking = prompt('Enter new ranking (1-10):');
            if (newRanking && !isNaN(newRanking) && newRanking >= 1 && newRanking <= 10) {
                fetch(`/admin/candidate-profiles/${candidateId}/ranking`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({ ranking: parseInt(newRanking) })
                })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            alert('Ranking updated successfully!');
                            location.reload();
                        } else {
                            alert('Error: ' + (data.message || 'Failed to update ranking'));
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Error updating ranking: ' + error.message);
                    });
            } else if (newRanking !== null) {
                alert('Please enter a valid ranking between 1 and 10');
            }
        }

        // Handle assignment form submission
        document.getElementById('assignForm').addEventListener('submit', function (e) {
            e.preventDefault();

            const formData = new FormData(this);
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.textContent;

            submitBtn.textContent = 'Assigning...';
            submitBtn.disabled = true;

            fetch(this.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                }
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Candidate assigned successfully!');
                        $('#assignModal').modal('hide');
                        location.reload();
                    } else {
                        alert('Error: ' + (data.message || 'Failed to assign candidate'));
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error assigning candidate');
                })
                .finally(() => {
                    submitBtn.textContent = originalText;
                    submitBtn.disabled = false;
                });
        });
    </script>
@endpush

@push('styles')
    <style>
        .bg-gradient-secondary {
            background: linear-gradient(135deg, #6c757d 0%, #5a6268 100%);
        }

        .profile-summary {
            text-align: center;
        }

        .profile-overview {
            display: flex;
            justify-content: space-around;
        }

        .profile-stat {
            text-align: center;
        }

        .profile-number {
            font-size: 1.5rem;
            font-weight: bold;
            display: block;
        }

        .profile-label {
            font-size: 0.75rem;
            opacity: 0.8;
        }

        .profile-card {
            background: white;
            border-radius: 1rem;
            padding: 1.5rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            transition: transform 0.2s;
            height: 100%;
            border-left: 4px solid;
        }

        .profile-card:hover {
            transform: translateY(-4px);
        }

        .profile-card.top {
            border-left-color: #ffc107;
        }

        .profile-card.generated {
            border-left-color: #28a745;
        }

        .profile-card.pending {
            border-left-color: #17a2b8;
        }

        .profile-card.assigned {
            border-left-color: #007bff;
        }

        .profile-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 1rem;
        }

        .profile-card.top .profile-icon {
            background: #fff3cd;
            color: #ffc107;
        }

        .profile-card.generated .profile-icon {
            background: #d4edda;
            color: #28a745;
        }

        .profile-card.pending .profile-icon {
            background: #d1ecf1;
            color: #17a2b8;
        }

        .profile-card.assigned .profile-icon {
            background: #cce7ff;
            color: #007bff;
        }

        .profile-content h3 {
            font-size: 2rem;
            font-weight: bold;
            margin-bottom: 0.5rem;
        }

        .profile-progress {
            margin-top: 1rem;
        }

        .profile-list {
            display: grid;
            gap: 1rem;
        }

        .profile-item {
            background: white;
            border: 1px solid #e9ecef;
            border-radius: 0.75rem;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .profile-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .profile-item.gold {
            border-left: 4px solid #ffc107;
        }

        .profile-item.silver {
            border-left: 4px solid #6c757d;
        }

        .profile-item.bronze {
            border-left: 4px solid #cd7f32;
        }

        .profile-header {
            padding: 1rem;
            background: #f8f9fa;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .candidate-info {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .candidate-avatar {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            background: #e9ecef;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            color: #6c757d;
        }

        .candidate-name {
            font-weight: bold;
            margin-bottom: 0.25rem;
        }

        .candidate-position {
            font-size: 0.875rem;
            color: #6c757d;
        }

        .profile-ranking {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0.5rem;
        }

        .ranking-badge {
            padding: 0.25rem 0.75rem;
            border-radius: 1rem;
            font-size: 0.75rem;
            font-weight: bold;
            display: flex;
            align-items: center;
            gap: 0.25rem;
        }

        .ranking-badge.gold {
            background: #fff3cd;
            color: #856404;
        }

        .ranking-badge.silver {
            background: #e9ecef;
            color: #495057;
        }

        .ranking-badge.bronze {
            background: #f8f9fa;
            color: #6c757d;
        }

        .ranking-score {
            text-align: center;
        }

        .score-number {
            font-size: 1.25rem;
            font-weight: bold;
            color: #343a40;
        }

        .score-label {
            font-size: 0.875rem;
            color: #6c757d;
        }

        .profile-body {
            padding: 1rem;
        }

        .profile-skills {
            margin-bottom: 1rem;
        }

        .skill-item {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 0.75rem;
        }

        .skill-label {
            min-width: 80px;
            font-size: 0.875rem;
            font-weight: 500;
        }

        .skill-bar {
            flex: 1;
            height: 8px;
            background: #e9ecef;
            border-radius: 4px;
            overflow: hidden;
        }

        .skill-progress {
            height: 100%;
            background: linear-gradient(90deg, #007bff, #0056b3);
            border-radius: 4px;
            transition: width 0.3s ease;
        }

        .skill-score {
            min-width: 40px;
            font-size: 0.75rem;
            font-weight: bold;
            color: #343a40;
        }

        .profile-meta {
            display: flex;
            justify-content: space-between;
            font-size: 0.75rem;
            color: #6c757d;
            margin-bottom: 1rem;
        }

        .profile-summary {
            background: #f8f9fa;
            padding: 0.75rem;
            border-radius: 0.5rem;
            font-size: 0.875rem;
            color: #495057;
        }

        .profile-footer {
            padding: 1rem;
            background: #f8f9fa;
            border-top: 1px solid #e9ecef;
        }

        .top-candidate-item {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1rem;
            border-bottom: 1px solid #e9ecef;
        }

        .top-candidate-item:last-child {
            border-bottom: none;
        }

        .candidate-rank {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: #ffc107;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            color: #343a40;
        }

        .candidate-content {
            flex: 1;
        }

        .candidate-content .candidate-name {
            font-weight: 500;
            font-size: 0.875rem;
            margin-bottom: 0.25rem;
        }

        .candidate-content .candidate-position {
            font-size: 0.75rem;
            color: #6c757d;
            margin-bottom: 0.25rem;
        }

        .candidate-content .candidate-score {
            font-size: 0.75rem;
            font-weight: bold;
            color: #28a745;
        }

        .candidate-tier {
            font-size: 1.25rem;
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

        .skill-scores {
            display: grid;
            gap: 1rem;
        }

        .skill-score-item {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .skill-score-item label {
            min-width: 120px;
            font-size: 0.875rem;
            font-weight: 500;
        }

        .skill-score-item .form-control-range {
            flex: 1;
        }

        .skill-score-item .score-display {
            min-width: 50px;
            font-weight: bold;
            color: #007bff;
        }

        .empty-state {
            color: #6c757d;
        }

        .opacity-75 {
            opacity: 0.75;
        }
    </style>
@endpush