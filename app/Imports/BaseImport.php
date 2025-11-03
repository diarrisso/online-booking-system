<?php

namespace App\Imports;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Concerns\SkipsFailures;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

abstract class BaseImport implements SkipsOnFailure, ToCollection, WithHeadingRow, WithValidation
{
    use SkipsFailures;

    protected int $imported = 0;

    protected int $skipped = 0;

    /**
     * Process the collection of rows
     */
    public function collection(Collection $rows): void
    {
        foreach ($rows as $row) {
            try {
                $this->processRow($row->toArray());
                $this->imported++;
            } catch (\Exception $e) {
                Log::error($this->getLogPrefix().' import error: '.$e->getMessage(), [
                    'row' => $row->toArray(),
                ]);
                $this->skipped++;
            }
        }
    }

    /**
     * Process a single row (to be implemented by child classes)
     */
    abstract protected function processRow(array $row): void;

    /**
     * Get validation rules (to be implemented by child classes)
     */
    abstract public function rules(): array;

    /**
     * Get custom validation messages (optional, can be overridden)
     */
    public function customValidationMessages(): array
    {
        return [];
    }

    /**
     * Get import statistics
     */
    public function getImportStats(): array
    {
        return [
            'imported' => $this->imported,
            'skipped' => $this->skipped,
            'total' => $this->imported + $this->skipped,
        ];
    }

    /**
     * Get log prefix for this import (used in error messages)
     */
    protected function getLogPrefix(): string
    {
        return class_basename($this);
    }

    /**
     * Parse French/English status values
     */
    protected function parseStatus(string $status, array $statusMap): string
    {
        $normalized = strtolower(trim($status));

        foreach ($statusMap as $key => $variants) {
            if (in_array($normalized, array_map('strtolower', $variants))) {
                return $key;
            }
        }

        // Return first key as default
        return array_key_first($statusMap);
    }

    /**
     * Parse gender values (French/English)
     */
    protected function parseGender(string $gender): string
    {
        $genderMap = [
            'male' => ['masculin', 'male', 'm', 'homme'],
            'female' => ['féminin', 'feminin', 'female', 'f', 'femme'],
            'other' => ['autre', 'other'],
        ];

        return $this->parseStatus($gender, $genderMap);
    }
}
