<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AdminNewOrderNotification extends Notification implements ShouldQueue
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
            ->subject("New Order Placed – {$this->order->order_number}")
            ->greeting('New order received')
            ->line("Customer: {$this->order->customer_name} ({$this->order->customer_email})")
            ->line("Order number: {$this->order->order_number}")
            ->line('Total: '.$this->order->currency.' '.number_format((float) $this->order->total, 2))
            ->action('View Order', route('admin.orders.show', $this->order));
    }
}
