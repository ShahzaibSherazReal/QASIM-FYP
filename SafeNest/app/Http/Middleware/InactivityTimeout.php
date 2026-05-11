<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class InactivityTimeout
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            $lastActivity = (int) $request->session()->get('last_activity_at', 0);
            $timeoutSeconds = (int) config('session.inactivity_timeout', 900);
            $now = now()->getTimestamp();

            // Auto logout after inactivity to reduce session hijack exposure.
            if ($lastActivity > 0 && ($now - $lastActivity) > $timeoutSeconds) {
                Auth::guard('web')->logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()->route('login')->withErrors([
                    'email' => __('You were logged out due to inactivity.'),
                ]);
            }

            $request->session()->put('last_activity_at', $now);
        }

        return $next($request);
    }
}

