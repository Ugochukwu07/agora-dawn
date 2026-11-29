<a
    href="{{ route('cart.show') }}"
    x-data="{ pulse: false }"
    x-on:cart-updated.window="pulse = true; setTimeout(() => pulse = false, 300)"
    class="group relative inline-flex h-10 w-10 items-center justify-center rounded-button text-ink-secondary transition-colors duration-150 ease-in-out hover:bg-surface-alt hover:text-navy"
    aria-label="View cart ({{ $count }} items)"
>
    <x-icon name="shopping-bag" class="h-5 w-5 transition-transform duration-150 ease-in-out group-hover:scale-110" />

    @if ($count > 0)
        <span
            :class="pulse ? 'scale-125' : 'scale-100'"
            class="absolute -top-0.5 -right-0.5 flex h-5 min-w-5 items-center justify-center rounded-full bg-accent px-1 text-[11px] font-bold text-navy-dark transition-transform duration-150 ease-in-out"
        >
            {{ $count }}
        </span>
    @endif
</a>
