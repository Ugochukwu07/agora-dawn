<?php

namespace Tests\Feature;

use App\Models\Address;
use App\Models\Order;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminCustomerManagementTest extends TestCase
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

    public function test_guest_is_redirected_from_customers_index(): void
    {
        $this->get(route('admin.customers.index'))->assertRedirect(route('admin.login'));
    }

    public function test_non_admin_cannot_access_customers_index(): void
    {
        $customer = User::factory()->create();
        $customer->assignRole('customer');

        $this->actingAs($customer)
            ->get(route('admin.customers.index'))
            ->assertForbidden();
    }

    public function test_index_search_by_name_or_email_filters_results(): void
    {
        $match = User::factory()->create(['name' => 'Findme Customer']);
        $match->assignRole('customer');
        $other = User::factory()->create(['name' => 'Someone Else']);
        $other->assignRole('customer');

        $response = $this->actingAs($this->admin)->get(route('admin.customers.index', ['search' => 'Findme']));

        $response->assertOk()->assertSee($match->name)->assertDontSee($other->name);
    }

    public function test_index_role_filter_works(): void
    {
        $customer = User::factory()->create();
        $customer->assignRole('customer');

        $response = $this->actingAs($this->admin)->get(route('admin.customers.index', ['role' => 'admin']));

        $response->assertOk()->assertSee($this->admin->name)->assertDontSee($customer->name);
    }

    public function test_show_displays_profile_addresses_and_order_history(): void
    {
        $customer = User::factory()->create();
        $customer->assignRole('customer');
        $address = Address::factory()->for($customer)->create();
        $order = Order::factory()->for($customer)->create();

        $this->actingAs($this->admin)
            ->get(route('admin.customers.show', $customer))
            ->assertOk()
            ->assertSee($customer->email)
            ->assertSee($address->address_line_1)
            ->assertSee($order->order_number);
    }

    public function test_admin_can_promote_customer_to_admin(): void
    {
        $customer = User::factory()->create();
        $customer->assignRole('customer');

        $this->actingAs($this->admin)
            ->put(route('admin.customers.toggle-admin', $customer))
            ->assertRedirect();

        $this->assertTrue($customer->fresh()->hasRole('admin'));
    }

    public function test_admin_can_demote_another_admin(): void
    {
        $otherAdmin = User::factory()->create();
        $otherAdmin->assignRole('admin');

        $this->actingAs($this->admin)
            ->put(route('admin.customers.toggle-admin', $otherAdmin))
            ->assertRedirect();

        $this->assertFalse($otherAdmin->fresh()->hasRole('admin'));
    }

    public function test_admin_cannot_demote_themselves(): void
    {
        $this->actingAs($this->admin)
            ->put(route('admin.customers.toggle-admin', $this->admin))
            ->assertSessionHasErrors('role');

        $this->assertTrue($this->admin->fresh()->hasRole('admin'));
    }
}
