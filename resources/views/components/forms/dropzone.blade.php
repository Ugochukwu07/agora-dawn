@props([
    'label' => null,
    'name',
    'multiple' => false,
    'existing' => null,
])

<div {{ $attributes->merge(['class' => '']) }}>
    @if ($label)
        <label class="block text-body-sm font-semibold tracking-label text-ink">{{ $label }}</label>
    @endif

    @if ($existing)
        <div class="mt-2 flex flex-wrap gap-2">
            @foreach ($existing as $image)
                <div class="h-16 w-16 overflow-hidden rounded-button border border-border">
                    <img src="{{ $image['url'] }}" alt="{{ $image['alt'] ?? '' }}" class="h-full w-full object-cover">
                </div>
            @endforeach
        </div>
        <p class="mt-1.5 text-caption text-ink-muted">
            Current {{ $multiple ? 'images' : 'image' }}. {{ $multiple ? 'Uploading new ones below will add to these.' : 'Uploading a new one below will replace this.' }}
        </p>
    @endif

    <div
        x-data="dropzone({ multiple: {{ $multiple ? 'true' : 'false' }} })"
        x-on:dragover.prevent="dragging = true"
        x-on:dragleave.prevent="dragging = false"
        x-on:drop.prevent="handleDrop($event)"
        class="mt-2"
    >
        <div
            :class="dragging ? 'border-accent bg-accent/5' : 'border-border bg-surface-alt/40'"
            class="flex cursor-pointer flex-col items-center justify-center gap-2 rounded-card border-2 border-dashed px-6 py-10 text-center transition-colors duration-150 ease-in-out"
            x-on:click="$refs.input.click()"
        >
            <span class="flex h-10 w-10 items-center justify-center rounded-full bg-accent/10 text-accent">
                <x-icon name="upload" class="h-5 w-5" />
            </span>
            <p class="text-body-sm font-semibold text-ink">
                <span class="text-accent-dark">Click to upload</span> or drag and drop
            </p>
            <p class="text-caption text-ink-muted">PNG, JPG or WEBP up to 5MB{{ $multiple ? ' each' : '' }}</p>
        </div>

        <input
            x-ref="input" type="file" name="{{ $name }}{{ $multiple ? '[]' : '' }}" accept="image/*"
            @if ($multiple) multiple @endif
            class="hidden" x-on:change="handleBrowse($event)"
        >

        <div class="mt-3 grid grid-cols-2 gap-3 sm:grid-cols-3 md:grid-cols-4" x-show="files.length > 0" x-cloak>
            <template x-for="(file, index) in files" :key="file.id">
                <div class="relative overflow-hidden rounded-button border border-border bg-surface">
                    <button
                        type="button" x-on:click="removeFile(index)"
                        class="absolute top-1.5 right-1.5 z-10 flex h-6 w-6 items-center justify-center rounded-full bg-navy/70 text-white transition-colors duration-150 ease-in-out hover:bg-danger"
                        aria-label="Remove image"
                    >
                        <x-icon name="close" class="h-3.5 w-3.5" />
                    </button>
                    <div class="aspect-square bg-surface-alt">
                        <img :src="file.previewUrl" :alt="file.name" class="h-full w-full object-cover">
                    </div>
                    <div class="p-2">
                        <p class="truncate text-caption font-semibold text-ink" x-text="file.name"></p>
                        <p class="text-caption text-ink-muted" x-text="file.sizeLabel + (file.dimensionsLabel ? ' · ' + file.dimensionsLabel : '')"></p>
                    </div>
                </div>
            </template>
        </div>
    </div>

    @error($multiple ? $name.'.*' : $name)
        <p class="mt-1.5 text-body-sm text-danger">{{ $message }}</p>
    @enderror
</div>
