<?php

namespace App\Services;

use App\Exceptions\CartException;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Str;

class CartService
{
    private const CART_TOKEN_COOKIE = 'cart_token';

    public function current(): Cart
    {
        if (auth()->check()) {
            return Cart::firstOrCreate(['user_id' => auth()->id()]);
        }

        $token = Request::cookie(self::CART_TOKEN_COOKIE);

        if (! $token) {
            $token = (string) Str::uuid();
            Cookie::queue(self::CART_TOKEN_COOKIE, $token, 60 * 24 * 365);
        }

        return Cart::firstOrCreate(['cart_token' => $token]);
    }

    public function add(Product $product, int $quantity): void
    {
        if (! $product->is_active) {
            throw new CartException('This product is no longer available.');
        }

        $cart = $this->current();
        $item = $cart->items()->where('product_id', $product->id)->first();
        $targetQuantity = ($item?->quantity ?? 0) + $quantity;

        if (! $product->isDigital() && $targetQuantity > $product->stock_quantity) {
            throw new CartException("Only {$product->stock_quantity} left in stock.");
        }

        if ($item) {
            $item->update(['quantity' => $targetQuantity]);
        } else {
            $cart->items()->create([
                'product_id' => $product->id,
                'quantity' => $targetQuantity,
                'unit_price' => $product->price,
            ]);
        }
    }

    public function updateQuantity(CartItem $item, int $quantity): void
    {
        if ($quantity <= 0) {
            $this->remove($item);

            return;
        }

        $product = $item->product;

        if (! $product->isDigital() && $quantity > $product->stock_quantity) {
            throw new CartException("Only {$product->stock_quantity} left in stock.");
        }

        $item->update(['quantity' => $quantity]);
    }

    public function remove(CartItem $item): void
    {
        $item->delete();
    }

    public function clear(Cart $cart): void
    {
        $cart->items()->delete();
    }

    public function mergeGuestCartIntoUser(string $cartToken, User $user): void
    {
        $guestCart = Cart::where('cart_token', $cartToken)->first();

        if (! $guestCart) {
            return;
        }

        $userCart = Cart::firstOrCreate(['user_id' => $user->id]);

        foreach ($guestCart->items as $guestItem) {
            $userItem = $userCart->items()->where('product_id', $guestItem->product_id)->first();
            $targetQuantity = ($userItem?->quantity ?? 0) + $guestItem->quantity;

            if (! $guestItem->product->isDigital()) {
                $targetQuantity = min($targetQuantity, $guestItem->product->stock_quantity);
            }

            if ($userItem) {
                $userItem->update(['quantity' => $targetQuantity]);
            } else {
                $userCart->items()->create([
                    'product_id' => $guestItem->product_id,
                    'quantity' => $targetQuantity,
                    'unit_price' => $guestItem->unit_price,
                ]);
            }
        }

        $guestCart->delete();

        Cookie::queue(Cookie::forget(self::CART_TOKEN_COOKIE));
    }
}
