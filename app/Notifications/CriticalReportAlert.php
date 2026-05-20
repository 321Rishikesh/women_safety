<?php

namespace App\Notifications;

use App\Models\Report;
use App\Notifications\Channels\WhatsAppChannel;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class CriticalReportAlert extends Notification
{
    use Queueable;

    public function __construct(
        private readonly Report $report,
        private readonly string $trigger
    ) {
    }

    public function via(object $notifiable): array
    {
        return ['mail', WhatsAppChannel::class];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Safety Alert: '.ucfirst($this->report->severity).' report requires attention')
            ->greeting('Safety Notification')
            ->line('A report triggered an immediate alert due to critical severity or escalation.')
            ->line('Trigger: '.$this->trigger)
            ->line('Title: '.$this->report->title)
            ->line('Location: '.$this->report->location_text)
            ->line('Status: '.str_replace('_', ' ', ucfirst($this->report->status)))
            ->action('Open Case', route('reports.show', $this->report))
            ->line('Please review and moderate this case as soon as possible.');
    }

    public function toWhatsApp(object $notifiable): array
    {
        $message = sprintf(
            'Safety alert [%s]: %s at %s. Status: %s. Open: %s',
            strtoupper($this->trigger),
            $this->report->title,
            $this->report->location_text,
            str_replace('_', ' ', ucfirst($this->report->status)),
            route('reports.show', $this->report)
        );

        return ['message' => $message];
    }
}
