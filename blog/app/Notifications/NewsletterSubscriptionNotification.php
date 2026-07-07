<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;

use Illuminate\Notifications\Notification;

use Illuminate\Notifications\Messages\MailMessage;

class NewsletterSubscriptionNotification extends Notification
{
    use Queueable;

    public function via($notifiable): array
    {
        return ['mail'];
    }

    public function toMail($notifiable): MailMessage
    {
        $url = url(route('newsletter.unsubscribe', $notifiable->token));

        return (new MailMessage)
            ->subject('Newsletter Subscription Confirmed')
            ->view('emails.newsletter-subscription', [
                'user' => $notifiable,
                'url' => $url
            ]);
    }
}