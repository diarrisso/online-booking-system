<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Auto-Login Development Middleware
 *
 * This middleware automatically authenticates users as admin in local development
 * environment to speed up testing workflow.
 *
 * SECURITY:
 * - Only active when APP_ENV=local (checked at line 21)
 * - Automatically disabled in production (APP_ENV=production)
 * - Skips if user already authenticated
 *
 * PRODUCTION DEPLOYMENT:
 * This middleware is safe to deploy to production because:
 * 1. It checks app()->environment('local') - won't run in production
 * 2. Even if accidentally enabled, it requires APP_ENV=local
 * 3. Logs all auto-login attempts for audit trail
 *
 * To completely remove for production (optional):
 * 1. Remove from bootstrap/app.php web middleware stack (line 60)
 * 2. Remove 'dev.autologin' alias (line 52)
 * 3. Optionally delete this file
 *
 * @author Medical Cabinet System
 *
 * @version 1.0.0
 */
class AutoLoginDevelopment
{
    /**
     * Handle an incoming request.
     *
     * Auto-login as admin in development mode for web and mobile testing
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Only work in local/development environment
        if (! app()->environment('local')) {
            return $next($request);
        }

        // Skip if already authenticated
        if (Auth::check()) {
            return $next($request);
        }

        // Auto-login as admin user
        $adminUser = User::whereHas('roles', function ($query) {
            $query->where('name', 'admin');
        })->first();

        if ($adminUser) {
            Auth::login($adminUser);
            logger()->info('Auto-login development: Logged in as admin', [
                'user_id' => $adminUser->id,
                'email' => $adminUser->email,
                'ip' => $request->ip(),
                'route' => $request->path(),
            ]);
        }

        return $next($request);
    }
}
