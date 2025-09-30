@props([
    'title' => '',
    'value' => '0',
    'icon' => 'fe-activity',
    'color' => 'primary',
    'trend' => null,
    'trendText' => '',
    'progress' => null
])

<div class="col-md-6 col-xl-3 mb-4">
    <div class="card shadow {{ $color === 'primary' ? 'bg-primary text-white border-0' : 'border-0' }}">
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-3 text-center">
                    <span class="circle circle-sm {{ $color === 'primary' ? 'bg-primary-light' : 'bg-' . $color }}">
                        <i class="fe fe-16 {{ $icon }} {{ $color === 'primary' ? 'text-white' : 'text-white' }} mb-0"></i>
                    </span>
                </div>
                <div class="col pr-0">
                    <p class="small text-muted mb-0">{{ $title }}</p>
                    <span class="h3 mb-0 {{ $color === 'primary' ? 'text-white' : '' }}">{{ $value }}</span>
                    @if($trend)
                        <span class="small {{ $trend > 0 ? 'text-success' : 'text-danger' }}">{{ $trendText }}</span>
                    @endif
                    @if($progress)
                        <div class="progress progress-sm mt-2" style="height:3px">
                            <div class="progress-bar bg-success" role="progressbar" style="width: {{ $progress }}%"
                                aria-valuenow="{{ $progress }}" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
