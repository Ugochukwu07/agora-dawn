<?php

namespace App\Listeners;

use App\Events\OrderDelivered;
use App\Notifications\OrderDeliveredNotification;

class SendOrderDeliveredNotification
{
    public function handle(OrderDelivered $event): void
    {
        $event->order->notify(new OrderDeliveredNotification($event->order));
    }
}
