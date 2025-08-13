<?php

namespace Modules\Player\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class PlayerRegisteredNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public string $competitionName
    ) {}

    public function via($notifiable): array
    {
        return ['mail'];
    }

    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject("New Player Registration: {$this->competitionName}")
            ->line("A player has registered for {$this->competitionName}.")
            ->action('Review Registration', url('/admin/competitions'));
    }
}
