<?php

namespace Tests\Feature;

use App\Models\Address;
use App\Models\Cart;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Notifications\AdminNewOrderNotification;
use App\Notifications\OrderConfirmationNotification;
use App\Services\CartService;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class CheckoutTest extends TestCase
{
    use RefreshDatabase;

    private function fakeGateway(): void
    {
        Http::fake([
            'api.paystack.co/transaction/initialize' => Http::response([
                'status' => true,
                'message' => 'Authorization URL created',
                'data' => [
                    'authorization_url' => 'https://checkout.paystack.com/abc123',
                    'access_code' => 'abc123',
                    'reference' => 'abc123',
                ],
            ]),
        ]);
    }

    /**
     * Creates a guest cart directly (bypassing CartService::add) so the test
     * has a known cart_token to pass via withCookie — CartService::add() queues
     * a cookie on the current request/response cycle, which a separate
     * $this->post() call in the same test process would never actually receive.
     */
    private function createGuestCartWithItem(Product $product, int $quantity): string
    {
        $token = 'guest-token-'.$product->id;
        $cart = Cart::factory()->create(['cart_token' => $token]);
        $cart->items()->create([
            'product_id' => $product->id,
            'quantity' => $quantity,
            'unit_price' => $product->price,
        ]);

        return $token;
    }

    public function test_guest_can_checkout_with_inline_address_and_is_redirected_to_gateway(): void
    {
        $this->fakeGateway();

        $product = Product::factory()->create(['stock_quantity' => 10, 'price' => 100]);
        $token = $this->createGuestCartWithItem($product, 2);

        $response = $this->withCookie('cart_token', $token)->post('/checkout', [
            'first_name' => 'Jane',
            'last_name' => 'Doe',
            'email' => 'jane@example.com',
            'phone' => '08012345678',
            'address_line_1' => '1 Test Street',
            'city' => 'Lagos',
            'state' => 'Lagos',
            'country' => 'Nigeria',
            'terms_accepted' => '1',
        ]);

        $response->assertRedirect('https://checkout.paystack.com/abc123');

        $order = Order::firstOrFail();
        $this->assertNull($order->user_id);
        $this->assertSame('jane@example.com', $order->customer_email);
        $this->assertSame('Jane Doe', $order->customer_name);
        $this->assertDatabaseCount('cart_items', 0);
    }

    public function test_guest_checkout_without_accepting_terms_is_rejected(): void
    {
        $product = Product::factory()->create(['stock_quantity' => 10, 'price' => 100]);
        $token = $this->createGuestCartWithItem($product, 1);

        $this->withCookie('cart_token', $token)->post('/checkout', [
            'first_name' => 'Jane',
            'last_name' => 'Doe',
            'email' => 'jane@example.com',
            'phone' => '08012345678',
            'address_line_1' => '1 Test Street',
            'city' => 'Lagos',
            'state' => 'Lagos',
            'country' => 'Nigeria',
        ])->assertSessionHasErrors('terms_accepted');

        $this->assertDatabaseCount('orders', 0);
    }

    public function test_guest_checkout_records_when_terms_were_accepted(): void
    {
        $this->fakeGateway();

        $product = Product::factory()->create(['stock_quantity' => 10, 'price' => 100]);
        $token = $this->createGuestCartWithItem($product, 1);

        $this->withCookie('cart_token', $token)->post('/checkout', [
            'first_name' => 'Jane',
            'last_name' => 'Doe',
            'email' => 'jane@example.com',
            'phone' => '08012345678',
            'address_line_1' => '1 Test Street',
            'city' => 'Lagos',
            'state' => 'Lagos',
            'country' => 'Nigeria',
            'terms_accepted' => '1',
        ]);

        $order = Order::firstOrFail();
        $this->assertNotNull($order->terms_accepted_at);
    }

    public function test_authenticated_user_checkout_does_not_require_accepting_terms_again(): void
    {
        $this->fakeGateway();

        $user = User::factory()->create();
        $address = Address::factory()->for($user)->create();
        $product = Product::factory()->create(['stock_quantity' => 10]);

        $this->actingAs($user);
        app(CartService::class)->add($product, 1);

        $this->post('/checkout', [
            'first_name' => 'John',
            'last_name' => 'Smith',
            'email' => 'john@example.com',
            'phone' => '08099999999',
            'address_id' => $address->id,
        ])->assertRedirect('https://checkout.paystack.com/abc123');

        $this->assertDatabaseCount('orders', 1);
    }

    public function test_authenticated_user_can_checkout_with_a_saved_address(): void
    {
        $this->fakeGateway();

        $user = User::factory()->create();
        $address = Address::factory()->for($user)->create();
        $product = Product::factory()->create(['stock_quantity' => 10]);

        $this->actingAs($user);
        app(CartService::class)->add($product, 1);

        $this->post('/checkout', [
            'first_name' => 'John',
            'last_name' => 'Smith',
            'email' => 'john@example.com',
            'phone' => '08099999999',
            'address_id' => $address->id,
        ])->assertRedirect('https://checkout.paystack.com/abc123');

        $order = Order::firstOrFail();
        $this->assertSame($address->address_line_1, $order->shipping_address['address_line_1']);
        $this->assertDatabaseCount('addresses', 1);
    }

    public function test_authenticated_user_checkout_with_new_address_creates_order_and_saves_address(): void
    {
        $this->fakeGateway();

        $user = User::factory()->create();
        $product = Product::factory()->create(['stock_quantity' => 10]);

        $this->actingAs($user);
        app(CartService::class)->add($product, 1);

        $this->post('/checkout', [
            'first_name' => 'John',
            'last_name' => 'Smith',
            'email' => 'john@example.com',
            'phone' => '08099999999',
            'address_line_1' => '2 New Street',
            'city' => 'Abuja',
            'state' => 'FCT',
            'country' => 'Nigeria',
        ])->assertRedirect('https://checkout.paystack.com/abc123');

        $this->assertDatabaseCount('orders', 1);
        $this->assertDatabaseHas('addresses', [
            'user_id' => $user->id,
            'address_line_1' => '2 New Street',
        ]);
    }

    public function test_checkout_rejects_address_id_belonging_to_another_user(): void
    {
        $this->fakeGateway();

        $userA = User::factory()->create();
        $userB = User::factory()->create();
        $addressB = Address::factory()->for($userB)->create();
        $product = Product::factory()->create(['stock_quantity' => 10]);

        $this->actingAs($userA);
        app(CartService::class)->add($product, 1);

        $this->post('/checkout', [
            'first_name' => 'User',
            'last_name' => 'A',
            'email' => 'usera@example.com',
            'phone' => '08011111111',
            'address_id' => $addressB->id,
        ])->assertSessionHasErrors('address_id');

        $this->assertDatabaseCount('orders', 0);
    }

    public function test_checkout_is_blocked_when_a_cart_product_has_gone_inactive(): void
    {
        $product = Product::factory()->create(['stock_quantity' => 10]);
        $token = $this->createGuestCartWithItem($product, 1);

        $product->update(['is_active' => false]);

        $this->withCookie('cart_token', $token)->post('/checkout', [
            'first_name' => 'Jane',
            'last_name' => 'Doe',
            'email' => 'jane@example.com',
            'phone' => '08012345678',
            'address_line_1' => '1 Test Street',
            'city' => 'Lagos',
            'state' => 'Lagos',
            'country' => 'Nigeria',
            'terms_accepted' => '1',
        ])->assertSessionHasErrors('cart');

        $this->assertDatabaseCount('orders', 0);
    }

    public function test_checkout_is_blocked_when_stock_has_dropped_below_cart_quantity(): void
    {
        $product = Product::factory()->create(['stock_quantity' => 5]);
        $token = $this->createGuestCartWithItem($product, 5);

        $product->update(['stock_quantity' => 2]);

        $this->withCookie('cart_token', $token)->post('/checkout', [
            'first_name' => 'Jane',
            'last_name' => 'Doe',
            'email' => 'jane@example.com',
            'phone' => '08012345678',
            'address_line_1' => '1 Test Street',
            'city' => 'Lagos',
            'state' => 'Lagos',
            'country' => 'Nigeria',
            'terms_accepted' => '1',
        ])->assertSessionHasErrors('cart');

        $this->assertDatabaseCount('orders', 0);
    }

    public function test_order_uses_current_product_price_not_stale_cart_snapshot(): void
    {
        $this->fakeGateway();

        $product = Product::factory()->create(['stock_quantity' => 10, 'price' => 100]);
        $token = $this->createGuestCartWithItem($product, 1);

        $product->update(['price' => 150]);

        $this->withCookie('cart_token', $token)->post('/checkout', [
            'first_name' => 'Jane',
            'last_name' => 'Doe',
            'email' => 'jane@example.com',
            'phone' => '08012345678',
            'address_line_1' => '1 Test Street',
            'city' => 'Lagos',
            'state' => 'Lagos',
            'country' => 'Nigeria',
            'terms_accepted' => '1',
        ]);

        $order = Order::firstOrFail();
        $this->assertEquals(150, $order->items->first()->unit_price);
    }

    public function test_placing_an_order_immediately_decrements_stock_and_reserves_it(): void
    {
        $this->fakeGateway();

        $product = Product::factory()->create(['stock_quantity' => 10, 'price' => 100]);
        $token = $this->createGuestCartWithItem($product, 3);

        $this->withCookie('cart_token', $token)->post('/checkout', [
            'first_name' => 'Jane',
            'last_name' => 'Doe',
            'email' => 'jane@example.com',
            'phone' => '08012345678',
            'address_line_1' => '1 Test Street',
            'city' => 'Lagos',
            'state' => 'Lagos',
            'country' => 'Nigeria',
            'terms_accepted' => '1',
        ]);

        $this->assertSame(7, $product->fresh()->stock_quantity);

        $order = Order::firstOrFail();
        $this->assertSame('paystack', $order->payment_gateway);
        $this->assertNotNull($order->reserved_until);
        $this->assertTrue($order->reserved_until->isFuture());
    }

    public function test_placing_an_order_sends_confirmation_and_admin_notifications(): void
    {
        $this->fakeGateway();
        Notification::fake();

        $this->seed(RoleSeeder::class);
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $product = Product::factory()->create(['stock_quantity' => 10, 'price' => 100]);
        $token = $this->createGuestCartWithItem($product, 1);

        $this->withCookie('cart_token', $token)->post('/checkout', [
            'first_name' => 'Jane',
            'last_name' => 'Doe',
            'email' => 'jane@example.com',
            'phone' => '08012345678',
            'address_line_1' => '1 Test Street',
            'city' => 'Lagos',
            'state' => 'Lagos',
            'country' => 'Nigeria',
            'terms_accepted' => '1',
        ]);

        $order = Order::firstOrFail();

        Notification::assertSentTo($order, OrderConfirmationNotification::class);
        Notification::assertSentTo($admin, AdminNewOrderNotification::class);
    }
}
