<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PaystackWebhookTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['services.paystack.secret_key' => 'test-secret']);
    }

    private function makeOrder(Product $product, int $quantity): Order
    {
        $order = Order::factory()->create([
            'order_number' => 'ORD-2026-WEBHOOK01',
            'payment_gateway' => 'paystack',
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

    public function test_valid_signature_confirms_the_order(): void
    {
        Http::fake([
            'api.paystack.co/transaction/verify/*' => Http::response([
                'status' => true,
                'data' => ['status' => 'success', 'amount' => 10000, 'currency' => 'NGN'],
            ]),
        ]);

        $product = Product::factory()->create(['stock_quantity' => 5]);
        $order = $this->makeOrder($product, 1);

        $payload = ['event' => 'charge.success', 'data' => ['reference' => $order->order_number]];
        $body = json_encode($payload);
        $signature = hash_hmac('sha512', $body, 'test-secret');

        $this->postJson('/api/webhooks/paystack', $payload, ['x-paystack-signature' => $signature])
            ->assertNoContent();

        $this->assertEquals(PaymentStatus::Paid, $order->fresh()->payment_status);
    }

    public function test_invalid_signature_is_rejected_and_order_is_untouched(): void
    {
        $product = Product::factory()->create(['stock_quantity' => 5]);
        $order = $this->makeOrder($product, 1);

        $payload = ['event' => 'charge.success', 'data' => ['reference' => $order->order_number]];

        $this->postJson('/api/webhooks/paystack', $payload, ['x-paystack-signature' => 'not-the-right-signature'])
            ->assertStatus(401);

        $this->assertEquals(PaymentStatus::Pending, $order->fresh()->payment_status);
    }

    public function test_unknown_reference_is_acknowledged_without_effect(): void
    {
        $payload = ['event' => 'charge.success', 'data' => ['reference' => 'ORD-2026-DOESNOTEXIST']];
        $body = json_encode($payload);
        $signature = hash_hmac('sha512', $body, 'test-secret');

        $this->postJson('/api/webhooks/paystack', $payload, ['x-paystack-signature' => $signature])
            ->assertNoContent();
    }
}
