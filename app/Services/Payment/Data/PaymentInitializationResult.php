<?php

namespace App\Services\Payment\Data;

final readonly class PaymentInitializationResult
{
    /**
     * @param  array<string, mixed>  $rawResponse
     */
    public function __construct(
        public bool $successful,
        public ?string $authorizationUrl,
        public string $reference,
        public array $rawResponse,
        public ?string $message = null,
    ) {}
}
