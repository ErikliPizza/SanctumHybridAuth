<?php

namespace App\Constants;

use Spatie\QueryBuilder\AllowedFilter;

class CityFilters
{
    public static function getAllowedFilters(): array
    {
        return [
            AllowedFilter::partial('name'),
            AllowedFilter::partial('plate_code'),
        ];
    }

    public static function getAllowedSorts(): array
    {
        return [
            'id',
            'name',
            'plate_code',
        ];
    }
}
