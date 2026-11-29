<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccountOrderHistoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get(route('account.orders.index'))->assertRedirect(route('login'));
    }

    public function test_authenticated_user_sees_only_their_own_orders(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();

        Order::factory()->count(2)->create(['user_id' => $user->id]);
        Order::factory()->create(['user_id' => $otherUser->id]);

        $response = $this->actingAs($user)->get(route('account.orders.index'));

        $response->assertOk();
        $this->assertCount(2, $response->viewData('orders'));
    }

    public function test_empty_state_shown_when_no_orders(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('account.orders.index'))
            ->assertSee("haven't placed any orders", false);
    }
}
