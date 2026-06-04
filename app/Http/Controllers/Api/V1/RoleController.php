<?php

namespace App\Http\Controllers\Api\V1;

use App\Constants\RoleFilters;
use App\Http\Controllers\Controller;
use App\Http\Requests\Role\StoreRoleRequest;
use App\Http\Requests\Role\UpdateRoleRequest;
use App\Http\Resources\RoleResource;
use App\Models\Role;
use App\Services\RoleService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Spatie\QueryBuilder\QueryBuilder;

class RoleController extends Controller
{
    public function __construct(
        protected RoleService $roleService
    ) {}

    public function index(Request $request): JsonResponse
    {
        return Response::notifyOk(
            RoleResource::collection(QueryBuilder::for(Role::class)
                ->allowedFilters(RoleFilters::getAllowedFilters())
                ->allowedSorts(RoleFilters::getAllowedSorts())
                ->allowedIncludes(['permissions', 'users'])
                ->jsonPaginate()
            )
        );
    }

    public function show(Role $role): JsonResponse
    {
        return Response::notifyOk(
            data: RoleResource::make($role),
            message: 'Role retrieved successfully'
        );
    }

    public function store(StoreRoleRequest $request): JsonResponse
    {
        $role = $this->roleService->create($request->validated());

        return Response::notifyOk(
            data: RoleResource::make($role),
            message: 'Role created successfully',
            status: 201
        );
    }

    public function update(UpdateRoleRequest $request, Role $role): JsonResponse
    {
        $role = $this->roleService->update($role, $request->validated());

        return Response::notifyOk(
            data: RoleResource::make($role),
            message: 'Role updated successfully'
        );
    }

    public function destroy(Role $role): JsonResponse
    {
        $this->roleService->delete($role);

        return Response::notifyOk(
            message: 'Role deleted successfully'
        );
    }
}
