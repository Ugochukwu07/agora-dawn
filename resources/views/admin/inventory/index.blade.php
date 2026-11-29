@extends('layouts.admin')

@section('content')
    <h1 class="mb-6 text-h3 font-bold tracking-heading text-ink">Inventory</h1>

    @if (session('status'))
        <p class="mb-4 text-body-sm font-semibold text-success">{{ session('status') }}</p>
    @endif

    <form method="GET" action="{{ route('admin.inventory.index') }}" class="mb-4 flex items-end gap-4">
        <div class="w-64">
            <x-forms.input name="search" label="Search" value="{{ $search }}" placeholder="Name or SKU" />
        </div>
        <x-button type="submit" variant="dark">Filter</x-button>
    </form>

    <div class="overflow-x-auto rounded-card border border-border bg-surface shadow-subtle">
        <table class="w-full min-w-[720px] text-left text-body-sm whitespace-nowrap">
            <thead>
                <tr class="border-b border-border text-ink-muted">
                    <th class="px-4 py-3 font-semibold tracking-label uppercase">Name</th>
                    <th class="px-4 py-3 font-semibold tracking-label uppercase">SKU</th>
                    <th class="px-4 py-3 font-semibold tracking-label uppercase">Category</th>
                    <th class="px-4 py-3 font-semibold tracking-label uppercase">Stock</th>
                    <th class="px-4 py-3 font-semibold tracking-label uppercase">Update Stock</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($products as $product)
                    <tr class="h-16 border-b border-border last:border-b-0 hover:bg-bg">
                        <td class="px-4 py-2 font-medium text-ink">{{ $product->name }}</td>
                        <td class="px-4 py-2 text-ink-secondary">{{ $product->sku }}</td>
                        <td class="px-4 py-2 text-ink-secondary">{{ $product->category->name }}</td>
                        <td class="px-4 py-2">
                            <x-badge variant="danger">{{ $product->stock_quantity }}</x-badge>
                        </td>
                        <td class="px-4 py-2">
                            <form method="POST" action="{{ route('admin.inventory.update', $product) }}" class="flex items-center gap-2">
                                @csrf
                                @method('PUT')
                                <input type="number" name="stock_quantity" min="0" value="{{ $product->stock_quantity }}"
                                    class="w-20 rounded-button border border-border px-2 py-1 text-body-sm">
                                <x-button type="submit" variant="dark">Update</x-button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-6 text-center text-ink-muted">No low-stock products.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $products->links() }}
    </div>
@endsection
