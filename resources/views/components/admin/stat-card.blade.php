@props([
    'label',
    'value',
    'icon',
    'color' => 'navy',
    'trend' => null,
])

@php
    $colors = [
        'navy' => 'from-navy to-navy-light',
        'accent' => 'from-accent-dark to-accent',
        'info' => 'from-[#2878c8] to-[#5aa3e6]',
        'warning' => 'from-[#c9770f] to-[#e6a53f]',
        'danger' => 'from-[#b23a3a] to-[#e05a5a]',
    ];

    $trendUp = $trend !== null && $trend >= 0;
@endphp

<div {{ $attributes->merge(['class' => 'relative overflow-hidden rounded-card border border-border bg-surface p-5 shadow-subtle']) }}>
    <div class="flex items-start justify-between">
        <div class="min-w-0">
            <p class="truncate text-body-sm font-semibold tracking-label text-ink-muted uppercase">{{ $label }}</p>
            <p class="mt-2 text-h3 font-bold tracking-heading text-ink">{{ $value }}</p>
        </div>

        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-button bg-gradient-to-br {{ $colors[$color] }} text-white shadow-subtle">
            <x-icon :name="$icon" class="h-5 w-5" />
        </span>
    </div>

    @if ($trend !== null)
        <div class="mt-3 flex items-center gap-1.5 text-caption font-semibold {{ $trendUp ? 'text-success' : 'text-danger' }}">
            <x-icon :name="$trendUp ? 'trending-up' : 'trending-down'" class="h-3.5 w-3.5" />
            <span>{{ $trendUp ? '+' : '' }}{{ number_format($trend, 1) }}%</span>
            <span class="font-normal text-ink-muted">vs last 30 days</span>
        </div>
    @endif
</div>
