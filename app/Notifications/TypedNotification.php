<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class TypedNotification extends Notification
{
    use Queueable;

    public function __construct(
        public string $type,     // marketing|invoices|system
        public string $text,
        public ?string $expiresAt // ISO string or null
    ) {}

    public function via($notifiable): array
    {
        return ['database']; // add 'mail','broadcast' later if you wish
    }

    public function toDatabase($notifiable): array
    {
        return [
            'type'       => $this->type,
            'text'       => $this->text,
            'expires_at' => $this->expiresAt, 
        ];
    }
}
