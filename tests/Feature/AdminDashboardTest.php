<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Setting;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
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

    public function test_guest_is_redirected_from_dashboard(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));
    }

    public function test_non_admin_cannot_access_dashboard(): void
    {
        $customer = User::factory()->create();
        $customer->assignRole('customer');

        $this->actingAs($customer)
            ->get(route('admin.dashboard'))
            ->assertForbidden();
    }

    public function test_dashboard_shows_correct_stats_and_recent_orders(): void
    {
        Setting::set('inventory.low_stock_threshold', '5');

        Order::factory()->create(['payment_status' => PaymentStatus::Paid, 'status' => OrderStatus::Paid, 'total' => 100]);
        Order::factory()->create(['payment_status' => PaymentStatus::Paid, 'status' => OrderStatus::Processing, 'total' => 50]);
        Order::factory()->create(['payment_status' => PaymentStatus::Pending, 'status' => OrderStatus::PendingPayment, 'total' => 999]);

        Product::factory()->create(['stock_quantity' => 2, 'is_active' => true]);
        Product::factory()->create(['stock_quantity' => 50, 'is_active' => true]);
        Product::factory()->create(['stock_quantity' => 1, 'is_active' => false]);

        $customer = User::factory()->create();
        $customer->assignRole('customer');

        $response = $this->actingAs($this->admin)->get(route('admin.dashboard'));

        $response->assertOk();
        $response->assertSee('150.00');
        $response->assertSee('1');
        $response->assertViewHas('totalRevenue', fn ($value) => (float) $value === 150.0);
        $response->assertViewHas('ordersNeedingFulfillment', 2);
        $response->assertViewHas('lowStockCount', 1);
        $response->assertViewHas('totalCustomers', 1);
        $response->assertViewHas('recentOrders', fn ($orders) => $orders->count() === 3);
    }

    public function test_dashboard_category_breakdown_shows_top_8_and_groups_the_rest_as_others(): void
    {
        for ($i = 1; $i <= 9; $i++) {
            $category = Category::factory()->create(['name' => "Category {$i}"]);
            $product = Product::factory()->create(['category_id' => $category->id]);
            $order = Order::factory()->create(['payment_status' => PaymentStatus::Paid]);

            OrderItem::factory()->create([
                'order_id' => $order->id,
                'product_id' => $product->id,
                'subtotal' => $i * 100,
            ]);
        }

        $response = $this->actingAs($this->admin)->get(route('admin.dashboard'));

        $response->assertViewHas('categoryRevenueBreakdown', function (array $breakdown) {
            return count($breakdown['labels']) === 9
                && $breakdown['labels'][0] === 'Category 9'
                && $breakdown['values'][0] === 900.0
                && end($breakdown['labels']) === 'Others'
                && end($breakdown['values']) === 100.0;
        });
    }

    public function test_dashboard_category_breakdown_only_counts_paid_orders(): void
    {
        $category = Category::factory()->create();
        $product = Product::factory()->create(['category_id' => $category->id]);
        $order = Order::factory()->create(['payment_status' => PaymentStatus::Pending]);

        OrderItem::factory()->create(['order_id' => $order->id, 'product_id' => $product->id, 'subtotal' => 500]);

        $response = $this->actingAs($this->admin)->get(route('admin.dashboard'));

        $response->assertViewHas('categoryRevenueBreakdown', fn (array $breakdown) => $breakdown === ['labels' => [], 'values' => []]);
    }
}
