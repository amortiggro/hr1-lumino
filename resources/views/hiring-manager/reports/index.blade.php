@extends('layouts.hiring-manager')

@section('content')
<div class="container-fluid">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="h4 mb-0">Applicant Reports</h2>
    <form method="GET" class="form-inline">
      <label class="mr-2">Status</label>
      <select name="status" class="form-control mr-2">
        <option value="">All</option>
        <option value="submitted" {{ request('status')==='submitted' ? 'selected' : '' }}>Submitted</option>
        <option value="in_review" {{ request('status')==='in_review' ? 'selected' : '' }}>In Review</option>
        <option value="finalized" {{ request('status')==='finalized' ? 'selected' : '' }}>Finalized</option>
      </select>
      <button class="btn btn-outline-secondary">Filter</button>
    </form>
  </div>

  <div class="card">
    <div class="card-body p-0">
      <div class="table-responsive">
        <table class="table mb-0">
          <thead>
            <tr>
              <th>Applicant</th>
              <th>Job</th>
              <th>Type</th>
              <th>Status</th>
              <th>Recommendation</th>
              <th>Submitted</th>
              <th class="text-right">Action</th>
            </tr>
          </thead>
          <tbody>
            @forelse($reports as $r)
              <tr>
                <td>{{ $r->application->applicant->name ?? 'N/A' }}</td>
                <td>{{ $r->application->job->title ?? 'N/A' }}</td>
                <td>{{ ucfirst($r->report_type) }}</td>
                <td><span class="badge badge-{{ $r->status === 'finalized' ? 'success' : ($r->status === 'in_review' ? 'warning' : 'secondary') }}">{{ ucfirst(str_replace('_',' ', $r->status)) }}</span></td>
                <td>{{ $r->recommendation ?? '—' }}</td>
                <td>{{ optional($r->submitted_at ?? $r->created_at)->format('M d, Y') }}</td>
                <td class="text-right">
                  <a href="{{ route('hiring-manager.reports.show', $r) }}" class="btn btn-sm btn-primary">View</a>
                </td>
              </tr>
            @empty
              <tr><td colspan="7" class="text-center text-muted py-4">No reports available.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
    <div class="card-footer">{{ $reports->links() }}</div>
  </div>
</div>
@endsection
