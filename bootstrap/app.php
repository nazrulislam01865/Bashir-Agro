<?php

use App\Http\Middleware\EnforceAdminIdleTimeout;
use App\Http\Middleware\EnsureUserIsAdmin;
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
        $middleware->redirectGuestsTo(fn (Request $request) => route('login'));
        $middleware->redirectUsersTo(fn (Request $request) => route('admin.dashboard'));

        // This endpoint is invoked automatically when the browser's idle timer
        // expires. SameSite cookies still protect it from cross-site form posts,
        // while excluding CSRF prevents an already-expired session token from
        // blocking the logout and red timeout message.
        $middleware->validateCsrfTokens(except: [
            'admin/session-expired',
        ]);

        $middleware->alias([
            'admin' => EnsureUserIsAdmin::class,
            'admin.idle' => EnforceAdminIdleTimeout::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*'),
        );
    })->create();
