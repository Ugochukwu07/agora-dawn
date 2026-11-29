<?php

namespace Tests\Feature;

use App\Livewire\CartPage;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class CartPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_view_their_cart_with_correct_subtotal(): void
    {
        $product = Product::factory()->create(['name' => 'Wireless Mouse', 'price' => 25, 'stock_quantity' => 10]);

        $cart = Cart::factory()->create(['cart_token' => 'guest-abc']);
        $cart->items()->create([
            'product_id' => $product->id,
            'quantity' => 2,
            'unit_price' => 25,
        ]);

        $this->withCookie('cart_token', 'guest-abc')
            ->get('/cart')
            ->assertOk()
            ->assertSee('Wireless Mouse')
            ->assertSee('50.00');
    }

    public function test_authenticated_user_can_view_their_cart(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create(['name' => 'Desk Lamp', 'price' => 40, 'stock_quantity' => 10]);
        $this->actingAs($user);

        $cart = Cart::factory()->forUser($user)->create();
        $cart->items()->create([
            'product_id' => $product->id,
            'quantity' => 1,
            'unit_price' => 40,
        ]);

        $this->get('/cart')->assertOk()->assertSee('Desk Lamp')->assertSee('40.00');
    }

    public function test_empty_cart_shows_empty_message(): void
    {
        $this->get('/cart')->assertOk()->assertSee('Your cart is empty.');
    }

    public function test_removing_item_via_component(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create(['stock_quantity' => 10]);
        $this->actingAs($user);

        $cart = Cart::factory()->forUser($user)->create();
        $item = $cart->items()->create([
            'product_id' => $product->id,
            'quantity' => 1,
            'unit_price' => $product->price,
        ]);

        Livewire::test(CartPage::class)->call('removeItem', $item->id);

        $this->assertDatabaseMissing('cart_items', ['id' => $item->id]);
    }

    public function test_updating_quantity_beyond_stock_shows_error(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create(['stock_quantity' => 2]);
        $this->actingAs($user);

        $cart = Cart::factory()->forUser($user)->create();
        $item = $cart->items()->create([
            'product_id' => $product->id,
            'quantity' => 1,
            'unit_price' => $product->price,
        ]);

        Livewire::test(CartPage::class)
            ->call('updateQuantity', $item->id, 10)
            ->assertHasErrors('quantity');

        $this->assertSame(1, CartItem::find($item->id)->quantity);
    }
}
