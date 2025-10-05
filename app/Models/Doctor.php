<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Doctor extends Model
{

    use HasFactory, SoftDeletes;


    protected $fillable = [
        'user_id',
        'full_name',
        'specialty' ,
        'email',
        'phone',
        'address',
        'city',
        'state' ,
        'country' ,
        'postal_code',
    ];

    public function user():  belongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function timeSlots(): hasMany
    {
        return $this->hasMany(TimeSlot::class);
    }

    public function appointments(): hasMany
    {
        return $this->hasMany(Appointment::class);
    }

    public function patients(): BelongsToMany
    {
        return $this->belongsToMany(Patient::class, 'doctor_patient')->withTimestamps();
    }

    public function primaryPatients(): hasMany
    {
        return $this->hasMany(Patient::class, 'primary_doctor_id');
    }

    public function secondaryPatients(): belongsToMany
    {
        return $this->patients()->wherePivotNot('patient_id', function ($query) {
            $query->select('primary_doctor_id')->from('patients');
        });
    }


    public function allPatients()
    {
        return $this->generalePatients->merge($this->OthersPatients);
    }




}
