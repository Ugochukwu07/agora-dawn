<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NotifiableOrderTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_order_routes_mail_notifications_to_customer_email(): void
    {
        $order = Order::factory()->create([
            'user_id' => null,
            'customer_email' => 'guest@example.com',
        ]);

        $this->assertSame('guest@example.com', $order->routeNotificationForMail());
    }

    public function test_authenticated_order_routes_mail_notifications_to_customer_email_not_account_email(): void
    {
        $user = User::factory()->create(['email' => 'account@example.com']);
        $order = Order::factory()->for($user)->create([
            'customer_email' => 'checkout@example.com',
        ]);

        $this->assertSame('checkout@example.com', $order->routeNotificationForMail());
    }
}
