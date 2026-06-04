<?php

namespace Tests;

use App\Enums\AccountStatus;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Laravel\Sanctum\Sanctum;

abstract class TestCase extends BaseTestCase
{
    private static int $sequence = 1;

    protected function actingAsUserWithPermissions(array $permissions): User
    {
        $user = $this->createUser();

        $permissionIds = collect($permissions)
            ->map(fn (string $permission): int => Permission::query()->firstOrCreate([
                'name' => $permission,
            ])->id)
            ->all();

        $user->permissions()->sync($permissionIds);
        $user->forgetPermissionCache();

        Sanctum::actingAs($user);

        return $user;
    }

    protected function nextCode(string $prefix = 'T'): string
    {
        return $prefix.str_pad((string) self::$sequence++, 4, '0', STR_PAD_LEFT);
    }

    protected function createPermission(string $name, array $overrides = []): Permission
    {
        return Permission::query()->firstOrCreate(
            ['name' => $name],
            array_merge([
                'description' => ucfirst($name),
                'action' => null,
                'role_id' => null,
            ], $overrides)
        );
    }

    protected function createRole(array $overrides = []): Role
    {
        return Role::query()->create(array_merge([
            'name' => 'role-'.$this->nextCode(),
            'description' => 'Test role',
        ], $overrides));
    }

    protected function createUser(array $overrides = [], array $permissions = []): User
    {
        $user = User::factory()->create(array_merge([
            'status' => AccountStatus::ACTIVE,
        ], $overrides));

        if ($permissions !== []) {
            $user->permissions()->sync(
                collect($permissions)
                    ->map(fn (string $permission): int => $this->createPermission($permission)->id)
                    ->all()
            );
            $user->forgetPermissionCache();
        }

        return $user;
    }
}
