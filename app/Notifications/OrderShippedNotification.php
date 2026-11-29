<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OrderShippedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public readonly Order $order) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $carrier = $this->order->shipment?->carrier ?? 'our shipping partner';
        $tracking = $this->order->shipment?->tracking_number;

        $message = (new MailMessage)
            ->subject("Your Order Has Shipped – {$this->order->order_number}")
            ->greeting("Hi {$this->order->customer_name},")
            ->line("Good news — your order {$this->order->order_number} is on its way via {$carrier}.");

        if ($tracking) {
            $message->line("Tracking number: {$tracking}");
        }

        return $message
            ->action('View Order', route('orders.show', $this->order))
            ->line('Thanks for shopping with us!');
    }
}
