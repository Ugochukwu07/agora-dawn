<?php

namespace App\Services\Payment\Data;

final readonly class PaymentVerificationResult
{
    /**
     * @param  array<string, mixed>  $rawResponse
     */
    public function __construct(
        public bool $successful,
        public string $status,
        public string $reference,
        public ?int $amount,
        public ?string $currency,
        public array $rawResponse,
        public ?string $message = null,
    ) {}
}
