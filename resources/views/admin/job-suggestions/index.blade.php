@extends('layouts.admin')

@section('content')
<div class="container-fluid">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="h4 mb-0">Hiring Manager Job Suggestions</h2>
  </div>

  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  <div class="card">
    <div class="card-body p-0">
      <div class="table-responsive">
        <table class="table mb-0">
          <thead>
            <tr>
              <th>Title</th>
              <th>Suggested By</th>
              <th>Status</th>
              <th>Forwarded</th>
              <th>Submitted</th>
              <th class="text-right">Actions</th>
            </tr>
          </thead>
          <tbody>
            @forelse($suggestions as $s)
              <tr>
                <td>{{ $s->title }}</td>
                <td>{{ $s->hiringManager->name ?? 'N/A' }}</td>
                <td>
                  <span class="badge badge-{{ $s->status === 'approved' ? 'success' : ($s->status === 'rejected' ? 'danger' : 'warning') }}">{{ ucfirst($s->status) }}</span>
                </td>
                <td>{{ $s->forwarded_at ? $s->forwarded_at->diffForHumans() : '—' }}</td>
                <td>{{ $s->created_at->format('M d, Y') }}</td>
                <td class="text-right">
                  @if($s->status === 'pending')
                    <form method="POST" action="{{ route('admin.job-suggestions.approve', $s) }}" class="d-inline">
                      @csrf
                      <button class="btn btn-sm btn-success">Approve</button>
                    </form>
                    <button class="btn btn-sm btn-danger" data-toggle="modal" data-target="#rejectModal{{ $s->id }}">Reject</button>

                    <!-- Reject Modal -->
                    <div class="modal fade" id="rejectModal{{ $s->id }}" tabindex="-1" role="dialog" aria-labelledby="rejectModalLabel{{ $s->id }}" aria-hidden="true">
                      <div class="modal-dialog" role="document">
                        <div class="modal-content">
                          <div class="modal-header">
                            <h5 class="modal-title" id="rejectModalLabel{{ $s->id }}">Reject Suggestion</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                              <span aria-hidden="true">&times;</span>
                            </button>
                          </div>
                          <form method="POST" action="{{ route('admin.job-suggestions.reject', $s) }}">
                            @csrf
                            <div class="modal-body">
                              <div class="form-group">
                                <label>Reason</label>
                                <textarea name="rejection_reason" class="form-control" rows="4" required></textarea>
                              </div>
                            </div>
                            <div class="modal-footer">
                              <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                              <button type="submit" class="btn btn-danger">Reject</button>
                            </div>
                          </form>
                        </div>
                      </div>
                    </div>
                  @else
                    <span class="text-muted">—</span>
                  @endif
                </td>
              </tr>
            @empty
              <tr><td colspan="6" class="text-center text-muted py-4">No job suggestions available.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
    <div class="card-footer">{{ $suggestions->links() }}</div>
  </div>
</div>
@endsection
