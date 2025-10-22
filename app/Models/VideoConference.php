<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class VideoConference extends Model
{
    use HasFactory;

    protected $fillable = [
        'appointment_id',
        'meeting_id',
        'meeting_link',
        'host_id',
        'patient_id',
        'scheduled_at',
        'started_at',
        'ended_at',
        'duration_minutes',
        'status',
        'meeting_password',
        'notes',
    ];

    protected $casts = [
        'scheduled_at' => 'datetime',
        'started_at' => 'datetime',
        'ended_at' => 'datetime',
    ];

    /**
     * Boot the model
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($videoConference) {
            if (empty($videoConference->meeting_id)) {
                $videoConference->meeting_id = 'meet_'.Str::random(20);
            }
        });
    }

    /**
     * Get the appointment associated with this video conference
     */
    public function appointment(): BelongsTo
    {
        return $this->belongsTo(Appointment::class);
    }

    /**
     * Get the host (doctor) of the video conference
     */
    public function host(): BelongsTo
    {
        return $this->belongsTo(User::class, 'host_id');
    }

    /**
     * Get the patient of the video conference
     */
    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    /**
     * Start the video conference
     */
    public function start(): void
    {
        $this->update([
            'status' => 'active',
            'started_at' => now(),
        ]);
    }

    /**
     * End the video conference
     */
    public function end(): void
    {
        $startedAt = $this->started_at ?? now();
        $duration = now()->diffInMinutes($startedAt);

        $this->update([
            'status' => 'completed',
            'ended_at' => now(),
            'duration_minutes' => $duration,
        ]);
    }

    /**
     * Cancel the video conference
     */
    public function cancel(): void
    {
        $this->update([
            'status' => 'cancelled',
        ]);
    }

    /**
     * Generate Jitsi Meet link
     */
    public function generateMeetingLink(): string
    {
        // Using free Jitsi Meet server
        $jitsiDomain = config('services.jitsi.domain', 'meet.jit.si');
        $roomName = $this->meeting_id;

        return "https://{$jitsiDomain}/{$roomName}";
    }

    /**
     * Scope to get active conferences
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope to get scheduled conferences
     */
    public function scopeScheduled($query)
    {
        return $query->where('status', 'scheduled');
    }

    /**
     * Scope to get upcoming conferences
     */
    public function scopeUpcoming($query)
    {
        return $query->where('status', 'scheduled')
            ->where('scheduled_at', '>', now());
    }
}
