<?php

namespace App\Services\Insurance;

use App\Models\Invoice;
use App\Models\InsuranceInvoice;
use Illuminate\Support\Facades\Storage;

/**
 * Service to generate xDT format files for German insurance billing
 * Supports BDT (Behandlungsdatentransfer) format
 */
class XdtFileGenerator
{
    private const ENCODING = 'Windows-1252';
    private const LINE_ENDING = "\r\n";

    /**
     * Generate BDT file for insurance billing
     *
     * @param InsuranceInvoice $insuranceInvoice
     * @return string Path to generated file
     */
    public function generateBDT(InsuranceInvoice $insuranceInvoice): string
    {
        $lines = [];

        // Header (Satzkennzeichen 8000)
        $lines[] = $this->formatLine('8000', '0132'); // File type identifier
        $lines[] = $this->formatLine('8315', now()->format('dmY')); // Date
        $lines[] = $this->formatLine('9202', 'Online Booking System'); // Software name
        $lines[] = $this->formatLine('9203', '1.0'); // Software version

        // Practice identification
        $lines[] = $this->formatLine('0201', config('app.practice_name', 'Medical Practice'));
        $lines[] = $this->formatLine('0203', config('app.practice_bsnr', '000000000')); // BSNR (Betriebsstättennummer)
        $lines[] = $this->formatLine('0212', config('app.practice_lanr', '000000000')); // LANR (Lebenslange Arztnummer)

        // Patient data (Satzkennzeichen 3xxx)
        $patient = $insuranceInvoice->patient;
        $lines[] = $this->formatLine('3000', '1'); // Patient record start
        $lines[] = $this->formatLine('3101', $patient->insurance_number ?? ''); // Insurance number
        $lines[] = $this->formatLine('3102', $patient->last_name); // Last name
        $lines[] = $this->formatLine('3103', $patient->first_name); // First name
        $lines[] = $this->formatLine('3104', $patient->date_of_birth->format('dmY')); // Birth date
        $lines[] = $this->formatLine('3110', $this->getGenderCode($patient->gender)); // Gender (M/W/D)

        // Insurance data
        $insurance = $patient->primaryInsurance;
        if ($insurance) {
            $lines[] = $this->formatLine('3105', $insurance->insurance_company->ik_number ?? ''); // IK number
            $lines[] = $this->formatLine('3108', $insurance->egk_card_number ?? ''); // eGK card number
        }

        // Treatment data (Satzkennzeichen 5xxx)
        $items = json_decode($insuranceInvoice->items, true);
        foreach ($items as $index => $item) {
            $lines[] = $this->formatLine('5000', ($index + 1)); // Treatment item number
            $lines[] = $this->formatLine('5001', $item['code']); // GOÄ or EBM code
            $lines[] = $this->formatLine('5002', $item['date'] ?? now()->format('dmY')); // Treatment date
            $lines[] = $this->formatLine('5005', $this->formatAmount($item['amount'])); // Amount in cents
            if (isset($item['multiplier'])) {
                $lines[] = $this->formatLine('5004', $this->formatMultiplier($item['multiplier'])); // Steigerungsfaktor
            }
            if (isset($item['description'])) {
                $lines[] = $this->formatLine('5009', $item['description']); // Description
            }
        }

        // Footer
        $lines[] = $this->formatLine('8001', count($lines) + 1); // Total number of lines

        // Generate file content
        $content = implode(self::LINE_ENDING, $lines);

        // Convert to Windows-1252 encoding
        $content = mb_convert_encoding($content, self::ENCODING, 'UTF-8');

        // Save file
        $filename = sprintf(
            'xdt/bdt/%s_%s_%s.bdt',
            $insuranceInvoice->reference_number,
            $patient->id,
            now()->format('YmdHis')
        );

        Storage::put($filename, $content);

        return $filename;
    }

    /**
     * Parse incoming xDT file (response from insurance)
     *
     * @param string $filePath
     * @return array Parsed data
     */
    public function parseXdtFile(string $filePath): array
    {
        $content = Storage::get($filePath);

        // Convert from Windows-1252 to UTF-8
        $content = mb_convert_encoding($content, 'UTF-8', self::ENCODING);

        $lines = explode("\n", str_replace("\r\n", "\n", $content));
        $data = [];

        foreach ($lines as $line) {
            $line = trim($line);
            if (strlen($line) < 7) {
                continue;
            }

            // Extract length, type, and data
            $length = (int) substr($line, 0, 3);
            $type = substr($line, 3, 4);
            $value = substr($line, 7);

            $data[$type] = $value;
        }

        return $data;
    }

    /**
     * Format a line in xDT format
     * Format: 3 digits length + 4 digits type + data
     *
     * @param string $type Field type (4 digits)
     * @param string $data Field data
     * @return string Formatted line
     */
    private function formatLine(string $type, string $data): string
    {
        $content = $type . $data;
        $length = strlen($content) + 3; // +3 for the length field itself

        return str_pad($length, 3, '0', STR_PAD_LEFT) . $content;
    }

    /**
     * Format amount for xDT (in cents, without decimal point)
     *
     * @param float $amount Amount in euros
     * @return string Amount in cents
     */
    private function formatAmount(float $amount): string
    {
        return (string) round($amount * 100);
    }

    /**
     * Format multiplier (Steigerungsfaktor)
     *
     * @param float $multiplier Multiplier value (e.g., 2.3)
     * @return string Formatted multiplier (e.g., "230" for 2.3)
     */
    private function formatMultiplier(float $multiplier): string
    {
        return (string) round($multiplier * 100);
    }

    /**
     * Get gender code for xDT
     *
     * @param string $gender Gender from database (male/female/other)
     * @return string xDT gender code (M/W/D)
     */
    private function getGenderCode(string $gender): string
    {
        return match ($gender) {
            'male' => 'M',
            'female' => 'W',
            default => 'D', // Divers
        };
    }

    /**
     * Validate xDT file structure
     *
     * @param string $filePath
     * @return array Validation result with errors if any
     */
    public function validateXdtFile(string $filePath): array
    {
        $errors = [];

        try {
            $data = $this->parseXdtFile($filePath);

            // Check required fields
            if (!isset($data['8000'])) {
                $errors[] = 'Missing file type identifier (8000)';
            }

            if (!isset($data['3102']) || !isset($data['3103'])) {
                $errors[] = 'Missing patient name (3102, 3103)';
            }

            if (!isset($data['3101'])) {
                $errors[] = 'Missing insurance number (3101)';
            }

            return [
                'valid' => empty($errors),
                'errors' => $errors,
                'data' => $data,
            ];
        } catch (\Exception $e) {
            return [
                'valid' => false,
                'errors' => ['File parsing error: ' . $e->getMessage()],
                'data' => [],
            ];
        }
    }
}
