@extends('layouts.applicant')

@section('title', 'Onboarding')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Onboarding Process</h4>
                    <p class="card-subtitle">Complete your onboarding requirements</p>
                </div>
                <div class="card-body">
                    @if($onboarding)
                        <div class="row">
                            <div class="col-md-6">
                                <h5>Onboarding Status</h5>
                                <div class="mb-3">
                                    <span class="badge badge-{{ $onboarding->status === 'completed' ? 'success' : ($onboarding->status === 'in_progress' ? 'warning' : 'secondary') }}">
                                        {{ ucfirst(str_replace('_', ' ', $onboarding->status)) }}
                                    </span>
                                </div>
                                
                                @if($onboarding->start_date)
                                    <p><strong>Start Date:</strong> {{ $onboarding->start_date->format('M d, Y') }}</p>
                                @endif
                                
                                @if($onboarding->completion_date)
                                    <p><strong>Completion Date:</strong> {{ $onboarding->completion_date->format('M d, Y') }}</p>
                                @endif
                            </div>
                            
                            <div class="col-md-6">
                                <h5>Contract Status</h5>
                                @if($onboarding->contract_signed)
                                    <div class="alert alert-success">
                                        <i class="fe fe-check-circle"></i> Contract signed on {{ $onboarding->contract_signed_at->format('M d, Y') }}
                                    </div>
                                @else
                                    <div class="alert alert-warning">
                                        <i class="fe fe-alert-circle"></i> Contract not signed yet
                                    </div>
                                @endif
                            </div>
                        </div>
                        
                        @if($onboarding->notes)
                            <div class="mt-3">
                                <h5>Notes</h5>
                                <p>{{ $onboarding->notes }}</p>
                            </div>
                        @endif
                    @else
                        <div class="text-center py-4">
                            <i class="fe fe-log-in fe-48 text-muted"></i>
                            <h5 class="mt-3">No Onboarding Process Started</h5>
                            <p class="text-muted">Your onboarding process will begin once your application is approved.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection






