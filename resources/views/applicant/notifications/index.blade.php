@extends('layouts.applicant')

@section('title', 'Notifications - Applicant Portal')

@section('content')
<div class="row">
  <div class="col-12">
    <div class="page-title-box d-flex justify-content-between align-items-center">
      <h4 class="page-title mb-0">Notifications</h4>
      <a href="{{ route('applicant.dashboard') }}" class="btn btn-outline-secondary btn-sm">
        <i class="fe fe-arrow-left mr-1"></i> Back to Dashboard
      </a>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-body p-0">
        @if(!empty($notifications) && count($notifications) > 0)
          <div class="list-group list-group-flush">
            @foreach($notifications as $n)
              <div class="list-group-item">
                <div class="d-flex w-100 justify-content-between">
                  <h5 class="mb-1">
                    @if($n['type'] === 'interview')
                      <i class="fe fe-calendar text-warning mr-1"></i>
                    @elseif($n['type'] === 'decision')
                      <i class="fe fe-{{ ($n['title'] ?? '') === 'Hired' ? 'check-circle text-success' : 'x-circle text-danger' }} mr-1"></i>
                    @elseif($n['type'] === 'requisition')
                      <i class="fe fe-file-text text-info mr-1"></i>
                    @else
                      <i class="fe fe-info text-secondary mr-1"></i>
                    @endif
                    {{ $n['title'] ?? 'Update' }}
                  </h5>
                  <small class="text-muted">{{ \Carbon\Carbon::parse($n['time'] ?? now())->diffForHumans() }}</small>
                </div>
                <p class="mb-1">{{ $n['message'] ?? '' }}</p>
                @if(!empty($n['application']))
                  <small class="text-muted">Application: {{ $n['application']->job->title ?? 'N/A' }}</small>
                  <div class="mt-2">
                    <a href="{{ route('applicant.applications.show', $n['application']) }}" class="btn btn-sm btn-outline-primary">View Application</a>
                  </div>
                @endif
              </div>
            @endforeach
          </div>
        @else
          <div class="p-4 text-center text-muted">
            <div class="avatar-sm mx-auto mb-3">
              <span class="avatar-title bg-light rounded-circle">
                <i class="fe fe-bell fe-24 text-muted"></i>
              </span>
            </div>
            <h5>No notifications yet</h5>
            <p class="mb-0">You will see status changes, interview schedules, and decisions here.</p>
          </div>
        @endif
      </div>
    </div>
  </div>
</div>
@endsection
