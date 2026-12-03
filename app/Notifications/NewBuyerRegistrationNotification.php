<?php

namespace App\Notifications;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewBuyerRegistrationNotification extends Notification
{
    use Queueable;

    public function __construct(private readonly User $buyer)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('New buyer account awaiting approval')
            ->greeting('A new buyer has registered')
            ->line("{$this->buyer->name} ({$this->buyer->email}) is waiting for account approval.")
            ->action('Review buyers', route('buyers.index'));
    }
}
