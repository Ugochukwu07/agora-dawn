@extends('layouts.admin')

@section('content')
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-h3 font-bold tracking-heading text-ink">Order {{ $order->order_number }}</h1>
        <x-badge :variant="$order->statusBadgeVariant()">{{ str($order->status->value)->headline() }}</x-badge>
    </div>

    @if (session('status'))
        <p class="mb-4 text-body-sm font-semibold text-success">{{ session('status') }}</p>
    @endif

    <div class="grid grid-cols-1 gap-10 lg:grid-cols-3">
        <div class="space-y-6 lg:col-span-2">
            <div class="overflow-x-auto rounded-card border border-border bg-surface shadow-subtle">
                <table class="w-full min-w-[720px] text-left text-body-sm whitespace-nowrap">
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

            <div class="rounded-card border border-border bg-surface p-6">
                <h2 class="mb-4 text-h4 font-bold tracking-heading text-ink">Update Status</h2>

                @error('status')
                    <p class="mb-3 text-body-sm text-danger">{{ $message }}</p>
                @enderror

                <form method="POST" action="{{ route('admin.orders.update', $order) }}">
                    @csrf
                    @method('PUT')

                    <x-forms.select name="status" label="Status">
                        <option value="{{ $order->status->value }}" selected>{{ str($order->status->value)->headline() }} (current)</option>
                        @foreach ($allowedStatuses as $case)
                            <option value="{{ $case->value }}">{{ str($case->value)->headline() }}</option>
                        @endforeach
                    </x-forms.select>

                    <x-forms.input name="carrier" label="Carrier (required if shipping)" value="{{ old('carrier') }}" class="mt-4" />
                    <x-forms.input name="tracking_number" label="Tracking Number (required if shipping)" value="{{ old('tracking_number') }}" class="mt-4" />

                    <x-button type="submit" variant="dark" class="mt-6">Update</x-button>
                </form>
            </div>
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

            <div class="rounded-card border border-border bg-surface p-6">
                <h2 class="mb-4 text-h4 font-bold tracking-heading text-ink">Customer</h2>
                <div class="space-y-2 text-body-sm">
                    <div class="flex items-center justify-between">
                        <span class="text-ink-secondary">Name</span>
                        <span class="text-ink">{{ $order->customer_name }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-ink-secondary">Email</span>
                        <span class="text-ink">{{ $order->customer_email }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-ink-secondary">Phone</span>
                        <span class="text-ink">{{ $order->customer_phone }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-ink-secondary">Account</span>
                        <span class="text-ink">{{ $order->user?->email ?? 'Guest' }}</span>
                    </div>
                </div>
            </div>

            <div class="rounded-card border border-border bg-surface p-6">
                <h2 class="mb-4 text-h4 font-bold tracking-heading text-ink">Payment</h2>
                <div class="space-y-2 text-body-sm">
                    <div class="flex items-center justify-between">
                        <span class="text-ink-secondary">Gateway</span>
                        <span class="text-ink">{{ $order->payment_gateway ?? '—' }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-ink-secondary">Status</span>
                        <x-badge :variant="$order->payment_status->value === 'paid' ? 'success' : 'warning'">
                            {{ str($order->payment_status->value)->headline() }}
                        </x-badge>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-ink-secondary">Paid At</span>
                        <span class="text-ink">{{ $order->paid_at?->format('d M Y H:i') ?? '—' }}</span>
                    </div>
                </div>
            </div>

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
