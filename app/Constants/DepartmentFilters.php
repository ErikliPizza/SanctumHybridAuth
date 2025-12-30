<?php

namespace App\Constants;

use Spatie\QueryBuilder\AllowedFilter;

class DepartmentFilters
{
    public static function getAllowedFilters(): array
    {
        return [
            AllowedFilter::partial('name'),
        ];
    }

    public static function getAllowedSorts(): array
    {
        return [
            'id',
            'name',
            'created_at'
        ];
    }
}
