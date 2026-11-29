<?php

namespace Tests\Feature;

use App\Services\Payment\Data\PaymentInitializationData;
use App\Services\Payment\PaystackGateway;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PaystackGatewayTest extends TestCase
{
    public function test_initialize_posts_to_the_paystack_endpoint_and_maps_the_response(): void
    {
        Http::fake([
            'api.paystack.co/transaction/initialize' => Http::response([
                'status' => true,
                'message' => 'Authorization URL created',
                'data' => [
                    'authorization_url' => 'https://checkout.paystack.com/abc123',
                    'access_code' => 'abc123',
                    'reference' => 'order-1',
                ],
            ]),
        ]);

        $result = (new PaystackGateway)->initialize(new PaymentInitializationData(
            amount: 500000,
            currency: 'NGN',
            email: 'customer@example.com',
            reference: 'order-1',
            callbackUrl: 'https://agora.test/checkout/callback',
        ));

        Http::assertSent(function ($request) {
            return $request->url() === 'https://api.paystack.co/transaction/initialize'
                && $request['amount'] === 500000
                && $request['email'] === 'customer@example.com'
                && $request['reference'] === 'order-1';
        });

        $this->assertTrue($result->successful);
        $this->assertSame('https://checkout.paystack.com/abc123', $result->authorizationUrl);
    }

    public function test_verify_gets_the_paystack_endpoint_and_maps_the_status(): void
    {
        Http::fake([
            'api.paystack.co/transaction/verify/order-1' => Http::response([
                'status' => true,
                'message' => 'Verification successful',
                'data' => [
                    'status' => 'success',
                    'amount' => 500000,
                    'currency' => 'NGN',
                ],
            ]),
        ]);

        $result = (new PaystackGateway)->verify('order-1');

        Http::assertSent(fn ($request) => $request->url() === 'https://api.paystack.co/transaction/verify/order-1');

        $this->assertTrue($result->successful);
        $this->assertSame('success', $result->status);
        $this->assertSame(500000, $result->amount);
    }
}
