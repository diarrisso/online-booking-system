<?php

namespace App\Http\Controllers\Concerns;

use Illuminate\Database\Eloquent\Model;
use Spatie\QueryBuilder\QueryBuilder;

/**
 * Trait HasQueryFiltering
 *
 * Provides reusable query filtering functionality using Spatie Query Builder
 * Eliminates code duplication across controllers
 *
 * Usage in Controller:
 * ```php
 * use HasQueryFiltering;
 *
 * public function index(Request $request)
 * {
 *     $items = $this->buildFilteredQuery(
 *         modelClass: Patient::class,
 *         allowedFilters: [
 *             AllowedFilter::scope('search'),
 *             AllowedFilter::exact('status'),
 *         ],
 *         allowedSorts: ['name', 'created_at'],
 *         with: ['user', 'appointments']
 *     );
 *
 *     return Inertia::render('Admin/Patients/Index', compact('items'));
 * }
 * ```
 */
trait HasQueryFiltering
{
    /**
     * Build a filtered and sorted query using Spatie Query Builder
     *
     * @param  string  $modelClass  The model class to query (e.g., Patient::class)
     * @param  array  $allowedFilters  Array of AllowedFilter instances
     * @param  array  $allowedSorts  Array of sortable column names
     * @param  array  $with  Relationships to eager load
     * @param  string  $defaultSort  Default sort column (use '-' prefix for DESC)
     * @param  int  $perPage  Items per page for pagination
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    protected function buildFilteredQuery(
        string $modelClass,
        array $allowedFilters = [],
        array $allowedSorts = [],
        array $with = [],
        string $defaultSort = '-created_at',
        int $perPage = 15
    ) {
        return QueryBuilder::for($modelClass)
            ->allowedFilters($allowedFilters)
            ->allowedSorts($allowedSorts)
            ->defaultSort($defaultSort)
            ->with($with)
            ->paginate(request('per_page', $perPage))
            ->withQueryString();
    }

    /**
     * Build a filtered query without pagination (for exports, dropdowns, etc.)
     *
     * @param  string  $modelClass  The model class to query
     * @param  array  $allowedFilters  Array of AllowedFilter instances
     * @param  array  $allowedSorts  Array of sortable column names
     * @param  array  $with  Relationships to eager load
     * @param  string  $defaultSort  Default sort column
     * @return \Illuminate\Database\Eloquent\Collection
     */
    protected function buildFilteredCollection(
        string $modelClass,
        array $allowedFilters = [],
        array $allowedSorts = [],
        array $with = [],
        string $defaultSort = '-created_at'
    ) {
        return QueryBuilder::for($modelClass)
            ->allowedFilters($allowedFilters)
            ->allowedSorts($allowedSorts)
            ->defaultSort($defaultSort)
            ->with($with)
            ->get();
    }

    /**
     * Build a simple query with common filters (search, status, date range)
     * Useful for quick implementations without explicit filter definitions
     *
     * @param  string  $modelClass  The model class to query
     * @param  array  $searchScopes  Array of search scope names (e.g., ['search', 'forPatient'])
     * @param  array  $with  Relationships to eager load
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    protected function buildSimpleQuery(
        string $modelClass,
        array $searchScopes = ['search'],
        array $with = []
    ) {
        $filters = [];

        foreach ($searchScopes as $scope) {
            $filters[] = \Spatie\QueryBuilder\AllowedFilter::scope($scope);
        }

        return $this->buildFilteredQuery(
            modelClass: $modelClass,
            allowedFilters: $filters,
            allowedSorts: ['created_at', 'updated_at'],
            with: $with
        );
    }
}
