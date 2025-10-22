<?php

use App\Models\Patient;
use App\Models\PatientDocument;
use App\Models\Role;
use App\Models\User;
use App\Services\DocumentEncryptionService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

beforeEach(function () {
    Storage::fake('local');

    // Create roles
    Role::firstOrCreate(
        ['name' => 'patient'],
        ['display_name' => 'Patient', 'description' => 'Patient role']
    );
    Role::firstOrCreate(
        ['name' => 'admin'],
        ['display_name' => 'Admin', 'description' => 'Admin role']
    );

    // Create patient user
    $this->patientUser = User::factory()->create();
    $this->patientUser->roles()->syncWithoutDetaching([Role::where('name', 'patient')->first()->id]);

    // Create patient profile
    $this->patient = Patient::factory()->create([
        'user_id' => $this->patientUser->id,
        'relation' => 'self',
    ]);

    // Create admin user
    $this->adminUser = User::factory()->create();
    $this->adminUser->roles()->syncWithoutDetaching([Role::where('name', 'admin')->first()->id]);

    $this->encryptionService = app(DocumentEncryptionService::class);
});

it('encrypts documents on upload', function () {
    $file = UploadedFile::fake()->create('medical-report.pdf', 1024, 'application/pdf');

    $result = $this->encryptionService->encryptAndStore($file, 'patient_documents');

    expect($result['path'])->toContain('.enc')
        ->and(Storage::exists($result['path']))->toBeTrue()
        ->and($result['original_name'])->toBe('medical-report.pdf')
        ->and($result['mime_type'])->toBe('application/pdf');
});

it('decrypts documents correctly', function () {
    $file = UploadedFile::fake()->create('test.pdf', 1024, 'application/pdf');
    $originalContent = file_get_contents($file->getRealPath());

    $result = $this->encryptionService->encryptAndStore($file, 'patient_documents');

    $decrypted = $this->encryptionService->decrypt($result['path']);

    expect($decrypted)->toBe($originalContent);
});

it('stores encrypted documents with random filenames', function () {
    $file = UploadedFile::fake()->create('document.pdf', 100, 'application/pdf');

    $result1 = $this->encryptionService->encryptAndStore($file, 'patient_documents');
    $result2 = $this->encryptionService->encryptAndStore($file, 'patient_documents');

    expect($result1['encrypted_name'])->not->toBe($result2['encrypted_name'])
        ->and($result1['encrypted_name'])->toMatch('/^[a-zA-Z0-9]{40}_encrypted\.pdf\.enc$/');
});

it('stores encrypted documents in date-organized folders', function () {
    $file = UploadedFile::fake()->create('test.pdf', 100, 'application/pdf');

    $result = $this->encryptionService->encryptAndStore($file, 'patient_documents');

    $expectedDatePath = 'patient_documents/'.date('Y/m').'/';
    expect($result['path'])->toContain($expectedDatePath);
});

it('can delete encrypted documents', function () {
    $file = UploadedFile::fake()->create('test.pdf', 100, 'application/pdf');

    $result = $this->encryptionService->encryptAndStore($file, 'patient_documents');

    expect(Storage::exists($result['path']))->toBeTrue();

    $deleted = $this->encryptionService->deleteEncrypted($result['path']);

    expect($deleted)->toBeTrue()
        ->and(Storage::exists($result['path']))->toBeFalse();
});

it('checks if a file is encrypted', function () {
    expect($this->encryptionService->isEncrypted('path/to/file.pdf.enc'))->toBeTrue()
        ->and($this->encryptionService->isEncrypted('path/to/file.pdf'))->toBeFalse();
});

it('migrates unencrypted documents to encrypted format', function () {
    // Store an unencrypted file
    $content = 'This is a test document';
    $path = 'patient_documents/test.pdf';
    Storage::put($path, $content);

    expect(Storage::exists($path))->toBeTrue();

    // Migrate to encrypted
    $result = $this->encryptionService->migrateToEncrypted($path, 'patient_documents');

    expect(Storage::exists($result['path']))->toBeTrue()
        ->and($result['path'])->toContain('.enc')
        ->and(Storage::exists($path))->toBeFalse(); // Old file should be deleted

    // Verify decryption works
    $decrypted = $this->encryptionService->decrypt($result['path']);
    expect($decrypted)->toBe($content);
});

it('creates patient document with encryption metadata', function () {
    $file = UploadedFile::fake()->create('prescription.pdf', 500, 'application/pdf');

    $this->actingAs($this->adminUser)
        ->postJson("/api/admin/patients/{$this->patient->id}/documents", [
            'file' => $file,
            'title' => 'Test Prescription',
            'description' => 'Test description',
            'file_type' => 'prescription',
            'document_date' => now()->format('Y-m-d'),
            'is_shared_with_patient' => true,
        ])
        ->assertCreated()
        ->assertJson([
            'success' => true,
        ]);

    $document = PatientDocument::latest()->first();

    expect($document->is_encrypted)->toBeTrue()
        ->and($document->encryption_algorithm)->toBe('AES-256-CBC')
        ->and($document->encrypted_at)->not->toBeNull()
        ->and($document->file_path)->toContain('.enc');
});

it('can download and decrypt documents via API', function () {
    $file = UploadedFile::fake()->create('test.pdf', 100, 'application/pdf');

    $response = $this->actingAs($this->adminUser)
        ->postJson("/api/admin/patients/{$this->patient->id}/documents", [
            'file' => $file,
            'title' => 'Test Document',
            'file_type' => 'other',
            'is_shared_with_patient' => true,
        ]);

    $documentId = $response->json('document.id');

    $downloadResponse = $this->actingAs($this->patientUser)
        ->get("/api/documents/{$documentId}/download");

    $downloadResponse->assertSuccessful()
        ->assertHeader('Content-Type', 'application/pdf');
});

it('requires authentication to download documents', function () {
    $document = PatientDocument::factory()->create([
        'patient_id' => $this->patient->id,
    ]);

    $this->getJson("/api/documents/{$document->id}/download")
        ->assertUnauthorized();
});

it('prevents unauthorized access to other patients documents', function () {
    $otherPatient = Patient::factory()->create();

    $document = PatientDocument::factory()->create([
        'patient_id' => $otherPatient->id,
    ]);

    $this->actingAs($this->patientUser)
        ->getJson("/api/documents/{$document->id}/download")
        ->assertForbidden();
});

it('handles encryption errors gracefully', function () {
    $file = UploadedFile::fake()->create('test.pdf', 100, 'application/pdf');

    // Mock the encryption service to throw an exception
    $this->mock(DocumentEncryptionService::class, function ($mock) {
        $mock->shouldReceive('encryptAndStore')
            ->andThrow(new \Exception('Encryption failed'));
    });

    $this->actingAs($this->adminUser)
        ->postJson("/api/admin/patients/{$this->patient->id}/documents", [
            'file' => $file,
            'title' => 'Test Document',
            'file_type' => 'other',
        ])
        ->assertStatus(500)
        ->assertJson([
            'success' => false,
        ]);
});

it('calculates correct decrypted size', function () {
    $file = UploadedFile::fake()->create('test.pdf', 100, 'application/pdf');
    $originalSize = $file->getSize();

    $result = $this->encryptionService->encryptAndStore($file, 'patient_documents');

    $decryptedSize = $this->encryptionService->getDecryptedSize($result['path']);

    expect($decryptedSize)->toBe($originalSize);
});

it('can view encrypted documents inline', function () {
    $file = UploadedFile::fake()->create('report.pdf', 100, 'application/pdf');

    $response = $this->actingAs($this->adminUser)
        ->postJson("/api/admin/patients/{$this->patient->id}/documents", [
            'file' => $file,
            'title' => 'Medical Report',
            'file_type' => 'other',
        ]);

    $documentId = $response->json('document.id');

    $viewResponse = $this->actingAs($this->adminUser)
        ->get("/admin/documents/{$documentId}/view");

    $viewResponse->assertSuccessful()
        ->assertHeader('Content-Type', 'application/pdf')
        ->assertHeader('Content-Disposition', 'inline');
});

it('encrypts bulk uploaded documents', function () {
    $files = [
        UploadedFile::fake()->create('doc1.pdf', 100, 'application/pdf'),
        UploadedFile::fake()->create('doc2.pdf', 100, 'application/pdf'),
        UploadedFile::fake()->create('doc3.pdf', 100, 'application/pdf'),
    ];

    $this->actingAs($this->adminUser)
        ->postJson("/api/admin/patients/{$this->patient->id}/documents/bulk", [
            'files' => $files,
            'file_type' => 'other',
            'is_shared_with_patient' => true,
        ])
        ->assertCreated()
        ->assertJson([
            'success' => true,
        ]);

    $documents = PatientDocument::where('patient_id', $this->patient->id)->get();

    expect($documents)->toHaveCount(3);

    foreach ($documents as $document) {
        expect($document->is_encrypted)->toBeTrue()
            ->and($document->file_path)->toContain('.enc');
    }
});

it('maintains file metadata after encryption', function () {
    $file = UploadedFile::fake()->create('test-report.pdf', 1024, 'application/pdf');

    $result = $this->encryptionService->encryptAndStore($file, 'patient_documents');

    expect($result['original_name'])->toBe('test-report.pdf')
        ->and($result['mime_type'])->toBe('application/pdf')
        ->and($result['size'])->toBe(1024);
});

it('throws exception when file not found for decryption', function () {
    $this->encryptionService->decrypt('non-existent-path.enc');
})->throws(\Exception::class, 'File not found');

it('throws exception when migrating non-existent file', function () {
    $this->encryptionService->migrateToEncrypted('non-existent.pdf', 'patient_documents');
})->throws(\Exception::class, 'File not found');
