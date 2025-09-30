@extends('layouts.app')

@section('title', 'Profile Posts - Tiny Dashboard')

@section('content')
    <div class="row justify-content-center">
        <div class="col-12">
            <div class="row align-items-center mb-2">
                <div class="col">
                    <h2 class="h5 page-title">Profile Posts</h2>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="card shadow">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-4 mb-4">
                                    <div class="card">
                                        <img src="{{ asset('assets/products/p1.jpg') }}" class="card-img-top" alt="Post 1">
                                        <div class="card-body">
                                            <h5 class="card-title">First Post</h5>
                                            <p class="card-text">This is the content of the first post.</p>
                                            <small class="text-muted">Posted 2 days ago</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-4">
                                    <div class="card">
                                        <img src="{{ asset('assets/products/p2.jpg') }}" class="card-img-top" alt="Post 2">
                                        <div class="card-body">
                                            <h5 class="card-title">Second Post</h5>
                                            <p class="card-text">This is the content of the second post.</p>
                                            <small class="text-muted">Posted 1 week ago</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-4">
                                    <div class="card">
                                        <img src="{{ asset('assets/products/p3.jpg') }}" class="card-img-top" alt="Post 3">
                                        <div class="card-body">
                                            <h5 class="card-title">Third Post</h5>
                                            <p class="card-text">This is the content of the third post.</p>
                                            <small class="text-muted">Posted 2 weeks ago</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection














