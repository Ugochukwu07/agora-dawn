<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\Setting;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminInventoryManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RoleSeeder::class);

        $this->admin = User::factory()->create();
        $this->admin->assignRole('admin');

        Setting::set('inventory.low_stock_threshold', '5');
    }

    public function test_guest_is_redirected_from_inventory_index(): void
    {
        $this->get(route('admin.inventory.index'))->assertRedirect(route('admin.login'));
    }

    public function test_non_admin_cannot_access_inventory_index(): void
    {
        $customer = User::factory()->create();
        $customer->assignRole('customer');

        $this->actingAs($customer)
            ->get(route('admin.inventory.index'))
            ->assertForbidden();
    }

    public function test_index_only_lists_products_at_or_below_threshold(): void
    {
        $lowStock = Product::factory()->create(['stock_quantity' => 3]);
        $wellStocked = Product::factory()->create(['stock_quantity' => 50]);

        $response = $this->actingAs($this->admin)->get(route('admin.inventory.index'));

        $response->assertOk()->assertSee($lowStock->name)->assertDontSee($wellStocked->name);
    }

    public function test_index_search_by_name_or_sku_filters_results(): void
    {
        $match = Product::factory()->create(['stock_quantity' => 1, 'name' => 'Findme Widget']);
        $other = Product::factory()->create(['stock_quantity' => 1, 'name' => 'Other Widget']);

        $response = $this->actingAs($this->admin)->get(route('admin.inventory.index', ['search' => 'Findme']));

        $response->assertOk()->assertSee($match->name)->assertDontSee($other->name);
    }

    public function test_admin_can_update_stock_quantity(): void
    {
        $product = Product::factory()->create(['stock_quantity' => 2]);

        $this->actingAs($this->admin)
            ->put(route('admin.inventory.update', $product), ['stock_quantity' => 25])
            ->assertRedirect();

        $this->assertSame(25, $product->fresh()->stock_quantity);
    }

    public function test_negative_stock_quantity_is_rejected(): void
    {
        $product = Product::factory()->create(['stock_quantity' => 2]);

        $this->actingAs($this->admin)
            ->put(route('admin.inventory.update', $product), ['stock_quantity' => -1])
            ->assertSessionHasErrors('stock_quantity');

        $this->assertSame(2, $product->fresh()->stock_quantity);
    }
}
