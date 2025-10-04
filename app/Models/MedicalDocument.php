<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class MedicalDocument extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'patient_id',
        'medical_record_id',
        'appointment_id',
        'document_number',
        'title',
        'description',
        'document_type',
        'file_path',
        'file_name',
        'file_type',
        'file_size',
        'thumbnail_path',
        'document_date',
        'performed_by',
        'findings',
        'interpretation',
        'is_abnormal',
        'requires_followup',
        'is_confidential',
        'is_visible_to_patient',
        'visible_to_doctors',
        'ocr_text',
        'tags',
        'uploaded_by',
        'uploaded_at',
        'verified_by',
        'verified_at',
        'last_accessed_by',
        'last_accessed_at',
    ];

    protected $casts = [
        'document_date' => 'date',
        'is_abnormal' => 'boolean',
        'requires_followup' => 'boolean',
        'is_confidential' => 'boolean',
        'is_visible_to_patient' => 'boolean',
        'visible_to_doctors' => 'array',
        'tags' => 'array',
        'uploaded_at' => 'datetime',
        'verified_at' => 'datetime',
        'last_accessed_at' => 'datetime',
        'file_size' => 'integer',
    ];

    // Relations
    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function medicalRecord(): BelongsTo
    {
        return $this->belongsTo(MedicalRecord::class);
    }

    public function appointment(): BelongsTo
    {
        return $this->belongsTo(Appointment::class);
    }

    public function uploadedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function verifiedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function lastAccessedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'last_accessed_by');
    }

    // Boot
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($document) {
            if (empty($document->document_number)) {
                $document->document_number = 'DOC-' . strtoupper(Str::random(12));
            }

            if (empty($document->uploaded_at)) {
                $document->uploaded_at = now();
            }
        });
    }

    // Check if document is a medical image
    public function isMedicalImage(): bool
    {
        return in_array($this->document_type, [
            'radiology',
            'mri_scan',
            'ct_scan',
            'ultrasound',
            'ecg'
        ]);
    }

    // Check if document is viewable by a specific doctor
    public function isViewableByDoctor($doctorId): bool
    {
        if (!$this->is_confidential) {
            return true;
        }

        if (empty($this->visible_to_doctors)) {
            return false;
        }

        return in_array($doctorId, $this->visible_to_doctors);
    }

    // Get human-readable file size
    public function getFileSizeHuman(): string
    {
        $bytes = $this->file_size;
        $units = ['B', 'KB', 'MB', 'GB'];
        $i = 0;

        while ($bytes >= 1024 && $i < count($units) - 1) {
            $bytes /= 1024;
            $i++;
        }

        return round($bytes, 2) . ' ' . $units[$i];
    }

    // Track access
    public function trackAccess($userId)
    {
        $this->update([
            'last_accessed_by' => $userId,
            'last_accessed_at' => now(),
        ]);
    }
}
