<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class PrescriptionTemplate extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'description',
        'doctor_id',
        'category',
        'medications',
        'general_instructions',
        'warnings',
        'is_renewable',
        'prescription_type',
        'requires_id_verification',
        'is_narcotic',
        'usage_count',
        'last_used_at',
        'is_public',
        'is_active',
        'created_by',
    ];

    protected $casts = [
        'medications' => 'array',
        'is_renewable' => 'boolean',
        'requires_id_verification' => 'boolean',
        'is_narcotic' => 'boolean',
        'is_public' => 'boolean',
        'is_active' => 'boolean',
        'usage_count' => 'integer',
        'last_used_at' => 'datetime',
    ];

    // Relations
    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Increment usage count when template is used
    public function incrementUsage()
    {
        $this->increment('usage_count');
        $this->update(['last_used_at' => now()]);
    }

    // Scope to get templates available for a doctor
    public function scopeAvailableFor($query, $doctorId)
    {
        return $query->where('is_active', true)
            ->where(function ($q) use ($doctorId) {
                $q->where('is_public', true)
                    ->orWhere('doctor_id', $doctorId);
            });
    }
}
