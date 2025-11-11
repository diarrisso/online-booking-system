<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Laravel\Sanctum\PersonalAccessToken;

class ApiKeyManagementController extends Controller
{
    /**
     * Display API keys management page
     */
    public function index(): Response
    {
        $tokens = PersonalAccessToken::with('tokenable')
            ->latest()
            ->get()
            ->map(fn ($token) => [
                'id' => $token->id,
                'name' => $token->name,
                'abilities' => $token->abilities,
                'tokenable_type' => class_basename($token->tokenable_type),
                'tokenable_id' => $token->tokenable_id,
                'tokenable_name' => $token->tokenable?->name ?? $token->tokenable?->first_name.' '.$token->tokenable?->last_name,
                'last_used_at' => $token->last_used_at?->diffForHumans(),
                'created_at' => $token->created_at->format('Y-m-d H:i:s'),
                'expires_at' => $token->expires_at?->format('Y-m-d H:i:s'),
            ]);

        $users = User::select('id', 'name', 'email')
            ->orderBy('name')
            ->get();

        return Inertia::render('Admin/ApiKeys/Index', [
            'tokens' => $tokens,
            'users' => $users,
            'availableScopes' => $this->getAvailableScopes(),
        ]);
    }

    /**
     * Generate a new API key
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'user_id' => 'required|exists:users,id',
            'abilities' => 'required|array|min:1',
            'abilities.*' => 'string|in:'.implode(',', array_keys($this->getAvailableScopes())),
            'expires_at' => 'nullable|date|after:today',
        ]);

        $user = User::findOrFail($validated['user_id']);

        $token = $user->createToken(
            $validated['name'],
            $validated['abilities'],
            $validated['expires_at'] ? now()->parse($validated['expires_at']) : null
        );

        return back()->with('toast', [
            'type' => 'success',
            'message' => 'Clé API créée avec succès',
            'api_token' => $token->plainTextToken,
        ]);
    }

    /**
     * Revoke an API key
     */
    public function destroy(string $id)
    {
        $token = PersonalAccessToken::findOrFail($id);

        $token->delete();

        return back()->with('toast', [
            'type' => 'success',
            'message' => 'Clé API révoquée avec succès',
        ]);
    }

    /**
     * Revoke all API keys for a user
     */
    public function revokeAll(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
        ]);

        $user = User::findOrFail($validated['user_id']);
        $user->tokens()->delete();

        return back()->with('toast', [
            'type' => 'success',
            'message' => 'Toutes les clés API de l\'utilisateur ont été révoquées',
        ]);
    }

    /**
     * Get statistics about API usage
     */
    public function statistics()
    {
        $totalTokens = PersonalAccessToken::count();
        $activeTokens = PersonalAccessToken::whereNull('expires_at')
            ->orWhere('expires_at', '>', now())
            ->count();
        $expiredTokens = PersonalAccessToken::where('expires_at', '<=', now())->count();
        $recentlyUsed = PersonalAccessToken::whereNotNull('last_used_at')
            ->where('last_used_at', '>', now()->subDay())
            ->count();

        return response()->json([
            'total_tokens' => $totalTokens,
            'active_tokens' => $activeTokens,
            'expired_tokens' => $expiredTokens,
            'recently_used' => $recentlyUsed,
        ]);
    }

    /**
     * Clean up expired tokens
     */
    public function cleanupExpired()
    {
        $deleted = PersonalAccessToken::where('expires_at', '<=', now())->delete();

        return back()->with('toast', [
            'type' => 'success',
            'message' => "{$deleted} clé(s) API expirée(s) supprimée(s)",
        ]);
    }

    /**
     * Available API scopes/permissions
     */
    private function getAvailableScopes(): array
    {
        return [
            // Patient operations
            'patient:read' => 'Lire les informations des patients',
            'patient:write' => 'Créer et modifier des patients',
            'patient:delete' => 'Supprimer des patients',

            // Appointment operations
            'appointment:read' => 'Lire les rendez-vous',
            'appointment:write' => 'Créer et modifier des rendez-vous',
            'appointment:delete' => 'Supprimer des rendez-vous',

            // Medical records
            'medical-record:read' => 'Lire les dossiers médicaux',
            'medical-record:write' => 'Créer et modifier les dossiers médicaux',

            // Invoices
            'invoice:read' => 'Lire les factures',
            'invoice:write' => 'Créer et modifier les factures',

            // Documents
            'document:read' => 'Lire les documents',
            'document:write' => 'Uploader des documents',
            'document:delete' => 'Supprimer des documents',

            // Reports
            'report:generate' => 'Générer des rapports',

            // Admin operations
            'admin:read' => 'Accès lecture admin',
            'admin:write' => 'Accès écriture admin',

            // Full access
            '*' => 'Accès complet (toutes les permissions)',
        ];
    }
}
