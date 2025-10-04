<?php

use App\Models\Patient;
use App\Models\PatientDocument;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

beforeEach(function () {
    Storage::fake('private');
});

test('patient document can be created', function () {
    $patient = Patient::factory()->create();
    $uploader = User::factory()->create(['is_admin' => true]);

    $document = PatientDocument::create([
        'patient_id' => $patient->id,
        'uploaded_by' => $uploader->id,
        'title' => 'Test Lab Result',
        'description' => 'Blood test results',
        'file_name' => 'test.pdf',
        'file_path' => 'patient_documents/1/test.pdf',
        'file_type' => 'lab_result',
        'mime_type' => 'application/pdf',
        'file_size' => 1024,
        'document_date' => now(),
        'is_shared_with_patient' => true,
    ]);

    expect($document)->toBeInstanceOf(PatientDocument::class);
    expect($document->title)->toBe('Test Lab Result');
    expect($document->file_type)->toBe('lab_result');
});

test('patient document belongs to patient', function () {
    $patient = Patient::factory()->create();
    $document = PatientDocument::factory()->create(['patient_id' => $patient->id]);

    expect($document->patient)->toBeInstanceOf(Patient::class);
    expect($document->patient->id)->toBe($patient->id);
});

test('patient document has uploader relationship', function () {
    $uploader = User::factory()->create(['is_admin' => true]);
    $document = PatientDocument::factory()->create(['uploaded_by' => $uploader->id]);

    expect($document->uploadedBy)->toBeInstanceOf(User::class);
    expect($document->uploadedBy->id)->toBe($uploader->id);
});

test('patient document can be soft deleted', function () {
    $document = PatientDocument::factory()->create();
    $documentId = $document->id;

    $document->delete();

    expect(PatientDocument::find($documentId))->toBeNull();
    expect(PatientDocument::withTrashed()->find($documentId))->not->toBeNull();
});

test('document file size is formatted correctly', function () {
    $document = PatientDocument::factory()->create(['file_size' => 1024]);
    expect($document->file_size_human)->toBe('1.00 KB');

    $document = PatientDocument::factory()->create(['file_size' => 1048576]);
    expect($document->file_size_human)->toBe('1.00 MB');
});

test('document type label is correct', function () {
    $document = PatientDocument::factory()->create(['file_type' => 'prescription']);
    expect($document->file_type_label)->toBe('Ordonnance');

    $document = PatientDocument::factory()->create(['file_type' => 'lab_result']);
    expect($document->file_type_label)->toBe('Résultats d\'analyses');
});
