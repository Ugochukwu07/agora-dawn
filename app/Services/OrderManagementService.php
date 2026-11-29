<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Enums\ShipmentStatus;
use App\Events\OrderDelivered;
use App\Events\OrderShipped;
use App\Exceptions\InvalidOrderTransitionException;
use App\Models\Order;
use Illuminate\Support\Facades\DB;

class OrderManagementService
{
    public function __construct(private readonly CheckoutService $checkoutService) {}

    public function updateStatus(Order $order, OrderStatus $newStatus, ?string $carrier = null, ?string $trackingNumber = null): void
    {
        DB::transaction(function () use ($order, $newStatus, $carrier, $trackingNumber) {
            $locked = Order::lockForUpdate()->findOrFail($order->id);

            if ($locked->status !== $newStatus && ! $locked->status->canTransitionTo($newStatus)) {
                throw new InvalidOrderTransitionException(
                    "Cannot transition order from {$locked->status->value} to {$newStatus->value}."
                );
            }

            if ($newStatus === OrderStatus::Shipped) {
                $locked->shipment()->updateOrCreate(
                    ['order_id' => $locked->id],
                    [
                        'carrier' => $carrier,
                        'tracking_number' => $trackingNumber,
                        'status' => ShipmentStatus::Shipped,
                        'shipped_at' => now(),
                    ],
                );
            }

            if ($newStatus === OrderStatus::Delivered) {
                $locked->shipment?->update([
                    'status' => ShipmentStatus::Delivered,
                    'delivered_at' => now(),
                ]);
            }

            if (in_array($newStatus, [OrderStatus::Cancelled, OrderStatus::Refunded], true)) {
                $this->checkoutService->releaseStock($locked);
            }

            $locked->update(['status' => $newStatus]);

            if ($newStatus === OrderStatus::Shipped) {
                OrderShipped::dispatch($locked);
            }

            if ($newStatus === OrderStatus::Delivered) {
                OrderDelivered::dispatch($locked);
            }
        });
    }
}
