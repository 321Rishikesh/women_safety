<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppNotifier
{
    public function send(?string $to, string $message): void
    {
        if (! $to) {
            return;
        }

        $webhookUrl = config('services.whatsapp.webhook_url');

        if (! $webhookUrl) {
            Log::info('WhatsApp webhook not configured; message logged.', [
                'to' => $to,
                'message' => $message,
            ]);

            return;
        }

        $response = Http::timeout(10)->post($webhookUrl, [
            'to' => $to,
            'message' => $message,
        ]);

        if (! $response->successful()) {
            Log::warning('WhatsApp webhook notification failed.', [
                'to' => $to,
                'status' => $response->status(),
                'body' => $response->body(),
            ]);
        }
    }
}
