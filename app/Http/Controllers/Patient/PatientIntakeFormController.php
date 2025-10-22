<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Http\Requests\MedicalIntakeFormRequest;
use App\Models\Insurance;
use App\Models\MedicalIntakeForm;
use App\Models\Patient;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Contrôleur pour les patients connectés
 * Permet de remplir le formulaire avant leur premier rendez-vous
 */
class PatientIntakeFormController extends Controller
{
    /**
     * Afficher le formulaire d'admission pour le patient connecté
     */
    public function index(): Response
    {
        $user = Auth::user();
        $patient = Patient::where('user_id', $user->id)->firstOrFail();

        // Récupérer le dernier formulaire ou en créer un nouveau
        $form = MedicalIntakeForm::where('patient_id', $patient->id)
            ->latest()
            ->first();

        // Si aucun formulaire ou si le dernier est complété, créer un nouveau
        if (! $form || $form->is_completed) {
            $form = MedicalIntakeForm::create([
                'patient_id' => $patient->id,
                'user_id' => $user->id,
                'first_name' => $patient->first_name,
                'last_name' => $patient->last_name,
                'email' => $patient->email ?? $user->email,
                'phone' => $patient->phone,
                'date_of_birth' => $patient->date_of_birth,
                'gender' => $patient->gender,
                'address' => $patient->address,
                'city' => $patient->city,
                'postal_code' => $patient->postal_code,
                'blood_type' => $patient->blood_type,
                'allergies' => $patient->allergies,
            ]);
        }

        $insurances = Insurance::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name', 'type']);

        return Inertia::render('Patient/IntakeForm/Fill', [
            'form' => $form,
            'insurances' => $insurances,
            'patient' => $patient,
        ]);
    }

    /**
     * Enregistrer ou mettre à jour le formulaire
     */
    public function store(MedicalIntakeFormRequest $request): RedirectResponse
    {
        $user = Auth::user();
        $patient = Patient::where('user_id', $user->id)->firstOrFail();

        // Récupérer le formulaire en cours
        $form = MedicalIntakeForm::where('patient_id', $patient->id)
            ->where('is_completed', false)
            ->latest()
            ->firstOrFail();

        // Mettre à jour avec les données validées
        $form->update(array_merge(
            $request->validated(),
            [
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]
        ));

        // Marquer comme complété
        $form->markAsCompleted();

        return redirect()->route('patient.dashboard')->with('success', __('Votre formulaire médical a été enregistré avec succès.'));
    }

    /**
     * Vérifier si le patient a un formulaire complété
     */
    public function checkStatus(): \Illuminate\Http\JsonResponse
    {
        $user = Auth::user();
        $patient = Patient::where('user_id', $user->id)->first();

        if (! $patient) {
            return response()->json(['has_completed_form' => false]);
        }

        $hasCompletedForm = MedicalIntakeForm::where('patient_id', $patient->id)
            ->where('is_completed', true)
            ->exists();

        return response()->json(['has_completed_form' => $hasCompletedForm]);
    }
}
