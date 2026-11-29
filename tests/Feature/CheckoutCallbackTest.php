<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class CheckoutCallbackTest extends TestCase
{
    use RefreshDatabase;

    private function makeOrderWithItem(Product $product, int $quantity, string $gateway): Order
    {
        $order = Order::factory()->create([
            'order_number' => 'ORD-2026-CALLBACK1',
            'payment_gateway' => $gateway,
            'payment_status' => PaymentStatus::Pending,
            'status' => OrderStatus::PendingPayment,
        ]);

        $order->items()->create([
            'product_id' => $product->id,
            'product_name' => $product->name,
            'sku' => $product->sku,
            'quantity' => $quantity,
            'unit_price' => $product->price,
            'subtotal' => $product->price * $quantity,
        ]);

        return $order;
    }

    public function test_paystack_style_callback_confirms_payment_using_order_reference(): void
    {
        Http::fake([
            'api.paystack.co/transaction/verify/*' => Http::response([
                'status' => true,
                'data' => ['status' => 'success', 'amount' => 10000, 'currency' => 'NGN'],
            ]),
        ]);

        $product = Product::factory()->create(['stock_quantity' => 5]);
        $order = $this->makeOrderWithItem($product, 1, 'paystack');

        $this->get("/checkout/callback/{$order->order_number}?reference={$order->order_number}")
            ->assertRedirect(route('orders.show', $order));

        Http::assertSent(fn ($request) => $request->url() === "https://api.paystack.co/transaction/verify/{$order->order_number}");
        $this->assertEquals(PaymentStatus::Paid, $order->fresh()->payment_status);
    }

    public function test_flutterwave_style_callback_confirms_payment_using_transaction_id_not_tx_ref(): void
    {
        Http::fake([
            'api.flutterwave.com/v3/transactions/*/verify' => Http::response([
                'status' => 'success',
                'data' => ['status' => 'successful', 'amount' => 10000, 'currency' => 'NGN', 'tx_ref' => 'ORD-2026-CALLBACK1'],
            ]),
        ]);

        $product = Product::factory()->create(['stock_quantity' => 5]);
        $order = $this->makeOrderWithItem($product, 1, 'flutterwave');

        $this->get("/checkout/callback/{$order->order_number}?status=successful&tx_ref={$order->order_number}&transaction_id=987654")
            ->assertRedirect(route('orders.show', $order));

        Http::assertSent(fn ($request) => $request->url() === 'https://api.flutterwave.com/v3/transactions/987654/verify');
        $this->assertEquals(PaymentStatus::Paid, $order->fresh()->payment_status);
    }
}
