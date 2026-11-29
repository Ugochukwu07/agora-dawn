@props(['label' => null, 'name'])

<div>
    @if ($label)
        <label for="{{ $name }}" class="block text-body-sm font-semibold tracking-label text-ink">{{ $label }}</label>
    @endif

    <textarea id="{{ $name }}" name="{{ $name }}"
        {{ $attributes->merge(['class' => 'mt-1.5 block w-full rounded-button border border-border bg-surface px-3.5 py-2.5 text-body text-ink placeholder:text-ink-muted focus:border-accent focus:outline-none focus:ring-1 focus:ring-accent']) }}>{{ $slot }}</textarea>

    @error($name)
        <p class="mt-1.5 text-body-sm text-danger">{{ $message }}</p>
    @enderror
</div>
