<?php

namespace Modules\Player\Notifications;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;



class PlayerApprovalNotification extends Notification implements ShouldQueue
{
    // ...

    public function __construct(
        public string $competitionName,
        public string $status, // 'approved' or 'rejected'
        public ?string $reason = null
    ) {}

    public function toMail($notifiable): MailMessage
    {
        $message = (new MailMessage)
            ->subject("Registration {$this->status}: {$this->competitionName}");

        if ($this->status === 'approved') {
            $message->line("You've been approved for {$this->competitionName}!");
        } else {
            $message->line("Your registration was rejected for: {$this->reason}");
        }

        return $message;
    }
}
