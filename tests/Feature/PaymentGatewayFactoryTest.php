<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Services\Payment\FlutterwaveGateway;
use App\Services\Payment\PaymentGatewayFactory;
use App\Services\Payment\PaystackGateway;
use Illuminate\Foundation\Testing\RefreshDatabase;
use InvalidArgumentException;
use Tests\TestCase;

class PaymentGatewayFactoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_resolves_the_gateway_stored_in_settings(): void
    {
        Setting::set('payment.default_gateway', 'flutterwave');

        $gateway = (new PaymentGatewayFactory)->make();

        $this->assertInstanceOf(FlutterwaveGateway::class, $gateway);
    }

    public function test_it_falls_back_to_the_config_default_when_no_setting_exists(): void
    {
        config(['payment.default_gateway' => 'paystack']);

        $gateway = (new PaymentGatewayFactory)->make();

        $this->assertInstanceOf(PaystackGateway::class, $gateway);
    }

    public function test_it_throws_for_an_unsupported_gateway(): void
    {
        Setting::set('payment.default_gateway', 'unknown-gateway');

        $this->expectException(InvalidArgumentException::class);

        (new PaymentGatewayFactory)->make();
    }
}
