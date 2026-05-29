<div class="card">
    <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
        <div>
            <h2 class="mb-2">{{ $title ?? 'Page Title' }}</h2>
            <p class="muted mb-0">{{ $subtitle ?? 'Page subtitle' }}</p>
        </div>
        @isset($actions)
            <div class="d-flex gap-2 flex-wrap">
                {{ $actions }}
            </div>
        @endisset
    </div>
</div>
