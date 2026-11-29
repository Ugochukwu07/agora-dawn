<?php

namespace Tests\Feature;

use App\Livewire\AddToCart;
use App\Models\Cart;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AddToCartComponentTest extends TestCase
{
    use RefreshDatabase;

    public function test_compact_mode_starts_at_zero_quantity_when_product_is_not_in_the_cart(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $product = Product::factory()->create(['stock_quantity' => 10]);

        Livewire::test(AddToCart::class, ['product' => $product, 'compact' => true])
            ->assertSet('quantity', 0);
    }

    public function test_compact_mode_adds_one_item_to_the_cart(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $product = Product::factory()->create(['stock_quantity' => 10]);

        Livewire::test(AddToCart::class, ['product' => $product, 'compact' => true])
            ->call('add')
            ->assertSet('quantity', 1);

        $this->assertSame(1, Cart::where('user_id', $user->id)->firstOrFail()->items()->sum('quantity'));
    }

    public function test_compact_mode_increments_and_decrements_the_cart_quantity(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $product = Product::factory()->create(['stock_quantity' => 10]);

        $component = Livewire::test(AddToCart::class, ['product' => $product, 'compact' => true])
            ->call('add')
            ->call('increment')
            ->assertSet('quantity', 2);

        $component->call('decrement')->assertSet('quantity', 1);

        $this->assertSame(1, Cart::where('user_id', $user->id)->firstOrFail()->items()->sum('quantity'));
    }

    public function test_compact_mode_removes_the_item_when_decrementing_to_zero(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $product = Product::factory()->create(['stock_quantity' => 10]);

        Livewire::test(AddToCart::class, ['product' => $product, 'compact' => true])
            ->call('add')
            ->call('decrement')
            ->assertSet('quantity', 0);

        $this->assertSame(0, Cart::where('user_id', $user->id)->firstOrFail()->items()->count());
    }

    public function test_compact_mode_does_not_increment_past_available_stock(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $product = Product::factory()->create(['stock_quantity' => 1]);

        Livewire::test(AddToCart::class, ['product' => $product, 'compact' => true])
            ->call('add')
            ->call('increment')
            ->assertSet('quantity', 1)
            ->assertSet('error', 'Only 1 left in stock.');
    }
}
