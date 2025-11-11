<?php

namespace App\QueryFilters;

use Illuminate\Database\Eloquent\Builder;
use Spatie\QueryBuilder\Filters\Filter;

class SearchFilter implements Filter
{
    public function __construct(private array $searchableColumns = []) {}

    public function __invoke(Builder $query, $value, string $property): void
    {
        if (empty($value)) {
            return;
        }

        $query->where(function (Builder $q) use ($value) {
            foreach ($this->searchableColumns as $column) {
                // Handle relations (e.g., 'user.email')
                if (str_contains($column, '.')) {
                    [$relation, $relationColumn] = explode('.', $column);
                    $q->orWhereHas($relation, function (Builder $subQuery) use ($relationColumn, $value) {
                        $subQuery->where($relationColumn, 'like', "%{$value}%");
                    });
                } else {
                    $q->orWhere($column, 'like', "%{$value}%");
                }
            }
        });
    }
}
