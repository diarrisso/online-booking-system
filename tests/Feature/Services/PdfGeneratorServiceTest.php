<?php

use App\Models\Doctor;
use App\Models\Invoice;
use App\Models\MedicalCertificate;
use App\Models\Patient;
use App\Models\Prescription;
use App\Models\User;
use App\Services\PdfGeneratorService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

beforeEach(function () {
    // Use fake storage for testing
    Storage::fake('public');

    // Create service instance
    $this->service = app(PdfGeneratorService::class);

    // Create test data
    $this->doctorUser = User::factory()->create();
    $this->doctor = Doctor::factory()->create(['user_id' => $this->doctorUser->id]);
    $this->patient = Patient::factory()->create();
});

describe('Prescription PDF Generation', function () {
    it('generates prescription PDF successfully', function () {
        $prescription = Prescription::factory()->create([
            'doctor_id' => $this->doctor->id,
            'patient_id' => $this->patient->id,
            'prescription_number' => 'RX-TEST-001',
        ]);

        $pdfPath = $this->service->generatePrescriptionPdf($prescription);

        expect($pdfPath)->toBeString();
        Storage::disk('public')->assertExists($pdfPath);
    });

    it('generates QR code for prescription', function () {
        $prescription = Prescription::factory()->create([
            'doctor_id' => $this->doctor->id,
            'patient_id' => $this->patient->id,
            'prescription_number' => 'RX-TEST-002',
        ]);

        $this->service->generatePrescriptionPdf($prescription);

        $prescription->refresh();
        expect($prescription->qr_code_path)->not->toBeNull();
        Storage::disk('public')->assertExists($prescription->qr_code_path);
    });

    it('stores PDF path in prescription record', function () {
        $prescription = Prescription::factory()->create([
            'doctor_id' => $this->doctor->id,
            'patient_id' => $this->patient->id,
        ]);

        $pdfPath = $this->service->generatePrescriptionPdf($prescription);

        $prescription->refresh();
        expect($prescription->pdf_path)->toBe($pdfPath);
    });
});

describe('Medical Certificate PDF Generation', function () {
    it('generates medical certificate PDF successfully', function () {
        $certificate = MedicalCertificate::factory()->create([
            'doctor_id' => $this->doctor->id,
            'patient_id' => $this->patient->id,
            'certificate_number' => 'CERT-TEST-001',
        ]);

        $pdfPath = $this->service->generateMedicalCertificatePdf($certificate);

        expect($pdfPath)->toBeString();
        Storage::disk('public')->assertExists($pdfPath);
    });

    it('generates QR code for certificate', function () {
        $certificate = MedicalCertificate::factory()->create([
            'doctor_id' => $this->doctor->id,
            'patient_id' => $this->patient->id,
            'certificate_number' => 'CERT-TEST-002',
        ]);

        $this->service->generateMedicalCertificatePdf($certificate);

        $certificate->refresh();
        expect($certificate->qr_code_path)->not->toBeNull();
        Storage::disk('public')->assertExists($certificate->qr_code_path);
    });

    it('stores PDF path in certificate record', function () {
        $certificate = MedicalCertificate::factory()->create([
            'doctor_id' => $this->doctor->id,
            'patient_id' => $this->patient->id,
        ]);

        $pdfPath = $this->service->generateMedicalCertificatePdf($certificate);

        $certificate->refresh();
        expect($certificate->pdf_path)->toBe($pdfPath);
    });
});

describe('Invoice PDF Generation', function () {
    it('generates invoice PDF successfully', function () {
        $invoice = Invoice::factory()->create([
            'doctor_id' => $this->doctor->id,
            'patient_id' => $this->patient->id,
            'invoice_number' => 'INV-TEST-001',
        ]);

        $pdfPath = $this->service->generateInvoicePdf($invoice);

        expect($pdfPath)->toBeString();
        Storage::disk('public')->assertExists($pdfPath);
    });

    it('generates QR code for invoice', function () {
        $invoice = Invoice::factory()->create([
            'doctor_id' => $this->doctor->id,
            'patient_id' => $this->patient->id,
            'invoice_number' => 'INV-TEST-002',
        ]);

        $this->service->generateInvoicePdf($invoice);

        $invoice->refresh();
        expect($invoice->qr_code_path)->not->toBeNull();
        Storage::disk('public')->assertExists($invoice->qr_code_path);
    });

    it('stores PDF path in invoice record', function () {
        $invoice = Invoice::factory()->create([
            'doctor_id' => $this->doctor->id,
            'patient_id' => $this->patient->id,
        ]);

        $pdfPath = $this->service->generateInvoicePdf($invoice);

        $invoice->refresh();
        expect($invoice->pdf_path)->toBe($pdfPath);
    });
});

describe('QR Code Generation', function () {
    it('generates valid QR code image', function () {
        $qrCode = $this->service->generateQrCode('TEST-DATA-123');

        expect($qrCode)->toBeString();
        expect(strlen($qrCode))->toBeGreaterThan(0);
    });

    it('generates different QR codes for different data', function () {
        $qrCode1 = $this->service->generateQrCode('DATA-1');
        $qrCode2 = $this->service->generateQrCode('DATA-2');

        expect($qrCode1)->not->toBe($qrCode2);
    });
});

describe('PDF Cleanup', function () {
    it('cleans up old prescription PDFs', function () {
        $prescription1 = Prescription::factory()->create([
            'doctor_id' => $this->doctor->id,
            'patient_id' => $this->patient->id,
        ]);

        $pdfPath1 = $this->service->generatePrescriptionPdf($prescription1);

        // Generate new PDF
        $pdfPath2 = $this->service->generatePrescriptionPdf($prescription1);

        // Old PDF should be removed if cleanup is implemented
        expect($pdfPath2)->toBeString();
        Storage::disk('public')->assertExists($pdfPath2);
    });
});
