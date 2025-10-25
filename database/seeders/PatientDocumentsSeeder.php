<?php

namespace Database\Seeders;

use App\Models\Patient;
use App\Models\PatientDocument;
use App\Models\User;
use Faker\Factory as Faker;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

/**
 * Comprehensive Patient Documents Seeder
 * Creates 50+ patient documents with various types, encryption scenarios, and realistic data
 */
class PatientDocumentsSeeder extends Seeder
{
    private $faker;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->faker = Faker::create('fr_FR');

        $this->command->info('🗂️  Starting PatientDocumentsSeeder...');

        $patients = Patient::all();
        $users = User::all();

        if ($patients->isEmpty()) {
            $this->command->warn('⚠️  No patients found. Skipping PatientDocument seeding.');

            return;
        }

        if ($users->isEmpty()) {
            $this->command->warn('⚠️  No users found. Skipping PatientDocument seeding.');

            return;
        }

        // Ensure storage directory exists
        Storage::makeDirectory('patient-documents');

        $documentCount = 0;
        $encryptedCount = 0;

        // Document types with their configurations
        $documentTypes = [
            PatientDocument::TYPE_PRESCRIPTION => [
                'titles' => [
                    'Ordonnance - Antibiotiques',
                    'Ordonnance - Traitement chronique',
                    'Ordonnance - Antidouleurs',
                    'Ordonnance - Vitamines',
                    'Ordonnance - Traitement cardiaque',
                ],
                'count' => 12,
                'encrypted_ratio' => 0.3,
                'share_ratio' => 0.9,
            ],
            PatientDocument::TYPE_LAB_RESULT => [
                'titles' => [
                    'Résultats analyses sanguines',
                    'Bilan thyroïdien',
                    'Analyses urinaires',
                    'Bilan lipidique',
                    'Glycémie à jeun',
                ],
                'count' => 10,
                'encrypted_ratio' => 0.6,
                'share_ratio' => 0.7,
            ],
            PatientDocument::TYPE_SCAN => [
                'titles' => [
                    'IRM cérébrale',
                    'Scanner thoracique',
                    'Échographie abdominale',
                    'Radiographie poumons',
                    'Scanner cardiaque',
                ],
                'count' => 8,
                'encrypted_ratio' => 0.5,
                'share_ratio' => 0.8,
            ],
            PatientDocument::TYPE_INVOICE => [
                'titles' => [
                    'Facture consultation',
                    'Facture soins dentaires',
                    'Facture chirurgie',
                    'Facture analyses',
                ],
                'count' => 8,
                'encrypted_ratio' => 0.2,
                'share_ratio' => 1.0,
            ],
            PatientDocument::TYPE_INSURANCE => [
                'titles' => [
                    'Attestation assurance maladie',
                    'Carte vitale',
                    'Certificat mutuelle',
                    'Justificatif CMU',
                ],
                'count' => 6,
                'encrypted_ratio' => 0.4,
                'share_ratio' => 0.6,
            ],
            PatientDocument::TYPE_CONSENT_FORM => [
                'titles' => [
                    'Consentement chirurgie',
                    'Consentement traitement',
                    'Consentement recherche clinique',
                    'Consentement partage données',
                ],
                'count' => 5,
                'encrypted_ratio' => 0.7,
                'share_ratio' => 0.5,
            ],
            PatientDocument::TYPE_MEDICAL_HISTORY => [
                'titles' => [
                    'Historique médical complet',
                    'Antécédents familiaux',
                    'Allergies connues',
                    'Vaccinations',
                ],
                'count' => 4,
                'encrypted_ratio' => 0.8,
                'share_ratio' => 0.4,
            ],
            PatientDocument::TYPE_OTHER => [
                'titles' => [
                    'Certificat médical sport',
                    'Arrêt de travail',
                    'Compte rendu hospitalisation',
                    'Courrier médical',
                ],
                'count' => 4,
                'encrypted_ratio' => 0.3,
                'share_ratio' => 0.7,
            ],
        ];

        // Create documents for each type
        foreach ($documentTypes as $type => $config) {
            for ($i = 0; $i < $config['count']; $i++) {
                $patient = $patients->random();
                $uploadedBy = $users->random();

                $isEncrypted = $this->faker->boolean($config['encrypted_ratio'] * 100);
                $isShared = $this->faker->boolean($config['share_ratio'] * 100);

                $title = $this->faker->randomElement($config['titles']);
                $fileName = $this->generateFileName($type, $patient->id);
                $filePath = "patient-documents/{$patient->id}/{$fileName}";

                // Create dummy file
                $this->createDummyFile($filePath, $type, $title, $isEncrypted);

                // Determine file size based on type
                $fileSize = $this->getFileSizeForType($type);

                $documentData = [
                    'patient_id' => $patient->id,
                    'uploaded_by' => $uploadedBy->id,
                    'title' => $title.' - '.$this->faker->date(),
                    'description' => $this->generateDescription($type),
                    'file_name' => $fileName,
                    'file_path' => $filePath,
                    'file_type' => $type,
                    'mime_type' => 'application/pdf',
                    'file_size' => $fileSize,
                    'document_date' => $this->faker->dateTimeBetween('-2 years', 'now'),
                    'is_shared_with_patient' => $isShared,
                    'is_encrypted' => $isEncrypted,
                ];

                // Only add encryption fields if encrypted
                if ($isEncrypted) {
                    $documentData['encrypted_at'] = $this->faker->dateTimeBetween('-1 year', 'now');
                }

                $document = PatientDocument::create($documentData);

                $documentCount++;
                if ($isEncrypted) {
                    $encryptedCount++;
                }
            }
        }

        // Add some additional documents with mixed characteristics
        $this->createSpecialDocuments($patients, $users);

        $this->command->info("✅ Created {$documentCount} patient documents");
        $this->command->info("🔒 {$encryptedCount} documents are encrypted");
        $this->command->info('📁 Documents stored in storage/patient-documents/');
    }

    /**
     * Generate a unique file name for a document
     */
    private function generateFileName(string $type, int $patientId): string
    {
        $prefix = match ($type) {
            PatientDocument::TYPE_PRESCRIPTION => 'prescription',
            PatientDocument::TYPE_LAB_RESULT => 'lab',
            PatientDocument::TYPE_SCAN => 'scan',
            PatientDocument::TYPE_INVOICE => 'invoice',
            PatientDocument::TYPE_INSURANCE => 'insurance',
            PatientDocument::TYPE_CONSENT_FORM => 'consent',
            PatientDocument::TYPE_MEDICAL_HISTORY => 'history',
            default => 'document',
        };

        return sprintf(
            '%s_%d_%s.pdf',
            $prefix,
            $patientId,
            $this->faker->unique()->uuid
        );
    }

    /**
     * Create a dummy PDF file in storage
     */
    private function createDummyFile(string $path, string $type, string $title, bool $isEncrypted): void
    {
        $content = $this->generatePdfContent($type, $title);

        if ($isEncrypted) {
            // Simulate encryption by adding a prefix to the content
            $content = "[ENCRYPTED-AES-256-CBC]\n".base64_encode($content);
        }

        Storage::put($path, $content);
    }

    /**
     * Generate dummy PDF content
     */
    private function generatePdfContent(string $type, string $title): string
    {
        return <<<PDF
%PDF-1.4
1 0 obj
<< /Type /Catalog /Pages 2 0 R >>
endobj
2 0 obj
<< /Type /Pages /Kids [3 0 R] /Count 1 >>
endobj
3 0 obj
<< /Type /Page /Parent 2 0 R /Resources 4 0 R /MediaBox [0 0 612 792] /Contents 5 0 R >>
endobj
4 0 obj
<< /Font << /F1 << /Type /Font /Subtype /Type1 /BaseFont /Helvetica >> >> >>
endobj
5 0 obj
<< /Length 200 >>
stream
BT
/F1 12 Tf
50 700 Td
({$title}) Tj
0 -20 Td
(Document Type: {$type}) Tj
0 -20 Td
(Generated: {$this->faker->date()}) Tj
0 -20 Td
(This is a dummy medical document for testing purposes.) Tj
ET
endstream
endobj
xref
0 6
0000000000 65535 f
0000000009 00000 n
0000000056 00000 n
0000000115 00000 n
0000000214 00000 n
0000000304 00000 n
trailer
<< /Size 6 /Root 1 0 R >>
startxref
556
%%EOF
PDF;
    }

    /**
     * Generate description based on document type
     */
    private function generateDescription(string $type): string
    {
        return match ($type) {
            PatientDocument::TYPE_PRESCRIPTION => 'Ordonnance médicale prescrivant les médicaments et posologie. Validité 3 mois.',
            PatientDocument::TYPE_LAB_RESULT => 'Résultats des analyses de laboratoire. Commentaire du biologiste inclus.',
            PatientDocument::TYPE_SCAN => 'Imagerie médicale. Compte rendu radiologique détaillé.',
            PatientDocument::TYPE_INVOICE => 'Facture pour les prestations médicales réalisées. À transmettre à la mutuelle.',
            PatientDocument::TYPE_INSURANCE => 'Document d\'assurance maladie. Droits et couverture.',
            PatientDocument::TYPE_CONSENT_FORM => 'Formulaire de consentement éclairé signé par le patient.',
            PatientDocument::TYPE_MEDICAL_HISTORY => 'Historique médical complet. Antécédents et traitements.',
            PatientDocument::TYPE_OTHER => $this->faker->sentence(10),
        };
    }

    /**
     * Get realistic file size based on document type
     */
    private function getFileSizeForType(string $type): int
    {
        return match ($type) {
            PatientDocument::TYPE_PRESCRIPTION => $this->faker->numberBetween(50 * 1024, 200 * 1024), // 50-200 KB
            PatientDocument::TYPE_LAB_RESULT => $this->faker->numberBetween(100 * 1024, 500 * 1024), // 100-500 KB
            PatientDocument::TYPE_SCAN => $this->faker->numberBetween(1 * 1024 * 1024, 10 * 1024 * 1024), // 1-10 MB
            PatientDocument::TYPE_INVOICE => $this->faker->numberBetween(30 * 1024, 150 * 1024), // 30-150 KB
            PatientDocument::TYPE_INSURANCE => $this->faker->numberBetween(100 * 1024, 300 * 1024), // 100-300 KB
            PatientDocument::TYPE_CONSENT_FORM => $this->faker->numberBetween(200 * 1024, 800 * 1024), // 200-800 KB
            PatientDocument::TYPE_MEDICAL_HISTORY => $this->faker->numberBetween(500 * 1024, 2 * 1024 * 1024), // 500KB-2MB
            PatientDocument::TYPE_OTHER => $this->faker->numberBetween(50 * 1024, 1 * 1024 * 1024), // 50KB-1MB
        };
    }

    /**
     * Create special edge-case documents for testing
     */
    private function createSpecialDocuments($patients, $users): void
    {
        // Very old document (for retention testing)
        $oldPatient = $patients->random();
        $this->createDocument($oldPatient, $users->random(), [
            'title' => 'Ancien dossier médical - 2015',
            'file_type' => PatientDocument::TYPE_MEDICAL_HISTORY,
            'document_date' => now()->subYears(10),
            'is_encrypted' => true,
            'description' => 'Document ancien pour tests de politique de rétention',
        ]);

        // Very large document
        $largePatient = $patients->random();
        $this->createDocument($largePatient, $users->random(), [
            'title' => 'IRM complète - Haute résolution',
            'file_type' => PatientDocument::TYPE_SCAN,
            'file_size' => 50 * 1024 * 1024, // 50 MB
            'is_encrypted' => false,
            'description' => 'Imagerie haute résolution - fichier volumineux',
        ]);

        // Recently encrypted document
        $recentPatient = $patients->random();
        $this->createDocument($recentPatient, $users->random(), [
            'title' => 'Document sensible récemment chiffré',
            'file_type' => PatientDocument::TYPE_CONSENT_FORM,
            'is_encrypted' => true,
            'encrypted_at' => now()->subDays(2),
            'description' => 'Document chiffré récemment pour conformité RGPD',
        ]);

        // Multiple documents for the same patient (for bulk operations testing)
        $bulkPatient = $patients->random();
        foreach (range(1, 5) as $i) {
            $this->createDocument($bulkPatient, $users->random(), [
                'title' => "Analyse de suivi #{$i}",
                'file_type' => PatientDocument::TYPE_LAB_RESULT,
                'document_date' => now()->subMonths($i),
                'is_shared_with_patient' => true,
            ]);
        }
    }

    /**
     * Helper to create a single document
     */
    private function createDocument(Patient $patient, User $user, array $overrides = []): void
    {
        $defaults = [
            'patient_id' => $patient->id,
            'uploaded_by' => $user->id,
            'title' => $this->faker->sentence(3),
            'description' => $this->faker->sentence(10),
            'file_type' => PatientDocument::TYPE_OTHER,
            'mime_type' => 'application/pdf',
            'file_size' => $this->faker->numberBetween(100 * 1024, 1 * 1024 * 1024),
            'document_date' => $this->faker->dateTimeBetween('-1 year', 'now'),
            'is_shared_with_patient' => $this->faker->boolean(70),
            'is_encrypted' => false,
        ];

        $data = array_merge($defaults, $overrides);

        $fileName = $this->generateFileName($data['file_type'], $patient->id);
        $filePath = "patient-documents/{$patient->id}/{$fileName}";

        $this->createDummyFile($filePath, $data['file_type'], $data['title'], $data['is_encrypted']);

        $data['file_name'] = $fileName;
        $data['file_path'] = $filePath;

        // Only add encrypted_at if encrypted (encryption_algorithm has default in DB)
        if ($data['is_encrypted']) {
            if (! isset($data['encrypted_at'])) {
                $data['encrypted_at'] = $this->faker->dateTimeBetween('-1 year', 'now');
            }
        } else {
            unset($data['encrypted_at']);
        }

        PatientDocument::create($data);
    }
}
