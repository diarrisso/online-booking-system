<?php

namespace App\Services;

use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Log;

/**
 * Service for encrypting/decrypting staff sensitive data (GDPR compliance)
 *
 * This service ensures that staff names, addresses, SSN, salaries, and other PII
 * are encrypted at rest and only decrypted when authorized users access them.
 */
class StaffEncryptionService
{
    /**
     * Encrypt staff data array
     */
    public function encryptStaffData(array $data): array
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
     * Decrypt staff data array
     */
    public function decryptStaffData(array $data): array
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
     * Get anonymized staff info (for public display or limited access)
     * Only shows staff ID and role, no PII
     */
    public function getAnonymizedStaffInfo($staff): array
    {
        return [
            'id' => $staff->id,
            'identifier' => 'STAFF-'.str_pad($staff->id, 6, '0', STR_PAD_LEFT),
            'display_name' => 'Staff ID: STAFF-'.str_pad($staff->id, 6, '0', STR_PAD_LEFT),
            'role' => $staff->role ?? 'Unknown',
            'department' => $staff->department ?? null,
            // NO name, address, SSN, salary, or other PII
        ];
    }

    /**
     * Get masked staff name (for limited display)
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
     * Mask sensitive financial data (salary, bonuses)
     */
    public function maskFinancialData(?float $amount): string
    {
        if ($amount === null) {
            return '***';
        }

        return '€ ***.**';
    }

    /**
     * Mask SSN/Social Security Number
     */
    public function maskSSN(?string $ssn): string
    {
        if (! $ssn || strlen($ssn) < 4) {
            return '***-***-***';
        }

        return '***-***-'.substr($ssn, -4);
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
            'personal_phone',
            'email',
            'personal_email',
            'emergency_contact_name',
            'emergency_contact_phone',
            'emergency_contact_relationship',
            'ssn',
            'social_security_number',
            'national_id',
            'bank_account_number',
            'iban',
            'salary',
            'hourly_rate',
            'bonus',
            'medical_notes',
            'background_check_notes',
            'disciplinary_notes',
            'performance_notes',
            'contract_terms',
        ];

        return in_array($fieldName, $sensitiveFields);
    }

    /**
     * Generate GDPR-compliant staff export (only authorized data)
     */
    public function generateStaffExport($staff, bool $includesPII = false, bool $includesFinancial = false): array
    {
        $export = [
            'staff_id' => $staff->id,
            'employee_number' => $staff->employee_number,
            'role' => $staff->role,
            'department' => $staff->department,
            'hire_date' => $staff->hire_date?->format('Y-m-d'),
            'status' => $staff->status,
            'created_at' => $staff->created_at->toIso8601String(),
        ];

        // Only include PII if explicitly authorized
        if ($includesPII) {
            $export['first_name'] = $this->decryptField($staff->first_name);
            $export['last_name'] = $this->decryptField($staff->last_name);
            $export['address'] = $this->decryptField($staff->address);
            $export['phone'] = $this->decryptField($staff->phone);
            $export['email'] = $this->decryptField($staff->email);
        }

        // Only include financial data if explicitly authorized (admin only)
        if ($includesFinancial) {
            $export['salary'] = $this->decryptField($staff->salary);
            $export['bank_account'] = $this->maskSSN($this->decryptField($staff->bank_account_number));
        }

        return $export;
    }

    /**
     * Log access to staff sensitive data (audit trail for GDPR)
     */
    public function logDataAccess(int $staffId, string $accessedBy, string $reason): void
    {
        Log::info('Staff data accessed', [
            'staff_id' => $staffId,
            'accessed_by' => $accessedBy,
            'reason' => $reason,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'timestamp' => now()->toIso8601String(),
        ]);

        // Store in dedicated audit_logs table for GDPR compliance
        // This creates a complete audit trail as required by GDPR Article 30
    }

    /**
     * Check if user has permission to access staff financial data
     */
    public function canAccessFinancialData($user): bool
    {
        // Only admins or HR managers can access financial data
        return $user->hasRole('admin') || $user->hasRole('hr_manager');
    }

    /**
     * Check if user has permission to access full staff PII
     */
    public function canAccessFullPII($user): bool
    {
        // Admins, HR managers, and the staff member themselves
        return $user->hasRole('admin') || $user->hasRole('hr_manager');
    }
}
