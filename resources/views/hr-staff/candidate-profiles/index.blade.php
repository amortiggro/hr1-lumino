@extends('layouts.hr-staff')

@section('title', 'Candidate Profiles')

@section('content')
    <div class="row justify-content-center">
        <div class="col-12">
            <!-- Page Header -->
            <div class="page-header">
                <div class="row align-items-center">
                    <div class="col">
                        <h3 class="page-title">
                            <i class="fe fe-users mr-2"></i>Candidate Profiles
                        </h3>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('hr-staff.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item active">Candidate Profiles</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Statistics Cards -->
            <div class="row">
                <div class="col-md-3">
                    <div class="card shadow border-0">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="circle circle-sm bg-primary">
                                    <i class="fe fe-users text-white"></i>
                                </div>
                                <div class="ml-3">
                                    <h6 class="mb-0">{{ $stats['total_profiles'] ?? 0 }}</h6>
                                    <small class="text-muted">Total Profiles</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card shadow border-0">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="circle circle-sm bg-success">
                                    <i class="fe fe-star text-white"></i>
                                </div>
                                <div class="ml-3">
                                    <h6 class="mb-0">{{ $stats['top_candidates'] ?? 0 }}</h6>
                                    <small class="text-muted">Top Candidates</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card shadow border-0">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="circle circle-sm bg-info">
                                    <i class="fe fe-bar-chart text-white"></i>
                                </div>
                                <div class="ml-3">
                                    <h6 class="mb-0">{{ number_format($stats['average_ranking'] ?? 0, 1) }}</h6>
                                    <small class="text-muted">Avg Ranking</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card shadow border-0">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="circle circle-sm bg-warning">
                                    <i class="fe fe-clock text-white"></i>
                                </div>
                                <div class="ml-3">
                                    <h6 class="mb-0">{{ $stats['profiles_updated_today'] ?? 0 }}</h6>
                                    <small class="text-muted">Updated Today</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Candidate Profiles Table -->
            <div class="row mt-4">
                <div class="col-12">
                    <div class="card shadow border-0">
                        <div class="card-header">
                            <h4 class="card-title mb-0">
                                <i class="fe fe-list mr-2"></i>Candidate Profiles
                            </h4>
                        </div>
                        <div class="card-body">
                            @if($profiles->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>Candidate</th>
                                                <th>Position</th>
                                                <th>Ranking</th>
                                                <th>Skills Score</th>
                                                <th>Experience Score</th>
                                                <th>Education Score</th>
                                                <th>Last Updated</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($profiles as $profile)
                                                <tr>
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            <div class="avatar avatar-sm mr-3">
                                                                <img src="{{ asset('assets/avatars/face-1.jpg') }}" alt="Avatar"
                                                                    class="avatar-img rounded-circle">
                                                            </div>
                                                            <div>
                                                                <h6 class="mb-0">{{ $profile->user->name ?? 'N/A' }}</h6>
                                                                <small
                                                                    class="text-muted">{{ $profile->user->email ?? 'N/A' }}</small>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        @if($profile->user->applications->count() > 0)
                                                            <span
                                                                class="badge badge-light">{{ $profile->user->applications->first()->job->title ?? 'N/A' }}</span>
                                                        @else
                                                            <span class="badge badge-secondary">No Application</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            <div class="progress flex-grow-1 mr-2" style="height: 6px;">
                                                                <div class="progress-bar bg-{{ $profile->overall_rank >= 8 ? 'success' : ($profile->overall_rank >= 6 ? 'warning' : 'danger') }}"
                                                                    style="width: {{ ($profile->overall_rank / 10) * 100 }}%"></div>
                                                            </div>
                                                            <span
                                                                class="badge badge-{{ $profile->overall_rank >= 8 ? 'success' : ($profile->overall_rank >= 6 ? 'warning' : 'danger') }}">
                                                                {{ $profile->overall_rank }}/10
                                                            </span>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span
                                                            class="badge badge-light">{{ $profile->skill_score ?? 'N/A' }}/10</span>
                                                    </td>
                                                    <td>
                                                        <span
                                                            class="badge badge-light">{{ $profile->experience_score ?? 'N/A' }}/10</span>
                                                    </td>
                                                    <td>
                                                        <span
                                                            class="badge badge-light">{{ $profile->education_score ?? 'N/A' }}/10</span>
                                                    </td>
                                                    <td>
                                                        <div>
                                                            <strong>{{ $profile->last_updated ? $profile->last_updated->format('M d, Y') : 'N/A' }}</strong>
                                                            <br>
                                                            <small
                                                                class="text-muted">{{ $profile->last_updated ? $profile->last_updated->format('h:i A') : 'N/A' }}</small>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="btn-group" role="group">
                                                            <a href="{{ route('hr-staff.candidate-profiles.show', $profile) }}"
                                                                class="btn btn-sm btn-outline-primary">
                                                                <i class="fe fe-eye"></i> View
                                                            </a>
                                                            <button type="button" class="btn btn-sm btn-outline-warning"
                                                                data-toggle="modal" data-target="#rankingModal{{ $profile->id }}">
                                                                <i class="fe fe-star"></i> Rank
                                                            </button>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>

                                <!-- Pagination -->
                                <div class="d-flex justify-content-center">
                                    {{ $profiles->links() }}
                                </div>
                            @else
                                <div class="text-center py-4">
                                    <div class="mb-3">
                                        <i class="fe fe-users text-muted" style="font-size: 3rem;"></i>
                                    </div>
                                    <h5 class="text-muted">No Candidate Profiles Found</h5>
                                    <p class="text-muted">There are no candidate profiles in the system at the moment.</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Ranking Modals -->
    @foreach($profiles as $profile)
        <div class="modal fade" id="rankingModal{{ $profile->id }}" tabindex="-1" role="dialog"
            aria-labelledby="rankingModalLabel{{ $profile->id }}" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="rankingModalLabel{{ $profile->id }}">
                            <i class="fe fe-star mr-2"></i>Update Ranking - {{ $profile->user->name ?? 'N/A' }}
                        </h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <form action="{{ route('hr-staff.candidate-profiles.update-ranking', $profile) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="modal-body">
                            <div class="form-group">
                                <label for="overall_rank{{ $profile->id }}">Overall Ranking (1-10)</label>
                                <input type="number" class="form-control" id="overall_rank{{ $profile->id }}"
                                    name="overall_rank" min="1" max="10" value="{{ $profile->overall_rank ?? 5 }}" required>
                                <small class="form-text text-muted">Rate the candidate from 1 (poor) to 10 (excellent)</small>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary">
                                <i class="fe fe-save mr-2"></i>Update Ranking
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endforeach
@endsection







