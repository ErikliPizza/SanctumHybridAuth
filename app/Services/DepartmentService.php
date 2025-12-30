<?php

namespace App\Services;

use App\Helpers\PaginationHelper;
use App\Models\Department;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;

class DepartmentService extends BaseService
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
            modelClass: Department::withCount('employees'),
            allowedFilters: $allowedFilters,
            allowedSorts: $allowedSorts,
            resourceClass: $resourceClass,
            message: 'Departmanlar başarıyla listelendi',
        );
    }

    public function create(array $data): Model
    {
        return Department::create($data);
    }

    public function show(int $departmentId): Model
    {
        return $this->findModelOrFail(Department::class, $departmentId);
    }

    public function update(int $departmentId, array $data): Model
    {
        $department = $this->findModelOrFail(Department::class, $departmentId);
        return $this->updateModel($department, $data);
    }

    public function destroy(int $departmentId): bool
    {
        $department = $this->findModelOrFail(Department::class, $departmentId);

        if ($department->employees()->exists()) {
            throw ValidationException::withMessages([
                'department' => 'Aktif çalışanı olan departman silinemez'
            ]);
        }

        return $department->delete();
    }
}