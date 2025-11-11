<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;

/**
 * Trait pour ajouter des capacités de filtrage aux modèles
 * Compatible avec les scopes Laravel 12
 */
trait Filterable
{
    /**
     * Applique des filtres depuis un tableau de paramètres
     *
     * Usage:
     * Patient::filter($request->all())->get()
     */
    public function scopeFilter(Builder $query, array $filters): Builder
    {
        foreach ($filters as $key => $value) {
            // Ignorer les valeurs vides
            if ($this->shouldSkipFilter($value)) {
                continue;
            }

            // Essayer d'appeler un scope correspondant
            $scopeMethod = $this->getScopeMethodName($key);

            if (method_exists($this, $scopeMethod)) {
                $query->$scopeMethod($value);
            }
        }

        return $query;
    }

    /**
     * Vérifie si le filtre doit être ignoré
     */
    protected function shouldSkipFilter($value): bool
    {
        return $value === null
            || $value === ''
            || $value === 'all'
            || (is_array($value) && empty($value));
    }

    /**
     * Convertit le nom du filtre en nom de scope
     * Ex: primary_doctor_id -> scopeForDoctor
     */
    protected function getScopeMethodName(string $filterKey): string
    {
        // Mapping personnalisé (optionnel)
        $customMappings = [
            'search' => 'fullTextSearch',
            'from_date' => 'fromDate',
            'to_date' => 'toDate',
            'doctor_id' => 'forDoctor',
            'primary_doctor_id' => 'forDoctor',
        ];

        if (isset($customMappings[$filterKey])) {
            return 'scope'.ucfirst($customMappings[$filterKey]);
        }

        // Conversion automatique: snake_case -> camelCase
        return 'scope'.str_replace('_', '', ucwords($filterKey, '_'));
    }
}
