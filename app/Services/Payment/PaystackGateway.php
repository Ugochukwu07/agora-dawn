<?php

namespace App\Services\Payment;

use App\Services\Payment\Data\PaymentInitializationData;
use App\Services\Payment\Data\PaymentInitializationResult;
use App\Services\Payment\Data\PaymentVerificationResult;
use Illuminate\Support\Facades\Http;

class PaystackGateway implements PaymentGateway
{
    public function initialize(PaymentInitializationData $data): PaymentInitializationResult
    {
        $response = Http::withToken(config('services.paystack.secret_key'))
            ->post('https://api.paystack.co/transaction/initialize', [
                'amount' => $data->amount,
                'email' => $data->email,
                'reference' => $data->reference,
                'currency' => $data->currency,
                'callback_url' => $data->callbackUrl,
            ]);

        return new PaymentInitializationResult(
            successful: $response->successful() && $response->json('status') === true,
            authorizationUrl: $response->json('data.authorization_url'),
            reference: $data->reference,
            rawResponse: $response->json() ?? [],
            message: $response->json('message'),
        );
    }

    public function verify(string $reference): PaymentVerificationResult
    {
        $response = Http::withToken(config('services.paystack.secret_key'))
            ->get("https://api.paystack.co/transaction/verify/{$reference}");

        $status = $response->json('data.status');

        return new PaymentVerificationResult(
            successful: $response->successful() && $status === 'success',
            status: $status ?? 'unknown',
            reference: $reference,
            amount: $response->json('data.amount'),
            currency: $response->json('data.currency'),
            rawResponse: $response->json() ?? [],
            message: $response->json('message'),
        );
    }
}
