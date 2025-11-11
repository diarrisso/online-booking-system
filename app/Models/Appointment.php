<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Appointment extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'appointment_type_id',
        'insurance_id',
        'doctor_id',
        'time_slot_id',
        'appointment_date',
        'appointment_time',
        'reason',
        'status',
        'notes',
        'patient_id',
        'confirmation_token',
        'token_expires_at',
        'confirmed_at',
        'cancellation_reason',
        'appointment_reference_number',
        'is_first_visit',
    ];

    protected $dates = [
        'date',
        'token_expires_at',
        'confirmed_at',
    ];

    protected $casts = [
        'is_first_visite' => 'boolean',
        'token_expires_at' => 'datetime',
        'confirmed_at' => 'datetime',
        'date' => 'datetime',

    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($appointment) {
            $appointment->reference = 'TERMIN-'.mt_rand(1000, 9999).'-'.strtoupper(Str::random(4));
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function appointmentType(): BelongsTo
    {
        return $this->belongsTo(AppointmentType::class);
    }

    public function patient(): belongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function doctor(): belongsTo
    {
        return $this->belongsTo(Doctor::class);
    }

    public function timeSlot(): belongsTo
    {
        return $this->belongsTo(TimeSlot::class);
    }

    public function treatment(): belongsTo
    {
        return $this->belongsTo(Treatment::class);
    }

    public function insurance(): belongsTo
    {
        return $this->belongsTo(Insurance::class);
    }

    public function waitingRoom(): HasOne
    {
        return $this->hasOne(WaitingRoom::class);
    }

    public function medicalRecords(): HasMany
    {
        return $this->hasMany(MedicalRecord::class);
    }

    public function prescriptions(): HasMany
    {
        return $this->hasMany(Prescription::class);
    }

    public function generateConfirmAppointmentToken()
    {
        $this->confirmation_token = Str::random(64);
        $this->token_expires_at = now()->addHours(24);
        $this->save();

        return $this->confirmation_token;
    }

    public function isConfirmAppointmentValid(): bool
    {
        return $this->token_expires_at > now();
    }

    public function appointmentConfirm(): bool
    {
        if ($this->isConfirmAppointmentValid()) {

            $this->confirmed_at = now();
            $this->save();

            return true;

        }

        return false;
    }

    /**
     * Scope: Appointments for today
     * Usage: Appointment::today()->get()
     */
    #[Scope]
    public function today(Builder $query): Builder
    {
        return $query->whereDate('appointment_date', Carbon::today());
    }

    /**
     * Scope: Upcoming appointments
     * Usage: Appointment::upcoming()->get()
     */
    #[Scope]
    public function upcoming(Builder $query): Builder
    {
        return $query->whereDate('appointment_date', '>=', Carbon::today())
            ->whereNotIn('status', ['cancelled', 'completed']);
    }

    /**
     * Scope: Past appointments
     * Usage: Appointment::past()->get()
     */
    #[Scope]
    public function past(Builder $query): Builder
    {
        return $query->where(function (Builder $q) {
            $q->whereDate('appointment_date', '<', Carbon::today())
                ->orWhere('status', 'completed');
        });
    }

    /**
     * Scope: Filter by doctor
     * Usage: Appointment::forDoctor(1)->get()
     */
    #[Scope]
    public function forDoctor(Builder $query, int $doctorId): Builder
    {
        return $query->where('doctor_id', $doctorId);
    }

    /**
     * Scope: Pending confirmation appointments
     * Usage: Appointment::pendingConfirmation()->get()
     */
    #[Scope]
    public function pendingConfirmation(Builder $query): Builder
    {
        return $query->where('status', 'pending')
            ->whereDate('appointment_date', '>=', Carbon::today());
    }

    /**
     * Scope: Confirmed appointments
     * Usage: Appointment::confirmed()->get()
     */
    #[Scope]
    public function confirmed(Builder $query): Builder
    {
        return $query->where('status', 'confirmed');
    }

    /**
     * Scope: Appointments this week
     * Usage: Appointment::thisWeek()->get()
     */
    #[Scope]
    public function thisWeek(Builder $query): Builder
    {
        return $query->whereBetween('appointment_date', [
            Carbon::now()->startOfWeek(),
            Carbon::now()->endOfWeek(),
        ]);
    }

    /**
     * Scope: Appointments this month
     * Usage: Appointment::thisMonth()->get()
     */
    #[Scope]
    public function thisMonth(Builder $query): Builder
    {
        return $query->whereYear('appointment_date', Carbon::now()->year)
            ->whereMonth('appointment_date', Carbon::now()->month);
    }

    /**
     * Scope: Filter by date range
     * Usage: Appointment::betweenDates('2025-01-01', '2025-01-31')->get()
     */
    #[Scope]
    public function betweenDates(Builder $query, string $from, string $to): Builder
    {
        return $query->whereBetween('appointment_date', [$from, $to]);
    }

    /**
     * Scope: Appointments with insurance
     * Usage: Appointment::withInsurance()->get()
     */
    #[Scope]
    public function withInsurance(Builder $query): Builder
    {
        return $query->whereNotNull('insurance_id');
    }

    /**
     * Scope: Cancelled appointments
     * Usage: Appointment::cancelled()->get()
     */
    #[Scope]
    public function cancelled(Builder $query): Builder
    {
        return $query->where('status', 'cancelled');
    }

    /**
     * Scope: Search appointments by patient name
     * Usage: Appointment::searchPatient('john')->get()
     */
    #[Scope]
    public function searchPatient(Builder $query, string $search): Builder
    {
        return $query->whereHas('patient', function (Builder $q) use ($search) {
            $q->where('first_name', 'like', "%{$search}%")
                ->orWhere('last_name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%");
        });
    }
}
