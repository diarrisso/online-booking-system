<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class MedicalImageAnalysis extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'patient_id',
        'user_id',
        'consultation_id',
        'image_path',
        'image_type',
        'symptoms',
        'clinical_question',
        'analysis_result',
        'urgency_level',
        'confidence_score',
        'success',
        'error_message',
    ];

    protected $casts = [
        'analysis_result' => 'array',
        'confidence_score' => 'decimal:2',
        'success' => 'boolean',
    ];

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function consultation(): BelongsTo
    {
        return $this->belongsTo(Consultation::class);
    }

    public function getImageTypeLabel(): string
    {
        return match ($this->image_type) {
            'xray' => 'Radiographie (X-ray)',
            'ultrasound' => 'Échographie',
            'ct' => 'Scanner (CT)',
            'mri' => 'IRM',
            'ecg' => 'Électrocardiogramme (ECG)',
            default => 'Autre',
        };
    }

    public function getUrgencyLevelLabel(): string
    {
        return match ($this->urgency_level) {
            'routine' => 'Routine',
            'urgent' => 'Urgent',
            'emergent' => 'Urgence immédiate',
            default => 'Non défini',
        };
    }

    public function getUrgencyLevelColor(): string
    {
        return match ($this->urgency_level) {
            'routine' => 'green',
            'urgent' => 'yellow',
            'emergent' => 'red',
            default => 'gray',
        };
    }
}
