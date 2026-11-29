<?php

namespace Tests\Feature;

use App\Models\Cart;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class DigitalProductCheckoutTest extends TestCase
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

    public function test_digital_only_checkout_does_not_require_a_shipping_address(): void
    {
        $this->fakeGateway();

        $product = Product::factory()->digital()->create(['price' => 25]);
        $token = $this->createGuestCartWithItem($product, 1);

        $response = $this->withCookie('cart_token', $token)->post('/checkout', [
            'first_name' => 'Jane',
            'last_name' => 'Doe',
            'email' => 'jane@example.com',
            'phone' => '08012345678',
            'terms_accepted' => '1',
        ]);

        $response->assertRedirect('https://checkout.paystack.com/abc123');

        $order = Order::firstOrFail();
        $this->assertSame([], $order->shipping_address);
        $this->assertEquals(0, $order->shipping_fee);
        $this->assertEquals(25, $order->total);
    }

    public function test_digital_only_checkout_does_not_touch_stock(): void
    {
        $this->fakeGateway();

        $product = Product::factory()->digital()->create(['price' => 25]);
        $token = $this->createGuestCartWithItem($product, 1);

        $this->withCookie('cart_token', $token)->post('/checkout', [
            'first_name' => 'Jane',
            'last_name' => 'Doe',
            'email' => 'jane@example.com',
            'phone' => '08012345678',
            'terms_accepted' => '1',
        ]);

        $this->assertSame(0, $product->fresh()->stock_quantity);
    }

    public function test_mixed_cart_still_requires_a_shipping_address(): void
    {
        $digital = Product::factory()->digital()->create(['price' => 25]);
        $physical = Product::factory()->create(['price' => 50, 'stock_quantity' => 10]);

        $token = 'guest-token-mixed';
        $cart = Cart::factory()->create(['cart_token' => $token]);
        $cart->items()->create(['product_id' => $digital->id, 'quantity' => 1, 'unit_price' => $digital->price]);
        $cart->items()->create(['product_id' => $physical->id, 'quantity' => 1, 'unit_price' => $physical->price]);

        $this->withCookie('cart_token', $token)->post('/checkout', [
            'first_name' => 'Jane',
            'last_name' => 'Doe',
            'email' => 'jane@example.com',
            'phone' => '08012345678',
            'terms_accepted' => '1',
        ])->assertSessionHasErrors(['address_line_1', 'city', 'state', 'country']);

        $this->assertDatabaseCount('orders', 0);
    }
}
