<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class AccessLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'user_role',
        'patient_id',
        'resource_type',
        'resource_id',
        'resource_title',
        'action',
        'description',
        'changes',
        'metadata',
        'ip_address',
        'user_agent',
        'device_type',
        'browser',
        'platform',
        'location',
        'session_id',
        'accessed_at',
        'duration_seconds',
        'is_legitimate_access',
        'justification',
        'is_flagged',
        'flag_reason',
    ];

    protected $casts = [
        'changes' => 'array',
        'metadata' => 'array',
        'accessed_at' => 'datetime',
        'duration_seconds' => 'integer',
        'is_legitimate_access' => 'boolean',
        'is_flagged' => 'boolean',
    ];

    // Relations
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function resource(): MorphTo
    {
        return $this->morphTo();
    }

    // Scopes
    public function scopeForUser($query, int $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeForPatient($query, int $patientId)
    {
        return $query->where('patient_id', $patientId);
    }

    public function scopeForResource($query, string $resourceType, int $resourceId)
    {
        return $query->where('resource_type', $resourceType)
            ->where('resource_id', $resourceId);
    }

    public function scopeFlagged($query)
    {
        return $query->where('is_flagged', true);
    }

    public function scopeSuspicious($query)
    {
        return $query->where('is_legitimate_access', false)
            ->orWhere('is_flagged', true);
    }

    public function scopeRecent($query, int $days = 7)
    {
        return $query->where('accessed_at', '>=', now()->subDays($days));
    }

    // Helpers
    public function flag(string $reason): void
    {
        $this->update([
            'is_flagged' => true,
            'flag_reason' => $reason,
        ]);
    }

    public function unflag(): void
    {
        $this->update([
            'is_flagged' => false,
            'flag_reason' => null,
        ]);
    }

    public function markLegitimate(string $justification): void
    {
        $this->update([
            'is_legitimate_access' => true,
            'justification' => $justification,
            'is_flagged' => false,
        ]);
    }

    public static function logAccess(array $data): self
    {
        return self::create(array_merge($data, [
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'session_id' => session()->getId(),
            'accessed_at' => now(),
        ]));
    }

    public static function logResourceAccess(
        int $userId,
        Model $resource,
        string $action,
        ?array $changes = null,
        ?string $description = null
    ): self {
        $data = [
            'user_id' => $userId,
            'user_role' => auth()->user()?->role,
            'resource_type' => get_class($resource),
            'resource_id' => $resource->id,
            'resource_title' => $resource->title ?? $resource->name ?? null,
            'action' => $action,
            'description' => $description,
            'changes' => $changes,
        ];

        // If resource is related to a patient, record patient_id
        if (method_exists($resource, 'patient')) {
            $data['patient_id'] = $resource->patient_id ?? $resource->patient?->id;
        }

        return self::logAccess($data);
    }
}
