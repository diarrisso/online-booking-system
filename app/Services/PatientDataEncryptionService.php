<?php

namespace App\Services;

use Illuminate\Support\Facades\Crypt;

/**
 * Service for encrypting/decrypting patient sensitive data (RGPD compliance)
 *
 * This service ensures that patient names, addresses, and other PII
 * are encrypted at rest and only decrypted when authorized users access them.
 */
class PatientDataEncryptionService
{
    /**
     * Encrypt patient data array
     */
    public function encryptPatientData(array $data): array
    {
        $encrypted = [];

        foreach ($data as $key => $value) {
            if ($this->isFieldSensitive($key) && $value !== null) {
                $encrypted[$key] = Crypt::encryptString($value);
            } else {
                $encrypted[$key] = $value;
            }
        }

        return $encrypted;
    }

    /**
     * Decrypt patient data array
     */
    public function decryptPatientData(array $data): array
    {
        $decrypted = [];

        foreach ($data as $key => $value) {
            if ($this->isFieldSensitive($key) && $value !== null) {
                try {
                    $decrypted[$key] = Crypt::decryptString($value);
                } catch (\Exception $e) {
                    // If decryption fails, value might not be encrypted
                    $decrypted[$key] = $value;
                }
            } else {
                $decrypted[$key] = $value;
            }
        }

        return $decrypted;
    }

    /**
     * Encrypt a single field
     */
    public function encryptField(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }

        return Crypt::encryptString($value);
    }

    /**
     * Decrypt a single field
     */
    public function decryptField(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }

        try {
            return Crypt::decryptString($value);
        } catch (\Exception $e) {
            return $value; // Return as-is if not encrypted
        }
    }

    /**
     * Get anonymized patient info (for external partners)
     * Only shows patient ID and insurance number, no PII
     */
    public function getAnonymizedPatientInfo($patient): array
    {
        return [
            'id' => $patient->id,
            'identifier' => $patient->insurance_number ?? 'PAT-'.str_pad($patient->id, 6, '0', STR_PAD_LEFT),
            'display_name' => $patient->insurance_number
                ? "Assurance N° {$patient->insurance_number}"
                : 'Patient ID: PAT-'.str_pad($patient->id, 6, '0', STR_PAD_LEFT),
            // NO name, address, or other PII
        ];
    }

    /**
     * Get masked patient name (for limited display)
     */
    public function getMaskedName(?string $fullName): string
    {
        if (! $fullName) {
            return '***';
        }

        $parts = explode(' ', $fullName);
        if (count($parts) === 1) {
            return substr($parts[0], 0, 1).'***';
        }

        return substr($parts[0], 0, 1).'. '.substr($parts[count($parts) - 1], 0, 1).'***';
    }

    /**
     * Check if field contains sensitive data
     */
    private function isFieldSensitive(string $fieldName): bool
    {
        $sensitiveFields = [
            'first_name',
            'last_name',
            'full_name',
            'address',
            'street_address',
            'city',
            'postal_code',
            'phone',
            'email',
            'emergency_contact_name',
            'emergency_contact_phone',
            'notes',
            'medical_history',
            'allergies',
            'current_medications',
        ];

        return in_array($fieldName, $sensitiveFields);
    }

    /**
     * Generate RGPD-compliant patient export (only authorized data)
     */
    public function generatePatientExport($patient, bool $includesPII = false): array
    {
        $export = [
            'patient_id' => $patient->id,
            'insurance_number' => $patient->insurance_number,
            'date_of_birth' => $patient->date_of_birth?->format('Y-m-d'),
            'gender' => $patient->gender?->value,
            'blood_group' => $patient->blood_group?->value,
            'created_at' => $patient->created_at->toIso8601String(),
        ];

        // Only include PII if explicitly authorized
        if ($includesPII) {
            $export['first_name'] = $this->decryptField($patient->first_name);
            $export['last_name'] = $this->decryptField($patient->last_name);
            $export['address'] = $this->decryptField($patient->address);
            $export['phone'] = $this->decryptField($patient->phone);
            $export['email'] = $this->decryptField($patient->email);
        }

        return $export;
    }

    /**
     * Log access to patient sensitive data (audit trail for RGPD)
     */
    public function logDataAccess(int $patientId, string $accessedBy, string $reason): void
    {
        \Log::info('Patient data accessed', [
            'patient_id' => $patientId,
            'accessed_by' => $accessedBy,
            'reason' => $reason,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'timestamp' => now()->toIso8601String(),
        ]);

        // TODO: Store in dedicated audit_logs table for RGPD compliance
    }
}
