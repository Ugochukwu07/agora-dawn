<?php

namespace App\Services\Payment;

use App\Services\Payment\Data\PaymentInitializationData;
use App\Services\Payment\Data\PaymentInitializationResult;
use App\Services\Payment\Data\PaymentVerificationResult;
use Illuminate\Support\Facades\Http;

class FlutterwaveGateway implements PaymentGateway
{
    public function initialize(PaymentInitializationData $data): PaymentInitializationResult
    {
        $response = Http::withToken(config('services.flutterwave.secret_key'))
            ->post('https://api.flutterwave.com/v3/payments', [
                'tx_ref' => $data->reference,
                'amount' => $data->amount,
                'currency' => $data->currency,
                'redirect_url' => $data->callbackUrl,
                'customer' => [
                    'email' => $data->email,
                ],
            ]);

        return new PaymentInitializationResult(
            successful: $response->successful() && $response->json('status') === 'success',
            authorizationUrl: $response->json('data.link'),
            reference: $data->reference,
            rawResponse: $response->json() ?? [],
            message: $response->json('message'),
        );
    }

    /**
     * Flutterwave verifies by the numeric transaction `id` it returns after
     * redirect, not by the `tx_ref` we generated when initializing — unlike
     * Paystack, which verifies by our own reference. Callers must pass that
     * transaction id here. Revisit this interface mismatch once checkout
     * actually wires up the redirect flow in the Payments phase.
     */
    public function verify(string $reference): PaymentVerificationResult
    {
        $response = Http::withToken(config('services.flutterwave.secret_key'))
            ->get("https://api.flutterwave.com/v3/transactions/{$reference}/verify");

        $status = $response->json('data.status');

        return new PaymentVerificationResult(
            successful: $response->successful() && $status === 'successful',
            status: $status ?? 'unknown',
            reference: $response->json('data.tx_ref') ?? $reference,
            amount: $response->json('data.amount'),
            currency: $response->json('data.currency'),
            rawResponse: $response->json() ?? [],
            message: $response->json('message'),
        );
    }
}
