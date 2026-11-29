<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReleaseExpiredOrderReservationsCommandTest extends TestCase
{
    use RefreshDatabase;

    private function makeOrder(Product $product, int $quantity, array $overrides = []): Order
    {
        $order = Order::factory()->create(array_merge([
            'payment_status' => PaymentStatus::Pending,
            'status' => OrderStatus::PendingPayment,
            'reserved_until' => now()->subMinute(),
        ], $overrides));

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

    public function test_expired_pending_order_releases_stock_and_is_cancelled(): void
    {
        $product = Product::factory()->create(['stock_quantity' => 5]);
        $order = $this->makeOrder($product, 2);

        $this->artisan('orders:release-expired-reservations');

        $order->refresh();
        $this->assertEquals(OrderStatus::Cancelled, $order->status);
        $this->assertEquals(PaymentStatus::Failed, $order->payment_status);
        $this->assertSame(7, $product->fresh()->stock_quantity);
    }

    public function test_non_expired_pending_order_is_untouched(): void
    {
        $product = Product::factory()->create(['stock_quantity' => 5]);
        $order = $this->makeOrder($product, 2, ['reserved_until' => now()->addMinutes(5)]);

        $this->artisan('orders:release-expired-reservations');

        $order->refresh();
        $this->assertEquals(OrderStatus::PendingPayment, $order->status);
        $this->assertSame(5, $product->fresh()->stock_quantity);
    }

    public function test_already_paid_order_past_reservation_window_is_untouched(): void
    {
        $product = Product::factory()->create(['stock_quantity' => 5]);
        $order = $this->makeOrder($product, 2, [
            'status' => OrderStatus::Paid,
            'payment_status' => PaymentStatus::Paid,
        ]);

        $this->artisan('orders:release-expired-reservations');

        $order->refresh();
        $this->assertEquals(OrderStatus::Paid, $order->status);
        $this->assertSame(5, $product->fresh()->stock_quantity);
    }
}
