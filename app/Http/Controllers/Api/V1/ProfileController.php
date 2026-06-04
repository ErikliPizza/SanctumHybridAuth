<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Profile\UpdateProfileRequest;
use App\Http\Resources\ProfileResource;
use App\Models\User;
use App\Services\ProfileService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;

class ProfileController extends Controller
{
    public function __construct(
        protected ProfileService $profileService
    ) {}

    public function show(Request $request): JsonResponse
    {
        $user = $request->user();
        if (! $user instanceof User) {
            abort(401);
        }

        return Response::notifyOk(
            data: ProfileResource::make($this->profileService->show($user)),
            message: 'Profile retrieved successfully'
        );
    }

    public function update(UpdateProfileRequest $request): JsonResponse
    {
        $user = $request->user();
        if (! $user instanceof User) {
            abort(401);
        }

        $user = $this->profileService->update($user, $request->validated());

        return Response::notifyOk(
            data: ProfileResource::make($user),
            message: 'Profile updated successfully'
        );
    }

    public function toggleTfa(Request $request): JsonResponse
    {
        $user = $request->user();
        if (! $user instanceof User) {
            abort(401);
        }

        $user = $this->profileService->toggleTfa($user);

        return Response::notifyOk(
            data: ProfileResource::make($user),
            message: $user->tfa
                ? '2FA etkinleştirildi'
                : '2FA devre dışı bırakıldı'
        );
    }
}
