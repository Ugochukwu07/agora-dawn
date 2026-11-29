@props([
    'variant' => 'primary',
    'href' => null,
    'type' => 'button',
])

@php
    $variants = [
        'primary' => 'bg-accent font-bold text-navy-dark hover:bg-accent-dark',
        'secondary' => 'border border-[#B9C5CE] bg-surface font-semibold text-navy hover:bg-surface-alt',
        'dark' => 'bg-navy font-semibold text-white hover:bg-navy-light',
        'outline-light' => 'border border-white/40 bg-transparent font-semibold text-white hover:bg-white/10',
    ];

    $base = 'inline-flex h-11 items-center justify-center rounded-button px-5 text-body transition-colors duration-150 ease-in-out disabled:cursor-not-allowed disabled:opacity-50';
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => "{$base} {$variants[$variant]}"]) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => "{$base} {$variants[$variant]}"]) }}>
        {{ $slot }}
    </button>
@endif
