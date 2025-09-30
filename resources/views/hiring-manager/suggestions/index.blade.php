@extends('layouts.hiring-manager')

@section('content')
<div class="container-fluid">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="h4 mb-0"><i class="fe fe-briefcase mr-2"></i>My Job Suggestions</h2>
    <a href="{{ route('hiring-manager.suggestions.create') }}" class="btn btn-primary">
      <i class="fe fe-plus mr-1"></i>Suggest Posting
    </a>
  </div>

  <div class="card">
    <div class="card-body p-0">
      <div class="table-responsive">
        <table class="table mb-0">
          <thead>
            <tr>
              <th>Title</th>
              <th>Status</th>
              <th>Forwarded</th>
              <th>Submitted</th>
              <th class="text-right">Action</th>
            </tr>
          </thead>
          <tbody>
            @forelse($suggestions as $s)
              <tr>
                <td>{{ $s->title }}</td>
                <td>
                  <span class="badge badge-{{ $s->status === 'approved' ? 'success' : ($s->status === 'rejected' ? 'danger' : 'warning') }}">{{ ucfirst($s->status) }}</span>
                </td>
                <td>{{ $s->forwarded_at ? $s->forwarded_at->diffForHumans() : '—' }}</td>
                <td>{{ $s->created_at->format('M d, Y') }}</td>
                <td class="text-right">
                  @if($s->status === 'pending')
                    <form method="POST" action="{{ route('hiring-manager.suggestions.forward', $s) }}" class="d-inline">
                      @csrf
                      <button class="btn btn-sm btn-outline-primary">
                        <i class="fe fe-send mr-1"></i>Forward to Admin
                      </button>
                    </form>
                  @endif
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="5" class="text-center text-muted py-4">No suggestions yet.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
    <div class="card-footer">
      {{ $suggestions->links() }}
    </div>
  </div>
</div>
@endsection

