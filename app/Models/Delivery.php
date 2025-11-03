<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Delivery extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'patient_id', 'doctor_id', 'delivery_room_id', 'hospitalization_id',
        'admission_number', 'admission_datetime', 'delivery_datetime', 'discharge_datetime',
        'delivery_type', 'pregnancy_type', 'had_epidural', 'gestational_weeks',
        'baby_details', 'complications', 'delivery_notes', 'post_delivery_notes',
        'status', 'total_cost',
    ];

    protected $casts = [
        'admission_datetime' => 'datetime',
        'delivery_datetime' => 'datetime',
        'discharge_datetime' => 'datetime',
        'had_epidural' => 'boolean',
        'gestational_weeks' => 'integer',
        'baby_details' => 'array',
        'complications' => 'array',
        'total_cost' => 'decimal:2',
    ];

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class);
    }

    public function deliveryRoom(): BelongsTo
    {
        return $this->belongsTo(DeliveryRoom::class);
    }

    public function hospitalization(): BelongsTo
    {
        return $this->belongsTo(Hospitalization::class);
    }

    public function scopeToday($query)
    {
        return $query->whereDate('delivery_datetime', now());
    }

    public function scopeActive($query)
    {
        return $query->whereIn('status', ['admitted', 'in_labor']);
    }

    public function startLabor(): bool
    {
        $this->status = 'in_labor';

        return $this->save();
    }

    public function markDelivered(): bool
    {
        $this->status = 'delivered';
        $this->delivery_datetime = now();

        return $this->save();
    }
}
