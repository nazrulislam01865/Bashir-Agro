<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Symfony\Component\HttpFoundation\Response;

class EnforceAdminIdleTimeout
{
    public const SESSION_KEY = 'admin_last_activity_at';

    public const COOKIE_NAME = 'bashir_admin_last_activity';

    public function handle(Request $request, Closure $next): Response
    {
        $timeoutMinutes = max(1, (int) config('admin.session_timeout_minutes', 30));
        $timeoutSeconds = $timeoutMinutes * 60;
        $lastActivity = (int) $request->session()->get(
            self::SESSION_KEY,
            (int) $request->cookie(self::COOKIE_NAME, 0),
        );
        $now = now()->timestamp;

        // A remembered login may restore authentication after the normal
        // session cookie is gone. The encrypted activity cookie lets us keep
        // that login only when it is still inside the same 30-minute window.
        if (($lastActivity > 0 && ($now - $lastActivity) >= $timeoutSeconds)
            || (Auth::viaRemember() && $lastActivity === 0)) {
            return $this->expireSession($request);
        }

        $request->session()->put(self::SESSION_KEY, $now);
        $response = $next($request);

        // Keep the encrypted timestamp longer than the authenticated session.
        // That allows the login page to explain that an abandoned session
        // expired, even when Laravel's normal session record has been removed.
        $activityCookieMinutes = max(7 * 24 * 60, $timeoutMinutes + 5);
        $secureCookie = config('session.secure');

        $response->headers->setCookie(cookie(
            self::COOKIE_NAME,
            (string) $now,
            $activityCookieMinutes,
            config('session.path', '/'),
            config('session.domain'),
            is_bool($secureCookie) ? $secureCookie : $request->isSecure(),
            true,
            false,
            config('session.same_site', 'lax'),
        ));

        return $response;
    }

    private function expireSession(Request $request): JsonResponse|RedirectResponse
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        Cookie::queue(Cookie::forget(self::COOKIE_NAME, config('session.path', '/'), config('session.domain')));

        $message = sprintf(
            'Your session expired after %d minutes of inactivity. Please sign in again.',
            max(1, (int) config('admin.session_timeout_minutes', 30)),
        );

        if ($request->expectsJson()) {
            return response()->json([
                'message' => $message,
                'redirect' => route('login', ['timeout' => 1]),
            ], 401);
        }

        return redirect()->route('login')->with('error', $message);
    }
}
