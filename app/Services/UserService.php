<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class UserService
{
    public function create(array $data): User
    {
        $permissionIds = Arr::pull($data, 'permission_ids', []);

        return DB::transaction(function () use ($data, $permissionIds): User {
            $user = User::create($data);
            $user->permissions()->sync(is_array($permissionIds) ? $permissionIds : []);

            return $user->refresh();
        });
    }

    public function update(User $user, array $data): User
    {
        if (empty($data['password'] ?? null)) {
            unset($data['password']);
        }

        $hasPermissionIds = array_key_exists('permission_ids', $data);
        $permissionIds = Arr::pull($data, 'permission_ids');

        return DB::transaction(function () use ($user, $data, $hasPermissionIds, $permissionIds): User {
            $user->update($data);

            if ($hasPermissionIds) {
                $user->permissions()->sync(is_array($permissionIds) ? $permissionIds : []);
            }

            return $user->refresh();
        });
    }

    public function delete(User $user): void
    {
        $user->delete();
    }
}
