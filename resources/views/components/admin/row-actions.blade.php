@props([
    'viewRoute' => null,
    'editRoute' => null,
    'deleteRoute' => null,
    'deleteConfirm' => 'Are you sure?',
])

<div class="flex items-center justify-end gap-1">
    @if ($viewRoute)
        <a href="{{ $viewRoute }}"
            class="flex h-8 w-8 items-center justify-center rounded-button text-ink-secondary transition-colors duration-150 ease-in-out hover:bg-surface-alt hover:text-navy"
            aria-label="View" title="View">
            <x-icon name="eye" class="h-4 w-4" />
        </a>
    @endif

    @if ($editRoute)
        <a href="{{ $editRoute }}"
            class="flex h-8 w-8 items-center justify-center rounded-button text-ink-secondary transition-colors duration-150 ease-in-out hover:bg-surface-alt hover:text-navy"
            aria-label="Edit" title="Edit">
            <x-icon name="pencil" class="h-4 w-4" />
        </a>
    @endif

    @if ($deleteRoute)
        <form method="POST" action="{{ $deleteRoute }}" onsubmit="return confirm('{{ $deleteConfirm }}')">
            @csrf
            @method('DELETE')
            <button type="submit"
                class="flex h-8 w-8 items-center justify-center rounded-button text-ink-secondary transition-colors duration-150 ease-in-out hover:bg-danger/10 hover:text-danger"
                aria-label="Delete" title="Delete">
                <x-icon name="trash" class="h-4 w-4" />
            </button>
        </form>
    @endif
</div>
