<?php

namespace App\Services;

use App\Models\Invoice;
use App\Models\MedicalCertificate;
use App\Models\Prescription;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Writer\PngWriter;

class PdfGeneratorService
{
    /**
     * Générer PDF d'ordonnance
     */
    public function generatePrescriptionPdf(Prescription $prescription): string
    {
        // Générer QR Code pour vérification
        $qrCode = $this->generateQrCode($prescription->prescription_number);
        $qrCodePath = 'qrcodes/prescriptions/' . $prescription->prescription_number . '.png';
        Storage::disk('public')->put($qrCodePath, $qrCode);

        $prescription->qr_code_path = $qrCodePath;
        $prescription->save();

        // Générer PDF
        $pdf = Pdf::loadView('pdfs.prescription', [
            'prescription' => $prescription->load(['patient', 'doctor', 'medicalRecord']),
            'qrCodeUrl' => Storage::url($qrCodePath),
        ]);

        $pdf->setPaper('A4', 'portrait');

        $pdfPath = 'prescriptions/' . $prescription->prescription_number . '.pdf';
        Storage::disk('public')->put($pdfPath, $pdf->output());

        $prescription->pdf_path = $pdfPath;
        $prescription->save();

        return $pdfPath;
    }

    /**
     * Générer PDF de certificat médical
     */
    public function generateCertificatePdf(MedicalCertificate $certificate): string
    {
        // Générer QR Code
        $qrCode = $this->generateQrCode($certificate->certificate_number . '|' . $certificate->verification_code);
        $qrCodePath = 'qrcodes/certificates/' . $certificate->certificate_number . '.png';
        Storage::disk('public')->put($qrCodePath, $qrCode);

        $certificate->qr_code_path = $qrCodePath;
        $certificate->save();

        // Générer PDF
        $pdf = Pdf::loadView('pdfs.certificate', [
            'certificate' => $certificate->load(['patient', 'doctor', 'medicalRecord']),
            'qrCodeUrl' => Storage::url($qrCodePath),
        ]);

        $pdf->setPaper('A4', 'portrait');

        // Ajouter watermark pour sécurité
        $pdfPath = 'certificates/' . $certificate->certificate_number . '.pdf';
        Storage::disk('public')->put($pdfPath, $pdf->output());

        $certificate->pdf_path = $pdfPath;
        $certificate->save();

        return $pdfPath;
    }

    /**
     * Générer PDF de facture
     */
    public function generateInvoicePdf(Invoice $invoice): string
    {
        $pdf = Pdf::loadView('pdfs.invoice', [
            'invoice' => $invoice->load(['patient', 'doctor', 'appointment', 'insurance', 'payments']),
        ]);

        $pdf->setPaper('A4', 'portrait');

        $pdfPath = 'invoices/' . $invoice->invoice_number . '.pdf';
        Storage::disk('public')->put($pdfPath, $pdf->output());

        $invoice->pdf_path = $pdfPath;
        $invoice->save();

        return $pdfPath;
    }

    /**
     * Générer QR Code
     */
    private function generateQrCode(string $data): string
    {
        $result = Builder::create()
            ->writer(new PngWriter())
            ->data($data)
            ->size(200)
            ->margin(10)
            ->build();

        return $result->getString();
    }
}
