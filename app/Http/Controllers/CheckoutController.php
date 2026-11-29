<?php

namespace App\Http\Controllers;

use App\Exceptions\CheckoutException;
use App\Http\Requests\StoreCheckoutRequest;
use App\Models\Order;
use App\Services\CartService;
use App\Services\CheckoutService;
use App\Services\PaymentVerificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function __construct(
        private readonly CartService $cartService,
        private readonly CheckoutService $checkoutService,
    ) {}

    public function show(): View|RedirectResponse
    {
        $cart = $this->cartService->current();

        if ($cart->items->isEmpty()) {
            return redirect()->route('cart.show')->withErrors(['cart' => 'Your cart is empty.']);
        }

        return view('checkout.show', [
            'cart' => $cart->load('items.product'),
            'summary' => $this->checkoutService->summarize($cart),
            'addresses' => auth()->check() ? auth()->user()->addresses()->latest()->get() : collect(),
            'requiresShipping' => $this->checkoutService->cartRequiresShipping($cart),
        ]);
    }

    public function store(StoreCheckoutRequest $request): RedirectResponse
    {
        $cart = $this->cartService->current();

        $problems = $this->checkoutService->validateCartAgainstLiveStock($cart);

        if ($problems !== []) {
            return back()
                ->withErrors(['cart' => array_map(fn (array $problem) => $problem['reason'], $problems)])
                ->withInput();
        }

        $customer = $request->only(['first_name', 'last_name', 'email', 'phone']);
        $requiresShipping = $this->checkoutService->cartRequiresShipping($cart);

        if (! $requiresShipping) {
            $shippingAddress = [];
            $newAddressToSave = null;
        } elseif ($request->filled('address_id')) {
            // Re-verify ownership here rather than trusting the request rule alone.
            $address = auth()->user()->addresses()->findOrFail($request->address_id);

            $shippingAddress = [
                'first_name' => $address->first_name,
                'last_name' => $address->last_name,
                'phone' => $address->phone,
                'address_line_1' => $address->address_line_1,
                'address_line_2' => $address->address_line_2,
                'city' => $address->city,
                'state' => $address->state,
                'country' => $address->country,
                'postal_code' => $address->postal_code,
            ];
            $newAddressToSave = null;
        } else {
            $shippingAddress = [
                'first_name' => $customer['first_name'],
                'last_name' => $customer['last_name'],
                'phone' => $customer['phone'],
                'address_line_1' => $request->input('address_line_1'),
                'address_line_2' => $request->input('address_line_2'),
                'city' => $request->input('city'),
                'state' => $request->input('state'),
                'country' => $request->input('country'),
                'postal_code' => $request->input('postal_code'),
            ];

            $newAddressToSave = auth()->check()
                ? array_merge($shippingAddress, ['user_id' => auth()->id()])
                : null;
        }

        try {
            $order = $this->checkoutService->createOrder(
                cart: $cart,
                customer: $customer,
                shippingAddress: $shippingAddress,
                user: auth()->user(),
                newAddressToSave: $newAddressToSave,
            );
        } catch (CheckoutException $e) {
            return back()->withErrors(['cart' => $e->getMessage()])->withInput();
        }

        $result = $this->checkoutService->initializePayment($order);

        if (! $result->successful || ! $result->authorizationUrl) {
            return redirect()->route('orders.show', $order)
                ->withErrors(['payment' => 'We could not start payment. Please contact support.']);
        }

        return redirect()->away($result->authorizationUrl);
    }

    public function callback(Order $order, Request $request, PaymentVerificationService $verification): RedirectResponse
    {
        $reference = match ($order->payment_gateway) {
            'flutterwave' => $request->query('transaction_id', $order->order_number),
            default => $order->order_number,
        };

        $verification->confirm($order, $reference);

        return redirect()->route('orders.show', $order);
    }
}
