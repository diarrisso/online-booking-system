<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    // ... vos attributs existants ...

    /**
     * Scope pour les rendez-vous d'aujourd'hui
     */
    public function scopeToday(Builder $query): void
    {
        $query->whereDate('appointment_date', today());
    }

    /**
     * Scope pour les rendez-vous à venir
     */
    public function scopeUpcoming(Builder $query): void
    {
        $query->whereDate('appointment_date', '>=', today())
            ->whereNotIn('status', ['cancelled', 'completed']);
    }

    /**
     * Scope pour les rendez-vous passés
     */
    public function scopePast(Builder $query): void
    {
        $query->whereDate('appointment_date', '<', today())
            ->orWhere('status', 'completed');
    }

    /**
     * Scope pour filtrer par docteur
     */
    public function scopeForDoctor(Builder $query, int $doctorId): void
    {
        $query->where('doctor_id', $doctorId);
    }

    /**
     * Scope pour les rendez-vous en attente de confirmation
     */
    public function scopePendingConfirmation(Builder $query): void
    {
        $query->where('status', 'pending')
            ->whereDate('appointment_date', '>=', today());
    }
}
