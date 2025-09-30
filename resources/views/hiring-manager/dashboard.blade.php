@extends('layouts.hiring-manager')

@section('content')
<div class="container-fluid">
  <div class="row">
    <div class="col-12 mb-3">
      <h2 class="h4 mb-2">Welcome, {{ auth()->user()->name }}</h2>
      <p class="text-muted mb-0">Quick overview of your Hiring Manager activities</p>
    </div>
    <!-- Emphasize HM tasks with subtle accent via existing Bootstrap classes -->
    <div class="col-md-3">
      <div class="card shadow-sm border-left border-info">
        <div class="card-body d-flex align-items-center justify-content-between">
          <div>
            <h6 class="text-uppercase text-muted mb-1">Pending Requisitions</h6>
            <div class="display-4 text-info">{{ $stats['pending_requisitions'] ?? 0 }}</div>
          </div>
          <i class="fe fe-file-text fe-32 text-info"></i>
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card shadow-sm border-left border-primary">
        <div class="card-body d-flex align-items-center justify-content-between">
          <div>
            <h6 class="text-uppercase text-muted mb-1">Suggestions (Pending)</h6>
            <div class="display-4 text-primary">{{ $stats['my_suggestions_pending'] ?? 0 }}</div>
          </div>
          <i class="fe fe-briefcase fe-32 text-primary"></i>
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card shadow-sm border-left border-success">
        <div class="card-body d-flex align-items-center justify-content-between">
          <div>
            <h6 class="text-uppercase text-muted mb-1">Applicant Reports</h6>
            <div class="display-4 text-success">{{ $stats['reports_count'] ?? 0 }}</div>
          </div>
          <i class="fe fe-user-check fe-32 text-success"></i>
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card shadow-sm border-left border-warning">
        <div class="card-body d-flex align-items-center justify-content-between">
          <div>
            <h6 class="text-uppercase text-muted mb-1">Notifications</h6>
            <div class="display-4 text-warning">{{ $stats['notifications'] ?? 0 }}</div>
          </div>
          <i class="fe fe-bell fe-32 text-warning"></i>
        </div>
      </div>
    </div>
  </div>

  <div class="row mt-4">
    <div class="col-lg-6 mb-4">
      <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
          <strong><i class="fe fe-briefcase mr-2"></i>Recent Job Suggestions</strong>
          <a href="{{ route('hiring-manager.suggestions.create') }}" class="btn btn-sm btn-primary">
            <i class="fe fe-plus mr-1"></i>Suggest Posting
          </a>
        </div>
        <div class="card-body p-0">
          <div class="table-responsive">
            <table class="table mb-0">
              <thead>
                <tr>
                  <th>Title</th>
                  <th>Status</th>
                  <th>Created</th>
                  <th class="text-right">Action</th>
                </tr>
              </thead>
              <tbody>
                @forelse($recentSuggestions as $s)
                  <tr>
                    <td>{{ $s->title }}</td>
                    <td><span class="badge badge-{{ $s->status === 'approved' ? 'success' : ($s->status === 'rejected' ? 'danger' : 'warning') }}">{{ ucfirst($s->status) }}</span></td>
                    <td>{{ $s->created_at->format('M d, Y') }}</td>
                    <td class="text-right">
                      @if($s->status === 'pending')
                        <form method="POST" action="{{ route('hiring-manager.suggestions.forward', $s) }}">
                          @csrf
                          <button class="btn btn-sm btn-outline-primary">
                            <i class="fe fe-send mr-1"></i>Forward to Admin
                          </button>
                        </form>
                      @endif
                    </td>
                  </tr>
                @empty
                  <tr><td colspan="4" class="text-center text-muted py-4">No suggestions yet.</td></tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

    <div class="col-lg-6 mb-4">
      <div class="card">
        <div class="card-header"><strong><i class="fe fe-user-check mr-2"></i>Recent Applicant Reports</strong></div>
        <div class="card-body p-0">
          <div class="table-responsive">
            <table class="table mb-0">
              <thead>
                <tr>
                  <th>Applicant</th>
                  <th>Job</th>
                  <th>Type</th>
                  <th>Date</th>
                </tr>
              </thead>
              <tbody>
                @forelse($recentReports as $r)
                  <tr>
                    <td>{{ $r->application->applicant->name ?? 'N/A' }}</td>
                    <td>{{ $r->application->job->title ?? 'N/A' }}</td>
                    <td>{{ ucfirst($r->report_type) }}</td>
                    <td>{{ optional($r->submitted_at ?? $r->created_at)->format('M d, Y') }}</td>
                  </tr>
                @empty
                  <tr><td colspan="4" class="text-center text-muted py-4">No reports yet.</td></tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

