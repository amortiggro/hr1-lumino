@extends('layouts.hiring-manager')

@section('content')
<div class="container-fluid">
  <div class="row mb-3">
    <div class="col-12 d-flex justify-content-between align-items-center">
      <div>
        <a href="{{ route('hiring-manager.reports.index') }}" class="btn btn-sm btn-secondary mr-2">&larr; Back</a>
        <h2 class="h4 d-inline">Report: {{ $report->title }}</h2>
      </div>
      <span class="badge badge-{{ $report->status === 'finalized' ? 'success' : ($report->status === 'in_review' ? 'warning' : 'secondary') }}">{{ ucfirst(str_replace('_',' ', $report->status)) }}</span>
    </div>
  </div>

  <div class="row">
    <div class="col-lg-8 mb-4">
      <div class="card mb-3">
        <div class="card-header"><strong>Applicant & Job</strong></div>
        <div class="card-body">
          <dl class="row mb-0">
            <dt class="col-sm-4">Applicant</dt><dd class="col-sm-8">{{ $report->application->applicant->name ?? 'N/A' }}</dd>
            <dt class="col-sm-4">Job</dt><dd class="col-sm-8">{{ $report->application->job->title ?? 'N/A' }}</dd>
            <dt class="col-sm-4">Report Type</dt><dd class="col-sm-8">{{ ucfirst($report->report_type) }}</dd>
            <dt class="col-sm-4">Submitted</dt><dd class="col-sm-8">{{ optional($report->submitted_at ?? $report->created_at)->format('M d, Y H:i') }}</dd>
          </dl>
        </div>
      </div>

      <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
          <strong>Report Content</strong>
        </div>
        <div class="card-body">
          <div class="prose">
            {!! nl2br(e($report->content)) !!}
          </div>
        </div>
      </div>
    </div>
    <div class="col-lg-4">
      <div class="card">
        <div class="card-header"><strong>Outcome & Recommendation</strong></div>
        <div class="card-body">
          <p class="mb-1"><strong>Recommendation:</strong></p>
          <p>{{ $report->recommendation ?? '—' }}</p>
          <p class="mb-1"><strong>Interview Outcome:</strong></p>
          <p>{{ $report->outcome ?? '—' }}</p>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
