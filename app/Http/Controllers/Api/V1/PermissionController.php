<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Permission\StoreRequest;
use App\Http\Requests\Permission\UpdateRequest;
use App\Http\Resources\PermissionResource;
use App\Services\PermissionService;
use App\Constants\PermissionFilters;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;

class PermissionController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct(
        protected PermissionService $permissionService
    ) {
    }

    public function index(Request $request): JsonResponse
    {
        return $this->permissionService->index(
            request: $request,
            allowedFilters: PermissionFilters::getAllowedFilters(),
            allowedSorts: PermissionFilters::getAllowedSorts(),
            resourceClass: PermissionResource::class
        );
    }

    public function show(int $permissionId): JsonResponse
    {
        return Response::ok(['permission' => PermissionResource::make($this->permissionService->show($permissionId))], 'Permission retrieved successfully.');
    }

    public function store(StoreRequest $request): JsonResponse
    {
        $permission = $this->permissionService->create($request->validated());

        return Response::notifyOk(
            data: ['permission' => PermissionResource::make($permission)],
            message: 'Permission created successfully.'
        );
    }

    public function update(UpdateRequest $request, int $permissionId): JsonResponse
    {
        $permission = $this->permissionService->update(
            $permissionId,
            $request->validated()
        );

        return Response::notifyOk(
            data: ['permission' => PermissionResource::make($permission)],
            message: 'Permission updated successfully.'
        );
    }

    public function destroy(int $id): JsonResponse
    {
        $this->permissionService->destroy($id);

        return Response::notifyOk(
            message: 'Permission deleted successfully.'
        );
    }
}