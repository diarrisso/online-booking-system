<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Hospitalization extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'patient_id',
        'admitting_doctor_id',
        'attending_doctor_id',
        'department_id',
        'room_id',
        'bed_id',
        'admission_number',
        'admission_datetime',
        'discharge_datetime',
        'expected_discharge_date',
        'admission_type',
        'admission_reason',
        'admission_diagnosis',
        'discharge_diagnosis',
        'discharge_type',
        'discharge_instructions',
        'discharge_summary',
        'follow_up_instructions',
        'medications_prescribed',
        'status',
        'total_days',
        'total_cost',
        'vital_signs',
        'diagnosis',
        'treatment_plan',
        'isolation_required',
        'special_requirements',
        'notes',
        'invoice_id',
    ];

    protected $casts = [
        'admission_datetime' => 'datetime',
        'discharge_datetime' => 'datetime',
        'expected_discharge_date' => 'date',
        'total_days' => 'integer',
        'total_cost' => 'decimal:2',
        'vital_signs' => 'array',
        'isolation_required' => 'boolean',
    ];

    /**
     * Get the patient for this hospitalization
     */
    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    /**
     * Get the admitting doctor
     */
    public function admittingDoctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class, 'admitting_doctor_id');
    }

    /**
     * Get the attending doctor (current treating doctor)
     */
    public function attendingDoctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class, 'attending_doctor_id');
    }

    /**
     * Get the department
     */
    public function department(): BelongsTo
    {
        return $this->belongsTo(HospitalDepartment::class, 'department_id');
    }

    /**
     * Get the room
     */
    public function room(): BelongsTo
    {
        return $this->belongsTo(HospitalRoom::class, 'room_id');
    }

    /**
     * Get the bed
     */
    public function bed(): BelongsTo
    {
        return $this->belongsTo(HospitalBed::class, 'bed_id');
    }

    /**
     * Get the transfers for this hospitalization
     */
    public function transfers(): HasMany
    {
        return $this->hasMany(HospitalizationTransfer::class);
    }

    /**
     * Get the nursing notes for this hospitalization
     */
    public function nursingNotes(): HasMany
    {
        return $this->hasMany(NursingNote::class);
    }

    /**
     * Get the invoice for this hospitalization
     */
    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }

    /**
     * Scope: Active hospitalizations
     */
    #[Scope]
    protected function active(Builder $query): void
    {
        $query->whereIn('status', ['admitted', 'in_care']);
    }

    /**
     * Scope: Admitted today
     */
    #[Scope]
    protected function admittedToday(Builder $query): void
    {
        $query->whereDate('admission_datetime', now());
    }

    /**
     * Scope: Filter by status
     */
    #[Scope]
    protected function status(Builder $query, string $status): void
    {
        $query->where('status', $status);
    }

    /**
     * Scope: Filter by admission type
     */
    #[Scope]
    protected function admissionType(Builder $query, string $type): void
    {
        $query->where('admission_type', $type);
    }

    /**
     * Scope: Emergency admissions
     */
    #[Scope]
    protected function emergency(Builder $query): void
    {
        $query->where('admission_type', 'emergency');
    }

    /**
     * Scope: Scheduled admissions
     */
    #[Scope]
    protected function scheduled(Builder $query): void
    {
        $query->where('admission_type', 'scheduled');
    }

    /**
     * Scope: Pending discharge
     */
    #[Scope]
    protected function pendingDischarge(Builder $query): void
    {
        $query->where('status', 'discharge_pending');
    }

    /**
     * Scope: Completed hospitalizations (discharged or transferred)
     */
    #[Scope]
    protected function completed(Builder $query): void
    {
        $query->whereIn('status', ['discharged', 'transferred']);
    }

    /**
     * Scope: Filter by room
     */
    #[Scope]
    protected function forRoom(Builder $query, int $roomId): void
    {
        $query->where('room_id', $roomId);
    }

    /**
     * Scope: Filter by patient
     */
    #[Scope]
    protected function forPatient(Builder $query, int $patientId): void
    {
        $query->where('patient_id', $patientId);
    }

    /**
     * Scope: Search by patient name
     */
    #[Scope]
    protected function search(Builder $query, string $search): void
    {
        $query->whereHas('patient.user', function ($q) use ($search) {
            $q->where('name', 'LIKE', '%'.$search.'%');
        });
    }

    /**
     * Scope: Discharged today
     */
    #[Scope]
    protected function dischargedToday(Builder $query): void
    {
        $query->whereDate('discharge_datetime', now());
    }

    /**
     * Check if hospitalization is currently active
     */
    public function isActive(): bool
    {
        return in_array($this->status, ['admitted', 'in_care']);
    }

    /**
     * Calculate length of stay
     */
    public function calculateLengthOfStay(): int
    {
        $start = $this->admission_datetime;
        $end = $this->discharge_datetime ?? now();

        return $start->diffInDays($end) + 1; // +1 to include admission day
    }

    /**
     * Admit patient (mark as in care)
     */
    public function admit(): bool
    {
        if ($this->status !== 'admitted') {
            return false;
        }

        $this->status = 'in_care';

        return $this->save();
    }

    /**
     * Prepare for discharge
     */
    public function prepareDischarge(string $dischargeType, string $diagnosis, string $instructions): bool
    {
        if (! $this->isActive()) {
            return false;
        }

        $this->status = 'discharge_pending';
        $this->discharge_type = $dischargeType;
        $this->discharge_diagnosis = $diagnosis;
        $this->discharge_instructions = $instructions;

        return $this->save();
    }

    /**
     * Discharge patient
     */
    public function discharge(): bool
    {
        if ($this->status !== 'discharge_pending') {
            return false;
        }

        $this->discharge_datetime = now();
        $this->status = 'discharged';
        $this->total_days = $this->calculateLengthOfStay();

        // Free the bed
        if ($this->bed) {
            $this->bed->free();
        }

        // Free room capacity
        if ($this->room) {
            $this->room->freeBed();
        }

        return $this->save();
    }

    /**
     * Transfer to another department/room/bed
     */
    public function transfer(int $toDepartmentId, int $toRoomId, ?int $toBedId, string $reason, User $authorizedBy): bool
    {
        if (! $this->isActive()) {
            return false;
        }

        // Create transfer record
        HospitalizationTransfer::create([
            'hospitalization_id' => $this->id,
            'from_department_id' => $this->department_id,
            'to_department_id' => $toDepartmentId,
            'from_room_id' => $this->room_id,
            'to_room_id' => $toRoomId,
            'from_bed_id' => $this->bed_id,
            'to_bed_id' => $toBedId,
            'transfer_datetime' => now(),
            'reason' => $reason,
            'authorized_by' => $authorizedBy->id,
        ]);

        // Free old bed
        if ($this->bed) {
            $this->bed->free();
        }

        if ($this->room) {
            $this->room->freeBed();
        }

        // Update hospitalization
        $this->department_id = $toDepartmentId;
        $this->room_id = $toRoomId;
        $this->bed_id = $toBedId;

        // Occupy new bed
        if ($toBedId) {
            $newBed = HospitalBed::find($toBedId);
            $newBed?->occupy();
        }

        $newRoom = HospitalRoom::find($toRoomId);
        $newRoom?->occupyBed();

        return $this->save();
    }

    /**
     * Get current length of stay
     */
    public function getCurrentLengthOfStayAttribute(): int
    {
        return $this->calculateLengthOfStay();
    }

    /**
     * Calculate daily cost based on room rate
     */
    public function calculateDailyCost(): float
    {
        return $this->room?->daily_rate ?? 0;
    }

    /**
     * Calculate total estimated cost
     */
    public function calculateTotalCost(): float
    {
        $days = $this->calculateLengthOfStay();
        $dailyRate = $this->calculateDailyCost();

        return $days * $dailyRate;
    }

    /**
     * Update total cost
     */
    public function updateTotalCost(): bool
    {
        $this->total_cost = $this->calculateTotalCost();

        return $this->save();
    }

    /**
     * Get latest nursing note
     */
    public function getLatestNursingNote()
    {
        return $this->nursingNotes()->latest('note_datetime')->first();
    }

    /**
     * Add vital signs from nursing note
     */
    public function addVitalSigns(array $vitalSigns): bool
    {
        $currentVitalSigns = $this->vital_signs ?? [];
        $currentVitalSigns[now()->toIso8601String()] = $vitalSigns;

        $this->vital_signs = $currentVitalSigns;

        return $this->save();
    }
}
