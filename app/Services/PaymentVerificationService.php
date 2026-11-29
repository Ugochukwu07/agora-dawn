<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Events\PaymentSuccessful;
use App\Models\Order;
use App\Services\Payment\PaymentGatewayFactory;
use Illuminate\Support\Facades\DB;

class PaymentVerificationService
{
    public function __construct(
        private readonly PaymentGatewayFactory $gatewayFactory,
        private readonly CheckoutService $checkoutService,
    ) {}

    public function confirm(Order $order, string $gatewayReference): void
    {
        DB::transaction(function () use ($order, $gatewayReference) {
            $locked = Order::lockForUpdate()->findOrFail($order->id);

            if ($locked->payment_status !== PaymentStatus::Pending) {
                return;
            }

            $result = $this->gatewayFactory->makeFor($locked->payment_gateway)->verify($gatewayReference);

            if ($result->successful) {
                $locked->update([
                    'payment_status' => PaymentStatus::Paid,
                    'status' => OrderStatus::Paid,
                    'paid_at' => now(),
                ]);

                PaymentSuccessful::dispatch($locked);
            } elseif (in_array($result->status, ['failed', 'abandoned'], true)) {
                $locked->update([
                    'payment_status' => PaymentStatus::Failed,
                    'status' => OrderStatus::Cancelled,
                ]);
                $this->checkoutService->releaseStock($locked);
            }
        });
    }
}
