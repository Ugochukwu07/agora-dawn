@extends('layouts.app')
@use('App\Enums\PaymentStatus')
@use('App\Enums\OrderStatus')

@section('content')
    <div class="mb-6 flex items-center justify-between">
        <h1 class="text-h2 font-bold tracking-heading text-ink">Order {{ $order->order_number }}</h1>
        <x-badge :variant="$order->statusBadgeVariant()">{{ str($order->status->value)->headline() }}</x-badge>
    </div>

    <div class="grid grid-cols-1 gap-10 lg:grid-cols-3">
        <div class="lg:col-span-2">
            <div class="overflow-hidden rounded-card border border-border bg-surface shadow-subtle">
                <table class="w-full text-left text-body-sm">
                    <thead>
                        <tr class="border-b border-border text-ink-muted">
                            <th class="px-4 py-3 font-semibold tracking-label uppercase">Product</th>
                            <th class="px-4 py-3 font-semibold tracking-label uppercase">SKU</th>
                            <th class="px-4 py-3 font-semibold tracking-label uppercase">Qty</th>
                            <th class="px-4 py-3 font-semibold tracking-label uppercase">Price</th>
                            <th class="px-4 py-3 font-semibold tracking-label uppercase">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($order->items as $item)
                            <tr class="border-b border-border last:border-b-0">
                                <td class="px-4 py-3 font-medium text-ink">{{ $item->product_name }}</td>
                                <td class="px-4 py-3 text-ink-secondary">{{ $item->sku }}</td>
                                <td class="px-4 py-3 text-ink-secondary">{{ $item->quantity }}</td>
                                <td class="px-4 py-3 text-ink-secondary">{{ number_format($item->unit_price, 2) }}</td>
                                <td class="px-4 py-3 font-semibold text-ink">{{ number_format($item->subtotal, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($order->payment_status === PaymentStatus::Paid && ! in_array($order->status, [OrderStatus::Cancelled, OrderStatus::Refunded], true))
                @php
                    $digitalItems = $order->items->filter(fn ($item) => $item->product?->isDigital() && $item->product->digitalAssets->isNotEmpty());
                @endphp

                @if ($digitalItems->isNotEmpty())
                    <div class="mt-6 rounded-card border border-border bg-surface p-6 shadow-subtle">
                        <h2 class="mb-4 text-h4 font-bold tracking-heading text-ink">Your Digital Items</h2>

                        <div class="space-y-4">
                            @foreach ($digitalItems as $item)
                                @include('orders._digital-asset-list', ['order' => $order, 'product' => $item->product])
                            @endforeach
                        </div>
                    </div>
                @endif
            @endif
        </div>

        <div class="space-y-6">
            <div class="rounded-card border border-border bg-surface p-6">
                <h2 class="mb-4 text-h4 font-bold tracking-heading text-ink">Totals</h2>
                <div class="space-y-2 text-body-sm">
                    <div class="flex items-center justify-between">
                        <span class="text-ink-secondary">Subtotal</span>
                        <span class="text-ink">{{ number_format($order->subtotal, 2) }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-ink-secondary">Shipping</span>
                        <span class="text-ink">{{ number_format($order->shipping_fee, 2) }}</span>
                    </div>
                    <div class="flex items-center justify-between text-h4 font-bold text-ink">
                        <span>Total</span>
                        <span>{{ number_format($order->total, 2) }} {{ $order->currency }}</span>
                    </div>
                </div>
            </div>

            @if (! empty($order->shipping_address))
            <div class="rounded-card border border-border bg-surface p-6">
                <h2 class="mb-4 text-h4 font-bold tracking-heading text-ink">Shipping Address</h2>
                <p class="text-body-sm text-ink-secondary">
                    {{ $order->shipping_address['first_name'] }} {{ $order->shipping_address['last_name'] }}<br>
                    {{ $order->shipping_address['address_line_1'] }}<br>
                    @if (! empty($order->shipping_address['address_line_2']))
                        {{ $order->shipping_address['address_line_2'] }}<br>
                    @endif
                    {{ $order->shipping_address['city'] }}, {{ $order->shipping_address['state'] }}<br>
                    {{ $order->shipping_address['country'] }}
                    @if (! empty($order->shipping_address['postal_code']))
                        {{ $order->shipping_address['postal_code'] }}
                    @endif
                    <br>
                    {{ $order->shipping_address['phone'] }}
                </p>
            </div>
            @endif

            @if ($order->shipment)
                <div class="rounded-card border border-border bg-surface p-6">
                    <h2 class="mb-4 text-h4 font-bold tracking-heading text-ink">Shipment</h2>
                    <div class="space-y-2 text-body-sm">
                        <div class="flex items-center justify-between">
                            <span class="text-ink-secondary">Carrier</span>
                            <span class="text-ink">{{ $order->shipment->carrier ?? '—' }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-ink-secondary">Tracking Number</span>
                            <span class="text-ink">{{ $order->shipment->tracking_number ?? '—' }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-ink-secondary">Shipped</span>
                            <span class="text-ink">{{ $order->shipment->shipped_at?->format('d M Y') ?? '—' }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-ink-secondary">Delivered</span>
                            <span class="text-ink">{{ $order->shipment->delivered_at?->format('d M Y') ?? '—' }}</span>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection
