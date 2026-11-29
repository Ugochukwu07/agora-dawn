@extends('layouts.app')

@section('content')
    <h1 class="mb-6 text-h3 font-bold tracking-heading text-ink">Your Orders</h1>

    @if ($orders->isEmpty())
        <p class="text-body-sm text-ink-muted">You haven't placed any orders yet.</p>
    @else
        <div class="overflow-hidden rounded-card border border-border bg-surface shadow-subtle">
            <table class="w-full text-left text-body-sm">
                <thead>
                    <tr class="border-b border-border text-ink-muted">
                        <th class="px-4 py-3 font-semibold tracking-label uppercase">Order #</th>
                        <th class="px-4 py-3 font-semibold tracking-label uppercase">Status</th>
                        <th class="px-4 py-3 font-semibold tracking-label uppercase">Total</th>
                        <th class="px-4 py-3 font-semibold tracking-label uppercase">Placed</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($orders as $order)
                        <tr class="h-16 border-b border-border last:border-b-0 hover:bg-bg">
                            <td class="px-4 py-2 font-medium text-ink">{{ $order->order_number }}</td>
                            <td class="px-4 py-2">
                                <x-badge :variant="$order->statusBadgeVariant()">{{ str($order->status->value)->headline() }}</x-badge>
                            </td>
                            <td class="px-4 py-2 text-ink-secondary">{{ number_format($order->total, 2) }}</td>
                            <td class="px-4 py-2 text-ink-secondary">{{ $order->placed_at?->format('d M Y') }}</td>
                            <td class="px-4 py-2 text-right">
                                <a href="{{ route('orders.show', $order) }}" class="font-semibold text-ink-secondary hover:text-navy">View</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $orders->links() }}
        </div>
    @endif
@endsection
