<?php

namespace App\QueryFilters;

use Illuminate\Database\Eloquent\Builder;
use Spatie\QueryBuilder\Filters\Filter;

class DateRangeFilter implements Filter
{
    public function __construct(
        private string $fromParam = 'from_date',
        private string $toParam = 'to_date',
        private string $column = 'created_at'
    ) {}

    public function __invoke(Builder $query, $value, string $property): void
    {
        $fromDate = request($this->fromParam);
        $toDate = request($this->toParam);

        if ($fromDate) {
            $query->whereDate($this->column, '>=', $fromDate);
        }

        if ($toDate) {
            $query->whereDate($this->column, '<=', $toDate);
        }
    }
}
