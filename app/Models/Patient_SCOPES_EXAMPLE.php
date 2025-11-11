<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    // ... vos attributs existants ...

    /**
     * Scope pour filtrer les patients actifs
     */
    public function scopeActive(Builder $query): void
    {
        $query->whereNull('deleted_at')
            ->whereHas('user', fn ($q) => $q->where('active', true));
    }

    /**
     * Scope pour filtrer les patients avec assurance
     */
    public function scopeHasInsurance(Builder $query): void
    {
        $query->whereNotNull('insurance_number')
            ->whereNotNull('insurance_provider');
    }

    /**
     * Scope pour filtrer par tranche d'âge
     */
    public function scopeAgeRange(Builder $query, int $minAge, int $maxAge): void
    {
        $query->whereBetween('date_of_birth', [
            now()->subYears($maxAge)->format('Y-m-d'),
            now()->subYears($minAge)->format('Y-m-d'),
        ]);
    }

    /**
     * Scope pour recherche full-text
     */
    public function scopeFullTextSearch(Builder $query, string $search): void
    {
        $query->where(function (Builder $q) use ($search) {
            $q->where('first_name', 'like', "%{$search}%")
                ->orWhere('last_name', 'like', "%{$search}%")
                ->orWhere('phone', 'like', "%{$search}%")
                ->orWhere('national_id', 'like', "%{$search}%")
                ->orWhereHas('user', fn ($subQ) => $subQ->where('email', 'like', "%{$search}%"));
        });
    }
}
