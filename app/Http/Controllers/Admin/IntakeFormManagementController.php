<?php

namespace App\Http\Controllers\Admin;

use App\Enums\IntakeFormStatus;
use App\Http\Controllers\Concerns\HasQueryFiltering;
use App\Http\Controllers\Controller;
use App\Models\MedicalIntakeForm;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;
use Spatie\QueryBuilder\AllowedFilter;

/**
 * Contrôleur pour la gestion des formulaires d'admission par la secrétaire/admin
 * Permet de voir, approuver, rejeter et créer des comptes patients
 */
class IntakeFormManagementController extends Controller
{
    use HasQueryFiltering;

    /**
     * Liste de tous les formulaires reçus
     */
    public function index(Request $request): Response
    {
        $forms = $this->buildFilteredQuery(
            modelClass: MedicalIntakeForm::class,
            allowedFilters: [
                AllowedFilter::scope('search'),
                AllowedFilter::scope('status', 'byStatus'),
                AllowedFilter::exact('is_completed'),
                AllowedFilter::scope('awaiting_review', 'awaitingReview'),
                AllowedFilter::scope('pending'),
                AllowedFilter::scope('approved'),
                AllowedFilter::scope('rejected'),
                AllowedFilter::scope('reviewed'),
                AllowedFilter::scope('completed'),
                AllowedFilter::scope('today'),
                AllowedFilter::scope('this_week', 'thisWeek'),
                AllowedFilter::scope('this_month', 'thisMonth'),
                AllowedFilter::scope('linked_to_patient', 'linkedToPatient'),
            ],
            allowedSorts: ['first_name', 'last_name', 'created_at', 'reviewed_at'],
            with: ['patient', 'reviewer'],
            defaultSort: '-created_at',
            perPage: 20
        );

        return Inertia::render('Admin/IntakeForms/Index', [
            'forms' => $forms,
            'filters' => $request->only(['search', 'status', 'is_completed', 'awaiting_review', 'show_all']),
            'stats' => [
                'pending' => MedicalIntakeForm::query()->awaitingReview()->count(),
                'total_today' => MedicalIntakeForm::query()->today()->count(),
                'approved_this_week' => MedicalIntakeForm::query()->approvedThisWeek()->count(),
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
