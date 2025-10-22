<?php

namespace App\Http\Controllers\Admin;

use App\Enums\IntakeFormStatus;
use App\Http\Controllers\Controller;
use App\Models\MedicalIntakeForm;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Contrôleur pour la gestion des formulaires d'admission par la secrétaire/admin
 * Permet de voir, approuver, rejeter et créer des comptes patients
 */
class IntakeFormManagementController extends Controller
{
    /**
     * Liste de tous les formulaires reçus
     */
    public function index(Request $request): Response
    {
        $query = MedicalIntakeForm::query()
            ->with(['patient', 'reviewer'])
            ->latest('created_at');

        // Filtres
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('is_completed')) {
            $query->where('is_completed', $request->boolean('is_completed'));
        }

        // Formulaires en attente de révision par défaut
        if (! $request->filled('status') && ! $request->filled('show_all')) {
            $query->awaitingReview();
        }

        $forms = $query->paginate(20)->withQueryString();

        return Inertia::render('Admin/IntakeForms/Index', [
            'forms' => $forms,
            'filters' => $request->only(['status', 'is_completed', 'show_all']),
            'stats' => [
                'pending' => MedicalIntakeForm::awaitingReview()->count(),
                'total_today' => MedicalIntakeForm::whereDate('created_at', today())->count(),
                'approved_this_week' => MedicalIntakeForm::where('status', IntakeFormStatus::Approved)
                    ->whereBetween('reviewed_at', [now()->startOfWeek(), now()->endOfWeek()])
                    ->count(),
            ],
        ]);
    }

    /**
     * Voir les détails d'un formulaire
     */
    public function show(MedicalIntakeForm $form): Response
    {
        $form->load(['patient', 'user', 'appointment', 'insurance', 'reviewer']);

        return Inertia::render('Admin/IntakeForms/Show', [
            'form' => $form,
        ]);
    }

    /**
     * Créer un nouveau formulaire (générer QR code)
     */
    public function create(): Response
    {
        return Inertia::render('Admin/IntakeForms/Create');
    }

    /**
     * Générer un nouveau formulaire vierge avec token
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'note' => ['nullable', 'string', 'max:500'],
        ]);

        $form = MedicalIntakeForm::create([
            'reviewer_notes' => $validated['note'] ?? null,
        ]);

        // Rediriger vers la page d'affichage du QR code
        return redirect()->route('admin.intake-forms.qr-code', $form->id)
            ->with('success', __('Formulaire créé avec succès. Présentez le QR code au patient.'));
    }

    /**
     * Afficher le QR code pour un formulaire
     */
    public function showQrCode(MedicalIntakeForm $form): Response
    {
        return Inertia::render('Admin/IntakeForms/QrCode', [
            'form' => $form,
            'publicUrl' => $form->getPublicUrl(),
        ]);
    }

    /**
     * Approuver un formulaire et créer le compte patient
     */
    public function approve(MedicalIntakeForm $form, Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'create_patient_account' => ['required', 'boolean'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $createPatient = $validated['create_patient_account'];

        $patient = $form->approve(Auth::user(), $createPatient);

        if ($validated['notes'] ?? null) {
            $form->update(['reviewer_notes' => $validated['notes']]);
        }

        $message = $createPatient && $patient
            ? __('Formulaire approuvé et compte patient créé avec succès.')
            : __('Formulaire approuvé avec succès.');

        return redirect()->route('admin.intake-forms.index')->with('success', $message);
    }

    /**
     * Rejeter un formulaire
     */
    public function reject(MedicalIntakeForm $form, Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'reason' => ['required', 'string', 'max:1000'],
        ]);

        $form->reject(Auth::user(), $validated['reason']);

        return redirect()->route('admin.intake-forms.index')
            ->with('success', __('Formulaire rejeté.'));
    }

    /**
     * Marquer un formulaire comme révisé (sans action)
     */
    public function markAsReviewed(MedicalIntakeForm $form): RedirectResponse
    {
        $form->update([
            'status' => IntakeFormStatus::Reviewed,
            'reviewed_by' => Auth::id(),
            'reviewed_at' => now(),
        ]);

        return redirect()->route('admin.intake-forms.index')
            ->with('success', __('Formulaire marqué comme révisé.'));
    }

    /**
     * Supprimer un formulaire
     */
    public function destroy(MedicalIntakeForm $form): RedirectResponse
    {
        // Vérifier qu'aucun patient n'est lié
        if ($form->patient_id) {
            return back()->with('error', __('Impossible de supprimer un formulaire lié à un patient.'));
        }

        $form->delete();

        return redirect()->route('admin.intake-forms.index')
            ->with('success', __('Formulaire supprimé avec succès.'));
    }
}
