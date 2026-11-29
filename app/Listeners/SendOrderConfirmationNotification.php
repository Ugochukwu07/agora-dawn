<?php

namespace App\Listeners;

use App\Events\OrderPlaced;
use App\Notifications\OrderConfirmationNotification;

class SendOrderConfirmationNotification
{
    public function handle(OrderPlaced $event): void
    {
        $event->order->notify(new OrderConfirmationNotification($event->order));
    }
}
