<?php

namespace App\Http\Controllers\Api\V1;

use App\Constants\UserFilters;
use App\Http\Controllers\Controller;
use App\Http\Requests\User\StoreUserRequest;
use App\Http\Requests\User\UpdateUserRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use App\Services\UserService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Spatie\QueryBuilder\QueryBuilder;

class UserController extends Controller
{
    public function __construct(
        protected UserService $userService
    ) {}

    public function index(Request $request): JsonResponse
    {
        return Response::notifyOk(
            UserResource::collection(QueryBuilder::for(User::class)
                ->allowedFilters(UserFilters::getAllowedFilters())
                ->allowedFields(['id', 'name', 'email', 'role_id'])
                ->allowedSorts(UserFilters::getAllowedSorts())
                ->allowedIncludes(['role', 'permissions'])
                ->jsonPaginate()
            )
        );
    }

    public function show(User $user): JsonResponse
    {
        return Response::notifyOk(
            data: UserResource::make($user->loadMissing(['role', 'permissions'])),
            message: 'User retrieved successfully'
        );
    }

    public function store(StoreUserRequest $request): JsonResponse
    {
        $user = $this->userService->create($request->validated());

        return Response::notifyOk(
            data: UserResource::make($user),
            message: 'User created successfully',
            status: 201
        );
    }

    public function update(UpdateUserRequest $request, User $user): JsonResponse
    {
        $user = $this->userService->update($user, $request->validated());

        return Response::notifyOk(
            data: UserResource::make($user),
            message: 'User updated successfully'
        );
    }

    public function destroy(User $user): JsonResponse
    {
        $this->userService->delete($user);

        return Response::notifyOk(
            message: 'User deleted successfully'
        );
    }
}
