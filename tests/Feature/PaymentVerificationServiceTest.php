<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Models\Product;
use App\Notifications\PaymentConfirmationNotification;
use App\Services\PaymentVerificationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class PaymentVerificationServiceTest extends TestCase
{
    use RefreshDatabase;

    private function makeOrderWithItem(Product $product, int $quantity, string $gateway = 'paystack'): Order
    {
        $order = Order::factory()->create([
            'order_number' => 'ORD-2026-TESTREF1',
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

    public function test_successful_verification_marks_the_order_paid(): void
    {
        Http::fake([
            'api.paystack.co/transaction/verify/*' => Http::response([
                'status' => true,
                'data' => ['status' => 'success', 'amount' => 10000, 'currency' => 'NGN'],
            ]),
        ]);
        Notification::fake();

        $product = Product::factory()->create(['stock_quantity' => 5]);
        $order = $this->makeOrderWithItem($product, 2);

        app(PaymentVerificationService::class)->confirm($order, $order->order_number);

        $order->refresh();
        $this->assertEquals(PaymentStatus::Paid, $order->payment_status);
        $this->assertEquals(OrderStatus::Paid, $order->status);
        $this->assertNotNull($order->paid_at);
        $this->assertSame(5, $product->fresh()->stock_quantity);
        Notification::assertSentTo($order, PaymentConfirmationNotification::class);
    }

    public function test_failed_verification_cancels_the_order_and_releases_stock(): void
    {
        Http::fake([
            'api.paystack.co/transaction/verify/*' => Http::response([
                'status' => false,
                'data' => ['status' => 'failed'],
            ]),
        ]);
        Notification::fake();

        $product = Product::factory()->create(['stock_quantity' => 5]);
        $order = $this->makeOrderWithItem($product, 2);

        app(PaymentVerificationService::class)->confirm($order, $order->order_number);

        $order->refresh();
        $this->assertEquals(PaymentStatus::Failed, $order->payment_status);
        $this->assertEquals(OrderStatus::Cancelled, $order->status);
        $this->assertSame(7, $product->fresh()->stock_quantity);
        Notification::assertNothingSent();
    }

    public function test_ambiguous_verification_leaves_the_order_untouched(): void
    {
        Http::fake([
            'api.paystack.co/transaction/verify/*' => Http::response([
                'status' => false,
                'data' => ['status' => 'pending'],
            ]),
        ]);
        Notification::fake();

        $product = Product::factory()->create(['stock_quantity' => 5]);
        $order = $this->makeOrderWithItem($product, 2);

        app(PaymentVerificationService::class)->confirm($order, $order->order_number);

        $order->refresh();
        $this->assertEquals(PaymentStatus::Pending, $order->payment_status);
        $this->assertSame(5, $product->fresh()->stock_quantity);
        Notification::assertNothingSent();
    }

    public function test_confirming_twice_only_processes_once(): void
    {
        Http::fake([
            'api.paystack.co/transaction/verify/*' => Http::response([
                'status' => true,
                'data' => ['status' => 'success', 'amount' => 10000, 'currency' => 'NGN'],
            ]),
        ]);
        Notification::fake();

        $product = Product::factory()->create(['stock_quantity' => 5]);
        $order = $this->makeOrderWithItem($product, 2);

        $service = app(PaymentVerificationService::class);
        $service->confirm($order, $order->order_number);
        $firstPaidAt = $order->fresh()->paid_at;

        $service->confirm($order, $order->order_number);

        Http::assertSentCount(1);
        $this->assertEquals($firstPaidAt, $order->fresh()->paid_at);
        Notification::assertSentToTimes($order, PaymentConfirmationNotification::class, 1);
    }
}
