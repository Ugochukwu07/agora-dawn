@extends('layouts.admin')

@section('content')
    <x-admin.page-header title="Categories" description="Organize products into browsable categories." icon="tag">
        <x-slot:actions>
            <x-button :href="route('admin.categories.create')" variant="dark" class="inline-flex items-center gap-2">
                <x-icon name="plus" class="h-4 w-4" />
                New Category
            </x-button>
        </x-slot:actions>
    </x-admin.page-header>

    @error('category')
        <p class="mb-4 text-body-sm text-danger">{{ $message }}</p>
    @enderror

    <div class="overflow-x-auto rounded-card border border-border bg-surface shadow-subtle">
        <table class="w-full min-w-[720px] text-left text-body-sm whitespace-nowrap">
            <thead>
                <tr class="border-b border-border text-ink-muted">
                    <th class="px-4 py-3 font-semibold tracking-label uppercase">Category</th>
                    <th class="px-4 py-3 font-semibold tracking-label uppercase">Products</th>
                    <th class="px-4 py-3 font-semibold tracking-label uppercase">Status</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($categories as $category)
                    <tr class="h-16 border-b border-border last:border-b-0 hover:bg-bg">
                        <td class="px-4 py-2">
                            <div class="flex items-center gap-3">
                                <div class="h-10 w-10 shrink-0 overflow-hidden rounded-button border border-border bg-surface-alt">
                                    @if ($category->imageUrl())
                                        <img src="{{ $category->imageUrl() }}" alt="{{ $category->name }}" class="h-full w-full object-cover">
                                    @else
                                        <div class="flex h-full w-full items-center justify-center text-ink-muted">
                                            <x-icon name="tag" class="h-4 w-4" />
                                        </div>
                                    @endif
                                </div>
                                <span class="font-medium text-ink">{{ $category->name }}</span>
                            </div>
                        </td>
                        <td class="px-4 py-2 text-ink-secondary">{{ $category->products()->count() }}</td>
                        <td class="px-4 py-2">
                            <x-badge :variant="$category->is_active ? 'success' : 'danger'" dot>
                                {{ $category->is_active ? 'Active' : 'Inactive' }}
                            </x-badge>
                        </td>
                        <td class="px-4 py-2">
                            <x-admin.row-actions
                                :edit-route="route('admin.categories.edit', $category)"
                                :delete-route="route('admin.categories.destroy', $category)"
                                delete-confirm="Delete this category? This cannot be undone."
                            />
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $categories->links() }}
    </div>
@endsection
