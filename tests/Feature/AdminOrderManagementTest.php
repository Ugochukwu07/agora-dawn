<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Models\Product;
use App\Models\Shipment;
use App\Models\User;
use App\Notifications\OrderDeliveredNotification;
use App\Notifications\OrderShippedNotification;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class AdminOrderManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RoleSeeder::class);

        $this->admin = User::factory()->create();
        $this->admin->assignRole('admin');
    }

    public function test_guest_cannot_access_admin_orders(): void
    {
        $this->get(route('admin.orders.index'))->assertRedirect(route('admin.login'));
    }

    public function test_non_admin_cannot_access_admin_orders(): void
    {
        $customer = User::factory()->create();
        $customer->assignRole('customer');

        $this->actingAs($customer)
            ->get(route('admin.orders.index'))
            ->assertForbidden();
    }

    public function test_index_search_by_order_number_filters_results(): void
    {
        $match = Order::factory()->create(['order_number' => 'ORD-2026-FINDME01']);
        $other = Order::factory()->create();

        $response = $this->actingAs($this->admin)->get(route('admin.orders.index', ['search' => 'FINDME01']));

        $response->assertOk()->assertSee($match->order_number)->assertDontSee($other->order_number);
    }

    public function test_index_search_by_customer_email_filters_results(): void
    {
        $match = Order::factory()->create(['customer_email' => 'findme@example.com']);
        $other = Order::factory()->create(['customer_email' => 'someoneelse@example.com']);

        $response = $this->actingAs($this->admin)->get(route('admin.orders.index', ['search' => 'findme@example.com']));

        $response->assertOk()->assertSee($match->order_number)->assertDontSee($other->order_number);
    }

    public function test_index_status_filter_works(): void
    {
        $paid = Order::factory()->create(['status' => OrderStatus::Paid]);
        $pending = Order::factory()->create(['status' => OrderStatus::PendingPayment]);

        $response = $this->actingAs($this->admin)->get(route('admin.orders.index', ['status' => 'paid']));

        $response->assertOk()->assertSee($paid->order_number)->assertDontSee($pending->order_number);
    }

    public function test_index_pagination_preserves_query_string(): void
    {
        Order::factory()->count(25)->create(['status' => OrderStatus::Paid]);
        Order::factory()->count(3)->create(['status' => OrderStatus::PendingPayment]);

        $response = $this->actingAs($this->admin)->get(route('admin.orders.index', ['status' => 'paid', 'page' => 2]));

        $response->assertOk();
        $orders = $response->viewData('orders');
        $this->assertCount(5, $orders); // 25 paid orders, page 1 = 20, page 2 = 5
        foreach ($orders as $order) {
            $this->assertEquals(OrderStatus::Paid, $order->status);
        }
    }

    public function test_show_displays_order_details(): void
    {
        $order = Order::factory()->create();

        $this->actingAs($this->admin)
            ->get(route('admin.orders.show', $order))
            ->assertOk()
            ->assertSee($order->order_number)
            ->assertSee($order->customer_name);
    }

    public function test_valid_transition_succeeds(): void
    {
        $order = Order::factory()->create(['status' => OrderStatus::Paid]);

        $this->actingAs($this->admin)
            ->put(route('admin.orders.update', $order), ['status' => 'processing'])
            ->assertRedirect(route('admin.orders.show', $order));

        $this->assertEquals(OrderStatus::Processing, $order->fresh()->status);
    }

    public function test_invalid_transition_is_rejected_with_no_state_change(): void
    {
        $order = Order::factory()->create(['status' => OrderStatus::PendingPayment]);

        $this->actingAs($this->admin)
            ->put(route('admin.orders.update', $order), ['status' => 'delivered'])
            ->assertSessionHasErrors('status');

        $this->assertEquals(OrderStatus::PendingPayment, $order->fresh()->status);
    }

    public function test_transition_to_shipped_without_carrier_and_tracking_is_rejected(): void
    {
        $order = Order::factory()->create(['status' => OrderStatus::Processing]);

        $this->actingAs($this->admin)
            ->put(route('admin.orders.update', $order), ['status' => 'shipped'])
            ->assertSessionHasErrors(['carrier', 'tracking_number']);

        $this->assertEquals(OrderStatus::Processing, $order->fresh()->status);
    }

    public function test_transition_to_shipped_with_valid_data_creates_shipment(): void
    {
        Notification::fake();

        $order = Order::factory()->create(['status' => OrderStatus::Processing]);

        $this->actingAs($this->admin)->put(route('admin.orders.update', $order), [
            'status' => 'shipped',
            'carrier' => 'DHL',
            'tracking_number' => 'TRACK123',
        ]);

        $order->refresh();
        $this->assertEquals(OrderStatus::Shipped, $order->status);
        $this->assertNotNull($order->shipment);
        $this->assertSame('DHL', $order->shipment->carrier);
        $this->assertSame('TRACK123', $order->shipment->tracking_number);
        $this->assertNotNull($order->shipment->shipped_at);
        Notification::assertSentTo($order, OrderShippedNotification::class);
    }

    public function test_transitioning_shipped_order_to_delivered_updates_existing_shipment(): void
    {
        Notification::fake();

        $order = Order::factory()->create(['status' => OrderStatus::Shipped]);
        $shipment = Shipment::factory()->for($order)->create();

        $this->actingAs($this->admin)->put(route('admin.orders.update', $order), ['status' => 'delivered']);

        $order->refresh();
        $this->assertEquals(OrderStatus::Delivered, $order->status);
        $this->assertDatabaseCount('shipments', 1);
        $this->assertSame($shipment->id, $order->shipment->id);
        $this->assertNotNull($order->shipment->delivered_at);
        Notification::assertSentTo($order, OrderDeliveredNotification::class);
    }

    public function test_cancelling_order_releases_stock(): void
    {
        $product = Product::factory()->create(['stock_quantity' => 5]);
        $order = Order::factory()->create(['status' => OrderStatus::Paid, 'payment_status' => PaymentStatus::Paid]);
        $order->items()->create([
            'product_id' => $product->id,
            'product_name' => $product->name,
            'sku' => $product->sku,
            'quantity' => 3,
            'unit_price' => $product->price,
            'subtotal' => $product->price * 3,
        ]);

        $this->actingAs($this->admin)->put(route('admin.orders.update', $order), ['status' => 'cancelled']);

        $this->assertEquals(OrderStatus::Cancelled, $order->fresh()->status);
        $this->assertSame(8, $product->fresh()->stock_quantity);
    }
}
