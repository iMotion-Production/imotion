<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Global (before routing) so unknown paths on a client host also get the plain 404, never the marketing 404 page.
        $middleware->prepend(\App\Http\Middleware\HostGuard::class);
        $middleware->redirectGuestsTo(fn (Request $request) => match (true) {
            $request->getHost() !== config('providers.host') => route('mailbox.login'),
            $request->is('admin', 'admin/*') => route('provider.admin.login'),
            default => route('provider.login'),
        });
        $middleware->redirectUsersTo(fn (Request $request) => $request->getHost() === config('providers.host')
            ? route('provider.dashboard')
            : route('mailbox.index'));
        $middleware->alias(['mail.client' => \App\Http\Middleware\EnsureMailClient::class]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
