<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  ...$roles  - One or more role names to check
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (! Auth::check()) {
            return redirect()->route('login')->with('error', 'Vous devez être connecté pour accéder à cette page.');
        }

        $user = Auth::user();

        // Admins bypass all role checks
        try {
            if ($user->is_admin) {
                return $next($request);
            }
        } catch (\Illuminate\Database\Eloquent\MissingAttributeException $e) {
            // is_admin column doesn't exist, check roles instead
            if ($user->hasRole('admin')) {
                return $next($request);
            }
        }

        // Check if user has any of the required roles
        if (! $user->hasAnyRole($roles)) {
            // Return appropriate response based on request type
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Accès refusé. Vous n\'avez pas le rôle requis.',
                ], 403);
            }

            abort(403, 'Accès refusé. Vous n\'avez pas le rôle requis.');
        }

        return $next($request);
    }
}
