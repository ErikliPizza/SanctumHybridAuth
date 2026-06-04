<?php

namespace App\Constants;

use Spatie\QueryBuilder\AllowedFilter;

class DistrictFilters
{
    public static function getAllowedFilters(): array
    {
        return [
            AllowedFilter::partial('name'),
            AllowedFilter::exact('city_id'),
        ];
    }

    public static function getAllowedSorts(): array
    {
        return [
            'id',
            'name',
            'city_id',
        ];
    }
}
