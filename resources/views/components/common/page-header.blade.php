{{-- components/common/page-header.blade.php --}}
<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h2 class="page-title mb-1">{{ $title }}</h2>
                @if(isset($subtitle))
                    <p class="text-muted mb-0">{{ $subtitle }}</p>
                @endif
            </div>
            @if(isset($action))
                {{ $action }}
            @endif
        </div>
    </div>
</div>