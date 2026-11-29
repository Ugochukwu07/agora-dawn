<?php

namespace App\Services\Payment\Data;

final readonly class PaymentInitializationData
{
    public function __construct(
        public int $amount,
        public string $currency,
        public string $email,
        public string $reference,
        public string $callbackUrl,
    ) {}
}
