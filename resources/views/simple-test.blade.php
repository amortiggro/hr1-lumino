@extends('layouts.app')

@section('title', 'Simple Test')

@section('content')
    <div class="container">
        <h1>Simple Test Page</h1>
        <p>If you can see this, the route is working!</p>
        <div class="alert alert-success">
            Route test successful!
        </div>

        <div class="mt-4">
            <h3>Test Links:</h3>
            <a href="/admin/settings" class="btn btn-primary mr-2">Settings (Direct Link)</a>
            <a href="/direct-settings" class="btn btn-info mr-2">Direct Settings</a>
            <a href="/debug-settings" class="btn btn-danger mr-2">Debug Settings</a>
            <a href="{{ route('admin.settings.index') }}" class="btn btn-warning">Settings (Route Helper)</a>
        </div>
    </div>
@endsection







