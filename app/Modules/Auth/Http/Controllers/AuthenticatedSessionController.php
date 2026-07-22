<?php

namespace App\Modules\Auth\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Middleware\EnforceAdminIdleTimeout;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AuthenticatedSessionController extends Controller
{
    public function create(Request $request): Response|RedirectResponse
    {
        if ($request->boolean('timeout')) {
            $this->logoutCurrentSession($request);

            return $this->loginView(
                $request,
                $this->timeoutMessage(),
            );
        }

        if (! Auth::check() && $this->activityCookieHasExpired($request)) {
            Cookie::queue(Cookie::forget(
                EnforceAdminIdleTimeout::COOKIE_NAME,
                config('session.path', '/'),
                config('session.domain'),
            ));

            return $this->loginView(
                $request,
                $this->timeoutMessage(),
            );
        }

        if (Auth::check()) {
            if ($request->user()?->is_admin) {
                return redirect()
                    ->route('admin.dashboard')
                    ->with('status', 'You are already signed in.');
            }

            $this->logoutCurrentSession($request);

            return $this->loginView(
                $request,
                'The previous signed-in account does not have administrator access. Please sign in with an admin account.',
            );
        }

        return $this->loginView($request);
    }

    public function store(Request $request): RedirectResponse
    {
        if (Auth::check()) {
            if ($request->user()?->is_admin) {
                return redirect()
                    ->route('admin.dashboard')
                    ->with('status', 'You are already signed in.');
            }

            $this->logoutCurrentSession($request);
        }

        $validated = $request->validate([
            'login' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string', 'max:255'],
            'remember' => ['nullable', 'boolean'],
        ], [
            'login.required' => 'Enter your admin username or email address.',
            'password.required' => 'Enter your admin password.',
        ]);

        $throttleKey = Str::lower($validated['login']).'|'.$request->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            throw ValidationException::withMessages([
                'login' => "Too many login attempts. Try again in {$seconds} seconds.",
            ]);
        }

        $loginField = filter_var($validated['login'], FILTER_VALIDATE_EMAIL) ? 'email' : 'username';
        $credentials = [
            $loginField => $validated['login'],
            'password' => $validated['password'],
        ];

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            RateLimiter::hit($throttleKey, 60);
            throw ValidationException::withMessages([
                'login' => 'The provided username/email or password is incorrect.',
            ]);
        }

        $request->session()->regenerate();

        if (! $request->user()->is_admin) {
            $this->logoutCurrentSession($request);
            RateLimiter::hit($throttleKey, 60);

            throw ValidationException::withMessages([
                'login' => 'This account does not have admin access.',
            ]);
        }

        $request->session()->put(EnforceAdminIdleTimeout::SESSION_KEY, now()->timestamp);
        RateLimiter::clear($throttleKey);

        return redirect()->intended(route('admin.dashboard'));
    }

    public function heartbeat(Request $request): Response
    {
        $request->session()->put(EnforceAdminIdleTimeout::SESSION_KEY, now()->timestamp);

        return response()->noContent();
    }

    public function expired(Request $request): JsonResponse
    {
        $this->logoutCurrentSession($request);
        $request->session()->flash('error', $this->timeoutMessage());

        return response()->json([
            'redirect' => route('login'),
        ]);
    }

    public function destroy(Request $request): RedirectResponse
    {
        $this->logoutCurrentSession($request);

        return redirect()->route('login')->with('status', 'You have been signed out.');
    }

    private function loginView(Request $request, ?string $error = null): Response
    {
        return response()
            ->view('auth.login', ['loginError' => $error])
            ->withHeaders([
                'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0, private',
                'Pragma' => 'no-cache',
                'Expires' => '0',
            ]);
    }

    private function logoutCurrentSession(Request $request): void
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        Cookie::queue(Cookie::forget(
            EnforceAdminIdleTimeout::COOKIE_NAME,
            config('session.path', '/'),
            config('session.domain'),
        ));
    }


    private function activityCookieHasExpired(Request $request): bool
    {
        $lastActivity = (int) $request->cookie(EnforceAdminIdleTimeout::COOKIE_NAME, 0);
        if ($lastActivity <= 0) {
            return false;
        }

        $timeoutSeconds = max(1, (int) config('admin.session_timeout_minutes', 30)) * 60;

        return now()->timestamp - $lastActivity >= $timeoutSeconds;
    }

    private function timeoutMessage(): string
    {
        return sprintf(
            'Your session expired after %d minutes of inactivity. Please sign in again.',
            max(1, (int) config('admin.session_timeout_minutes', 30)),
        );
    }
}
