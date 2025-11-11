<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * Appointment Model avec scopes Laravel 12
 */
class Appointment extends Model
{
    // ... vos attributs existants ...

    /**
     * Scope: Rendez-vous d'aujourd'hui
     * Usage: Appointment::today()->get()
     */
    public function scopeToday(Builder $query): Builder
    {
        return $query->whereDate('appointment_date', today());
    }

    /**
     * Scope: Rendez-vous à venir
     * Usage: Appointment::upcoming()->get()
     */
    public function scopeUpcoming(Builder $query): Builder
    {
        return $query->whereDate('appointment_date', '>=', today())
            ->whereNotIn('status', ['cancelled', 'completed']);
    }

    /**
     * Scope: Rendez-vous passés
     * Usage: Appointment::past()->get()
     */
    public function scopePast(Builder $query): Builder
    {
        return $query->where(function (Builder $q) {
            $q->whereDate('appointment_date', '<', today())
                ->orWhere('status', 'completed');
        });
    }

    /**
     * Scope: Filtrer par docteur
     * Usage: Appointment::forDoctor(1)->get()
     */
    public function scopeForDoctor(Builder $query, int $doctorId): Builder
    {
        return $query->where('doctor_id', $doctorId);
    }

    /**
     * Scope: Rendez-vous en attente de confirmation
     * Usage: Appointment::pendingConfirmation()->get()
     */
    public function scopePendingConfirmation(Builder $query): Builder
    {
        return $query->where('status', 'pending')
            ->whereDate('appointment_date', '>=', today());
    }

    /**
     * Scope: Rendez-vous confirmés
     * Usage: Appointment::confirmed()->get()
     */
    public function scopeConfirmed(Builder $query): Builder
    {
        return $query->where('status', 'confirmed');
    }

    /**
     * Scope: Rendez-vous cette semaine
     * Usage: Appointment::thisWeek()->get()
     */
    public function scopeThisWeek(Builder $query): Builder
    {
        return $query->whereBetween('appointment_date', [
            now()->startOfWeek(),
            now()->endOfWeek(),
        ]);
    }

    /**
     * Scope: Rendez-vous ce mois
     * Usage: Appointment::thisMonth()->get()
     */
    public function scopeThisMonth(Builder $query): Builder
    {
        return $query->whereYear('appointment_date', now()->year)
            ->whereMonth('appointment_date', now()->month);
    }

    /**
     * Scope: Filtrer par plage de dates
     * Usage: Appointment::betweenDates('2025-01-01', '2025-01-31')->get()
     */
    public function scopeBetweenDates(Builder $query, string $from, string $to): Builder
    {
        return $query->whereBetween('appointment_date', [$from, $to]);
    }

    /**
     * Scope: Avec assurance
     * Usage: Appointment::withInsurance()->get()
     */
    public function scopeWithInsurance(Builder $query): Builder
    {
        return $query->whereNotNull('insurance_id');
    }
}
