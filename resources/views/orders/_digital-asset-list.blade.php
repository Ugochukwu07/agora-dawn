<div>
    <p class="mb-2 text-body-sm font-semibold text-ink">{{ $product->name }}</p>
    <ul class="space-y-2">
        @foreach ($product->digitalAssets as $asset)
            <li class="flex items-center justify-between gap-3 rounded-button border border-border px-3.5 py-2.5">
                <span class="truncate text-body-sm text-ink-secondary">{{ $asset->original_filename }}</span>
                <x-button :href="$asset->signedUrlFor($order)" variant="secondary" class="shrink-0">
                    {{ $asset->delivery_method->value === 'download' ? 'Download' : 'Read Online' }}
                </x-button>
            </li>
        @endforeach
    </ul>
</div>
