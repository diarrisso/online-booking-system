<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class AppointmentType extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'duration',
        'description',
    ];

    public function appointments(): HasMany|AppointmentType
    {
        return $this->hasMany(Appointment::class);
    }

    public function insurances(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(Insurance::class.'insurance_appointment_type')->withPivot('is_covered', 'coverage_percentage', 'patient_cost', 'notes')
            ->withTimestamps();
    }

    public function isCoveredBy(Insurance $insurance)
    {
        $pivot = $this->insurances()
            ->where('insurance_id', $insurance->id)
            ->first()?->pivot;

        return $pivot && (bool) $pivot->is_covered;
    }

    public function getPatientCost(Insurance $insurance)
    {
        $pivot = $this->insurances()
            ->where('insurance_id', $insurance->id)
            ->first()?->pivot;

        return $pivot ? $pivot->patient_cost : null;
    }
}
