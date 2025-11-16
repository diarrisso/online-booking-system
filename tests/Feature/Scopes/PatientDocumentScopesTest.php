<?php

use App\Models\Patient;
use App\Models\PatientDocument;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    Carbon::setTestNow('2025-01-15 10:00:00');

    $this->patient = Patient::factory()->create();
    $this->uploader = User::factory()->create();

    // Create prescription document (shared with patient)
    $this->prescriptionDoc = PatientDocument::factory()->create([
        'patient_id' => $this->patient->id,
        'uploaded_by' => $this->uploader->id,
        'title' => 'Prescription Antibiotics',
        'file_name' => 'prescription_2025.pdf',
        'file_type' => PatientDocument::TYPE_PRESCRIPTION,
        'document_type' => 'prescription',
        'is_shared_with_patient' => 1,
        'is_encrypted' => 0,
        'created_at' => Carbon::today(),
    ]);

    // Create lab result document (encrypted)
    $this->labResultDoc = PatientDocument::factory()->create([
        'patient_id' => $this->patient->id,
        'uploaded_by' => $this->uploader->id,
        'title' => 'Blood Test Results',
        'file_name' => 'lab_results_jan.pdf',
        'file_type' => PatientDocument::TYPE_LAB_RESULT,
        'document_type' => 'lab_result',
        'is_shared_with_patient' => 1,
        'is_encrypted' => 1,
        'created_at' => Carbon::today()->subDays(5),
    ]);

    // Create scan document (not shared)
    $this->scanDoc = PatientDocument::factory()->create([
        'patient_id' => $this->patient->id,
        'uploaded_by' => $this->uploader->id,
        'title' => 'X-Ray Chest',
        'file_name' => 'xray_chest.jpg',
        'file_type' => PatientDocument::TYPE_SCAN,
        'document_type' => 'scan',
        'is_shared_with_patient' => 0,
        'is_encrypted' => 1,
        'created_at' => Carbon::today()->subDays(10),
    ]);

    // Create invoice document
    $this->invoiceDoc = PatientDocument::factory()->create([
        'patient_id' => $this->patient->id,
        'uploaded_by' => $this->uploader->id,
        'title' => 'Invoice January 2025',
        'file_name' => 'invoice_jan_2025.pdf',
        'file_type' => PatientDocument::TYPE_INVOICE,
        'document_type' => 'invoice',
        'is_shared_with_patient' => 1,
        'is_encrypted' => 0,
        'created_at' => Carbon::today()->subDays(2),
    ]);

    // Create old document (from last month)
    $this->oldDoc = PatientDocument::factory()->create([
        'patient_id' => $this->patient->id,
        'uploaded_by' => $this->uploader->id,
        'title' => 'Old Medical History',
        'file_name' => 'history_dec_2024.pdf',
        'file_type' => PatientDocument::TYPE_MEDICAL_HISTORY,
        'document_type' => 'medical_history',
        'is_shared_with_patient' => 0,
        'is_encrypted' => 0,
        'created_at' => Carbon::today()->subMonths(1),
    ]);
});

afterEach(function () {
    Carbon::setTestNow();
});

// ============================================================================
// RELATIONSHIP SCOPES
// ============================================================================

it('filters documents by patient', function () {
    $results = PatientDocument::query()->forPatient($this->patient->id)->get();

    expect($results)->toHaveCount(5)
        ->and($results->every(fn ($doc) => $doc->patient_id === $this->patient->id))->toBeTrue();
});

// ============================================================================
// FILE TYPE SCOPE
// ============================================================================

it('filters documents by file type', function () {
    $prescriptions = PatientDocument::query()->byFileType(PatientDocument::TYPE_PRESCRIPTION)->get();
    $labResults = PatientDocument::query()->byFileType(PatientDocument::TYPE_LAB_RESULT)->get();
    $scans = PatientDocument::query()->byFileType(PatientDocument::TYPE_SCAN)->get();

    expect($prescriptions)->toHaveCount(1)
        ->and($prescriptions->first()->id)->toBe($this->prescriptionDoc->id)
        ->and($labResults)->toHaveCount(1)
        ->and($labResults->first()->id)->toBe($this->labResultDoc->id)
        ->and($scans)->toHaveCount(1)
        ->and($scans->first()->id)->toBe($this->scanDoc->id);
});

// ============================================================================
// SEARCH SCOPE
// ============================================================================

it('searches documents by title', function () {
    $results = PatientDocument::query()->search('Prescription')->get();

    expect($results)->toHaveCount(1)
        ->and($results->first()->id)->toBe($this->prescriptionDoc->id);
});

it('searches documents by filename', function () {
    $results = PatientDocument::query()->search('xray')->get();

    expect($results)->toHaveCount(1)
        ->and($results->first()->id)->toBe($this->scanDoc->id);
});

it('searches documents by description', function () {
    // Update description for testing
    $this->labResultDoc->update(['description' => 'Complete blood count analysis']);

    $results = PatientDocument::query()->search('blood count')->get();

    expect($results)->toHaveCount(1)
        ->and($results->first()->id)->toBe($this->labResultDoc->id);
});

// ============================================================================
// SHARING & ENCRYPTION SCOPES
// ============================================================================

it('filters documents shared with patient', function () {
    $results = PatientDocument::query()->sharedWithPatient()->get();

    expect($results)->toHaveCount(3) // prescriptionDoc, labResultDoc, invoiceDoc
        ->and($results->every(fn ($doc) => $doc->is_shared_with_patient == 1))->toBeTrue();
});

it('filters encrypted documents', function () {
    $results = PatientDocument::query()->encrypted()->get();

    expect($results)->toHaveCount(2) // labResultDoc, scanDoc
        ->and($results->every(fn ($doc) => $doc->is_encrypted == 1))->toBeTrue();
});

// ============================================================================
// DATE SCOPES
// ============================================================================

it('filters documents uploaded this month', function () {
    $results = PatientDocument::query()->thisMonth()->get();

    // Should include all except oldDoc (from last month)
    expect($results)->toHaveCount(4);
});

// ============================================================================
// COMPLEX SCOPE COMBINATIONS
// ============================================================================

it('finds shared encrypted documents for a patient', function () {
    $results = PatientDocument::query()
        ->forPatient($this->patient->id)
        ->sharedWithPatient()
        ->encrypted()
        ->get();

    expect($results)->toHaveCount(1)
        ->and($results->first()->id)->toBe($this->labResultDoc->id);
});

it('finds prescriptions uploaded this month', function () {
    $results = PatientDocument::query()
        ->byFileType(PatientDocument::TYPE_PRESCRIPTION)
        ->thisMonth()
        ->get();

    expect($results)->toHaveCount(1)
        ->and($results->first()->id)->toBe($this->prescriptionDoc->id);
});

it('searches and filters by type', function () {
    $results = PatientDocument::query()
        ->search('2025')
        ->byFileType(PatientDocument::TYPE_INVOICE)
        ->get();

    expect($results)->toHaveCount(1)
        ->and($results->first()->id)->toBe($this->invoiceDoc->id);
});

it('returns empty collection when no matches', function () {
    $results = PatientDocument::query()
        ->search('NonExistentDocument')
        ->get();

    expect($results)->toBeEmpty();
});
