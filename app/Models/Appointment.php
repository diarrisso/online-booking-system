<?php

namespace App\Models;


use App\Models\AppointmentStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;


class Appointment extends Model
{
    use softDeletes;

    protected $fillable = [
        'user_id',
        'appointment_type_id',
        'insurance_id',
        'doctor_id',
        'time_slot_id',
        'appointment_date',
        'reason',
        'status',
        'notes',
    ];

    protected $casts = [
        'is_first_visite' => 'boolean'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }


    public function patient() : belongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function doctor() : belongsTo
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




}
