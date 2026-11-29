<?php

namespace Tests\Feature;

use App\Exceptions\CartException;
use App\Livewire\AddToCart;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\User;
use App\Services\CartService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cookie;
use Livewire\Livewire;
use Tests\TestCase;

class CartServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_add_product_to_cart(): void
    {
        $product = Product::factory()->create(['stock_quantity' => 10]);

        Livewire::test(AddToCart::class, ['product' => $product])
            ->call('add')
            ->assertSet('error', null);

        $this->assertDatabaseHas('cart_items', [
            'product_id' => $product->id,
            'quantity' => 1,
        ]);

        $this->assertTrue(Cookie::hasQueued('cart_token'));
    }

    public function test_adding_more_than_stock_is_rejected(): void
    {
        $product = Product::factory()->create(['stock_quantity' => 2]);

        Livewire::test(AddToCart::class, ['product' => $product])
            ->set('quantity', 5)
            ->call('add')
            ->assertSet('error', 'Only 2 left in stock.');

        $this->assertDatabaseMissing('cart_items', ['product_id' => $product->id]);
    }

    public function test_adding_inactive_product_is_rejected(): void
    {
        $product = Product::factory()->create(['is_active' => false]);

        Livewire::test(AddToCart::class, ['product' => $product])
            ->call('add')
            ->assertSet('error', 'This product is no longer available.');

        $this->assertDatabaseMissing('cart_items', ['product_id' => $product->id]);
    }

    public function test_adding_same_product_twice_increments_quantity_not_duplicate_row(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create(['stock_quantity' => 10]);

        $this->actingAs($user);

        $component = Livewire::test(AddToCart::class, ['product' => $product]);
        $component->call('add');
        $component->call('add');

        $this->assertDatabaseCount('cart_items', 1);
        $this->assertDatabaseHas('cart_items', [
            'product_id' => $product->id,
            'quantity' => 2,
        ]);
    }

    public function test_updating_quantity_revalidates_stock(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create(['stock_quantity' => 5]);
        $this->actingAs($user);

        app(CartService::class)->add($product, 1);
        $item = CartItem::where('product_id', $product->id)->firstOrFail();

        $this->expectException(CartException::class);
        app(CartService::class)->updateQuantity($item, 10);
    }

    public function test_removing_item_deletes_row(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create(['stock_quantity' => 5]);
        $this->actingAs($user);

        app(CartService::class)->add($product, 1);
        $item = CartItem::where('product_id', $product->id)->firstOrFail();

        app(CartService::class)->remove($item);

        $this->assertDatabaseMissing('cart_items', ['id' => $item->id]);
    }

    public function test_cart_service_clear_empties_cart_items(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create(['stock_quantity' => 5]);
        $this->actingAs($user);

        app(CartService::class)->add($product, 2);
        $cart = app(CartService::class)->current();

        app(CartService::class)->clear($cart);

        $this->assertSame(0, $cart->items()->count());
    }
}
