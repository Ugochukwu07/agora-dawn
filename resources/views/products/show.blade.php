@extends('layouts.app')

@section('title', $product->name.' — '.config('app.name'))
@section('meta_description', Str::limit(strip_tags($product->description ?? ''), 155))

@section('content')
    <a href="{{ route('categories.show', $product->category) }}" class="text-body-sm font-semibold text-ink-secondary hover:text-navy">
        {{ $product->category->name }}
    </a>

    <div class="mt-4 grid grid-cols-1 gap-10 md:grid-cols-2">
        <div>
            @if ($product->images->isNotEmpty())
                <div class="aspect-square overflow-hidden rounded-card border border-border bg-surface-alt">
                    <img src="{{ $product->images->first()->url() }}" alt="{{ $product->images->first()->alt_text }}" class="h-full w-full object-cover">
                </div>
                @if ($product->images->count() > 1)
                    <div class="mt-3 flex gap-2">
                        @foreach ($product->images->skip(1) as $image)
                            <div class="h-16 w-16 overflow-hidden rounded-button border border-border">
                                <img src="{{ $image->url() }}" alt="{{ $image->alt_text }}" class="h-full w-full object-cover">
                            </div>
                        @endforeach
                    </div>
                @endif
            @else
                <div class="flex aspect-square w-full items-center justify-center rounded-card border border-border bg-surface-alt text-body-sm text-ink-muted">
                    No image
                </div>
            @endif
        </div>

        <div>
            <h1 class="text-h2 font-bold tracking-heading text-ink">{{ $product->name }}</h1>
            <p class="mt-1 text-body-sm text-ink-muted">SKU: {{ $product->sku }}</p>

            <div class="mt-4 flex items-baseline gap-3">
                <span class="text-h3 font-bold text-ink">{{ number_format($product->price, 2) }}</span>
                @if ($product->compare_at_price)
                    <span class="text-body text-ink-muted line-through">{{ number_format($product->compare_at_price, 2) }}</span>
                @endif
            </div>

            <x-badge :variant="$product->stock_quantity > 0 ? 'success' : 'danger'" class="mt-3">
                {{ $product->stock_quantity > 0 ? 'In Stock' : 'Out of Stock' }}
            </x-badge>

            @if ($product->description)
                <div class="rich-text-content mt-4">{!! $product->description !!}</div>
            @endif

            <div class="mt-8 rounded-card bg-bg p-6">
                <livewire:add-to-cart :product="$product" />

                <div class="mt-4">
                    <x-button type="button" variant="secondary" disabled title="Coming soon">Buy Now</x-button>
                </div>
            </div>
        </div>
    </div>
@endsection
