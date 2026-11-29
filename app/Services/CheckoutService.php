<?php

namespace App\Services;

use App\Events\OrderPlaced;
use App\Exceptions\CheckoutException;
use App\Models\Address;
use App\Models\Cart;
use App\Models\Order;
use App\Models\Product;
use App\Models\Setting;
use App\Models\User;
use App\Services\Payment\Data\PaymentInitializationData;
use App\Services\Payment\Data\PaymentInitializationResult;
use App\Services\Payment\PaymentGatewayFactory;
use Illuminate\Support\Facades\DB;

class CheckoutService
{
    public function __construct(
        private readonly CartService $cartService,
        private readonly PaymentGatewayFactory $gatewayFactory,
    ) {}

    /**
     * @return array<int, array{product: Product, reason: string}>
     */
    public function validateCartAgainstLiveStock(Cart $cart): array
    {
        $problems = [];

        foreach ($cart->items as $item) {
            $product = Product::find($item->product_id);

            if (! $product || ! $product->is_active) {
                $problems[] = [
                    'product' => $product ?? $item->product,
                    'reason' => 'This product is no longer available.',
                ];

                continue;
            }

            if (! $product->isDigital() && $item->quantity > $product->stock_quantity) {
                $problems[] = [
                    'product' => $product,
                    'reason' => "Only {$product->stock_quantity} left in stock for {$product->name}.",
                ];
            }
        }

        return $problems;
    }

    /**
     * @return array{subtotal: float, shippingFee: float, total: float}
     */
    public function summarize(Cart $cart): array
    {
        $subtotal = 0.0;

        foreach ($cart->items as $item) {
            $product = Product::find($item->product_id);
            $subtotal += $product ? (float) $product->price * $item->quantity : 0.0;
        }

        $shippingFee = $this->cartRequiresShipping($cart)
            ? (float) Setting::get('shipping.flat_rate', config('shipping.flat_rate'))
            : 0.0;

        return [
            'subtotal' => $subtotal,
            'shippingFee' => $shippingFee,
            'total' => $subtotal + $shippingFee,
        ];
    }

    public function cartRequiresShipping(Cart $cart): bool
    {
        foreach ($cart->items as $item) {
            $product = $item->product ?? Product::find($item->product_id);

            if (! $product || ! $product->isDigital()) {
                return true;
            }
        }

        return false;
    }

    /**
     * @param  array{first_name: string, last_name: string, email: string, phone: string}  $customer
     * @param  array<string, mixed>  $shippingAddress
     * @param  array<string, mixed>|null  $newAddressToSave
     */
    public function createOrder(Cart $cart, array $customer, array $shippingAddress, ?User $user, ?array $newAddressToSave): Order
    {
        return DB::transaction(function () use ($cart, $customer, $shippingAddress, $user, $newAddressToSave) {
            $summary = $this->summarize($cart);

            $order = Order::create([
                'user_id' => $user?->id,
                'subtotal' => $summary['subtotal'],
                'shipping_fee' => $summary['shippingFee'],
                'total' => $summary['total'],
                'currency' => config('payment.currency'),
                'customer_name' => trim("{$customer['first_name']} {$customer['last_name']}"),
                'customer_email' => $customer['email'],
                'customer_phone' => $customer['phone'],
                'shipping_address' => $shippingAddress,
                'terms_accepted_at' => now(),
                'placed_at' => now(),
                'payment_gateway' => $this->gatewayFactory->resolveName(),
                'reserved_until' => now()->addMinutes(10),
            ]);

            foreach ($cart->items as $item) {
                $product = Product::lockForUpdate()->find($item->product_id);

                if (! $product || ! $product->is_active || (! $product->isDigital() && $item->quantity > $product->stock_quantity)) {
                    $name = $product->name ?? $item->product?->name ?? 'One of the items in your cart';

                    throw new CheckoutException("'{$name}' is no longer available in the requested quantity.");
                }

                if (! $product->isDigital()) {
                    $product->decrement('stock_quantity', $item->quantity);
                }

                $order->items()->create([
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'sku' => $product->sku,
                    'quantity' => $item->quantity,
                    'unit_price' => $product->price,
                    'subtotal' => $product->price * $item->quantity,
                ]);
            }

            if ($newAddressToSave !== null) {
                Address::create($newAddressToSave);
            }

            $this->cartService->clear($cart);

            OrderPlaced::dispatch($order);

            return $order;
        });
    }

    public function releaseStock(Order $order): void
    {
        foreach ($order->items as $item) {
            if (! $item->product_id) {
                continue;
            }

            $product = Product::lockForUpdate()->find($item->product_id);

            if ($product && ! $product->isDigital()) {
                $product->increment('stock_quantity', $item->quantity);
            }
        }
    }

    public function initializePayment(Order $order): PaymentInitializationResult
    {
        $data = new PaymentInitializationData(
            amount: (int) round((float) $order->total * 100),
            currency: $order->currency,
            email: $order->customer_email,
            reference: $order->order_number,
            callbackUrl: route('checkout.callback', $order),
        );

        return $this->gatewayFactory->make()->initialize($data);
    }
}
