<?php

namespace App\Services;

use App\Helpers\PaginationHelper;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RoleService extends BaseService
{
    public function getPaginatedRoles(
        Request $request,
        array   $allowedFilters,
        array   $allowedSorts,
        string  $resourceClass
    ): JsonResponse
    {
        return PaginationHelper::paginateCollection(
            request: $request,
            modelClass: Role::withCount('permissions'),
            allowedFilters: $allowedFilters,
            allowedSorts: $allowedSorts,
            resourceClass: $resourceClass,
            message: 'Roles retrieved successfully.',
        );
    }

    public function create(array $data): Model
    {
        return Role::create([
            'name' => $data['name'],
            'guard_name' => $data['guard_name'] ?? 'web',
        ]);
    }

    public function show(int $roleId): Model
    {
        $role = Role::findById($roleId, 'web');

        return $role->load('permissions');
    }

    public function update(int $roleId, array $data): Model
    {
        $role = $this->findModelOrFail(Role::class, $roleId);

        return $this->updateModel($role, [
            'name' => $data['name'],
        ]);
    }

    public function destroy(int $roleId): bool
    {
        $role = $this->findModelOrFail(Role::class, $roleId);

        return $role->delete();
    }

    public function attachPermission(int $roleId, int $permissionId): void
    {
        $role = $this->findModelOrFail(Role::class, $roleId);
        $permission = Permission::findOrFail($permissionId);

        if (!$role->hasPermissionTo($permission)) {
            $role->givePermissionTo($permission);
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    public function detachPermission(int $roleId, int $permissionId): void
    {
        $role = $this->findModelOrFail(Role::class, $roleId);
        $permission = Permission::findOrFail($permissionId);

        if ($role->hasPermissionTo($permission)) {
            $role->revokePermissionTo($permission);
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    public function syncPermissions(int $roleId, array $permissionIds): void
    {
        $role = $this->findModelOrFail(Role::class, $roleId);

        $permissions = Permission::whereIn('id', $permissionIds)->get();

        $role->syncPermissions($permissions);

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}