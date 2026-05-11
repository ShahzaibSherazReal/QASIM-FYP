<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\Exceptions\ThrottleRequestsException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->web(append: [
            \App\Http\Middleware\ForceEnglishLocale::class,
            \App\Http\Middleware\ForceHttps::class,
            \App\Http\Middleware\SecurityHeaders::class,
            \App\Http\Middleware\DetectSuspiciousInput::class,
        ]);

        $middleware->alias([
            'inactivity' => \App\Http\Middleware\InactivityTimeout::class,
            'not_blocked' => \App\Http\Middleware\EnsureNotBlocked::class,
            'role' => \App\Http\Middleware\EnsureUserHasRole::class,
            'perm' => \App\Http\Middleware\EnsureUserHasPermission::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->report(function (\Throwable $e): void {
            if ($e instanceof HttpExceptionInterface && $e->getStatusCode() < 500) {
                return;
            }

            Log::error('Unhandled application exception', [
                'type' => $e::class,
                'message' => $e->getMessage(),
            ]);
        });

        $exceptions->render(function (\Throwable $e, Request $request) {
            if ($request->expectsJson()) {
                if ($e instanceof AuthenticationException) {
                    return response()->json(['message' => 'Authentication required.'], 401);
                }
                if ($e instanceof AuthorizationException) {
                    return response()->json(['message' => 'You are not authorized to perform this action.'], 403);
                }
                if ($e instanceof ThrottleRequestsException) {
                    return response()->json(['message' => 'Too many requests. Please try again shortly.'], 429);
                }
                if ($e instanceof NotFoundHttpException) {
                    return response()->json(['message' => 'Resource not found.'], 404);
                }
                if ($e instanceof HttpExceptionInterface) {
                    return response()->json(['message' => $e->getMessage() ?: 'Request failed.'], $e->getStatusCode());
                }

                return response()->json(['message' => 'Unexpected server error.'], 500);
            }

            if ($e instanceof AuthenticationException) {
                return redirect()->guest(route('login'))->withErrors([
                    'auth' => 'Please sign in to continue.',
                ]);
            }

            return null;
        });
    })->create();
