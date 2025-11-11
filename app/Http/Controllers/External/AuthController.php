<?php

namespace App\Http\Controllers\External;

use App\Http\Controllers\Controller;
use App\Models\ExternalPartner;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class AuthController extends Controller
{
    /**
     * Show login form
     */
    public function showLoginForm(): Response
    {
        return Inertia::render('External/Auth/Login');
    }

    /**
     * Handle login request
     */
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
            'remember' => 'nullable|boolean',
        ]);

        // Vérifier si le partenaire existe
        $partner = ExternalPartner::where('email', $credentials['email'])->first();

        if (! $partner) {
            throw ValidationException::withMessages([
                'email' => 'Aucun compte partenaire trouvé avec cet email.',
            ]);
        }

        // Vérifier si le partenaire est actif
        if (! $partner->isActive()) {
            throw ValidationException::withMessages([
                'email' => 'Votre compte partenaire est désactivé. Contactez l\'administration.',
            ]);
        }

        // Tenter l'authentification
        if (Auth::guard('partner')->attempt(
            ['email' => $credentials['email'], 'password' => $credentials['password']],
            $credentials['remember'] ?? false
        )) {
            $request->session()->regenerate();

            // Enregistrer la dernière connexion
            $partner->update([
                'last_login_at' => now(),
                'last_login_ip' => $request->ip(),
            ]);

            return redirect()->intended(route('partner.dashboard'));
        }

        throw ValidationException::withMessages([
            'email' => 'Les identifiants fournis sont incorrects.',
        ]);
    }

    /**
     * Handle logout request
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::guard('partner')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('partner.login')
            ->with('success', 'Vous avez été déconnecté avec succès.');
    }
}
