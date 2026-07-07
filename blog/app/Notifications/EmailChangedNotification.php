<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class EmailChangedNotification extends Notification
{
    use Queueable;

    public $oldEmail;

    public function __construct($oldEmail)
    {
        $this->oldEmail = $oldEmail;
    }

    public function via($notifiable): array
    {
        return ['mail'];
    }

    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage)->subject('Your Email Address Has Been Changed')->view('emails.email-changed', [
                'user' => $notifiable,
                'oldEmail' => $this->oldEmail
            ]);
    }
}