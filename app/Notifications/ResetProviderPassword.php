<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ResetProviderPassword extends Notification
{
    public function __construct(public string $token) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        // Built from the configured host, never from the request, so a forged Host header cannot redirect the link.
        $path = route('provider.password.reset', ['token' => $this->token, 'email' => $notifiable->getEmailForPasswordReset()], false);
        $scheme = parse_url((string) config('app.url'), PHP_URL_SCHEME) ?: 'https';
        $port = parse_url((string) config('app.url'), PHP_URL_PORT); // only set on a local test PC

        return (new MailMessage)
            ->subject('Reset your password')
            ->line('Use this link within one hour to set a new password.')
            ->action('Set new password', $scheme.'://'.config('providers.host').($port ? ':'.$port : '').$path)
            ->line('If you did not ask for this, ignore this message.');
    }
}
