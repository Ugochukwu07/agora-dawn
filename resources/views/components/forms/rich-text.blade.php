@props(['label' => null, 'name'])

<div {{ $attributes->merge(['class' => '']) }} data-rich-text>
    @if ($label)
        <label class="block text-body-sm font-semibold tracking-label text-ink">{{ $label }}</label>
    @endif

    <div data-rich-text-mount
        class="mt-1.5 rounded-button bg-surface [&_.ql-container]:rounded-b-button [&_.ql-container]:border-border [&_.ql-editor]:min-h-[180px] [&_.ql-editor]:text-body [&_.ql-editor]:text-ink [&_.ql-toolbar]:rounded-t-button [&_.ql-toolbar]:border-border">
    </div>

    <textarea data-rich-text-input name="{{ $name }}" class="hidden">{{ $slot }}</textarea>

    @error($name)
        <p class="mt-1.5 text-body-sm text-danger">{{ $message }}</p>
    @enderror
</div>
