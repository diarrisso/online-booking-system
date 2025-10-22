<?php

namespace App\Console\Commands;

use App\Models\PatientDocument;
use App\Services\DocumentEncryptionService;
use Illuminate\Console\Command;

class EncryptExistingDocuments extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'documents:encrypt
                            {--dry-run : Run without making changes}
                            {--force : Force encryption without confirmation}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Encrypt all existing unencrypted patient documents for GDPR compliance';

    protected DocumentEncryptionService $encryptionService;

    public function __construct(DocumentEncryptionService $encryptionService)
    {
        parent::__construct();
        $this->encryptionService = $encryptionService;
    }

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $this->info('🔒 Document Encryption Tool for GDPR Compliance');
        $this->newLine();

        // Get unencrypted documents
        $unencryptedDocs = PatientDocument::where('is_encrypted', false)
            ->orWhereNull('is_encrypted')
            ->get();

        if ($unencryptedDocs->isEmpty()) {
            $this->info('✅ All documents are already encrypted!');

            return Command::SUCCESS;
        }

        $this->warn("Found {$unencryptedDocs->count()} unencrypted documents");

        if ($this->option('dry-run')) {
            $this->table(
                ['ID', 'Patient ID', 'Title', 'File Path', 'Size'],
                $unencryptedDocs->map(fn ($doc) => [
                    $doc->id,
                    $doc->patient_id,
                    $doc->title,
                    $doc->file_path,
                    $doc->file_size_human,
                ])
            );

            $this->info('ℹ️  Dry run mode - no changes were made');

            return Command::SUCCESS;
        }

        if (! $this->option('force') && ! $this->confirm('Do you want to encrypt these documents?')) {
            $this->info('Operation cancelled');

            return Command::SUCCESS;
        }

        $this->info('Starting encryption process...');
        $this->newLine();

        $progressBar = $this->output->createProgressBar($unencryptedDocs->count());
        $progressBar->start();

        $successCount = 0;
        $errorCount = 0;
        $errors = [];

        foreach ($unencryptedDocs as $document) {
            try {
                // Encrypt the document
                $result = $this->encryptionService->migrateToEncrypted(
                    $document->file_path,
                    'patient_documents'
                );

                // Update database
                $document->update([
                    'file_path' => $result['path'],
                    'is_encrypted' => true,
                    'encryption_algorithm' => 'AES-256-CBC',
                    'encrypted_at' => now(),
                ]);

                $successCount++;
            } catch (\Exception $e) {
                $errorCount++;
                $errors[] = [
                    'id' => $document->id,
                    'title' => $document->title,
                    'error' => $e->getMessage(),
                ];
            }

            $progressBar->advance();
        }

        $progressBar->finish();
        $this->newLine(2);

        // Display results
        $this->info("✅ Successfully encrypted: {$successCount} documents");

        if ($errorCount > 0) {
            $this->error("❌ Failed to encrypt: {$errorCount} documents");
            $this->newLine();
            $this->table(
                ['Document ID', 'Title', 'Error'],
                collect($errors)->map(fn ($e) => [$e['id'], $e['title'], $e['error']])
            );
        }

        $this->newLine();
        $this->info('🔐 Encryption process completed!');

        return Command::SUCCESS;
    }
}
