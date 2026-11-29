<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class FlutterwaveWebhookTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['services.flutterwave.webhook_secret_hash' => 'test-webhook-secret']);
    }

    private function makeOrder(Product $product, int $quantity): Order
    {
        $order = Order::factory()->create([
            'order_number' => 'ORD-2026-FWWEBHOOK1',
            'payment_gateway' => 'flutterwave',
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

    public function test_valid_verif_hash_confirms_the_order(): void
    {
        Http::fake([
            'api.flutterwave.com/v3/transactions/*/verify' => Http::response([
                'status' => 'success',
                'data' => ['status' => 'successful', 'amount' => 10000, 'currency' => 'NGN', 'tx_ref' => 'ORD-2026-FWWEBHOOK1'],
            ]),
        ]);

        $product = Product::factory()->create(['stock_quantity' => 5]);
        $order = $this->makeOrder($product, 1);

        $payload = ['event' => 'charge.completed', 'data' => ['id' => 987654, 'tx_ref' => $order->order_number]];

        $this->postJson('/api/webhooks/flutterwave', $payload, ['verif-hash' => 'test-webhook-secret'])
            ->assertNoContent();

        Http::assertSent(fn ($request) => $request->url() === 'https://api.flutterwave.com/v3/transactions/987654/verify');
        $this->assertEquals(PaymentStatus::Paid, $order->fresh()->payment_status);
    }

    public function test_invalid_verif_hash_is_rejected_and_order_is_untouched(): void
    {
        $product = Product::factory()->create(['stock_quantity' => 5]);
        $order = $this->makeOrder($product, 1);

        $payload = ['event' => 'charge.completed', 'data' => ['id' => 987654, 'tx_ref' => $order->order_number]];

        $this->postJson('/api/webhooks/flutterwave', $payload, ['verif-hash' => 'wrong-secret'])
            ->assertStatus(401);

        $this->assertEquals(PaymentStatus::Pending, $order->fresh()->payment_status);
    }
}
