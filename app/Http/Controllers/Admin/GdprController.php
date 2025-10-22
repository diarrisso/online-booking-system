<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use App\Models\User;
use App\Services\PdfGeneratorService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use ZipArchive;

class GdprController extends Controller
{
    public function __construct(
        protected PdfGeneratorService $pdfGenerator
    ) {}

    /**
     * Display GDPR management page
     */
    public function index()
    {
        return Inertia::render('Admin/Gdpr/Index');
    }

    /**
     * Export all personal data for a patient (GDPR Article 20)
     */
    public function exportData(Request $request, Patient $patient)
    {
        $validated = $request->validate([
            'format' => 'required|in:json,pdf,zip',
        ]);

        // Collecter toutes les données personnelles
        $data = $this->collectPatientData($patient);

        switch ($validated['format']) {
            case 'json':
                return $this->exportAsJson($patient, $data);
            case 'pdf':
                return $this->exportAsPdf($patient, $data);
            case 'zip':
                return $this->exportAsZip($patient, $data);
        }
    }

    /**
     * Collect all personal data for a patient
     */
    protected function collectPatientData(Patient $patient): array
    {
        $patient->load([
            'user',
            'appointments.doctor.user',
            'appointments.timeSlot',
            'appointments.appointmentType',
            'medicalRecords.doctor.user',
            'prescriptions.doctor.user',
            'certificates.doctor.user',
            'invoices.doctor.user',
            'invoices.payments',
            'documents',
            'consents',
        ]);

        return [
            'personal_information' => [
                'id' => $patient->id,
                'name' => $patient->user->name,
                'email' => $patient->user->email,
                'phone' => $patient->phone,
                'date_of_birth' => $patient->date_of_birth?->format('Y-m-d'),
                'gender' => $patient->gender,
                'address' => $patient->address,
                'city' => $patient->city,
                'postal_code' => $patient->postal_code,
                'country' => $patient->country,
                'social_security_number' => $patient->social_security_number,
                'emergency_contact_name' => $patient->emergency_contact_name,
                'emergency_contact_phone' => $patient->emergency_contact_phone,
                'blood_type' => $patient->blood_type,
                'allergies' => $patient->allergies,
                'medical_history' => $patient->medical_history,
                'current_medications' => $patient->current_medications,
                'notes' => $patient->notes,
                'created_at' => $patient->created_at?->format('Y-m-d H:i:s'),
                'updated_at' => $patient->updated_at?->format('Y-m-d H:i:s'),
            ],
            'appointments' => $patient->appointments->map(fn ($apt) => [
                'id' => $apt->id,
                'date' => $apt->appointment_date?->format('Y-m-d'),
                'time' => $apt->timeSlot?->start_time,
                'doctor' => $apt->doctor?->user->name,
                'type' => $apt->appointmentType?->name,
                'status' => $apt->status,
                'reason' => $apt->reason,
                'notes' => $apt->notes,
                'created_at' => $apt->created_at?->format('Y-m-d H:i:s'),
            ])->toArray(),
            'medical_records' => $patient->medicalRecords->map(fn ($record) => [
                'id' => $record->id,
                'date' => $record->record_date?->format('Y-m-d'),
                'doctor' => $record->doctor?->user->name,
                'diagnosis' => $record->diagnosis,
                'symptoms' => $record->symptoms,
                'treatment' => $record->treatment,
                'notes' => $record->notes,
                'vital_signs' => $record->vital_signs,
                'created_at' => $record->created_at?->format('Y-m-d H:i:s'),
            ])->toArray(),
            'prescriptions' => $patient->prescriptions->map(fn ($presc) => [
                'id' => $presc->id,
                'date' => $presc->prescription_date?->format('Y-m-d'),
                'doctor' => $presc->doctor?->user->name,
                'medications' => $presc->medications,
                'instructions' => $presc->instructions,
                'duration_days' => $presc->duration_days,
                'created_at' => $presc->created_at?->format('Y-m-d H:i:s'),
            ])->toArray(),
            'certificates' => $patient->certificates->map(fn ($cert) => [
                'id' => $cert->id,
                'type' => $cert->certificate_type,
                'issue_date' => $cert->issue_date?->format('Y-m-d'),
                'doctor' => $cert->doctor?->user->name,
                'diagnosis' => $cert->diagnosis,
                'recommendations' => $cert->recommendations,
                'created_at' => $cert->created_at?->format('Y-m-d H:i:s'),
            ])->toArray(),
            'invoices' => $patient->invoices->map(fn ($invoice) => [
                'id' => $invoice->id,
                'number' => $invoice->invoice_number,
                'date' => $invoice->issue_date?->format('Y-m-d'),
                'total' => (float) $invoice->total,
                'paid_amount' => (float) $invoice->paid_amount,
                'balance' => (float) $invoice->balance,
                'status' => $invoice->payment_status,
                'created_at' => $invoice->created_at?->format('Y-m-d H:i:s'),
            ])->toArray(),
            'documents' => $patient->documents->map(fn ($doc) => [
                'id' => $doc->id,
                'title' => $doc->title,
                'category' => $doc->category,
                'upload_date' => $doc->upload_date?->format('Y-m-d'),
                'file_size' => $doc->file_size,
                'created_at' => $doc->created_at?->format('Y-m-d H:i:s'),
            ])->toArray(),
            'consents' => $patient->consents->map(fn ($consent) => [
                'id' => $consent->id,
                'type' => $consent->consent_type,
                'granted' => $consent->consent_given,
                'granted_at' => $consent->consent_date?->format('Y-m-d H:i:s'),
                'expires_at' => $consent->expiry_date?->format('Y-m-d'),
            ])->toArray(),
            'export_metadata' => [
                'export_date' => now()->format('Y-m-d H:i:s'),
                'export_requested_by' => auth()->user()->name,
                'gdpr_article' => 'Article 20 - Right to data portability',
            ],
        ];
    }

    /**
     * Export data as JSON
     */
    protected function exportAsJson(Patient $patient, array $data)
    {
        $filename = "patient_{$patient->id}_data_export_".now()->format('Y-m-d').'.json';

        return response()->json($data)
            ->header('Content-Type', 'application/json')
            ->header('Content-Disposition', "attachment; filename=\"{$filename}\"");
    }

    /**
     * Export data as PDF
     */
    protected function exportAsPdf(Patient $patient, array $data)
    {
        $pdf = $this->pdfGenerator->generateGdprExportPdf($patient, $data);

        $filename = "patient_{$patient->id}_data_export_".now()->format('Y-m-d').'.pdf';

        return response($pdf, 200)
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', "attachment; filename=\"{$filename}\"");
    }

    /**
     * Export data as ZIP (JSON + all documents)
     */
    protected function exportAsZip(Patient $patient, array $data)
    {
        $zipFilename = "patient_{$patient->id}_complete_export_".now()->format('Y-m-d').'.zip';
        $zipPath = storage_path("app/temp/{$zipFilename}");

        // Ensure temp directory exists
        if (! file_exists(storage_path('app/temp'))) {
            mkdir(storage_path('app/temp'), 0755, true);
        }

        $zip = new ZipArchive;
        if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            return response()->json(['error' => 'Could not create ZIP file'], 500);
        }

        // Add JSON data
        $zip->addFromString('data_export.json', json_encode($data, JSON_PRETTY_PRINT));

        // Add all patient documents
        foreach ($patient->documents as $document) {
            if (Storage::exists($document->file_path)) {
                $fileContent = Storage::get($document->file_path);
                $zip->addFromString("documents/{$document->title}", $fileContent);
            }
        }

        $zip->close();

        return response()->download($zipPath, $zipFilename)->deleteFileAfterSend(true);
    }

    /**
     * Delete patient account and all associated data (Right to be forgotten - GDPR Article 17)
     */
    public function deleteAccount(Request $request, Patient $patient)
    {
        $validated = $request->validate([
            'confirmation' => 'required|string|in:DELETE',
            'reason' => 'nullable|string|max:500',
        ]);

        try {
            DB::beginTransaction();

            // Log the deletion request
            activity()
                ->causedBy(auth()->user())
                ->performedOn($patient)
                ->withProperties([
                    'patient_id' => $patient->id,
                    'patient_name' => $patient->user->name,
                    'patient_email' => $patient->user->email,
                    'reason' => $validated['reason'] ?? 'No reason provided',
                    'deleted_by' => auth()->user()->name,
                    'gdpr_article' => 'Article 17 - Right to be forgotten',
                ])
                ->log('GDPR: Patient account deletion requested');

            // Delete all associated documents from storage
            foreach ($patient->documents as $document) {
                if (Storage::exists($document->file_path)) {
                    Storage::delete($document->file_path);
                }
            }

            // Delete user account (will cascade delete patient and all related data)
            $user = $patient->user;
            $userId = $user->id;
            $userName = $user->name;

            $user->delete();

            DB::commit();

            return redirect()
                ->route('admin.patients.index')
                ->with('success', "Compte patient {$userName} supprimé définitivement (RGPD Art. 17)");

        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()
                ->back()
                ->with('error', 'Erreur lors de la suppression : '.$e->getMessage());
        }
    }

    /**
     * Show data processing registry
     */
    public function processingRegistry()
    {
        $registry = [
            [
                'id' => 1,
                'processing_name' => 'Gestion des rendez-vous médicaux',
                'purpose' => 'Planification et suivi des consultations médicales',
                'legal_basis' => 'Exécution d\'un contrat (Art. 6.1.b RGPD)',
                'data_categories' => ['Identité', 'Coordonnées', 'Données de santé'],
                'recipients' => ['Médecins', 'Secrétaires médicales'],
                'retention_period' => '20 ans après dernière consultation',
                'security_measures' => ['Chiffrement des données', 'Authentification 2FA', 'Logs d\'accès'],
            ],
            [
                'id' => 2,
                'processing_name' => 'Dossier médical électronique',
                'purpose' => 'Conservation et suivi du dossier médical du patient',
                'legal_basis' => 'Intérêt légitime et obligation légale (Art. 6.1.f et 6.1.c RGPD)',
                'data_categories' => ['Identité', 'Données de santé', 'Diagnostics', 'Traitements'],
                'recipients' => ['Médecins traitants', 'Personnel soignant autorisé'],
                'retention_period' => '20 ans minimum selon CSP',
                'security_measures' => ['Chiffrement AES-256', 'Traçabilité des accès', 'Backups chiffrés'],
            ],
            [
                'id' => 3,
                'processing_name' => 'Facturation et comptabilité',
                'purpose' => 'Gestion de la facturation et des paiements',
                'legal_basis' => 'Obligation légale et contractuelle (Art. 6.1.c et 6.1.b RGPD)',
                'data_categories' => ['Identité', 'Coordonnées', 'Données bancaires', 'Numéro sécurité sociale'],
                'recipients' => ['Service comptabilité', 'Organismes d\'assurance'],
                'retention_period' => '10 ans (obligations comptables)',
                'security_measures' => ['Tokenisation paiements', 'Chiffrement SSL/TLS', 'Accès restreints'],
            ],
            [
                'id' => 4,
                'processing_name' => 'Notifications et rappels',
                'purpose' => 'Envoi de rappels de rendez-vous et notifications importantes',
                'legal_basis' => 'Consentement (Art. 6.1.a RGPD)',
                'data_categories' => ['Identité', 'Coordonnées (email, téléphone)', 'Rendez-vous'],
                'recipients' => ['Prestataire SMS/Email'],
                'retention_period' => 'Jusqu\'à retrait du consentement',
                'security_measures' => ['Opt-in explicite', 'Possibilité de désabonnement', 'Données minimales'],
            ],
            [
                'id' => 5,
                'processing_name' => 'Gestion des consentements',
                'purpose' => 'Traçabilité et gestion des consentements patients',
                'legal_basis' => 'Obligation légale (Art. 6.1.c RGPD)',
                'data_categories' => ['Identité', 'Consentements', 'Dates et versions'],
                'recipients' => ['Personnel administratif', 'DPO'],
                'retention_period' => '3 ans après retrait du consentement',
                'security_measures' => ['Horodatage', 'Archivage sécurisé', 'Audit trail'],
            ],
        ];

        return Inertia::render('Admin/Gdpr/ProcessingRegistry', [
            'registry' => $registry,
        ]);
    }

    /**
     * Show privacy policy
     */
    public function privacyPolicy()
    {
        $policy = [
            'last_updated' => '2025-10-15',
            'version' => '1.0',
            'sections' => [
                [
                    'title' => '1. Responsable du traitement',
                    'content' => 'Cabinet Médical XYZ, situé au [Adresse], est responsable du traitement de vos données personnelles.',
                ],
                [
                    'title' => '2. Données collectées',
                    'content' => 'Nous collectons les données suivantes : identité, coordonnées, données de santé, informations de facturation. Ces données sont nécessaires pour la prise en charge médicale et la gestion administrative.',
                ],
                [
                    'title' => '3. Finalités du traitement',
                    'content' => 'Vos données sont utilisées pour : la gestion des rendez-vous, le suivi médical, la facturation, les rappels de rendez-vous (avec votre consentement).',
                ],
                [
                    'title' => '4. Base légale',
                    'content' => 'Le traitement de vos données repose sur : l\'exécution du contrat médical, votre consentement explicite, nos obligations légales, notre intérêt légitime.',
                ],
                [
                    'title' => '5. Destinataires des données',
                    'content' => 'Vos données peuvent être partagées avec : les professionnels de santé vous prenant en charge, les organismes d\'assurance maladie, nos prestataires techniques (hébergement sécurisé).',
                ],
                [
                    'title' => '6. Durée de conservation',
                    'content' => 'Vos données médicales sont conservées 20 ans minimum conformément au Code de la Santé Publique. Les données comptables sont conservées 10 ans.',
                ],
                [
                    'title' => '7. Vos droits',
                    'content' => 'Vous disposez d\'un droit d\'accès, de rectification, d\'effacement (droit à l\'oubli), de limitation, d\'opposition, de portabilité de vos données. Vous pouvez retirer votre consentement à tout moment.',
                ],
                [
                    'title' => '8. Sécurité',
                    'content' => 'Nous mettons en œuvre des mesures techniques et organisationnelles pour protéger vos données : chiffrement, authentification forte, traçabilité des accès, sauvegardes sécurisées.',
                ],
                [
                    'title' => '9. Réclamation',
                    'content' => 'En cas de difficulté, vous pouvez contacter notre DPO à [email]. Vous avez également le droit de déposer une réclamation auprès de la CNIL (www.cnil.fr).',
                ],
            ],
        ];

        return Inertia::render('Admin/Gdpr/PrivacyPolicy', [
            'policy' => $policy,
        ]);
    }
}
