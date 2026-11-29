<?php

namespace Tests\Feature;

use App\Livewire\CartBadge;
use App\Models\Cart;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class CartBadgeComponentTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_shows_the_current_item_count(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $cart = Cart::factory()->forUser($user)->create();
        $cart->items()->create([
            'product_id' => Product::factory()->create()->id,
            'quantity' => 3,
            'unit_price' => 10,
        ]);

        Livewire::test(CartBadge::class)->assertSee('(3 items)');
    }

    public function test_it_refreshes_count_when_cart_updated_event_is_dispatched(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $component = Livewire::test(CartBadge::class)->assertSee('(0 items)');

        $cart = Cart::where('user_id', $user->id)->firstOrFail();
        $cart->items()->create([
            'product_id' => Product::factory()->create()->id,
            'quantity' => 5,
            'unit_price' => 10,
        ]);

        $component->dispatch('cart-updated')->assertSee('(5 items)');
    }
}
