<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Role\AttachPermissionRequest;
use App\Http\Requests\Role\StoreRequest;
use App\Http\Requests\Role\UpdateRequest;
use App\Http\Resources\RoleResource;
use App\Services\RoleService;
use App\Constants\RoleFilters;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;

class RoleController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct(
        protected RoleService $roleService
    ) {
    }

    public function index(Request $request): JsonResponse
    {
        return $this->roleService->getPaginatedRoles(
            request: $request,
            allowedFilters: RoleFilters::getAllowedFilters(),
            allowedSorts: RoleFilters::getAllowedSorts(),
            resourceClass: RoleResource::class
        );
    }

    public function show(int $roleId): JsonResponse
    {
        $role = $this->roleService->show($roleId);

        return Response::ok(
            data: ['role' => RoleResource::make($role)]
        );
    }

    public function store(StoreRequest $request): JsonResponse
    {
        $data = $request->validated();
        $role = $this->roleService->create($data);

        return Response::notifyOk(
            data: ['role' => RoleResource::make($role)],
            message: 'Role created successfully.'
        );
    }

    public function update(UpdateRequest $request, int $roleId): JsonResponse
    {
        $data = $request->validated();
        $role = $this->roleService->update($roleId, $data);

        return Response::notifyOk(
            data: ['role' => RoleResource::make($role)],
            message: 'Role updated successfully.'
        );
    }

    public function destroy(int $id): JsonResponse
    {
        $this->roleService->destroy($id);

        return Response::notifyOk(
            message: 'Role deleted successfully.'
        );
    }

    public function attach(AttachPermissionRequest $request, int $roleId): JsonResponse
    {
        $data = $request->validated();

        $this->roleService->attachPermission(
            roleId: $roleId,
            permissionId: $data['permissionId']
        );

        return Response::notifyOk(
            message: 'Permission attached successfully.'
        );
    }

    public function detach(int $roleId, int $permissionId): JsonResponse
    {
        $this->roleService->detachPermission(
            roleId: $roleId,
            permissionId: $permissionId
        );

        return Response::notifyOk(
            message: 'Permission detached successfully.'
        );
    }
}