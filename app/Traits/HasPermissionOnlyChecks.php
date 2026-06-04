<?php

namespace App\Traits;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

trait HasPermissionOnlyChecks
{
    private const PERMISSION_CACHE_PREFIX = 'user_permissions:';
    private const PERMISSION_CACHE_TTL_SECONDS = 3600;

    public static function permissionCacheKeyById(int $userId): string
    {
        return self::PERMISSION_CACHE_PREFIX.$userId;
    }

    public function permissionCacheKey(): string
    {
        return self::permissionCacheKeyById($this->getKey());
    }

    public function forgetPermissionCache(): void
    {
        Cache::forget($this->permissionCacheKey());
    }

    public function getPermissionNames(): Collection
    {
        // Cache a plain array of strings (not a Collection object) so the
        // payload stays serialization-safe under cache.serializable_classes.
        $names = Cache::remember(
            $this->permissionCacheKey(),
            self::PERMISSION_CACHE_TTL_SECONDS,
            fn () => $this->permissions()->pluck('name')->all()
        );

        return collect($names);
    }

    /**
     * Permission-only mode: evaluate abilities from direct permissions.
     */
    public function checkPermissionTo($permission, $guardName = null): bool
    {
        $permissionName = $this->normalizePermissionName($permission);
        if ($permissionName === null) {
            return false;
        }

        return $this->getPermissionNames()->contains($permissionName);
    }

    /**
     * Keep compatibility with places that call hasPermissionTo().
     */
    public function hasPermissionTo($permission, $guardName = null): bool
    {
        return $this->checkPermissionTo($permission, $guardName);
    }

    protected function normalizePermissionName(mixed $permission): ?string
    {
        if ($permission instanceof \BackedEnum) {
            $permission = $permission->value;
        }

        if (!is_string($permission)) {
            return null;
        }

        $permission = trim($permission);

        return $permission !== '' ? $permission : null;
    }
}
