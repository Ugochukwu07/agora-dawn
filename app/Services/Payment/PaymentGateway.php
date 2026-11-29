<?php

namespace App\Services\Payment;

use App\Services\Payment\Data\PaymentInitializationData;
use App\Services\Payment\Data\PaymentInitializationResult;
use App\Services\Payment\Data\PaymentVerificationResult;

interface PaymentGateway
{
    public function initialize(PaymentInitializationData $data): PaymentInitializationResult;

    public function verify(string $reference): PaymentVerificationResult;
}
