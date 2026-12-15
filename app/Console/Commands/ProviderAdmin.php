<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Notifications\SetAdminPassword;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class ProviderAdmin extends Command
{
    protected $signature = 'provider:admin {email} {--send-link : Email a set-password link instead of asking for a password here}';

    protected $description = 'Make a user an admin of the printing provider portal';

    public function handle(): int
    {
        $email = strtolower(trim($this->argument('email')));
        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->error('Invalid email.');

            return self::FAILURE;
        }

        $sendLink = (bool) $this->option('send-link');
        // A `log` mailer would write the secret link into a log file on the live server.
        if ($sendLink && app()->isProduction() && config('mail.default') === 'log') {
            $this->error('Real email is not configured, so no link can be sent.');

            return self::FAILURE;
        }

        $user = User::firstOrNew(['email' => $email]);

        // An existing account keeps its password: changing it would also change that person's mailbox login.
        if (! $user->exists) {
            $password = $sendLink
                ? Str::random(40)
                : (string) $this->secret('Password for the new admin (at least 12 characters)');
            if (strlen($password) < 12) {
                $this->error('Password too short.');

                return self::FAILURE;
            }
            $user->name = 'Admin';
            $user->password = $password;
        }

        $user->forceFill(['is_admin' => true])->save();
        $this->info("{$email} is now a provider portal admin.");

        if ($sendLink) {
            $user->notify(new SetAdminPassword(Password::broker('users')->createToken($user)));
            $this->info('Set-password link sent.');
        }

        return self::SUCCESS;
    }
}
