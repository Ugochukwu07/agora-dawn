<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OrderConfirmationNotification extends Notification implements ShouldQueue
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
            ->subject("Order Confirmation – {$this->order->order_number}")
            ->greeting("Hi {$this->order->customer_name},")
            ->line("Thanks for your order! We've received it and it's being processed.")
            ->line("Order number: {$this->order->order_number}")
            ->line('Total: '.$this->order->currency.' '.number_format((float) $this->order->total, 2))
            ->line('Your order will be confirmed once payment is verified.')
            ->action('View Order', route('orders.show', $this->order))
            ->line('Thank you for shopping with us!');
    }
}
