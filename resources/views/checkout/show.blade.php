@extends('layouts.app')

@section('content')
    <h1 class="mb-6 text-h2 font-bold tracking-heading text-ink">Checkout</h1>

    @if ($errors->has('cart'))
        <div class="mb-6 rounded-card border border-danger/30 bg-danger/5 p-4">
            @foreach ($errors->get('cart') as $messages)
                @foreach ((array) $messages as $message)
                    <p class="text-body-sm text-danger">{{ $message }}</p>
                @endforeach
            @endforeach
        </div>
    @endif

    @error('payment')
        <p class="mb-6 text-body-sm text-danger">{{ $message }}</p>
    @enderror

    <form method="POST" action="{{ route('checkout.store') }}" class="grid grid-cols-1 gap-10 lg:grid-cols-3">
        @csrf

        <div class="space-y-6 lg:col-span-2">
            <div class="rounded-card border border-border bg-surface p-6">
                <h2 class="mb-4 text-h4 font-bold tracking-heading text-ink">Contact Information</h2>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <x-forms.input type="text" name="first_name" label="First Name" value="{{ old('first_name') }}" required />
                    <x-forms.input type="text" name="last_name" label="Last Name" value="{{ old('last_name') }}" required />
                    <x-forms.input type="email" name="email" label="Email" value="{{ old('email') }}" required />
                    <x-forms.input type="tel" name="phone" label="Phone" value="{{ old('phone') }}" required />
                </div>
            </div>

            @if ($requiresShipping)
            <div class="rounded-card border border-border bg-surface p-6">
                <h2 class="mb-4 text-h4 font-bold tracking-heading text-ink">Shipping Address</h2>

                @if ($addresses->isNotEmpty())
                    <x-forms.select name="address_id" label="Saved Addresses" class="mb-4">
                        <option value="">Use a new address</option>
                        @foreach ($addresses as $address)
                            <option value="{{ $address->id }}" @selected(old('address_id') == $address->id)>
                                {{ $address->label ? "{$address->label} — " : '' }}{{ $address->address_line_1 }}, {{ $address->city }}
                            </option>
                        @endforeach
                    </x-forms.select>
                @endif

                <p class="mb-4 text-body-sm text-ink-muted">Or enter a new address below:</p>

                <div class="grid grid-cols-1 gap-4">
                    <x-forms.input type="text" name="address_line_1" label="Address Line 1" value="{{ old('address_line_1') }}" />
                    <x-forms.input type="text" name="address_line_2" label="Address Line 2" value="{{ old('address_line_2') }}" />

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <x-forms.input type="text" name="city" label="City" value="{{ old('city') }}" />
                        <x-forms.input type="text" name="state" label="State" value="{{ old('state') }}" />
                        <x-forms.input type="text" name="country" label="Country" value="{{ old('country') }}" />
                        <x-forms.input type="text" name="postal_code" label="Postal Code" value="{{ old('postal_code') }}" />
                    </div>
                </div>
            </div>
            @endif
        </div>

        <div class="rounded-card border border-border bg-surface p-6">
            <h2 class="mb-4 text-h4 font-bold tracking-heading text-ink">Order Summary</h2>

            <div class="space-y-3">
                @foreach ($cart->items as $item)
                    <div class="flex items-center justify-between text-body-sm">
                        <span class="text-ink-secondary">{{ $item->product->name }} × {{ $item->quantity }}</span>
                        <span class="font-semibold text-ink">{{ number_format($item->product->price * $item->quantity, 2) }}</span>
                    </div>
                @endforeach
            </div>

            <div class="mt-4 space-y-2 border-t border-border pt-4 text-body-sm">
                <div class="flex items-center justify-between">
                    <span class="text-ink-secondary">Subtotal</span>
                    <span class="text-ink">{{ number_format($summary['subtotal'], 2) }}</span>
                </div>
                @if ($requiresShipping)
                <div class="flex items-center justify-between">
                    <span class="text-ink-secondary">Shipping</span>
                    <span class="text-ink">{{ number_format($summary['shippingFee'], 2) }}</span>
                </div>
                @endif
                <div class="flex items-center justify-between text-h4 font-bold text-ink">
                    <span>Total</span>
                    <span>{{ number_format($summary['total'], 2) }}</span>
                </div>
            </div>

            @guest
                <label class="mt-6 flex items-start gap-2 text-body-sm text-ink-secondary">
                    <input type="checkbox" name="terms_accepted" value="1" @checked(old('terms_accepted')) required
                        class="mt-0.5 h-4 w-4 rounded border-border text-accent focus:ring-accent">
                    <span>
                        I agree to the <a href="{{ route('legal.terms') }}" target="_blank" class="font-semibold text-navy hover:underline">Terms &amp; Conditions</a>
                        and <a href="{{ route('legal.privacy') }}" target="_blank" class="font-semibold text-navy hover:underline">Privacy Policy</a>
                    </span>
                </label>
                @error('terms_accepted')
                    <p class="mt-1.5 text-body-sm text-danger">{{ $message }}</p>
                @enderror
            @endguest

            <x-button type="submit" variant="primary" class="mt-6 w-full">Place Order</x-button>
        </div>
    </form>
@endsection
