<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PaymentConfirmationNotification extends Notification implements ShouldQueue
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
            ->subject("Payment Received – {$this->order->order_number}")
            ->greeting("Hi {$this->order->customer_name},")
            ->line("We've received your payment. Thank you!")
            ->line("Order number: {$this->order->order_number}")
            ->line('Amount paid: '.$this->order->currency.' '.number_format((float) $this->order->total, 2))
            ->action('View Order', route('orders.show', $this->order))
            ->line("We'll notify you again once your order ships.");
    }
}
