<?php

namespace Tests\Feature;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CartMergeTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cart_merges_into_user_cart_on_login(): void
    {
        $user = User::factory()->create(['password' => bcrypt('password')]);
        $product = Product::factory()->create(['stock_quantity' => 10]);

        $guestCart = Cart::factory()->create(['cart_token' => 'guest-token-123']);
        CartItem::factory()->create([
            'cart_id' => $guestCart->id,
            'product_id' => $product->id,
            'quantity' => 2,
            'unit_price' => $product->price,
        ]);

        $this->withCookie('cart_token', 'guest-token-123')
            ->post('/login', [
                'email' => $user->email,
                'password' => 'password',
            ])
            ->assertRedirect('/account');

        $userCart = Cart::where('user_id', $user->id)->firstOrFail();
        $userItem = $userCart->items()->where('product_id', $product->id)->first();

        $this->assertNotNull($userItem);
        $this->assertSame(2, $userItem->quantity);
        $this->assertDatabaseMissing('carts', ['id' => $guestCart->id]);
    }

    public function test_guest_cart_merges_and_sums_with_existing_user_cart_item(): void
    {
        $user = User::factory()->create(['password' => bcrypt('password')]);
        $product = Product::factory()->create(['stock_quantity' => 10]);

        $userCart = Cart::factory()->forUser($user)->create();
        $userCart->items()->create([
            'product_id' => $product->id,
            'quantity' => 1,
            'unit_price' => $product->price,
        ]);

        $guestCart = Cart::factory()->create(['cart_token' => 'guest-token-456']);
        $guestCart->items()->create([
            'product_id' => $product->id,
            'quantity' => 3,
            'unit_price' => $product->price,
        ]);

        $this->withCookie('cart_token', 'guest-token-456')
            ->post('/login', [
                'email' => $user->email,
                'password' => 'password',
            ])
            ->assertRedirect('/account');

        $mergedItem = $userCart->fresh()->items()->where('product_id', $product->id)->first();

        $this->assertSame(4, $mergedItem->quantity);
    }
}
