<?php

namespace App\Http\Middleware;

use App\Models\Admin;
use Closure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

/**
 * Runs after `auth:admin` on every admin page (social-cart-app pattern): an
 * inactive account, an idle session and a session older than the maximum age
 * are all signed out. What each role may open is decided by the `permission:`
 * check on every route.
 */
class AdminMiddleware
{
    /** Signed out after 30 minutes without activity. */
    public const IDLE_TIMEOUT_SECONDS = 30 * 60;

    /** No admin session lives longer than 12 hours, active or not. */
    public const MAX_SESSION_SECONDS = 12 * 60 * 60;

    public function handle(Request $request, Closure $next): Response
    {
        $admin = Auth::guard('admin')->user();

        if (! $admin instanceof Admin) {
            return redirect()->route('admin.login');
        }

        if (! $admin->isActive()) {
            return $this->signOut($request, $admin, 'inactive', __('Your account is not active.'));
        }

        $now = now()->getTimestamp();
        $lastActivity = (int) $request->session()->get('last_activity', $now);
        $loginAt = (int) $request->session()->get('admin_login_at', $now);

        if ($now - $lastActivity > self::IDLE_TIMEOUT_SECONDS) {
            return $this->signOut($request, $admin, 'idle timeout', __('Your session expired after a period of inactivity. Please sign in again.'));
        }

        if ($now - $loginAt > self::MAX_SESSION_SECONDS) {
            return $this->signOut($request, $admin, 'maximum session age', __('Your session has ended. Please sign in again.'));
        }

        $request->session()->put('last_activity', $now);
        $request->session()->put('admin_login_at', $loginAt);

        return $next($request);
    }

    private function signOut(Request $request, Admin $admin, string $reason, string $message): Response|RedirectResponse
    {
        Log::info('Admin signed out by the admin middleware', [
            'admin_id' => $admin->getKey(),
            'reason' => $reason,
            'ip' => $request->ip(),
        ]);

        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        if ($request->expectsJson()) {
            return response()->json(['status' => false, 'message' => $message], 401);
        }

        return redirect()->route('admin.login')->withErrors(['email' => $message]);
    }
}
