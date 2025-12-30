<?php

namespace App\Http\Controllers\Api\V1;

use App\Constants\DepartmentFilters;
use App\Http\Controllers\Controller;
use App\Http\Requests\Department\StoreRequest;
use App\Http\Requests\Department\UpdateRequest;
use App\Http\Resources\DepartmentResource;
use App\Services\DepartmentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;

class DepartmentController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct(
        protected DepartmentService $departmentService
    ) {
    }

    public function index(Request $request): JsonResponse
    {
        return $this->departmentService->index(
            request: $request,
            allowedFilters: DepartmentFilters::getAllowedFilters(),
            allowedSorts: DepartmentFilters::getAllowedSorts(),
            resourceClass: DepartmentResource::class
        );
    }

    public function show(int $departmentId): JsonResponse
    {
        return Response::ok(['department' => DepartmentResource::make($this->departmentService->show($departmentId))], 'Departments retrieved successfully');
    }

    public function store(StoreRequest $request): JsonResponse
    {
        $department = $this->departmentService->create($request->validated());

        return Response::notifyOk(
            data: ['department' => DepartmentResource::make($department)],
            message: 'Departman başarıyla oluşturuldu'
        );
    }

    public function update(UpdateRequest $request, int $departmentId): JsonResponse
    {
        $department = $this->departmentService->update(
            $departmentId,
            $request->validated()
        );

        return Response::notifyOk(
            data: ['department' => DepartmentResource::make($department)],
            message: 'Departman başarıyla güncellendi'
        );
    }

    public function destroy(int $id): JsonResponse
    {
        $this->departmentService->destroy($id);

        return Response::notifyOk(
            message: 'Departman başarıyla silindi'
        );
    }
}