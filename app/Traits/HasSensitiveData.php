<?php

namespace App\Traits;

use Illuminate\Support\Facades\Crypt;

trait HasSensitiveData
{
    /**
     * Fields that contain sensitive data and should be locked
     */
    protected array $lockedFields = [];

    /**
     * Lock a specific field to prevent modifications
     */
    public function lockField(string $field): void
    {
        if (!in_array($field, $this->lockedFields)) {
            $this->lockedFields[] = $field;
            $this->saveLockState();
        }
    }

    /**
     * Unlock a specific field
     */
    public function unlockField(string $field): void
    {
        $this->lockedFields = array_filter($this->lockedFields, fn($f) => $f !== $field);
        $this->saveLockState();
    }

    /**
     * Check if a field is locked
     */
    public function isFieldLocked(string $field): bool
    {
        return in_array($field, $this->lockedFields);
    }

    /**
     * Lock all sensitive fields
     */
    public function lockAllSensitiveFields(): void
    {
        if (property_exists($this, 'sensitiveFields')) {
            $this->lockedFields = $this->sensitiveFields;
            $this->saveLockState();
        }
    }

    /**
     * Unlock all fields
     */
    public function unlockAllFields(): void
    {
        $this->lockedFields = [];
        $this->saveLockState();
    }

    /**
     * Get all locked fields
     */
    public function getLockedFields(): array
    {
        return $this->lockedFields;
    }

    /**
     * Check if any fields are locked
     */
    public function hasLockedFields(): bool
    {
        return count($this->lockedFields) > 0;
    }

    /**
     * Prevent modification of locked fields
     */
    protected function preventLockedFieldModification(): void
    {
        foreach ($this->lockedFields as $field) {
            if ($this->isDirty($field) && $this->getOriginal($field) !== null) {
                $this->attributes[$field] = $this->getOriginal($field);
            }
        }
    }

    /**
     * Save lock state to metadata
     */
    protected function saveLockState(): void
    {
        if ($this->exists) {
            $metadata = $this->metadata ?? [];
            $metadata['locked_fields'] = $this->lockedFields;
            $metadata['locked_at'] = now()->toIso8601String();
            $metadata['locked_by'] = auth()->id();

            $this->updateQuietly(['metadata' => $metadata]);
        }
    }

    /**
     * Load lock state from metadata
     */
    protected function loadLockState(): void
    {
        if (isset($this->metadata['locked_fields'])) {
            $this->lockedFields = $this->metadata['locked_fields'];
        }
    }

    /**
     * Boot the trait
     */
    protected static function bootHasSensitiveData(): void
    {
        static::retrieved(function ($model) {
            $model->loadLockState();
        });

        static::updating(function ($model) {
            $model->preventLockedFieldModification();
        });
    }

    /**
     * Encrypt sensitive fields before saving
     */
    public function encryptSensitiveFields(): void
    {
        if (property_exists($this, 'sensitiveFields')) {
            foreach ($this->sensitiveFields as $field) {
                if (isset($this->attributes[$field]) && !empty($this->attributes[$field])) {
                    $this->attributes[$field] = Crypt::encryptString($this->attributes[$field]);
                }
            }
        }
    }

    /**
     * Decrypt sensitive fields after retrieving
     */
    public function decryptSensitiveFields(): void
    {
        if (property_exists($this, 'sensitiveFields')) {
            foreach ($this->sensitiveFields as $field) {
                if (isset($this->attributes[$field]) && !empty($this->attributes[$field])) {
                    try {
                        $this->attributes[$field] = Crypt::decryptString($this->attributes[$field]);
                    } catch (\Exception $e) {
                        // Field might not be encrypted yet
                    }
                }
            }
        }
    }

    /**
     * Mark data as requiring explicit access justification
     */
    public function requireAccessJustification(): bool
    {
        return $this->metadata['requires_justification'] ?? false;
    }

    /**
     * Enable access justification requirement
     */
    public function enableAccessJustification(): void
    {
        $metadata = $this->metadata ?? [];
        $metadata['requires_justification'] = true;
        $metadata['justification_enabled_at'] = now()->toIso8601String();
        $metadata['justification_enabled_by'] = auth()->id();

        $this->updateQuietly(['metadata' => $metadata]);
    }

    /**
     * Disable access justification requirement
     */
    public function disableAccessJustification(): void
    {
        $metadata = $this->metadata ?? [];
        $metadata['requires_justification'] = false;

        $this->updateQuietly(['metadata' => $metadata]);
    }
}
