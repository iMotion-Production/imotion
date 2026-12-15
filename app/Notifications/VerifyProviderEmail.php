<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\URL;

class VerifyProviderEmail extends Notification
{
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $url = URL::temporarySignedRoute('provider.verification.verify', now()->addHour(), [
            'id' => $notifiable->getKey(),
            'hash' => sha1($notifiable->getEmailForVerification()),
        ]);

        return (new MailMessage)
            ->subject('Confirm your email')
            ->line('Confirm your email to finish your iMotion printing provider sign-up. The link works for one hour.')
            ->action('Confirm email', $url)
            ->line('If you did not sign up, ignore this message.');
    }
}
