<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Treatment extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'patient_id',
        'appointment_id',
        'doctor_id',
        'name',
        'description',
        'start_date',
        'end_date',
        'status',
        'notes',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    public function patient(): belongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function appointment(): belongsTo
    {
        return $this->belongsTo(Appointment::class);
    }

    public function doctor(): belongsTo
    {
        return $this->belongsTo(Doctor::class);
    }
}
