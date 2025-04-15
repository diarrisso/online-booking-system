<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class AppointmentRequest extends Model
{
    use SoftDeletes;



    protected $fillable = [
        'first_name',
        'last_name',
        'gender',
        'birth_date',
        'email',
        'phone',
        'message',
        'insurance_type',
        'appointment_type_id',
        'doctor_id',
        'appointment_date',
        'appointment_time',
        'formatted_date',
        'status',
        'reference_number',
    ];


    protected $casts = [
        'birth_date' => 'date',
        'appointment_date' => 'date',
        'appointment_time' => 'datetime:H:i',
    ];


    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class);
    }

    public function appointmentType(): BelongsTo
    {
        return $this->belongsTo(AppointmentType::class);
    }

    public function getIsCompletedAttribute()
    {
        return $this->status === 'abgeschlossen';
    }

}
