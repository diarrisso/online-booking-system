<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * Patient Model avec scopes Laravel 12
 */
class Patient extends Model
{
    // ... vos attributs existants ...

    /**
     * Scope: Patients actifs
     * Usage: Patient::active()->get()
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->whereNull('deleted_at')
            ->whereHas('user', fn (Builder $q) => $q->where('active', true));
    }

    /**
     * Scope: Patients avec assurance
     * Usage: Patient::hasInsurance()->get()
     */
    public function scopeHasInsurance(Builder $query): Builder
    {
        return $query->whereNotNull('insurance_number')
            ->whereNotNull('insurance_provider');
    }

    /**
     * Scope: Filtrer par tranche d'âge
     * Usage: Patient::ageRange(18, 65)->get()
     */
    public function scopeAgeRange(Builder $query, int $minAge, int $maxAge): Builder
    {
        return $query->whereBetween('date_of_birth', [
            now()->subYears($maxAge)->format('Y-m-d'),
            now()->subYears($minAge)->format('Y-m-d'),
        ]);
    }

    /**
     * Scope: Recherche full-text
     * Usage: Patient::fullTextSearch('John Doe')->get()
     */
    public function scopeFullTextSearch(Builder $query, string $search): Builder
    {
        return $query->where(function (Builder $q) use ($search) {
            $q->where('first_name', 'like', "%{$search}%")
                ->orWhere('last_name', 'like', "%{$search}%")
                ->orWhere('phone', 'like', "%{$search}%")
                ->orWhere('national_id', 'like', "%{$search}%")
                ->orWhereHas('user', fn (Builder $subQ) => $subQ->where('email', 'like', "%{$search}%")
                );
        });
    }

    /**
     * Scope: Patients avec rendez-vous à venir
     * Usage: Patient::withUpcomingAppointments()->get()
     */
    public function scopeWithUpcomingAppointments(Builder $query): Builder
    {
        return $query->whereHas('appointments', function (Builder $q) {
            $q->whereDate('appointment_date', '>=', today())
                ->whereNotIn('status', ['cancelled', 'completed']);
        });
    }

    /**
     * Scope: Patients sans médecin traitant
     * Usage: Patient::withoutPrimaryDoctor()->get()
     */
    public function scopeWithoutPrimaryDoctor(Builder $query): Builder
    {
        return $query->whereNull('primary_doctor_id');
    }

    /**
     * Scope: Filtrer par docteur
     * Usage: Patient::forDoctor(1)->get()
     */
    public function scopeForDoctor(Builder $query, int $doctorId): Builder
    {
        return $query->where('primary_doctor_id', $doctorId);
    }

    /**
     * Scope: Patients créés récemment (7 derniers jours)
     * Usage: Patient::recentlyCreated()->get()
     */
    public function scopeRecentlyCreated(Builder $query): Builder
    {
        return $query->where('created_at', '>=', now()->subDays(7));
    }
}
