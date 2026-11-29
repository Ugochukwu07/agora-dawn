@props(['item', 'depth' => 0])

@php
    $children = $item['children'] ?? [];
    $hasChildren = count($children) > 0;
    $isLink = isset($item['route']) && ! $hasChildren;
    $icon = $depth === 0 ? ($item['icon'] ?? null) : null;

    $containsActiveRoute = function (array $node) use (&$containsActiveRoute): bool {
        if (isset($node['route']) && request()->routeIs($node['route'].'*')) {
            return true;
        }

        foreach ($node['children'] ?? [] as $child) {
            if ($containsActiveRoute($child)) {
                return true;
            }
        }

        return false;
    };

    $isActive = isset($item['route']) && request()->routeIs($item['route'].'*');
    $isOpen = $hasChildren && $containsActiveRoute($item);
    $rowSize = $depth === 0 ? 'py-2.5 text-body-sm font-semibold' : 'py-2 text-body-sm font-medium';
@endphp

@if ($isLink)
    <a href="{{ route($item['route']) }}"
        class="group flex items-center gap-2.5 rounded-button px-3 {{ $rowSize }} transition-colors duration-150 ease-in-out {{ $isActive ? 'bg-white/10 text-white' : 'text-[#AEBBC7] hover:bg-white/5 hover:text-white' }}">
        @if ($icon)
            <x-icon :name="$icon" class="h-[18px] w-[18px] shrink-0 {{ $isActive ? 'text-accent' : 'text-[#7C8CA0] group-hover:text-[#C7D2DC]' }}" />
        @else
            <span class="h-1.5 w-1.5 shrink-0 rounded-full {{ $isActive ? 'bg-accent' : 'bg-[#4A5A6B] group-hover:bg-[#7C8CA0]' }}"></span>
        @endif
        <span class="truncate">{{ $item['label'] }}</span>
    </a>
@elseif ($hasChildren)
    <div x-data="{ open: @js($isOpen) }">
        <button
            type="button"
            x-on:click="open = !open"
            x-bind:aria-expanded="open"
            class="group flex w-full items-center gap-2.5 rounded-button px-3 {{ $rowSize }} text-left transition-colors duration-150 ease-in-out {{ $isOpen ? 'text-white' : 'text-[#AEBBC7] hover:bg-white/5 hover:text-white' }}"
        >
            @if ($icon)
                <x-icon :name="$icon" class="h-[18px] w-[18px] shrink-0 {{ $isOpen ? 'text-accent' : 'text-[#7C8CA0] group-hover:text-[#C7D2DC]' }}" />
            @endif
            <span class="flex-1 truncate">{{ $item['label'] }}</span>
            <x-icon name="chevron-down" class="h-4 w-4 shrink-0 text-[#7C8CA0] transition-transform duration-150 ease-in-out" x-bind:class="open ? 'rotate-180' : ''" />
        </button>

        <div x-show="open" x-collapse x-cloak class="mt-0.5 {{ $depth === 0 ? 'ml-[13px] pl-4' : 'ml-3 pl-3' }} space-y-0.5 border-l border-white/10">
            @foreach ($children as $child)
                <x-admin.nav-item :item="$child" :depth="$depth + 1" />
            @endforeach
        </div>
    </div>
@endif
