<?php

namespace App\Models;

use App\Enums\InsuranceType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;


class Insurance extends Model
{
    /** @use HasFactory<\Database\Factories\InsuranceFactory> */
    use HasFactory;
    protected $fillable = [
        'name',
        'types',
    ];


    protected function casts(): array
    {
        return [
            'types' => InsuranceType::class
        ];
    }

    public function patients(): BelongsToMany
    {
        return $this->belongsToMany(Patient::class, 'patient_insurance')
            ->withPivot(['policy_number', 'start_date', 'end_date', 'is_primary'])
            ->withTimestamps();
    }


    public function appointmentTypes(): BelongsToMany
    {
        return $this->belongsToMany(AppointmentType::class, 'insurance_appointment_type')
            ->withPivot('is_covered', 'coverage_percentage', 'patient_cost', 'notes')
            ->withTimestamps();
    }

    public function coveredAppointmentTypes(): BelongsToMany
    {
        return $this->appointmentTypes()
            ->wherePivot('is_covered', true)
            ->withPivot('coverage_percentage', 'patient_cost', 'notes');
    }

}
