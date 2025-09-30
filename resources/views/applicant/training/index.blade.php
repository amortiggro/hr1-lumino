@extends('layouts.applicant')

@section('title', 'Training')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Training Modules</h4>
                    <p class="card-subtitle">Track your training progress</p>
                </div>
                <div class="card-body">
                    @if($trainings->count() > 0)
                        <div class="row">
                            @foreach($trainings as $training)
                            <div class="col-md-6 col-lg-4 mb-4">
                                <div class="card">
                                    <div class="card-body">
                                        <h5 class="card-title">{{ $training->module_name }}</h5>
                                        @if($training->module_description)
                                            <p class="card-text text-muted">{{ Str::limit($training->module_description, 100) }}</p>
                                        @endif
                                        
                                        <div class="mb-3">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <span class="text-muted">Progress</span>
                                                <span class="font-weight-bold">{{ $training->completion_percentage }}%</span>
                                            </div>
                                            <div class="progress" style="height: 8px;">
                                                <div class="progress-bar" role="progressbar" 
                                                     style="width: {{ $training->completion_percentage }}%"></div>
                                            </div>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <span class="badge badge-{{ $training->status === 'completed' ? 'success' : ($training->status === 'in_progress' ? 'warning' : 'secondary') }}">
                                                {{ ucfirst(str_replace('_', ' ', $training->status)) }}
                                            </span>
                                        </div>
                                        
                                        @if($training->score)
                                            <p class="mb-2"><strong>Score:</strong> {{ $training->score }}/{{ $training->max_score ?? 100 }}</p>
                                        @endif
                                        
                                        <a href="{{ route('applicant.training.show', $training) }}" 
                                           class="btn btn-sm btn-primary">View Details</a>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fe fe-book fe-48 text-muted"></i>
                            <h5 class="mt-3">No Training Modules Assigned</h5>
                            <p class="text-muted">Your training modules will appear here once assigned by the training team.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection






