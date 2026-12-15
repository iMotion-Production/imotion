<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SetAdminPassword extends Notification
{
    public function __construct(public string $token) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        // The set-password page for `users` accounts lives on the main site. Built from APP_URL, never from a request.
        $path = route('mailbox.reset.show', ['token' => $this->token, 'email' => $notifiable->getEmailForPasswordReset()], false);
        $scheme = parse_url((string) config('app.url'), PHP_URL_SCHEME) ?: 'https';
        $port = parse_url((string) config('app.url'), PHP_URL_PORT); // only set on a local test PC

        return (new MailMessage)
            ->subject('Set your provider admin password')
            ->line('Use this link within three days to set the password for your provider portal admin account.')
            ->action('Set password', rtrim((string) config('app.url'), '/').$path)
            ->line('After that, log in at '.$scheme.'://'.config('providers.host').($port ? ':'.$port : '').'/admin/login')
            ->line('If you did not expect this, ignore this message.');
    }
}
