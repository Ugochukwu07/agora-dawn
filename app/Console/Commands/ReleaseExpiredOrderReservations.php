<?php

namespace App\Console\Commands;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Services\CheckoutService;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

#[Signature('orders:release-expired-reservations')]
#[Description('Release stock reserved by orders whose payment window has expired without confirmation.')]
class ReleaseExpiredOrderReservations extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(CheckoutService $checkoutService): void
    {
        Order::where('status', OrderStatus::PendingPayment)
            ->where('reserved_until', '<=', now())
            ->each(function (Order $order) use ($checkoutService) {
                DB::transaction(function () use ($order, $checkoutService) {
                    $locked = Order::lockForUpdate()->find($order->id);

                    if (! $locked || $locked->status !== OrderStatus::PendingPayment) {
                        return;
                    }

                    $checkoutService->releaseStock($locked);
                    $locked->update([
                        'status' => OrderStatus::Cancelled,
                        'payment_status' => PaymentStatus::Failed,
                    ]);
                });
            });
    }
}
