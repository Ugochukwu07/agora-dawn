<?php

namespace App\Notifications;

use App\Models\LegalDocument;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class LegalDocumentUpdatedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public readonly LegalDocument $document) {}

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
            ->subject("Updated: {$this->document->title}")
            ->greeting("We've updated our {$this->document->title}")
            ->line("Our {$this->document->title} has changed. Please take a moment to review it.")
            ->action('Read the update', $this->document->publicUrl())
            ->line('You are receiving this because you consented to be contacted about updates like this.');
    }
}
