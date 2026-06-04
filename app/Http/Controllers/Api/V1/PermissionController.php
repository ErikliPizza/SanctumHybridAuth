<?php

namespace App\Http\Controllers\Api\V1;

use App\Constants\PermissionFilters;
use App\Http\Controllers\Controller;
use App\Http\Requests\Permission\StorePermissionRequest;
use App\Http\Requests\Permission\UpdatePermissionRequest;
use App\Http\Resources\PermissionResource;
use App\Models\Permission;
use App\Services\PermissionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Spatie\QueryBuilder\QueryBuilder;

class PermissionController extends Controller
{
    public function __construct(
        protected PermissionService $permissionService
    ) {}

    public function index(Request $request): JsonResponse
    {
        return Response::notifyOk(
            PermissionResource::collection(QueryBuilder::for(Permission::class)
                ->allowedFilters(PermissionFilters::getAllowedFilters())
                ->allowedSorts(PermissionFilters::getAllowedSorts())
                ->allowedIncludes(['role', 'users'])
                ->jsonPaginate()
            )
        );
    }

    public function show(Permission $permission): JsonResponse
    {
        return Response::notifyOk(
            data: PermissionResource::make($permission->loadMissing('role')),
            message: 'Permission retrieved successfully'
        );
    }

    public function store(StorePermissionRequest $request): JsonResponse
    {
        $permission = $this->permissionService->create($request->validated());

        return Response::notifyOk(
            data: PermissionResource::make($permission),
            message: 'Permission created successfully',
            status: 201
        );
    }

    public function update(UpdatePermissionRequest $request, Permission $permission): JsonResponse
    {
        $permission = $this->permissionService->update($permission, $request->validated());

        return Response::notifyOk(
            data: PermissionResource::make($permission),
            message: 'Permission updated successfully'
        );
    }

    public function destroy(Permission $permission): JsonResponse
    {
        $this->permissionService->delete($permission);

        return Response::notifyOk(
            message: 'Permission deleted successfully'
        );
    }
}
