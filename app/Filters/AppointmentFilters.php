<?php

namespace App\Filters;

/**
 * Filtres pour le modèle Appointment
 * Compatible avec Pipeline Pattern
 */
class AppointmentFilters extends QueryFilter
{
    /**
     * Recherche par nom de patient
     */
    public function search(string $value): void
    {
        $this->builder->whereHas('patient', function ($query) use ($value) {
            $query->where('first_name', 'like', "%{$value}%")
                ->orWhere('last_name', 'like', "%{$value}%")
                ->orWhere('email', 'like', "%{$value}%");
        });
    }

    /**
     * Filtre par statut
     */
    public function status(string $value): void
    {
        $this->builder->where('status', $value);
    }

    /**
     * Filtre date de début
     */
    public function fromDate(string $value): void
    {
        $this->builder->whereDate('appointment_date', '>=', $value);
    }

    /**
     * Filtre date de fin
     */
    public function toDate(string $value): void
    {
        $this->builder->whereDate('appointment_date', '<=', $value);
    }

    /**
     * Filtre par docteur
     */
    public function doctorId(int $value): void
    {
        $this->builder->where('doctor_id', $value);
    }

    /**
     * Filtre par type de rendez-vous
     */
    public function appointmentTypeId(int $value): void
    {
        $this->builder->where('appointment_type_id', $value);
    }

    /**
     * Filtre rendez-vous d'aujourd'hui
     */
    public function today(bool $value): void
    {
        if ($value) {
            $this->builder->today(); // Utilise le scope
        }
    }

    /**
     * Filtre rendez-vous à venir
     */
    public function upcoming(bool $value): void
    {
        if ($value) {
            $this->builder->upcoming(); // Utilise le scope
        }
    }

    /**
     * Filtre rendez-vous avec assurance
     */
    public function withInsurance(bool $value): void
    {
        if ($value) {
            $this->builder->withInsurance(); // Utilise le scope
        }
    }
}
