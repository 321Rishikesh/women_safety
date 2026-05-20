<?php

namespace App\Notifications\Channels;

use App\Services\WhatsAppNotifier;

class WhatsAppChannel
{
    public function send(mixed $notifiable, mixed $notification): void
    {
        if (! method_exists($notification, 'toWhatsApp')) {
            return;
        }

        $payload = $notification->toWhatsApp($notifiable);

        if (! is_array($payload) || empty($payload['message'])) {
            return;
        }

        app(WhatsAppNotifier::class)->send(
            $notifiable->routeNotificationForWhatsApp(),
            $payload['message']
        );
    }
}
