<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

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
