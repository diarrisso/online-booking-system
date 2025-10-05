<?php

namespace App\Services;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class PdfService
{
    /**
     * Generate a PDF from HTML view
     *
     * @param string $view
     * @param array $data
     * @param array $options
     * @return \Barryvdh\DomPDF\PDF
     */
    public function generate(string $view, array $data = [], array $options = [])
    {
        $pdf = Pdf::loadView($view, $data);

        // Set paper size (default A4)
        $paperSize = $options['paper_size'] ?? 'a4';
        $pdf->setPaper($paperSize, $options['orientation'] ?? 'portrait');

        // Set options
        if (isset($options['margin'])) {
            $pdf->setOption('margin', $options['margin']);
        }

        return $pdf;
    }

    /**
     * Generate and save PDF to storage
     *
     * @param string $view
     * @param array $data
     * @param string $fileName
     * @param string $disk
     * @param array $options
     * @return string Path to saved file
     */
    public function generateAndSave(string $view, array $data, string $fileName, string $disk = 'private', array $options = [])
    {
        $pdf = $this->generate($view, $data, $options);

        $path = "pdfs/{$fileName}";
        Storage::disk($disk)->put($path, $pdf->output());

        return $path;
    }

    /**
     * Generate and download PDF
     *
     * @param string $view
     * @param array $data
     * @param string $fileName
     * @param array $options
     * @return \Illuminate\Http\Response
     */
    public function generateAndDownload(string $view, array $data, string $fileName, array $options = [])
    {
        $pdf = $this->generate($view, $data, $options);
        return $pdf->download($fileName);
    }

    /**
     * Generate and stream PDF (for preview)
     *
     * @param string $view
     * @param array $data
     * @param array $options
     * @return \Illuminate\Http\Response
     */
    public function generateAndStream(string $view, array $data, array $options = [])
    {
        $pdf = $this->generate($view, $data, $options);
        return $pdf->stream();
    }

    /**
     * Add watermark to PDF
     *
     * @param \Barryvdh\DomPDF\PDF $pdf
     * @param string $text
     * @return \Barryvdh\DomPDF\PDF
     */
    public function addWatermark($pdf, string $text)
    {
        // Note: Watermark implementation depends on DomPDF version
        // This is a placeholder for watermark functionality
        return $pdf;
    }

    /**
     * Generate QR code for document verification
     *
     * @param string $data
     * @return string Base64 encoded QR code image
     */
    public function generateQrCode(string $data): string
    {
        // Using simple-qrcode package
        // Install: composer require simplesoftwareio/simple-qrcode

        try {
            if (class_exists(\SimpleSoftwareIO\QrCode\Facades\QrCode::class)) {
                return base64_encode(\SimpleSoftwareIO\QrCode\Facades\QrCode::format('png')
                    ->size(150)
                    ->generate($data));
            }
        } catch (\Exception $e) {
            \Log::warning('QR Code generation failed: ' . $e->getMessage());
        }

        return '';
    }

    /**
     * Format currency for PDF display
     *
     * @param float $amount
     * @param string $currency
     * @return string
     */
    public function formatCurrency(float $amount, string $currency = 'EUR'): string
    {
        return number_format($amount, 2, ',', ' ') . ' ' . $currency;
    }

    /**
     * Format date for PDF display
     *
     * @param string|\Carbon\Carbon $date
     * @param string $format
     * @return string
     */
    public function formatDate($date, string $format = 'd/m/Y'): string
    {
        if (is_string($date)) {
            $date = \Carbon\Carbon::parse($date);
        }

        return $date->format($format);
    }
}
