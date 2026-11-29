<div class="grid grid-cols-1 gap-6 lg:grid-cols-3" x-data="{ type: '{{ old('type', $product->type->value ?? 'physical') }}' }">
    <div class="space-y-6 lg:col-span-2">
        <div class="rounded-card border border-border bg-surface p-6 shadow-subtle">
            <h2 class="mb-4 text-h4 font-bold tracking-heading text-ink">Basic Information</h2>

            <x-forms.input type="text" name="name" label="Name" value="{{ old('name', $product->name ?? '') }}" required autofocus />

            <div class="mt-4 flex items-end gap-2">
                <div class="flex-1">
                    <x-forms.input type="text" name="sku" label="SKU" value="{{ old('sku', $product->sku ?? '') }}" required />
                </div>

                <span class="group relative inline-block">
                    <button
                        type="button"
                        data-generate-sku
                        data-url="{{ route('admin.products.generate-sku') }}"
                        data-target="sku"
                        aria-label="Auto-generate a unique SKU"
                        class="inline-flex h-[46px] w-[46px] shrink-0 items-center justify-center rounded-button border border-[#B9C5CE] bg-surface text-navy transition-colors duration-150 ease-in-out hover:bg-surface-alt focus:border-accent focus:outline-none focus:ring-1 focus:ring-accent disabled:cursor-not-allowed disabled:opacity-50"
                    >
                        <x-icon name="refresh" class="h-5 w-5" />
                    </button>

                    <span
                        role="tooltip"
                        class="pointer-events-none absolute bottom-full left-1/2 z-10 mb-2 w-max max-w-[220px] -translate-x-1/2 rounded-button bg-navy-dark px-2.5 py-1.5 text-center text-caption text-white opacity-0 shadow-modal transition-opacity duration-150 ease-in-out group-hover:opacity-100 group-focus-within:opacity-100"
                    >
                        Auto-generate a random, unique SKU
                    </span>
                </span>
            </div>

            <x-forms.rich-text name="description" label="Description" class="mt-4">{{ old('description', $product->description ?? '') }}</x-forms.rich-text>
        </div>

        <div class="rounded-card border border-border bg-surface p-6 shadow-subtle">
            <h2 class="mb-4 text-h4 font-bold tracking-heading text-ink">Pricing &amp; Inventory</h2>

            <div class="grid grid-cols-2 gap-4">
                <x-forms.input type="number" step="0.01" min="0" name="price" label="Price" value="{{ old('price', $product->price ?? '') }}" required />
                <x-forms.input type="number" step="0.01" min="0" name="compare_at_price" label="Compare at Price" value="{{ old('compare_at_price', $product->compare_at_price ?? '') }}" />
            </div>

            <div x-show="type === 'physical'">
                <x-forms.input type="number" min="0" name="stock_quantity" label="Stock Quantity" value="{{ old('stock_quantity', $product->stock_quantity ?? 0) }}" class="mt-4" />
            </div>
            <p class="mt-4 text-body-sm text-ink-muted" x-show="type === 'digital'" x-cloak>
                Digital products have unlimited stock — access is granted on payment instead of shipped from inventory.
            </p>
        </div>

        <div class="rounded-card border border-border bg-surface p-6 shadow-subtle">
            <h2 class="mb-4 text-h4 font-bold tracking-heading text-ink">Media</h2>

            <x-forms.dropzone
                name="images" label="Images" :multiple="true"
                :existing="(! empty($product) && $product->images->isNotEmpty()) ? $product->images->map(fn ($image) => ['url' => $image->url(), 'alt' => $image->alt_text]) : null"
            />
        </div>

        <div class="rounded-card border border-border bg-surface p-6 shadow-subtle" x-show="type === 'digital'" x-cloak>
            <h2 class="mb-4 text-h4 font-bold tracking-heading text-ink">Digital Files</h2>

            @if (! empty($product) && $product->digitalAssets->isNotEmpty())
                <div class="mb-4 divide-y divide-border rounded-button border border-border">
                    @foreach ($product->digitalAssets as $asset)
                        <label class="flex items-center justify-between gap-3 px-3.5 py-2.5 text-body-sm">
                            <span class="flex min-w-0 items-center gap-2">
                                <input type="checkbox" name="remove_digital_assets[]" value="{{ $asset->id }}" class="h-4 w-4 rounded border-border text-danger focus:ring-danger">
                                <span class="truncate text-ink">{{ $asset->original_filename }}</span>
                                <x-badge variant="info">{{ $asset->delivery_method->value === 'download' ? 'Download' : 'Read Online' }}</x-badge>
                            </span>
                            <span class="shrink-0 text-caption text-ink-muted">{{ $asset->humanSize() }} · {{ $asset->access_logs_count }} {{ $asset->access_logs_count === 1 ? 'access' : 'accesses' }}</span>
                        </label>
                    @endforeach
                </div>
                <p class="mb-4 text-caption text-ink-muted">Check a file and save to remove it.</p>
            @endif

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label class="block text-body-sm font-semibold tracking-label text-ink">Add downloadable files</label>
                    <input type="file" name="digital_downloads[]" multiple class="mt-1.5 block w-full text-body-sm text-ink-secondary file:mr-3 file:rounded-button file:border-0 file:bg-surface-alt file:px-3 file:py-2 file:text-body-sm file:font-semibold file:text-ink">
                    @error('digital_downloads.*')
                        <p class="mt-1.5 text-body-sm text-danger">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block text-body-sm font-semibold tracking-label text-ink">Add read-online files</label>
                    <input type="file" name="digital_reads[]" multiple class="mt-1.5 block w-full text-body-sm text-ink-secondary file:mr-3 file:rounded-button file:border-0 file:bg-surface-alt file:px-3 file:py-2 file:text-body-sm file:font-semibold file:text-ink">
                    @error('digital_reads.*')
                        <p class="mt-1.5 text-body-sm text-danger">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            <p class="mt-3 text-caption text-ink-muted">PDF, EPUB, MOBI, ZIP, MP4, MOV, WEBM, MP3 or M4A up to 500MB each.</p>
        </div>
    </div>

    <div class="space-y-6">
        <div class="rounded-card border border-border bg-surface p-6 shadow-subtle">
            <h2 class="mb-4 text-h4 font-bold tracking-heading text-ink">Organization</h2>

            <x-forms.select name="category_id" label="Category" required>
                <option value="">Select a category</option>
                @foreach ($categories as $categoryOption)
                    <option value="{{ $categoryOption->id }}" @selected(old('category_id', $product->category_id ?? '') == $categoryOption->id)>
                        {{ $categoryOption->name }}
                    </option>
                @endforeach
            </x-forms.select>

            <x-forms.select name="type" label="Type" x-model="type" class="mt-4" required>
                <option value="physical" @selected(old('type', $product->type->value ?? 'physical') === 'physical')>Physical</option>
                <option value="digital" @selected(old('type', $product->type->value ?? 'physical') === 'digital')>Digital</option>
            </x-forms.select>
        </div>

        <div class="rounded-card border border-border bg-surface p-6 shadow-subtle">
            <h2 class="mb-4 text-h4 font-bold tracking-heading text-ink">Status</h2>

            <div class="space-y-3">
                <x-forms.checkbox name="is_active" label="Active" value="1" :checked="old('is_active', $product->is_active ?? true)" />
                <x-forms.checkbox name="is_featured" label="Featured" value="1" :checked="old('is_featured', $product->is_featured ?? false)" />
            </div>
        </div>
    </div>
</div>
