<?php

namespace App\Constants;

use Spatie\QueryBuilder\AllowedFilter;

class TreatFilters
{
    public static function getAllowedFilters(): array
    {
        return [
            AllowedFilter::partial('name'),
            'calories',
            'fat',
            'carbs',
            AllowedFilter::exact('protein'),
            'sodium',
            'calcium',
            'iron'
        ];
    }

    public static function getAllowedSorts(): array
    {
        return [
            'name',
            'calories',
            'fat',
            'carbs',
            'protein',
            'sodium',
            'calcium',
            'iron',
            'id'
        ];
    }
}

