<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NursingNote extends Model
{
    use HasFactory;

    protected $fillable = [
        'hospitalization_id',
        'nurse_id',
        'note_datetime',
        'note_type',
        'content',
        'vital_signs',
    ];

    protected $casts = [
        'note_datetime' => 'datetime',
        'vital_signs' => 'array',
    ];

    /**
     * Get the hospitalization for this note
     */
    public function hospitalization(): BelongsTo
    {
        return $this->belongsTo(Hospitalization::class);
    }

    /**
     * Get the nurse who created this note
     */
    public function nurse(): BelongsTo
    {
        return $this->belongsTo(Staff::class, 'nurse_id');
    }

    /**
     * Scope: Today's notes
     */
    public function scopeToday($query)
    {
        return $query->whereDate('note_datetime', now());
    }

    /**
     * Scope: Recent notes
     */
    public function scopeRecent($query, int $hours = 24)
    {
        return $query->where('note_datetime', '>=', now()->subHours($hours));
    }

    /**
     * Scope: Filter by note type
     */
    public function scopeType($query, string $type)
    {
        return $query->where('note_type', $type);
    }

    /**
     * Scope: Vital signs notes only
     */
    public function scopeVitalSigns($query)
    {
        return $query->where('note_type', 'vital_signs');
    }

    /**
     * Scope: Incident notes
     */
    public function scopeIncidents($query)
    {
        return $query->where('note_type', 'incident');
    }

    /**
     * Scope: Medication administration notes
     */
    public function scopeMedication($query)
    {
        return $query->where('note_type', 'medication');
    }

    /**
     * Scope: For a specific hospitalization
     */
    public function scopeForHospitalization($query, int $hospitalizationId)
    {
        return $query->where('hospitalization_id', $hospitalizationId);
    }

    /**
     * Check if note contains vital signs
     */
    public function hasVitalSigns(): bool
    {
        return ! empty($this->vital_signs) && is_array($this->vital_signs);
    }

    /**
     * Get specific vital sign value
     */
    public function getVitalSign(string $key): mixed
    {
        return $this->vital_signs[$key] ?? null;
    }

    /**
     * Check if note is recent (within last hour)
     */
    public function isRecent(): bool
    {
        return $this->note_datetime->diffInHours(now()) < 1;
    }

    /**
     * Get formatted vital signs for display
     */
    public function getFormattedVitalSignsAttribute(): string
    {
        if (! $this->hasVitalSigns()) {
            return '';
        }

        $formatted = [];

        foreach ($this->vital_signs as $key => $value) {
            $label = match ($key) {
                'blood_pressure' => 'Tension artérielle',
                'heart_rate' => 'Fréquence cardiaque',
                'temperature' => 'Température',
                'respiratory_rate' => 'Fréquence respiratoire',
                'oxygen_saturation' => 'Saturation O2',
                'glucose' => 'Glycémie',
                default => ucfirst(str_replace('_', ' ', $key))
            };

            $unit = match ($key) {
                'blood_pressure' => 'mmHg',
                'heart_rate' => 'bpm',
                'temperature' => '°C',
                'respiratory_rate' => '/min',
                'oxygen_saturation' => '%',
                'glucose' => 'mg/dL',
                default => ''
            };

            $formatted[] = "{$label}: {$value} {$unit}";
        }

        return implode(', ', $formatted);
    }

    /**
     * Get note type label in French
     */
    public function getNoteTypeLabelAttribute(): string
    {
        return match ($this->note_type) {
            'admission' => 'Entrée',
            'vital_signs' => 'Constantes vitales',
            'medication' => 'Médicaments',
            'observation' => 'Observation',
            'care' => 'Soins',
            'incident' => 'Incident',
            'discharge' => 'Sortie',
            default => ucfirst($this->note_type)
        };
    }

    /**
     * Check if vital signs are critical
     */
    public function hasCriticalVitalSigns(): bool
    {
        if (! $this->hasVitalSigns()) {
            return false;
        }

        // Basic critical values check
        $heartRate = $this->getVitalSign('heart_rate');
        $temperature = $this->getVitalSign('temperature');
        $oxygenSat = $this->getVitalSign('oxygen_saturation');

        if ($heartRate && ($heartRate < 40 || $heartRate > 140)) {
            return true;
        }

        if ($temperature && ($temperature < 35 || $temperature > 39.5)) {
            return true;
        }

        if ($oxygenSat && $oxygenSat < 90) {
            return true;
        }

        return false;
    }
}
