@extends('layouts.app')

@section('title', 'Internal Server Error')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header bg-danger text-white">
                        <h4 class="mb-0">
                            <i class="fe fe-alert-triangle mr-2"></i>
                            Internal Server Error
                        </h4>
                    </div>
                    <div class="card-body text-center">
                        <div class="mb-4">
                            <i class="fe fe-alert-triangle text-danger" style="font-size: 4rem;"></i>
                        </div>

                        <h2 class="text-danger mb-3">500 - Internal Server Error</h2>
                        <p class="text-muted mb-4">
                            Something went wrong on our end. We're working to fix this issue.
                        </p>

                        <div class="alert alert-info">
                            <strong>What happened?</strong><br>
                            An unexpected error occurred while processing your request.
                        </div>

                        <div class="mt-4">
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-primary mr-2">
                                <i class="fe fe-home mr-1"></i>
                                Go to Dashboard
                            </a>
                            <a href="{{ url()->previous() }}" class="btn btn-secondary">
                                <i class="fe fe-arrow-left mr-1"></i>
                                Go Back
                            </a>
                        </div>

                        @if(config('app.debug'))
                            <div class="mt-4">
                                <details>
                                    <summary class="text-muted">Error Details (Debug Mode)</summary>
                                    <div class="mt-2 p-3 bg-light rounded">
                                        <small class="text-muted">
                                            @if(isset($exception))
                                                <strong>Exception:</strong> {{ get_class($exception) }}<br>
                                                <strong>Message:</strong> {{ $exception->getMessage() }}<br>
                                                <strong>File:</strong> {{ $exception->getFile() }}:{{ $exception->getLine() }}
                                            @else
                                                No exception details available.
                                            @endif
                                        </small>
                                    </div>
                                </details>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection







