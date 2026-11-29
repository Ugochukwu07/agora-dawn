@props(['name', 'label', 'checked' => false])

<label class="flex items-center gap-2 text-body-sm text-ink-secondary">
    <input type="checkbox" id="{{ $name }}" name="{{ $name }}" @checked($checked)
        {{ $attributes->merge(['class' => 'h-4 w-4 rounded border-border text-accent focus:ring-accent']) }}>
    {{ $label }}
</label>
