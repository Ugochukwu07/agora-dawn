<?php

namespace App\Listeners;

use App\Services\CartService;
use Illuminate\Auth\Events\Login;
use Illuminate\Support\Facades\Request;

class MergeGuestCartOnLogin
{
    public function __construct(private CartService $cartService) {}

    public function handle(Login $event): void
    {
        $token = Request::cookie('cart_token');

        if ($token) {
            $this->cartService->mergeGuestCartIntoUser($token, $event->user);
        }
    }
}
