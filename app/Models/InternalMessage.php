<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InternalMessage extends Model
{
    use HasFactory;

    protected $fillable = [
        'from_user_id',
        'to_user_id',
        'to_role',
        'patient_id',
        'appointment_id',
        'consultation_id',
        'subject',
        'message',
        'priority',
        'type',
        'read_at',
        'processed_at',
        'processed_by',
        'response',
    ];

    protected $casts = [
        'read_at' => 'datetime',
        'processed_at' => 'datetime',
    ];

    public function fromUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'from_user_id');
    }

    public function toUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'to_user_id');
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function appointment(): BelongsTo
    {
        return $this->belongsTo(Appointment::class);
    }

    public function consultation(): BelongsTo
    {
        return $this->belongsTo(Consultation::class);
    }

    public function processedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'processed_by');
    }

    /**
     * Mark message as read
     */
    public function markAsRead(): void
    {
        if (! $this->read_at) {
            $this->update(['read_at' => now()]);
        }
    }

    /**
     * Mark message as processed
     */
    public function markAsProcessed(int $userId, ?string $response = null): void
    {
        $this->update([
            'processed_at' => now(),
            'processed_by' => $userId,
            'response' => $response,
        ]);
    }

    /**
     * Check if message is unread
     */
    public function isUnread(): bool
    {
        return is_null($this->read_at);
    }

    /**
     * Check if message is processed
     */
    public function isProcessed(): bool
    {
        return ! is_null($this->processed_at);
    }
}
