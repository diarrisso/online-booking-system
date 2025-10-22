<?php

namespace App\Http\Controllers;

use App\Http\Requests\MedicalIntakeFormRequest;
use App\Models\Insurance;
use App\Models\MedicalIntakeForm;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Contrôleur pour l'accès public au formulaire d'admission
 * Utilisé pour les nouveaux patients qui scannent le QR code au cabinet
 */
class IntakeFormController extends Controller
{
    /**
     * Afficher le formulaire via token (QR code)
     */
    public function show(string $token): Response|RedirectResponse
    {
        $form = MedicalIntakeForm::where('access_token', $token)->firstOrFail();

        // Vérifier si le token est valide
        if (! $form->isTokenValid()) {
            return redirect()->route('welcome')->with('error', __('Ce lien a expiré. Veuillez demander un nouveau formulaire à la réception.'));
        }

        // Si déjà complété, afficher message de confirmation
        if ($form->is_completed) {
            return Inertia::render('IntakeForm/Completed', [
                'form' => $form,
            ]);
        }

        // Charger les assurances disponibles
        $insurances = Insurance::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name', 'type']);

        return Inertia::render('IntakeForm/Fill', [
            'form' => $form,
            'insurances' => $insurances,
            'token' => $token,
        ]);
    }

    /**
     * Enregistrer le formulaire complété
     */
    public function store(MedicalIntakeFormRequest $request, string $token): RedirectResponse
    {
        $form = MedicalIntakeForm::where('access_token', $token)->firstOrFail();

        // Vérifier si le token est encore valide
        if (! $form->isTokenValid()) {
            return back()->with('error', __('Ce lien a expiré. Veuillez demander un nouveau formulaire.'));
        }

        // Vérifier si déjà complété
        if ($form->is_completed) {
            return back()->with('error', __('Ce formulaire a déjà été soumis.'));
        }

        // Mettre à jour le formulaire avec toutes les données
        $form->update(array_merge(
            $request->validated(),
            [
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]
        ));

        // Marquer comme complété
        $form->markAsCompleted();

        return redirect()->route('intake-form.show', $token)->with('success', __('Merci ! Votre formulaire a été envoyé. La secrétaire vous contactera prochainement.'));
    }

    /**
     * Page de succès après soumission
     */
    public function completed(string $token): Response
    {
        $form = MedicalIntakeForm::where('access_token', $token)->firstOrFail();

        return Inertia::render('IntakeForm/Completed', [
            'form' => $form->only(['id', 'first_name', 'last_name', 'created_at']),
        ]);
    }
}
