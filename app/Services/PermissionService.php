<?php

namespace App\Services;

use App\Models\Permission;
use App\Models\User;

class PermissionService
{
    public function create(array $data): Permission
    {
        $permission = Permission::query()->create($data);

        return $permission->load('role');
    }

    public function update(Permission $permission, array $data): Permission
    {
        $nameChanged = array_key_exists('name', $data) && $data['name'] !== $permission->name;

        $permission->update($data);
        $permission->refresh();

        if ($nameChanged) {
            $permission->users->each(fn (User $user) => $user->forgetPermissionCache());
        }

        return $permission->load('role');
    }

    public function delete(Permission $permission): void
    {
        $users = $permission->users()->get();
        $permission->delete();
        $users->each(fn (User $user) => $user->forgetPermissionCache());
    }
}
