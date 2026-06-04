<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Arr;

class ProfileService
{
    /**
     * Fields that live on the User model itself.
     */
    private const array USER_FIELDS = ['name', 'email', 'phone', 'password'];

    public function show(User $user): User
    {
        return $user->loadMissing([
            'role',
            'permissions',
        ]);
    }

    public function toggleTfa(User $user): User
    {
        $user->update(['tfa' => ! $user->tfa]);

        return $this->show($user->refresh());
    }

    public function update(User $user, array $data): User
    {
        $userData = Arr::only($data, self::USER_FIELDS);
        if (empty($userData['password'] ?? null)) {
            unset($userData['password']);
        }

        if (! empty($userData)) {
            $user->update($userData);
        }

        return $this->show($user->refresh());
    }
}
