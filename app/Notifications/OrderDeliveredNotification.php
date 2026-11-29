<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OrderDeliveredNotification extends Notification implements ShouldQueue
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
        return (new MailMessage)
            ->subject("Order Delivered – {$this->order->order_number}")
            ->greeting("Hi {$this->order->customer_name},")
            ->line("Your order {$this->order->order_number} has been marked as delivered.")
            ->action('View Order', route('orders.show', $this->order))
            ->line('We hope you enjoy your purchase! Let us know if anything is wrong.');
    }
}
