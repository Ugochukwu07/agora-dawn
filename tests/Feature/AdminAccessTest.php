<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RoleSeeder::class);
    }

    public function test_guest_is_redirected_from_admin_dashboard(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
    }

    public function test_customer_is_forbidden_from_admin_dashboard(): void
    {
        $customer = User::factory()->create();
        $customer->assignRole('customer');

        $this->actingAs($customer)
            ->get('/admin')
            ->assertForbidden();
    }

    public function test_admin_can_login_and_reach_dashboard(): void
    {
        $admin = User::factory()->create([
            'password' => bcrypt('password'),
        ]);
        $admin->assignRole('admin');

        $this->post('/admin/login', [
            'email' => $admin->email,
            'password' => 'password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);
    }

    public function test_non_admin_is_rejected_and_logged_out_from_admin_login(): void
    {
        $customer = User::factory()->create([
            'password' => bcrypt('password'),
        ]);
        $customer->assignRole('customer');

        $this->post('/admin/login', [
            'email' => $customer->email,
            'password' => 'password',
        ])->assertSessionHasErrors();

        $this->assertGuest();
    }
}
