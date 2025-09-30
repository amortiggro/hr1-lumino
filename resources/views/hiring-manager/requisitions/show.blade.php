@extends('layouts.hiring-manager')

@section('content')
<div class="container-fluid">
  <div class="row mb-3">
    <div class="col-12 d-flex justify-content-between align-items-center">
      <div>
        <a href="{{ route('hiring-manager.requisitions.index') }}" class="btn btn-sm btn-secondary mr-2">&larr; Back</a>
        <h2 class="h4 d-inline">Requisition: {{ $requisition->title }}</h2>
      </div>
      <span class="badge badge-{{ $requisition->urgency === 'critical' ? 'danger' : ($requisition->urgency === 'high' ? 'warning' : 'secondary') }}">{{ ucfirst($requisition->urgency) }}</span>
    </div>
  </div>

  <div class="row">
    <div class="col-lg-8 mb-4">
      <div class="card mb-3">
        <div class="card-header"><strong>Details</strong></div>
        <div class="card-body">
          <dl class="row mb-0">
            <dt class="col-sm-4">Department</dt><dd class="col-sm-8">{{ $requisition->department }}</dd>
            <dt class="col-sm-4">Location</dt><dd class="col-sm-8">{{ $requisition->location ?? 'N/A' }}</dd>
            <dt class="col-sm-4">Positions</dt><dd class="col-sm-8">{{ $requisition->number_of_positions ?? 1 }}</dd>
            <dt class="col-sm-4">Position Type</dt><dd class="col-sm-8">{{ ucfirst($requisition->position_type) }}</dd>
            <dt class="col-sm-4">Budget Range</dt><dd class="col-sm-8">{{ $requisition->budget_range ?? 'N/A' }}</dd>
            <dt class="col-sm-4">Salary</dt><dd class="col-sm-8">{{ $requisition->salary_min ? number_format($requisition->salary_min,2) : 'N/A' }} - {{ $requisition->salary_max ? number_format($requisition->salary_max,2) : 'N/A' }}</dd>
            <dt class="col-sm-4">Deadline</dt><dd class="col-sm-8">{{ $requisition->deadline ? \Carbon\Carbon::parse($requisition->deadline)->format('M d, Y') : 'N/A' }}</dd>
          </dl>
          <hr>
          <h6>Job Description</h6>
          <p class="mb-3">{!! nl2br(e($requisition->job_description ?? $requisition->justification)) !!}</p>
          <h6>Requirements</h6>
          <p class="mb-0">{!! nl2br(e($requisition->requirements)) !!}</p>
        </div>
      </div>

      <div class="card">
        <div class="card-header"><strong>Comments</strong></div>
        <div class="card-body">
          <ul class="list-unstyled mb-3">
            @forelse($comments as $c)
              <li class="media mb-3">
                <div class="media-body">
                  <h6 class="mt-0 mb-1">{{ $c->user->name }} <small class="text-muted">({{ ucfirst(str_replace('_',' ', $c->role)) }}) • {{ $c->created_at->diffForHumans() }}</small></h6>
                  <div>{!! nl2br(e($c->comment)) !!}</div>
                </div>
              </li>
            @empty
              <li class="text-muted">No comments yet.</li>
            @endforelse
          </ul>
          <form method="POST" action="{{ route('hiring-manager.requisitions.comment', $requisition) }}">
            @csrf
            <div class="form-group">
              <label for="comment">Add Comment</label>
              <textarea id="comment" name="comment" class="form-control @error('comment') is-invalid @enderror" rows="3" required>{{ old('comment') }}</textarea>
              @error('comment')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <button class="btn btn-primary">Post Comment</button>
          </form>
        </div>
      </div>
    </div>
    <div class="col-lg-4">
      <div class="card">
        <div class="card-header"><strong>Forward Recommendation to Admin</strong></div>
        <div class="card-body">
          <form method="POST" action="{{ route('hiring-manager.requisitions.forward', $requisition) }}">
            @csrf
            <div class="form-group">
              <label for="hm_recommendation">Recommendation</label>
              <select id="hm_recommendation" name="hm_recommendation" class="form-control" required>
                <option value="proceed">Proceed</option>
                <option value="hold">Hold</option>
                <option value="revise">Revise</option>
                <option value="reject">Reject</option>
              </select>
            </div>
            <div class="form-group">
              <label for="hm_comments">Comments (optional)</label>
              <textarea id="hm_comments" name="hm_comments" class="form-control" rows="4">{{ old('hm_comments', $requisition->hm_comments) }}</textarea>
            </div>
            <button class="btn btn-success btn-block">Forward to Admin</button>
            @if($requisition->hm_forwarded_at)
              <p class="text-muted small mt-2 mb-0">Last forwarded: {{ \Carbon\Carbon::parse($requisition->hm_forwarded_at)->diffForHumans() }}</p>
            @endif
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
