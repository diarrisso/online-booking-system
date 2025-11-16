<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class PatientDocument extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'patient_id',
        'user_id',
        'uploaded_by',
        'uploaded_by_partner_id',
        'uploaded_by_partner_name',
        'title',
        'description',
        'file_name',
        'file_path',
        'file_type',
        'document_type',
        'mime_type',
        'file_size',
        'document_date',
        'is_shared_with_patient',
        'is_encrypted',
        'encryption_algorithm',
        'encrypted_at',
        'status',
        'metadata',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'document_date' => 'date',
        'is_shared_with_patient' => 'boolean',
        'is_encrypted' => 'boolean',
        'encrypted_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
        'metadata' => 'array',
    ];

    /**
     * File type constants
     */
    const TYPE_PRESCRIPTION = 'prescription';

    const TYPE_LAB_RESULT = 'lab_result';

    const TYPE_SCAN = 'scan';

    const TYPE_INVOICE = 'invoice';

    const TYPE_INSURANCE = 'insurance';

    const TYPE_CONSENT_FORM = 'consent_form';

    const TYPE_MEDICAL_HISTORY = 'medical_history';

    const TYPE_OTHER = 'other';

    /**
     * Get all available file types
     */
    public static function getFileTypes(): array
    {
        return [
            self::TYPE_PRESCRIPTION => 'Ordonnance',
            self::TYPE_LAB_RESULT => 'Résultats d\'analyses',
            self::TYPE_SCAN => 'Imagerie médicale',
            self::TYPE_INVOICE => 'Facture',
            self::TYPE_INSURANCE => 'Document d\'assurance',
            self::TYPE_CONSENT_FORM => 'Formulaire de consentement',
            self::TYPE_MEDICAL_HISTORY => 'Historique médical',
            self::TYPE_OTHER => 'Autre',
        ];
    }

    /**
     * Get the patient that owns the document
     */
    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    /**
     * Get the user who uploaded the document
     */
    public function uploadedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    /**
     * Get the file size in human-readable format
     */
    public function getFileSizeHumanAttribute(): string
    {
        $bytes = $this->file_size;

        if ($bytes >= 1073741824) {
            return number_format($bytes / 1073741824, 2).' GB';
        } elseif ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2).' MB';
        } elseif ($bytes >= 1024) {
            return number_format($bytes / 1024, 2).' KB';
        } else {
            return $bytes.' bytes';
        }
    }

    /**
     * Get the document type label
     */
    public function getFileTypeLabelAttribute(): string
    {
        return self::getFileTypes()[$this->file_type] ?? 'Inconnu';
    }

    /**
     * Get the full URL to download the document
     */
    public function getDownloadUrlAttribute(): string
    {
        return route('api.documents.download', $this->id);
    }

    /**
     * Check if the document is an image
     */
    public function isImage(): bool
    {
        return str_starts_with($this->mime_type, 'image/');
    }

    /**
     * Check if the document is a PDF
     */
    public function isPdf(): bool
    {
        return $this->mime_type === 'application/pdf';
    }

    /**
     * Get the file icon based on mime type
     */
    public function getFileIconAttribute(): string
    {
        if ($this->isImage()) {
            return 'image';
        } elseif ($this->isPdf()) {
            return 'file-pdf';
        } elseif (str_starts_with($this->mime_type, 'video/')) {
            return 'video';
        } else {
            return 'file';
        }
    }

    /**
     * Delete the document file from storage when model is deleted
     *
     * @return void
     */
    protected static function boot()
    {
        parent::boot();

        static::deleting(function ($document) {
            // Only delete file on force delete (not soft delete)
            if ($document->isForceDeleting() && Storage::exists($document->file_path)) {
                Storage::delete($document->file_path);
            }
        });
    }

    // ============================================================================
    // SCOPES - Spatie Query Builder Support
    // ============================================================================

    /**
     * Filter documents for a specific patient
     */
    #[Scope]
    public function forPatient(Builder $query, int $patientId): Builder
    {
        return $query->where('patient_id', $patientId);
    }

    /**
     * Filter documents by file type
     */
    #[Scope]
    public function byFileType(Builder $query, string $fileType): Builder
    {
        return $query->where('file_type', $fileType);
    }

    /**
     * Search documents by title, description, or filename
     */
    #[Scope]
    public function search(Builder $query, string $search): Builder
    {
        return $query->where(function ($q) use ($search) {
            $q->where('title', 'like', "%{$search}%")
                ->orWhere('description', 'like', "%{$search}%")
                ->orWhere('file_name', 'like', "%{$search}%");
        });
    }

    /**
     * Filter documents shared with patient
     */
    #[Scope]
    public function sharedWithPatient(Builder $query): Builder
    {
        return $query->where('is_shared_with_patient', true);
    }

    /**
     * Filter encrypted documents
     */
    #[Scope]
    public function encrypted(Builder $query): Builder
    {
        return $query->where('is_encrypted', true);
    }

    /**
     * Filter documents uploaded this month
     */
    #[Scope]
    public function thisMonth(Builder $query): Builder
    {
        return $query->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year);
    }
}
