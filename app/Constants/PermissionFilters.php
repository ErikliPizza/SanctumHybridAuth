<?php

namespace App\Constants;

use Spatie\QueryBuilder\AllowedFilter;

class PermissionFilters
{
    public static function getAllowedFilters(): array
    {
        return [
            AllowedFilter::partial('name'),
            AllowedFilter::partial('description'),
            AllowedFilter::partial('action'),
            AllowedFilter::exact('role_id'),
        ];
    }

    public static function getAllowedSorts(): array
    {
        return [
            'id',
            'name',
            'action',
            'role_id',
            'created_at',
            'updated_at',
        ];
    }
}
