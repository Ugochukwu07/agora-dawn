@props([
    'name',
    'size' => 'md',
])

@php
    $initials = collect(explode(' ', trim($name)))
        ->filter()
        ->map(fn ($part) => mb_substr($part, 0, 1))
        ->take(2)
        ->implode('');

    $sizes = [
        'sm' => 'h-7 w-7 text-caption',
        'md' => 'h-9 w-9 text-body-sm',
        'lg' => 'h-12 w-12 text-body',
    ];

    $palette = ['#2878c8', '#0e9f68', '#c9770f', '#7c5cd6', '#d64545', '#0891a8'];
    $colorIndex = crc32($name) % count($palette);
@endphp

<span
    {{ $attributes->merge(['class' => "inline-flex shrink-0 items-center justify-center rounded-full font-bold text-white uppercase {$sizes[$size]}"]) }}
    style="background-color: {{ $palette[$colorIndex] }}"
>
    {{ $initials ?: '?' }}
</span>
