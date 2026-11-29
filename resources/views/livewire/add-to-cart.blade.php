<div>
    @if ($compact)
        <div
            class="relative"
            x-data="{ pulse: false }"
            x-init="$watch('$wire.quantity', (value, old) => { if (value === old) return; pulse = true; setTimeout(() => (pulse = false), 200); })"
        >
            <div
                x-show="$wire.quantity === 0"
                x-cloak
                x-transition:enter="transition ease-out duration-150"
                x-transition:enter-start="opacity-0 scale-95"
                x-transition:enter-end="opacity-100 scale-100"
                x-transition:leave="transition ease-in duration-100"
                x-transition:leave-start="opacity-100 scale-100"
                x-transition:leave-end="opacity-0 scale-95"
            >
                <x-button type="button" variant="primary" wire:click="add" wire:loading.attr="disabled" wire:target="add"
                    class="group flex h-10 w-full items-center justify-center gap-2 px-3 text-body-sm">
                    <x-icon name="shopping-bag" class="h-4 w-4 transition-transform duration-150 ease-in-out group-hover:scale-110" />
                    Add to Cart
                </x-button>
            </div>

            <div
                x-show="$wire.quantity > 0"
                x-cloak
                x-transition:enter="transition ease-out duration-150"
                x-transition:enter-start="opacity-0 scale-95"
                x-transition:enter-end="opacity-100 scale-100"
                x-transition:leave="transition ease-in duration-100"
                x-transition:leave-start="opacity-100 scale-100"
                x-transition:leave-end="opacity-0 scale-95"
                class="flex h-10 items-center justify-between rounded-button border border-accent/30 bg-accent/10"
                wire:loading.class="opacity-60"
                wire:target="increment,decrement"
            >
                <button type="button" wire:click="decrement" wire:loading.attr="disabled"
                    class="flex h-10 w-10 shrink-0 items-center justify-center rounded-l-button text-accent-dark transition-colors duration-150 ease-in-out hover:bg-accent/20 {{ $quantity === 1 ? 'hover:text-danger' : 'hover:text-accent-dark' }}"
                    aria-label="{{ $quantity === 1 ? 'Remove from cart' : 'Decrease quantity' }}">
                    @if ($quantity === 1)
                        <x-icon name="trash" class="h-4 w-4" />
                    @else
                        <x-icon name="minus" class="h-4 w-4" />
                    @endif
                </button>

                <span :class="pulse ? 'scale-110' : 'scale-100'" class="flex-1 text-center text-body font-bold text-ink transition-transform duration-150 ease-out">
                    {{ $quantity }}
                </span>

                <button type="button" wire:click="increment" wire:loading.attr="disabled"
                    class="flex h-10 w-10 shrink-0 items-center justify-center rounded-r-button text-accent-dark transition-colors duration-150 ease-in-out hover:bg-accent/20 hover:text-accent-dark"
                    aria-label="Increase quantity">
                    <x-icon name="plus" class="h-4 w-4" />
                </button>
            </div>
        </div>
    @else
        <div class="flex items-center gap-3">
            <x-forms.input type="number" name="quantity" label="Quantity" min="1" wire:model="quantity" class="w-24" />
            <x-button type="button" variant="primary" wire:click="add" wire:loading.attr="disabled" class="mt-6">
                Add to Cart
            </x-button>
        </div>
    @endif

    @if ($error)
        <p class="mt-1.5 text-body-sm text-danger">{{ $error }}</p>
    @endif
</div>
