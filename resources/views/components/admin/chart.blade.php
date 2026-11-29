@props([
    'title' => null,
    'subtitle' => null,
    'options',
    'height' => 300,
])

<div {{ $attributes->merge(['class' => 'rounded-card border border-border bg-surface p-5 shadow-subtle']) }}>
    @if ($title)
        <div class="mb-4">
            <h3 class="text-h4 font-bold tracking-heading text-ink">{{ $title }}</h3>
            @if ($subtitle)
                <p class="mt-0.5 text-body-sm text-ink-muted">{{ $subtitle }}</p>
            @endif
        </div>
    @endif

    <div data-chart data-chart-options="{{ json_encode($options) }}" style="min-height: {{ $height }}px"></div>
</div>
