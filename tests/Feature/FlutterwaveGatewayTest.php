<?php

namespace Tests\Feature;

use App\Services\Payment\Data\PaymentInitializationData;
use App\Services\Payment\FlutterwaveGateway;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class FlutterwaveGatewayTest extends TestCase
{
    public function test_initialize_posts_to_the_flutterwave_endpoint_and_maps_the_response(): void
    {
        Http::fake([
            'api.flutterwave.com/v3/payments' => Http::response([
                'status' => 'success',
                'message' => 'Payment link created',
                'data' => [
                    'link' => 'https://checkout.flutterwave.com/pay/abc123',
                ],
            ]),
        ]);

        $result = (new FlutterwaveGateway)->initialize(new PaymentInitializationData(
            amount: 500000,
            currency: 'NGN',
            email: 'customer@example.com',
            reference: 'order-1',
            callbackUrl: 'https://agora.test/checkout/callback',
        ));

        Http::assertSent(function ($request) {
            return $request->url() === 'https://api.flutterwave.com/v3/payments'
                && $request['tx_ref'] === 'order-1'
                && $request['amount'] === 500000
                && $request['customer']['email'] === 'customer@example.com';
        });

        $this->assertTrue($result->successful);
        $this->assertSame('https://checkout.flutterwave.com/pay/abc123', $result->authorizationUrl);
    }

    public function test_verify_gets_the_flutterwave_endpoint_and_maps_the_status(): void
    {
        Http::fake([
            'api.flutterwave.com/v3/transactions/123456/verify' => Http::response([
                'status' => 'success',
                'data' => [
                    'status' => 'successful',
                    'amount' => 500000,
                    'currency' => 'NGN',
                    'tx_ref' => 'order-1',
                ],
            ]),
        ]);

        $result = (new FlutterwaveGateway)->verify('123456');

        Http::assertSent(fn ($request) => $request->url() === 'https://api.flutterwave.com/v3/transactions/123456/verify');

        $this->assertTrue($result->successful);
        $this->assertSame('successful', $result->status);
        $this->assertSame('order-1', $result->reference);
    }
}
