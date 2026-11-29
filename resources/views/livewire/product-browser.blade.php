<div x-data="{ open: false }">
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div class="relative w-full sm:max-w-sm">
            <x-icon name="search" class="pointer-events-none absolute top-1/2 left-3 h-4 w-4 -translate-y-1/2 text-ink-muted" />
            <input
                type="text" wire:model.live.debounce.400ms="search" placeholder="Search products..." aria-label="Search products"
                class="h-11 w-full rounded-button border border-border bg-surface pr-3 pl-9 text-body text-ink placeholder:text-ink-muted transition-colors duration-150 ease-in-out focus:border-accent focus:outline-none focus:ring-1 focus:ring-accent"
            >
        </div>

        <div class="flex items-center gap-3">
            <button
                type="button" x-on:click="open = true"
                class="inline-flex h-11 shrink-0 items-center gap-2 rounded-button border border-border bg-surface px-4 text-body-sm font-semibold text-ink transition-colors duration-150 ease-in-out hover:bg-surface-alt lg:hidden"
            >
                <x-icon name="filter" class="h-4 w-4" />
                Filters
                @if ($category !== '' || $minPrice !== null || $maxPrice !== null)
                    <span class="inline-flex h-5 min-w-5 items-center justify-center rounded-full bg-accent px-1 text-[11px] font-bold text-navy-dark">
                        {{ collect([$category !== '', $minPrice !== null, $maxPrice !== null])->filter()->count() }}
                    </span>
                @endif
            </button>

            <x-forms.select name="sort" wire:model.live="sort" class="!mt-0 w-auto shrink-0">
                <option value="newest">Newest</option>
                <option value="price_asc">Price: Low to High</option>
                <option value="price_desc">Price: High to Low</option>
            </x-forms.select>
        </div>
    </div>

    @if ($this->hasActiveFilters())
        <div class="mb-6 flex flex-wrap items-center gap-2">
            @if ($search !== '')
                <span class="inline-flex items-center gap-1.5 rounded-full bg-surface-alt py-1.5 pr-1.5 pl-3 text-body-sm font-medium text-ink">
                    Search: {{ $search }}
                    <button type="button" wire:click="$set('search', '')" class="rounded-full p-0.5 text-ink-muted transition-colors duration-150 ease-in-out hover:bg-border hover:text-ink" aria-label="Clear search">
                        <x-icon name="close" class="h-3.5 w-3.5" />
                    </button>
                </span>
            @endif

            @if ($category !== '')
                <span class="inline-flex items-center gap-1.5 rounded-full bg-surface-alt py-1.5 pr-1.5 pl-3 text-body-sm font-medium text-ink">
                    {{ $categories->firstWhere('slug', $category)?->name ?? $category }}
                    <button type="button" wire:click="$set('category', '')" class="rounded-full p-0.5 text-ink-muted transition-colors duration-150 ease-in-out hover:bg-border hover:text-ink" aria-label="Clear category">
                        <x-icon name="close" class="h-3.5 w-3.5" />
                    </button>
                </span>
            @endif

            @if ($minPrice !== null)
                <span class="inline-flex items-center gap-1.5 rounded-full bg-surface-alt py-1.5 pr-1.5 pl-3 text-body-sm font-medium text-ink">
                    Min {{ number_format($minPrice, 2) }}
                    <button type="button" wire:click="$set('minPrice', null)" class="rounded-full p-0.5 text-ink-muted transition-colors duration-150 ease-in-out hover:bg-border hover:text-ink" aria-label="Clear minimum price">
                        <x-icon name="close" class="h-3.5 w-3.5" />
                    </button>
                </span>
            @endif

            @if ($maxPrice !== null)
                <span class="inline-flex items-center gap-1.5 rounded-full bg-surface-alt py-1.5 pr-1.5 pl-3 text-body-sm font-medium text-ink">
                    Max {{ number_format($maxPrice, 2) }}
                    <button type="button" wire:click="$set('maxPrice', null)" class="rounded-full p-0.5 text-ink-muted transition-colors duration-150 ease-in-out hover:bg-border hover:text-ink" aria-label="Clear maximum price">
                        <x-icon name="close" class="h-3.5 w-3.5" />
                    </button>
                </span>
            @endif

            <button type="button" wire:click="clearFilters" class="text-body-sm font-semibold text-ink-secondary transition-colors duration-150 ease-in-out hover:text-navy hover:underline">
                Clear all
            </button>
        </div>
    @endif

    <div class="grid gap-8 lg:grid-cols-[240px_1fr]">
        <div
            x-show="open" x-cloak x-on:click="open = false"
            x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
            class="fixed inset-0 z-20 bg-navy/40 lg:hidden"
        ></div>

        <aside
            :class="open ? 'translate-x-0' : '-translate-x-full'"
            class="fixed inset-y-0 left-0 z-30 w-80 max-w-[85vw] transform overflow-y-auto bg-surface p-6 shadow-modal transition-transform duration-200 ease-in-out lg:sticky lg:top-24 lg:z-auto lg:w-auto lg:max-w-none lg:translate-x-0 lg:transform-none lg:overflow-visible lg:bg-transparent lg:p-0 lg:shadow-none"
        >
            <div class="mb-6 flex items-center justify-between lg:hidden">
                <h2 class="text-h4 font-bold text-ink">Filters</h2>
                <button type="button" x-on:click="open = false" class="text-ink-secondary transition-colors duration-150 ease-in-out hover:text-ink" aria-label="Close filters">
                    <x-icon name="close" class="h-5 w-5" />
                </button>
            </div>

            <div>
                <h3 class="text-caption font-semibold tracking-label text-ink-muted uppercase">Category</h3>
                <div class="mt-3 flex flex-col gap-1">
                    <button type="button" wire:click="$set('category', '')"
                        class="rounded-button px-3 py-2 text-left text-body-sm font-medium transition-colors duration-150 ease-in-out {{ $category === '' ? 'bg-accent/10 text-accent-dark' : 'text-ink-secondary hover:bg-surface-alt hover:text-navy' }}">
                        All Categories
                    </button>
                    @foreach ($categories as $categoryOption)
                        <button type="button" wire:click="$set('category', '{{ $categoryOption->slug }}')"
                            class="rounded-button px-3 py-2 text-left text-body-sm font-medium transition-colors duration-150 ease-in-out {{ $category === $categoryOption->slug ? 'bg-accent/10 text-accent-dark' : 'text-ink-secondary hover:bg-surface-alt hover:text-navy' }}">
                            {{ $categoryOption->name }}
                        </button>
                    @endforeach
                </div>
            </div>

            <div class="mt-8">
                <h3 class="text-caption font-semibold tracking-label text-ink-muted uppercase">Price Range</h3>
                <div class="mt-3 flex items-center gap-2">
                    <x-forms.input type="number" name="minPrice" min="0" step="0.01" wire:model.live.debounce.400ms="minPrice" placeholder="Min" />
                    <span class="text-ink-muted">–</span>
                    <x-forms.input type="number" name="maxPrice" min="0" step="0.01" wire:model.live.debounce.400ms="maxPrice" placeholder="Max" />
                </div>
            </div>

            <x-button type="button" variant="dark" x-on:click="open = false" class="mt-8 flex w-full items-center justify-center lg:hidden">
                View Results
            </x-button>
        </aside>

        <div class="min-w-0">
            <p class="mb-4 text-body-sm text-ink-muted">
                {{ $products->total() }} {{ $products->total() === 1 ? 'product' : 'products' }}
            </p>

            @if ($products->isEmpty())
                <div class="flex flex-col items-center rounded-card border border-dashed border-border bg-surface px-6 py-16 text-center">
                    <span class="inline-flex h-14 w-14 items-center justify-center rounded-full bg-accent/10 text-accent">
                        <x-icon name="search" class="h-7 w-7" />
                    </span>
                    <p class="mt-4 text-h4 font-bold text-ink">No products found.</p>
                    <p class="mt-1 text-body-sm text-ink-muted">Try adjusting your filters or search term.</p>
                    @if ($this->hasActiveFilters())
                        <x-button type="button" variant="primary" wire:click="clearFilters" class="mt-6">Clear Filters</x-button>
                    @endif
                </div>
            @else
                <div class="grid grid-cols-2 gap-6 md:grid-cols-3 xl:grid-cols-4">
                    @foreach ($products as $product)
                        <x-product-card :product="$product" />
                    @endforeach
                </div>

                <div class="mt-8">
                    {{ $products->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
