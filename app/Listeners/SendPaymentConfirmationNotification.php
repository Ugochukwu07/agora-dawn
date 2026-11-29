<?php

namespace App\Listeners;

use App\Events\PaymentSuccessful;
use App\Notifications\PaymentConfirmationNotification;

class SendPaymentConfirmationNotification
{
    public function handle(PaymentSuccessful $event): void
    {
        $event->order->notify(new PaymentConfirmationNotification($event->order));
    }
}
