@props([
    'title' => '',
    'subtitle' => '',
    'breadcrumb' => [],
    'actions' => null
])

<div class="row mb-4">
    <div class="col-12">
        <div class="page-title-box">
            @if(!empty($breadcrumb))
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        @foreach($breadcrumb as $item)
                            @if(isset($item['url']))
                                <li class="breadcrumb-item"><a href="{{ $item['url'] }}">{{ $item['title'] }}</a></li>
                            @else
                                <li class="breadcrumb-item active">{{ $item['title'] }}</li>
                            @endif
                        @endforeach
                    </ol>
                </div>
            @endif
            <h4 class="page-title">{{ $title }}</h4>
            @if($subtitle)
                <p class="text-muted">{{ $subtitle }}</p>
            @endif
        </div>
    </div>
</div>

@if($actions)
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-end">
                {{ $actions }}
            </div>
        </div>
    </div>
@endif
