<?php

namespace App\Livewire;

use App\Exceptions\CartException;
use App\Models\CartItem;
use App\Models\Product;
use App\Services\CartService;
use Livewire\Component;

class AddToCart extends Component
{
    public Product $product;

    public int $quantity = 1;

    public bool $compact = false;

    public ?string $error = null;

    public function mount(Product $product, bool $compact = false): void
    {
        $this->product = $product;
        $this->compact = $compact;

        if ($this->compact) {
            $this->syncQuantity();
        }
    }

    public function add(): void
    {
        $this->error = null;

        try {
            app(CartService::class)->add($this->product, $this->compact ? 1 : $this->quantity);
            $this->dispatch('cart-updated');

            if ($this->compact) {
                $this->syncQuantity();
            }
        } catch (CartException $e) {
            $this->error = $e->getMessage();
        }
    }

    public function increment(): void
    {
        $this->add();
    }

    public function decrement(): void
    {
        $this->error = null;

        $item = $this->currentItem();

        if (! $item) {
            $this->quantity = 0;

            return;
        }

        try {
            app(CartService::class)->updateQuantity($item, $item->quantity - 1);
            $this->dispatch('cart-updated');
            $this->syncQuantity();
        } catch (CartException $e) {
            $this->error = $e->getMessage();
        }
    }

    protected function currentItem(): ?CartItem
    {
        return app(CartService::class)->current()->items()->where('product_id', $this->product->id)->first();
    }

    protected function syncQuantity(): void
    {
        $this->quantity = $this->currentItem()?->quantity ?? 0;
    }

    public function render()
    {
        return view('livewire.add-to-cart');
    }
}
