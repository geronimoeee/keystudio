<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class Welcome extends Notification
{
    public function __construct(public string $name) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Selamat datang di Key Studio!')
            ->view(['mail.welcome', 'mail.welcome-text'], ['name' => OtpCode::firstName($this->name), 'url' => url('/kreator/dashboard')]);
    }
}
