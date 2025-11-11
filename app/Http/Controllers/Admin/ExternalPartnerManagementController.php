<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ExternalPartner;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class ExternalPartnerManagementController extends Controller
{
    /**
     * Display a listing of partners
     */
    public function index(Request $request): Response
    {
        $query = ExternalPartner::query();

        // Filtres
        if ($request->type) {
            $query->where('type', $request->type);
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%'.$request->search.'%')
                    ->orWhere('company_name', 'like', '%'.$request->search.'%')
                    ->orWhere('email', 'like', '%'.$request->search.'%');
            });
        }

        $partners = $query->orderBy('created_at', 'desc')
            ->paginate(20)
            ->withQueryString();

        return Inertia::render('Admin/Partners/Index', [
            'partners' => $partners,
            'filters' => $request->only(['type', 'status', 'search']),
        ]);
    }

    /**
     * Show the form for creating a new partner
     */
    public function create(): Response
    {
        return Inertia::render('Admin/Partners/Create');
    }

    /**
     * Store a newly created partner
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:laboratory,pharmacy,imaging_center,supplier,other',
            'company_name' => 'required|string|max:255',
            'siret' => 'required|string|max:14|unique:external_partners,siret',
            'contact_name' => 'required|string|max:255',
            'contact_email' => 'required|email|max:255',
            'contact_phone' => 'required|string|max:20',
            'email' => 'required|email|max:255|unique:external_partners,email',
            'password' => 'nullable|string|min:8',
            'address' => 'required|string',
            'city' => 'required|string|max:255',
            'postal_code' => 'required|string|max:10',
            'country' => 'required|string|max:255',
            'website' => 'nullable|url|max:255',
        ]);

        // Utiliser le mot de passe fourni ou en générer un automatiquement
        $temporaryPassword = $validated['password'] ?? Str::random(12);
        $displayPassword = $validated['password'] ? null : $temporaryPassword;

        $partner = ExternalPartner::create([
            ...$validated,
            'password' => Hash::make($temporaryPassword),
            'status' => 'active',
        ]);

        // TODO: Envoyer email avec identifiants de connexion
        // Mail::to($partner->email)->send(new PartnerAccountCreated($partner, $temporaryPassword));

        $message = $displayPassword
            ? "Partenaire créé avec succès. Mot de passe temporaire: {$displayPassword}"
            : 'Partenaire créé avec succès. Le mot de passe défini a été enregistré.';

        return redirect()->route('admin.partners.index')->with('success', $message);
    }

    /**
     * Display the specified partner
     */
    public function show(ExternalPartner $partner): Response
    {
        $partner->load('laboratoryResults');

        $stats = [
            'total_results' => $partner->laboratoryResults()->count(),
            'results_this_month' => $partner->laboratoryResults()
                ->whereMonth('created_at', now()->month)
                ->count(),
            'last_login' => $partner->last_login_at?->diffForHumans(),
        ];

        return Inertia::render('Admin/Partners/Show', [
            'partner' => $partner,
            'stats' => $stats,
        ]);
    }

    /**
     * Show the form for editing the partner
     */
    public function edit(ExternalPartner $partner): Response
    {
        return Inertia::render('Admin/Partners/Edit', [
            'partner' => $partner,
        ]);
    }

    /**
     * Update the specified partner
     */
    public function update(Request $request, ExternalPartner $partner): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:laboratory,pharmacy,imaging_center,supplier,other',
            'company_name' => 'required|string|max:255',
            'siret' => ['required', 'string', 'max:14', Rule::unique('external_partners')->ignore($partner->id)],
            'contact_name' => 'required|string|max:255',
            'contact_email' => 'required|email|max:255',
            'contact_phone' => 'required|string|max:20',
            'email' => ['required', 'email', 'max:255', Rule::unique('external_partners')->ignore($partner->id)],
            'address' => 'required|string',
            'city' => 'required|string|max:255',
            'postal_code' => 'required|string|max:10',
            'country' => 'required|string|max:255',
            'website' => 'nullable|url|max:255',
        ]);

        $partner->update($validated);

        return redirect()->route('admin.partners.index')
            ->with('success', 'Partenaire mis à jour avec succès.');
    }

    /**
     * Reset partner password
     */
    public function resetPassword(ExternalPartner $partner): RedirectResponse
    {
        $newPassword = Str::random(12);

        $partner->update([
            'password' => Hash::make($newPassword),
        ]);

        // TODO: Envoyer email avec nouveau mot de passe
        // Mail::to($partner->email)->send(new PartnerPasswordReset($partner, $newPassword));

        return back()->with('success', "Mot de passe réinitialisé: {$newPassword}");
    }

    /**
     * Toggle partner status
     */
    public function toggleStatus(ExternalPartner $partner): RedirectResponse
    {
        if ($partner->isActive()) {
            $partner->suspend();
            $message = 'Partenaire suspendu.';
        } else {
            $partner->activate();
            $message = 'Partenaire activé.';
        }

        return back()->with('success', $message);
    }

    /**
     * Remove the specified partner
     */
    public function destroy(ExternalPartner $partner): RedirectResponse
    {
        $partner->delete();

        return redirect()->route('admin.partners.index')
            ->with('success', 'Partenaire supprimé avec succès.');
    }
}
