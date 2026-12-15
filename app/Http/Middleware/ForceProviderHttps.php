<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Provider pages take passwords and business details, so the live server never serves them over
 * plain http. Done here because the server's .htaccess is edited by cPanel and not by us.
 */
class ForceProviderHttps
{
    public function handle(Request $request, Closure $next): Response
    {
        if (app()->isProduction() && ! $request->secure()) {
            return redirect()->to('https://'.config('providers.host').$request->getRequestUri(), 301);
        }

        return $next($request);
    }
}
