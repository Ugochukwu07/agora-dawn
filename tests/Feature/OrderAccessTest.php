<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_view_their_own_order_by_number(): void
    {
        $order = Order::factory()->guest()->create();

        $this->get(route('orders.show', $order))->assertOk();
    }

    public function test_other_authenticated_user_cannot_view_someone_elses_order(): void
    {
        $owner = User::factory()->create();
        $order = Order::factory()->create(['user_id' => $owner->id]);

        $otherUser = User::factory()->create();

        $this->actingAs($otherUser)
            ->get(route('orders.show', $order))
            ->assertForbidden();
    }

    public function test_admin_can_view_any_order(): void
    {
        $this->seed(RoleSeeder::class);

        $owner = User::factory()->create();
        $order = Order::factory()->create(['user_id' => $owner->id]);

        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $this->actingAs($admin)
            ->get(route('orders.show', $order))
            ->assertOk();
    }

    public function test_owner_can_view_their_own_order(): void
    {
        $owner = User::factory()->create();
        $order = Order::factory()->create(['user_id' => $owner->id]);

        $this->actingAs($owner)
            ->get(route('orders.show', $order))
            ->assertOk();
    }
}
