<?php

namespace App\Services\Payment;

use App\Models\Setting;
use InvalidArgumentException;

class PaymentGatewayFactory
{
    public function resolveName(): string
    {
        return Setting::get('payment.default_gateway', config('payment.default_gateway'));
    }

    public function make(): PaymentGateway
    {
        return $this->makeFor($this->resolveName());
    }

    public function makeFor(string $name): PaymentGateway
    {
        return match ($name) {
            'paystack' => app(PaystackGateway::class),
            'flutterwave' => app(FlutterwaveGateway::class),
            default => throw new InvalidArgumentException("Unsupported payment gateway [{$name}]."),
        };
    }
}
