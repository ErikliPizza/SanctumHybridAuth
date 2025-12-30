<?php

namespace App\Services;

use App\Helpers\PaginationHelper;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;

class PermissionService extends BaseService
{
    public function index(
        Request $request,
        array   $allowedFilters,
        array   $allowedSorts,
        string  $resourceClass
    ): JsonResponse
    {
        return PaginationHelper::paginateCollection(
            request: $request,
            modelClass: Permission::query(),
            allowedFilters: $allowedFilters,
            allowedSorts: $allowedSorts,
            resourceClass: $resourceClass,
            message: 'Permissions retrieved successfully.',
        );
    }

    public function create(array $data): Model
    {
        return Permission::create([
            'name' => $data['name'],
            'guard_name' => $data['guard_name'] ?? 'web',
            'description' => $data['description'] ?? null,
        ]);
    }

    public function show(int $permissionId): Model
    {
        return $this->findModelOrFail(Permission::class, $permissionId);
    }

    public function update(int $permissionId, array $data): Model
    {
        $permission = $this->findModelOrFail(Permission::class, $permissionId);

        return $this->updateModel($permission, [
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
        ]);
    }

    public function destroy(int $permissionId): bool
    {
        $permission = $this->findModelOrFail(Permission::class, $permissionId);

        return $permission->delete();
    }
}