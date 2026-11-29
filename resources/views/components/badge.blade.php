@props(['variant' => 'success', 'dot' => false])

@php
    $variants = [
        'success' => 'bg-success/10 text-success',
        'danger' => 'bg-danger/10 text-danger',
        'warning' => 'bg-warning/10 text-warning',
        'info' => 'bg-info/10 text-info',
    ];

    $dots = [
        'success' => 'bg-success',
        'danger' => 'bg-danger',
        'warning' => 'bg-warning',
        'info' => 'bg-info',
    ];
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-caption font-semibold tracking-label {$variants[$variant]}"]) }}>
    @if ($dot)
        <span class="h-1.5 w-1.5 shrink-0 rounded-full {{ $dots[$variant] }}"></span>
    @endif
    {{ $slot }}
</span>
