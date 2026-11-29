@extends('layouts.admin')

@section('content')
    <x-admin.page-header title="Orders" description="Track and fulfill customer orders." icon="shopping-bag" />

    <form method="GET" action="{{ route('admin.orders.index') }}" class="mb-4 flex flex-wrap items-end gap-4">
        <div class="w-full sm:w-64">
            <x-forms.input name="search" label="Search" value="{{ $search }}" placeholder="Order #, name, email" />
        </div>
        <div class="w-full sm:w-48">
            <x-forms.select name="status" label="Status">
                <option value="">All</option>
                @foreach (\App\Enums\OrderStatus::cases() as $case)
                    <option value="{{ $case->value }}" @selected($status === $case->value)>{{ str($case->value)->headline() }}</option>
                @endforeach
            </x-forms.select>
        </div>
        <x-button type="submit" variant="dark">Filter</x-button>
    </form>

    <div class="overflow-x-auto rounded-card border border-border bg-surface shadow-subtle">
        <table class="w-full min-w-[760px] text-left text-body-sm whitespace-nowrap">
            <thead>
                <tr class="border-b border-border text-ink-muted">
                    <th class="px-4 py-3 font-semibold tracking-label uppercase">Order #</th>
                    <th class="px-4 py-3 font-semibold tracking-label uppercase">Customer</th>
                    <th class="px-4 py-3 font-semibold tracking-label uppercase">Status</th>
                    <th class="px-4 py-3 font-semibold tracking-label uppercase">Payment</th>
                    <th class="px-4 py-3 font-semibold tracking-label uppercase">Total</th>
                    <th class="px-4 py-3 font-semibold tracking-label uppercase">Placed</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($orders as $order)
                    <tr class="h-16 border-b border-border last:border-b-0 hover:bg-bg">
                        <td class="px-4 py-2 font-medium text-ink">{{ $order->order_number }}</td>
                        <td class="px-4 py-2 text-ink-secondary">
                            <div class="flex items-center gap-2.5">
                                <x-admin.avatar :name="$order->customer_name" size="sm" />
                                <div class="min-w-0">
                                    <p class="truncate text-ink">{{ $order->customer_name }}</p>
                                    <p class="truncate text-caption text-ink-muted">{{ $order->customer_email }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-2">
                            <x-badge :variant="$order->statusBadgeVariant()" dot>{{ str($order->status->value)->headline() }}</x-badge>
                        </td>
                        <td class="px-4 py-2">
                            <x-badge :variant="$order->payment_status->value === 'paid' ? 'success' : 'warning'" dot>
                                {{ str($order->payment_status->value)->headline() }}
                            </x-badge>
                        </td>
                        <td class="px-4 py-2 font-semibold text-ink">{{ number_format($order->total, 2) }}</td>
                        <td class="px-4 py-2 text-ink-secondary">{{ $order->placed_at?->format('d M Y') }}</td>
                        <td class="px-4 py-2">
                            <x-admin.row-actions :view-route="route('admin.orders.show', $order)" />
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-6 text-center text-ink-muted">No orders found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $orders->links() }}
    </div>
@endsection
