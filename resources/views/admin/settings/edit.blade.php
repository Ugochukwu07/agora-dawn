@extends('layouts.admin')

@section('content')
    <h1 class="mb-6 text-h3 font-bold tracking-heading text-ink">Settings</h1>

    @if (session('status'))
        <p class="mb-4 text-body-sm font-semibold text-success">{{ session('status') }}</p>
    @endif

    <form method="POST" action="{{ route('admin.settings.update') }}" class="max-w-lg">
        @csrf
        @method('PUT')

        <x-forms.select name="payment_default_gateway" label="Default Payment Gateway">
            <option value="paystack" @selected(old('payment_default_gateway', $paymentDefaultGateway) === 'paystack')>Paystack</option>
            <option value="flutterwave" @selected(old('payment_default_gateway', $paymentDefaultGateway) === 'flutterwave')>Flutterwave</option>
        </x-forms.select>

        <x-forms.input type="number" step="0.01" min="0" name="shipping_flat_rate" label="Flat Shipping Rate"
            value="{{ old('shipping_flat_rate', $shippingFlatRate) }}" class="mt-4" required />

        <x-forms.input type="number" min="0" name="inventory_low_stock_threshold" label="Low Stock Threshold"
            value="{{ old('inventory_low_stock_threshold', $inventoryLowStockThreshold) }}" class="mt-4" required />

        <x-button type="submit" variant="dark" class="mt-6">Save Settings</x-button>
    </form>
@endsection
