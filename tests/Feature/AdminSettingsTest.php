<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Models\User;
use App\Services\Payment\FlutterwaveGateway;
use App\Services\Payment\PaymentGatewayFactory;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminSettingsTest extends TestCase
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

    public function test_admin_can_view_settings_page_with_current_values(): void
    {
        Setting::set('payment.default_gateway', 'paystack');
        Setting::set('shipping.flat_rate', '2500');
        Setting::set('inventory.low_stock_threshold', '10');

        $this->actingAs($this->admin)
            ->get(route('admin.settings.edit'))
            ->assertOk()
            ->assertSee('2500')
            ->assertSee('10');
    }

    public function test_admin_can_update_settings(): void
    {
        $this->actingAs($this->admin)->put(route('admin.settings.update'), [
            'payment_default_gateway' => 'flutterwave',
            'shipping_flat_rate' => '3000',
            'inventory_low_stock_threshold' => '8',
        ])->assertRedirect(route('admin.settings.edit'));

        $this->assertSame('flutterwave', Setting::get('payment.default_gateway'));
        $this->assertSame('3000', Setting::get('shipping.flat_rate'));
        $this->assertSame('8', Setting::get('inventory.low_stock_threshold'));

        $this->assertInstanceOf(FlutterwaveGateway::class, (new PaymentGatewayFactory)->make());
    }

    public function test_invalid_gateway_is_rejected(): void
    {
        $this->actingAs($this->admin)->put(route('admin.settings.update'), [
            'payment_default_gateway' => 'not-a-real-gateway',
            'shipping_flat_rate' => '3000',
            'inventory_low_stock_threshold' => '5',
        ])->assertSessionHasErrors('payment_default_gateway');
    }

    public function test_customer_cannot_access_settings(): void
    {
        $customer = User::factory()->create();
        $customer->assignRole('customer');

        $this->actingAs($customer)
            ->get(route('admin.settings.edit'))
            ->assertForbidden();
    }

    public function test_guest_is_redirected_from_settings(): void
    {
        $this->get(route('admin.settings.edit'))->assertRedirect(route('admin.login'));
    }
}
