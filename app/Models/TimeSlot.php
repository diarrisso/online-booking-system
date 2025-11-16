<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class TimeSlot extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'doctor_id',
        'date',
        'start_time',
        'end_time',
        'day_of_week',
        'is_available',
    ];

    protected $casts = [
        'date' => 'date',
        'start_time' => 'datetime:H:i',
        'end_time' => 'datetime:H:i',
        'is_available' => 'boolean',
    ];

    public function doctor(): belongsTo
    {
        return $this->belongsTo(Doctor::class);
    }

    public function appointment(): hasOne
    {
        return $this->hasOne(Appointment::class);
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    // ============================================================================
    // SCOPES - Spatie Query Builder Support
    // ============================================================================

    /**
     * Filter time slots by doctor
     */
    #[Scope]
    public function forDoctor(Builder $query, int $doctorId): Builder
    {
        return $query->where('doctor_id', $doctorId);
    }

    /**
     * Filter time slots by specific date
     */
    #[Scope]
    public function onDate(Builder $query, string $date): Builder
    {
        return $query->whereDate('date', $date);
    }

    /**
     * Filter available time slots
     */
    #[Scope]
    public function available(Builder $query): Builder
    {
        return $query->where('is_available', true);
    }

    /**
     * Filter unavailable time slots
     */
    #[Scope]
    public function unavailable(Builder $query): Builder
    {
        return $query->where('is_available', false);
    }

    /**
     * Filter time slots for today
     */
    #[Scope]
    public function today(Builder $query): Builder
    {
        return $query->whereDate('date', today());
    }

    /**
     * Filter upcoming time slots (today and future)
     */
    #[Scope]
    public function upcoming(Builder $query): Builder
    {
        return $query->whereDate('date', '>=', today());
    }

    /**
     * Filter past time slots
     */
    #[Scope]
    public function past(Builder $query): Builder
    {
        return $query->whereDate('date', '<', today());
    }

    /**
     * Filter time slots for this week
     */
    #[Scope]
    public function thisWeek(Builder $query): Builder
    {
        return $query->whereBetween('date', [
            now()->startOfWeek(),
            now()->endOfWeek(),
        ]);
    }

    /**
     * Filter time slots for this month
     */
    #[Scope]
    public function thisMonth(Builder $query): Builder
    {
        return $query->whereMonth('date', now()->month)
            ->whereYear('date', now()->year);
    }

    /**
     * Filter time slots by day of week (0=Sunday, 6=Saturday)
     */
    #[Scope]
    public function byDayOfWeek(Builder $query, int $dayOfWeek): Builder
    {
        return $query->where('day_of_week', $dayOfWeek);
    }

    /**
     * Filter time slots with appointments
     */
    #[Scope]
    public function withAppointment(Builder $query): Builder
    {
        return $query->whereHas('appointments');
    }

    /**
     * Filter time slots without appointments
     */
    #[Scope]
    public function withoutAppointment(Builder $query): Builder
    {
        return $query->whereDoesntHave('appointments');
    }

    /**
     * Filter time slots between two dates
     */
    #[Scope]
    public function betweenDates(Builder $query, string $startDate, string $endDate): Builder
    {
        return $query->whereBetween('date', [$startDate, $endDate]);
    }
}
