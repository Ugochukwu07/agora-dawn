@props([
    'title',
    'description' => null,
    'icon' => null,
    'breadcrumbs' => [],
])

<div {{ $attributes->merge(['class' => 'mb-6']) }}>
    @if (! empty($breadcrumbs))
        <nav class="mb-2 flex items-center gap-1.5 text-caption text-ink-muted" aria-label="Breadcrumb">
            <a href="{{ route('admin.dashboard') }}" class="transition-colors duration-150 ease-in-out hover:text-navy">
                <x-icon name="home" class="h-3.5 w-3.5" />
            </a>
            @foreach ($breadcrumbs as $crumb)
                <x-icon name="chevron-right" class="h-3 w-3 shrink-0" />
                @if (! $loop->last && isset($crumb['route']))
                    <a href="{{ route($crumb['route']) }}" class="font-medium transition-colors duration-150 ease-in-out hover:text-navy">{{ $crumb['label'] }}</a>
                @else
                    <span class="font-medium text-ink-secondary">{{ $crumb['label'] }}</span>
                @endif
            @endforeach
        </nav>
    @endif

    <div class="flex flex-wrap items-center justify-between gap-3">
        <div class="flex items-center gap-3">
            @if ($icon)
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-button bg-gradient-to-br from-navy to-navy-light text-white shadow-subtle">
                    <x-icon :name="$icon" class="h-5 w-5" />
                </span>
            @endif

            <div>
                <h1 class="text-h3 font-bold tracking-heading text-ink">{{ $title }}</h1>
                @if ($description)
                    <p class="mt-0.5 text-body-sm text-ink-muted">{{ $description }}</p>
                @endif
            </div>
        </div>

        @isset($actions)
            <div class="flex items-center gap-2">
                {{ $actions }}
            </div>
        @endisset
    </div>
</div>
