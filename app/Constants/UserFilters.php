<?php

namespace App\Constants;

use Spatie\QueryBuilder\AllowedFilter;

class UserFilters
{
    public static function getAllowedFilters(): array
    {
        return [
            AllowedFilter::exact('role_id'),
            AllowedFilter::exact('permission_id', 'permissions.id'),
            AllowedFilter::partial('name'),
            AllowedFilter::exact('phone'),
            AllowedFilter::partial('email'),
            AllowedFilter::exact('tfa'),
            AllowedFilter::exact('status'),
        ];
    }

    public static function getAllowedSorts(): array
    {
        return [
            'id',
            'name',
            'tfa',
            'last_login_at',
            'status',
            'created_at',
            'updated_at',
        ];
    }
}
