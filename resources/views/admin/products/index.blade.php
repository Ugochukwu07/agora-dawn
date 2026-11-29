@extends('layouts.admin')

@section('content')
    <x-admin.page-header title="Products" description="Manage your product catalog." icon="cube">
        <x-slot:actions>
            <x-button :href="route('admin.products.create')" variant="dark" class="inline-flex items-center gap-2">
                <x-icon name="plus" class="h-4 w-4" />
                New Product
            </x-button>
        </x-slot:actions>
    </x-admin.page-header>

    <div class="overflow-x-auto rounded-card border border-border bg-surface shadow-subtle">
        <table class="w-full min-w-[760px] text-left text-body-sm whitespace-nowrap">
            <thead>
                <tr class="border-b border-border text-ink-muted">
                    <th class="px-4 py-3 font-semibold tracking-label uppercase">Product</th>
                    <th class="px-4 py-3 font-semibold tracking-label uppercase">SKU</th>
                    <th class="px-4 py-3 font-semibold tracking-label uppercase">Category</th>
                    <th class="px-4 py-3 font-semibold tracking-label uppercase">Price</th>
                    <th class="px-4 py-3 font-semibold tracking-label uppercase">Stock</th>
                    <th class="px-4 py-3 font-semibold tracking-label uppercase">Status</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($products as $product)
                    <tr class="h-16 border-b border-border last:border-b-0 hover:bg-bg">
                        <td class="px-4 py-2">
                            <div class="flex items-center gap-3">
                                <div class="h-10 w-10 shrink-0 overflow-hidden rounded-button border border-border bg-surface-alt">
                                    @if ($product->primaryImageUrl())
                                        <img src="{{ $product->primaryImageUrl() }}" alt="{{ $product->name }}" class="h-full w-full object-cover">
                                    @else
                                        <div class="flex h-full w-full items-center justify-center text-ink-muted">
                                            <x-icon name="cube" class="h-4 w-4" />
                                        </div>
                                    @endif
                                </div>
                                <span class="font-medium text-ink">{{ $product->name }}</span>
                            </div>
                        </td>
                        <td class="px-4 py-2 text-ink-secondary">{{ $product->sku }}</td>
                        <td class="px-4 py-2 text-ink-secondary">{{ $product->category->name }}</td>
                        <td class="px-4 py-2 text-ink-secondary">{{ number_format($product->price, 2) }}</td>
                        <td class="px-4 py-2 text-ink-secondary">{{ $product->stock_quantity }}</td>
                        <td class="px-4 py-2">
                            <x-badge :variant="$product->is_active ? 'success' : 'danger'" dot>
                                {{ $product->is_active ? 'Active' : 'Inactive' }}
                            </x-badge>
                        </td>
                        <td class="px-4 py-2">
                            <x-admin.row-actions
                                :edit-route="route('admin.products.edit', $product)"
                                :delete-route="route('admin.products.destroy', $product)"
                                delete-confirm="Delete this product? This cannot be undone."
                            />
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $products->links() }}
    </div>
@endsection
