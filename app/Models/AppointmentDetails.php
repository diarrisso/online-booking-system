<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AppointmentDetails extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = "appointments_details";

    protected $fillable = [
        'first_name',
        'last_name',
        'gender',
        'birth_date',
        'email',
        'phone',
        'message',
        'insurance_type',
        'appointment_type',
        'doctor',
        'appointment_date',
        'appointment_time',
        'formatted_date',
        'status',
        'reference_number'
    ];

    protected $casts = [
        'birth_date' => 'date',
        'appointment_date' => 'date',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($appointment) {
            $appointment->reference_number = 'APPT-' . strtoupper(uniqid());
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

