@props([
    'title' => '',
    'description' => '',
    'icon' => 'fe-activity',
    'color' => 'primary',
    'url' => '#',
    'buttonText' => 'Get Started'
])

<div class="col-xl-3 col-md-6 mb-3">
    <div class="card">
        <div class="card-body text-center">
            <div class="avatar-sm mx-auto mb-3">
                <span class="avatar-title bg-{{ $color }} rounded-circle">
                    <i class="fe {{ $icon }} fe-24"></i>
                </span>
            </div>
            <h5 class="card-title">{{ $title }}</h5>
            <p class="card-text text-muted">{{ $description }}</p>
            <a href="{{ $url }}" class="btn btn-{{ $color }} btn-sm">{{ $buttonText }}</a>
        </div>
    </div>
</div>
