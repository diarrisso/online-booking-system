<?php

namespace App\Filters;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

abstract class QueryFilter
{
    protected Request $request;

    protected Builder $builder;

    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    /**
     * Applique tous les filtres disponibles
     */
    public function apply(Builder $builder): Builder
    {
        $this->builder = $builder;

        foreach ($this->filters() as $name => $value) {
            $method = $this->getFilterMethod($name);

            if (method_exists($this, $method) && $this->hasValidValue($value)) {
                $this->$method($value);
            }
        }

        return $this->builder;
    }

    /**
     * Obtient tous les filtres de la requête
     */
    protected function filters(): array
    {
        return $this->request->all();
    }

    /**
     * Convertit le nom du filtre en méthode
     * Ex: from_date -> fromDate
     */
    protected function getFilterMethod(string $name): string
    {
        return lcfirst(str_replace('_', '', ucwords($name, '_')));
    }

    /**
     * Vérifie si la valeur est valide
     */
    protected function hasValidValue($value): bool
    {
        return $value !== null && $value !== '' && $value !== 'all';
    }
}
