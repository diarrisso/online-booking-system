<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckPartnerAuth
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Vérifier si le partenaire est authentifié
        if (! Auth::guard('partner')->check()) {
            return redirect()->route('partner.login')
                ->with('error', 'Veuillez vous connecter pour accéder à cette page.');
        }

        // Vérifier si le partenaire est actif
        $partner = Auth::guard('partner')->user();

        if (! $partner->isActive()) {
            Auth::guard('partner')->logout();

            return redirect()->route('partner.login')
                ->with('error', 'Votre compte partenaire a été désactivé. Contactez l\'administration.');
        }

        return $next($request);
    }
}
