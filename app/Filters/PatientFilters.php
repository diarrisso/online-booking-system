<?php

namespace App\Filters;

class PatientFilters extends QueryFilter
{
    /**
     * Filtre de recherche
     */
    public function search(string $value): void
    {
        $this->builder->where(function ($query) use ($value) {
            $query->where('first_name', 'like', "%{$value}%")
                ->orWhere('last_name', 'like', "%{$value}%")
                ->orWhere('phone', 'like', "%{$value}%")
                ->orWhere('national_id', 'like', "%{$value}%")
                ->orWhereHas('user', function ($q) use ($value) {
                    $q->where('email', 'like', "%{$value}%");
                });
        });
    }

    /**
     * Filtre par genre
     */
    public function gender(string $value): void
    {
        $this->builder->where('gender', $value);
    }

    /**
     * Filtre par groupe sanguin
     */
    public function bloodType(string $value): void
    {
        $this->builder->where('blood_type', $value);
    }

    /**
     * Filtre par médecin traitant
     */
    public function primaryDoctorId(int $value): void
    {
        $this->builder->where('primary_doctor_id', $value);
    }

    /**
     * Filtre par ville
     */
    public function city(string $value): void
    {
        $this->builder->where('city', 'like', "%{$value}%");
    }

    /**
     * Filtre patients actifs uniquement
     */
    public function active(bool $value): void
    {
        if ($value) {
            $this->builder->active(); // Utilise le scope du modèle
        }
    }

    /**
     * Filtre par tranche d'âge
     */
    public function minAge(int $value): void
    {
        $maxDate = now()->subYears($value)->format('Y-m-d');
        $this->builder->where('date_of_birth', '<=', $maxDate);
    }

    public function maxAge(int $value): void
    {
        $minDate = now()->subYears($value)->format('Y-m-d');
        $this->builder->where('date_of_birth', '>=', $minDate);
    }
}
