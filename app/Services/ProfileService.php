<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Eloquent\Model;

class ProfileService extends BaseService
{
    /**
     * Get the authenticated user's profile.
     *
     * @param User $user
     * @return User
     */
    public function show(User $user): User
    {
        return $user;
    }

    /**
     * Update the authenticated user's profile.
     *
     * @param User $user
     * @param array $data
     * @return User
     */
    public function update(User $user, array $data): Model
    {
        // Handle password separately if provided
        if (isset($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        }

        // Update the user with validated data
        return $this->updateModel($user, $data);
    }
}

