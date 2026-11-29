@props(['product'])

<div class="group overflow-hidden rounded-card border border-border bg-surface transition-all duration-150 ease-in-out hover:-translate-y-0.5 hover:shadow-card">
    <a href="{{ route('products.show', $product->slug) }}" class="block aspect-square overflow-hidden bg-surface-alt">
        @if ($product->primaryImageUrl())
            <img src="{{ $product->primaryImageUrl() }}" alt="{{ $product->name }}"
                class="h-full w-full object-cover transition-transform duration-300 ease-in-out group-hover:scale-105">
        @else
            <div class="flex h-full w-full items-center justify-center text-body-sm text-ink-muted">No image</div>
        @endif
    </a>

    <div class="p-[18px]">
        <p class="text-caption font-semibold tracking-label text-ink-muted uppercase">{{ $product->category->name }}</p>

        <a href="{{ route('products.show', $product->slug) }}" class="mt-1 block text-body font-semibold text-ink hover:text-navy">
            {{ $product->name }}
        </a>

        <div class="mt-2 flex items-baseline gap-2">
            <span class="text-body font-bold text-ink">{{ number_format($product->price, 2) }}</span>
            @if ($product->compare_at_price)
                <span class="text-body-sm text-ink-muted line-through">{{ number_format($product->compare_at_price, 2) }}</span>
            @endif
        </div>

        <x-badge :variant="$product->stock_quantity > 0 ? 'success' : 'danger'" class="mt-2">
            {{ $product->stock_quantity > 0 ? 'In Stock' : 'Out of Stock' }}
        </x-badge>

        <div class="mt-3">
            <livewire:add-to-cart :product="$product" :compact="true" :key="'add-to-cart-'.$product->id" />
        </div>
    </div>
</div>
