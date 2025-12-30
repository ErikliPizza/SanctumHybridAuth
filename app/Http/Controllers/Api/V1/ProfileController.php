<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Profile\UpdateRequest;
use App\Http\Resources\ProfileResource;
use App\Services\ProfileService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Response;

class ProfileController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct(
        protected ProfileService $profileService
    ) {
    }

    /**
     * Display the authenticated user's profile.
     *
     * @return JsonResponse
     */
    public function show(): JsonResponse
    {
        return Response::ok(['profile' => ProfileResource::make($this->profileService->show(Auth::user()))], 'Profile retrieved successfully');
    }

    /**
     * Update the authenticated user's profile.
     *
     * @param UpdateRequest $request
     * @return JsonResponse
     */
    public function update(UpdateRequest $request): JsonResponse
    {
        $profile = $this->profileService->update(
            Auth::user(),
            $request->validated()
        );

        return Response::notifyOk(
            data: ['profile' => ProfileResource::make($profile)],
            message: 'Profile updated successfully'
        );
    }
}

