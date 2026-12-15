<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Sign-up and password reset email secret links. On the live server the `log` mailer would write
 * those links into a log file, so these pages stay closed until real mail is configured.
 */
class EnsureMailCanSend
{
    public function handle(Request $request, Closure $next): Response
    {
        abort_if(app()->isProduction() && config('mail.default') === 'log', 503, 'Sign-up is not open yet.');

        return $next($request);
    }
}
