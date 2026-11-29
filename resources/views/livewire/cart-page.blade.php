<div>
    @if ($cart->items->isEmpty())
        <div class="flex flex-col items-center rounded-card border border-dashed border-border bg-surface px-6 py-16 text-center">
            <span class="inline-flex h-14 w-14 items-center justify-center rounded-full bg-accent/10 text-accent">
                <x-icon name="shopping-bag" class="h-7 w-7" />
            </span>
            <p class="mt-4 text-h4 font-bold text-ink">Your cart is empty.</p>
            <p class="mt-1 text-body-sm text-ink-muted">Looks like you haven't added anything yet.</p>
            <x-button :href="route('products.index')" variant="primary" class="mt-6">Continue Shopping</x-button>
        </div>
    @else
        <div class="grid gap-8 lg:grid-cols-3 lg:items-start">
            <div class="space-y-4 lg:col-span-2">
                @foreach ($cart->items as $item)
                    <div class="flex flex-col gap-4 rounded-card border border-border bg-surface p-4 sm:flex-row sm:items-center"
                        wire:key="cart-item-{{ $item->id }}">
                        <div class="flex flex-1 items-center gap-4">
                            <div class="h-20 w-20 shrink-0 overflow-hidden rounded-button bg-surface-alt">
                                @if ($item->product->primaryImageUrl())
                                    <img src="{{ $item->product->primaryImageUrl() }}" alt="{{ $item->product->name }}" class="h-full w-full object-cover">
                                @else
                                    <div class="flex h-full w-full items-center justify-center text-caption text-ink-muted">No image</div>
                                @endif
                            </div>

                            <div class="min-w-0 flex-1">
                                <a href="{{ route('products.show', $item->product->slug) }}" class="block truncate text-body font-semibold text-ink hover:text-navy">
                                    {{ $item->product->name }}
                                </a>
                                <p class="mt-1 text-body-sm text-ink-muted">{{ number_format($item->unit_price, 2) }} each</p>
                            </div>
                        </div>

                        <div class="flex items-center justify-between gap-4 sm:justify-end sm:gap-6">
                            <div class="flex h-10 items-center rounded-button border border-accent/30 bg-accent/10">
                                <button type="button" wire:click="updateQuantity({{ $item->id }}, {{ $item->quantity - 1 }})"
                                    wire:loading.attr="disabled"
                                    class="flex h-10 w-10 shrink-0 items-center justify-center rounded-l-button text-accent-dark transition-colors duration-150 ease-in-out hover:bg-accent/20 {{ $item->quantity === 1 ? 'hover:text-danger' : 'hover:text-accent-dark' }}"
                                    aria-label="{{ $item->quantity === 1 ? 'Remove from cart' : 'Decrease quantity' }}">
                                    @if ($item->quantity === 1)
                                        <x-icon name="trash" class="h-4 w-4" />
                                    @else
                                        <x-icon name="minus" class="h-4 w-4" />
                                    @endif
                                </button>

                                <span class="w-8 text-center text-body font-bold text-ink">{{ $item->quantity }}</span>

                                <button type="button" wire:click="updateQuantity({{ $item->id }}, {{ $item->quantity + 1 }})"
                                    wire:loading.attr="disabled"
                                    class="flex h-10 w-10 shrink-0 items-center justify-center rounded-r-button text-accent-dark transition-colors duration-150 ease-in-out hover:bg-accent/20 hover:text-accent-dark"
                                    aria-label="Increase quantity">
                                    <x-icon name="plus" class="h-4 w-4" />
                                </button>
                            </div>

                            <span class="w-20 shrink-0 text-right text-body font-semibold text-ink">{{ number_format($item->subtotal(), 2) }}</span>

                            <button type="button" wire:click="removeItem({{ $item->id }})" wire:loading.attr="disabled"
                                class="shrink-0 text-ink-muted transition-colors duration-150 ease-in-out hover:text-danger" aria-label="Remove item">
                                <x-icon name="trash" class="h-4 w-4" />
                            </button>
                        </div>
                    </div>
                @endforeach

                @error('quantity')
                    <p class="text-body-sm text-danger">{{ $message }}</p>
                @enderror
            </div>

            <div class="rounded-card border border-border bg-surface p-6 lg:sticky lg:top-24">
                <h2 class="text-h4 font-bold tracking-heading text-ink">Order Summary</h2>

                <div class="mt-4 flex items-center justify-between text-body-sm text-ink-secondary">
                    <span>Items</span>
                    <span>{{ $cart->itemsCount() }}</span>
                </div>

                <div class="mt-3 flex items-center justify-between border-t border-border pt-4">
                    <span class="text-body font-semibold text-ink">Subtotal</span>
                    <span class="text-h4 font-bold text-ink">{{ number_format($cart->subtotal(), 2) }}</span>
                </div>

                <x-button :href="route('checkout.show')" variant="primary" class="mt-6 flex w-full items-center justify-center">
                    Proceed to Checkout
                </x-button>

                <a href="{{ route('products.index') }}" class="mt-3 block text-center text-body-sm font-semibold text-ink-secondary transition-colors duration-150 ease-in-out hover:text-navy">
                    Continue Shopping
                </a>
            </div>
        </div>
    @endif
</div>
