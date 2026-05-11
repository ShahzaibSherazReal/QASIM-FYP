<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ForceHttps
{
    public function handle(Request $request, Closure $next): Response
    {
        // Production HTTPS enforcement can be toggled with APP_FORCE_HTTPS=true.
        if (config('app.force_https') && ! $request->secure() && ! app()->environment('local')) {
            return redirect()->secure($request->getRequestUri());
        }

        return $next($request);
    }
}

