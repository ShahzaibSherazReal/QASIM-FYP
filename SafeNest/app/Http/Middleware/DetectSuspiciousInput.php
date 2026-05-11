<?php

namespace App\Http\Middleware;

use App\Models\FraudLog;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class DetectSuspiciousInput
{
    public function handle(Request $request, Closure $next): Response
    {
        $payload = json_encode($request->except(['password', 'password_confirmation']), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        $content = strtolower((string) $payload);

        // Lightweight request anomaly scanning for common SQLi / XSS payloads.
        $patterns = [
            'union select',
            "' or 1=1",
            'drop table',
            '<script',
            'javascript:',
            'onerror=',
        ];

        foreach ($patterns as $pattern) {
            if (str_contains($content, $pattern)) {
                FraudLog::query()->create([
                    'user_id' => $request->user()?->id,
                    'order_id' => null,
                    'event_type' => 'suspicious_input_detected',
                    'severity' => 'high',
                    'payload' => [
                        'pattern' => $pattern,
                        'path' => $request->path(),
                    ],
                    'ip_address' => $request->ip(),
                ]);

                return response()->json([
                    'message' => 'Suspicious request blocked.',
                ], 422);
            }
        }

        return $next($request);
    }
}

