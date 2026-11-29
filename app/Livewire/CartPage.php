<?php

namespace App\Livewire;

use App\Exceptions\CartException;
use App\Models\CartItem;
use App\Services\CartService;
use Livewire\Component;

class CartPage extends Component
{
    public function updateQuantity(int $cartItemId, int $quantity): void
    {
        $item = CartItem::whereBelongsTo(app(CartService::class)->current())->findOrFail($cartItemId);

        try {
            app(CartService::class)->updateQuantity($item, $quantity);
        } catch (CartException $e) {
            $this->addError('quantity', $e->getMessage());
        }

        $this->dispatch('cart-updated');
    }

    public function removeItem(int $cartItemId): void
    {
        $item = CartItem::whereBelongsTo(app(CartService::class)->current())->findOrFail($cartItemId);
        app(CartService::class)->remove($item);
        $this->dispatch('cart-updated');
    }

    public function render()
    {
        return view('livewire.cart-page', [
            'cart' => app(CartService::class)->current()->load('items.product.images'),
        ]);
    }
}
