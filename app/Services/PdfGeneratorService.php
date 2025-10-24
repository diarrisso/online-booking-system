<?php

namespace App\Services;

use App\Models\Invoice;
use App\Models\MedicalCertificate;
use App\Models\Prescription;
use Barryvdh\DomPDF\Facade\Pdf;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\RoundBlockSizeMode;
use Endroid\QrCode\Writer\PngWriter;
use Illuminate\Support\Facades\Storage;

class PdfGeneratorService
{
    protected DocumentEncryptionService $encryptionService;

    public function __construct(DocumentEncryptionService $encryptionService)
    {
        $this->encryptionService = $encryptionService;
    }

    /**
     * Générer PDF d'ordonnance
     */
    public function generatePrescriptionPdf(Prescription $prescription, ?string $locale = null): string
    {
        // Utiliser la locale de l'utilisateur ou celle spécifiée
        $locale = $locale ?? app()->getLocale();

        // Générer QR Code pour vérification
        $qrCode = $this->generateQrCode($prescription->prescription_number);
        $qrCodePath = 'qrcodes/prescriptions/'.$prescription->prescription_number.'.png';
        Storage::disk('public')->put($qrCodePath, $qrCode);

        $prescription->qr_code_path = $qrCodePath;
        $prescription->save();

        // Déterminer le template selon la locale
        $template = match ($locale) {
            'de' => 'pdfs.prescription_de',
            'fr' => 'pdfs.prescription',
            'en' => 'pdfs.prescription',
            default => 'pdfs.prescription',
        };

        // Générer PDF
        $pdf = Pdf::loadView($template, [
            'prescription' => $prescription->load(['patient', 'doctor', 'medicalRecord']),
            'qrCodeUrl' => Storage::url($qrCodePath),
        ]);

        $pdf->setPaper('A4', 'portrait');

        $pdfPath = 'prescriptions/'.$prescription->prescription_number.'.pdf';
        Storage::disk('public')->put($pdfPath, $pdf->output());

        // Encrypt the PDF for security
        $encryptedPath = $this->encryptionService->encryptPdf($pdfPath, 'public');

        $prescription->pdf_path = $encryptedPath;
        $prescription->save();

        return $encryptedPath;
    }

    /**
     * Générer PDF de certificat médical
     */
    public function generateCertificatePdf(MedicalCertificate $certificate, ?string $locale = null): string
    {
        // Utiliser la locale de l'utilisateur ou celle spécifiée
        $locale = $locale ?? app()->getLocale();

        // Générer QR Code
        $qrCode = $this->generateQrCode($certificate->certificate_number.'|'.$certificate->verification_code);
        $qrCodePath = 'qrcodes/certificates/'.$certificate->certificate_number.'.png';
        Storage::disk('public')->put($qrCodePath, $qrCode);

        $certificate->qr_code_path = $qrCodePath;
        $certificate->save();

        // Déterminer le template selon la locale
        $template = match ($locale) {
            'de' => 'pdfs.medical-certificate_de',
            'fr' => 'pdfs.medical-certificate',
            'en' => 'pdfs.medical-certificate',
            default => 'pdfs.medical-certificate',
        };

        // Générer PDF
        $pdf = Pdf::loadView($template, [
            'certificate' => $certificate->load(['patient', 'doctor', 'medicalRecord']),
            'qrCodeUrl' => Storage::url($qrCodePath),
        ]);

        $pdf->setPaper('A4', 'portrait');

        // Ajouter watermark pour sécurité
        $pdfPath = 'certificates/'.$certificate->certificate_number.'.pdf';
        Storage::disk('public')->put($pdfPath, $pdf->output());

        // Encrypt the PDF for security
        $encryptedPath = $this->encryptionService->encryptPdf($pdfPath, 'public');

        $certificate->pdf_path = $encryptedPath;
        $certificate->save();

        return $encryptedPath;
    }

    /**
     * Générer PDF de facture
     */
    public function generateInvoicePdf(Invoice $invoice, ?string $locale = null): string
    {
        // Utiliser la locale de l'utilisateur ou celle spécifiée
        $locale = $locale ?? app()->getLocale();

        // Déterminer le template selon la locale
        $template = match ($locale) {
            'de' => 'pdfs.invoice_de',
            'fr' => 'pdfs.invoice',
            'en' => 'pdfs.invoice',
            default => 'pdfs.invoice',
        };

        $pdf = Pdf::loadView($template, [
            'invoice' => $invoice->load(['patient', 'doctor', 'appointment', 'insurance', 'payments']),
        ]);

        $pdf->setPaper('A4', 'portrait');

        $pdfPath = 'invoices/'.$invoice->invoice_number.'.pdf';
        Storage::disk('public')->put($pdfPath, $pdf->output());

        // Encrypt the PDF for security
        $encryptedPath = $this->encryptionService->encryptPdf($pdfPath, 'public');

        $invoice->pdf_path = $encryptedPath;
        $invoice->save();

        return $encryptedPath;
    }

    /**
     * Générer QR Code
     */
    private function generateQrCode(string $data): string
    {
        $qrCode = new QrCode(
            data: $data,
            encoding: new Encoding('UTF-8'),
            errorCorrectionLevel: ErrorCorrectionLevel::Low,
            size: 200,
            margin: 10,
            roundBlockSizeMode: RoundBlockSizeMode::Margin
        );

        $writer = new PngWriter;
        $result = $writer->write($qrCode);

        return $result->getString();
    }

    /**
     * Generate GDPR data export PDF
     */
    public function generateGdprExportPdf($patient, array $data): string
    {
        $pdf = Pdf::loadView('pdfs.gdpr-export', [
            'patient' => $patient,
            'data' => $data,
        ]);

        $pdf->setPaper('A4', 'portrait');

        return $pdf->output();
    }
}
