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
        'country',
        'region',
        'language',
        'medications',
        'general_instructions',
        'warnings',
        'layout_config',
        'is_renewable',
        'prescription_type',
        'requires_id_verification',
        'is_narcotic',
        'usage_count',
        'last_used_at',
        'is_public',
        'is_system_template',
        'template_code',
        'is_active',
        'created_by',
    ];

    protected $casts = [
        'medications' => 'array',
        'layout_config' => 'array',
        'is_renewable' => 'boolean',
        'requires_id_verification' => 'boolean',
        'is_narcotic' => 'boolean',
        'is_public' => 'boolean',
        'is_system_template' => 'boolean',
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
                    ->orWhere('is_system_template', true)
                    ->orWhere('doctor_id', $doctorId);
            });
    }

    // Scope to get system templates
    public function scopeSystemTemplates($query)
    {
        return $query->where('is_system_template', true)->where('is_active', true);
    }

    // Scope by country
    public function scopeForCountry($query, string $country)
    {
        return $query->where('country', $country);
    }

    // Scope by region
    public function scopeForRegion($query, string $region)
    {
        return $query->where('region', $region);
    }

    // Scope by language
    public function scopeInLanguage($query, string $language)
    {
        return $query->where('language', $language);
    }
}
