<?php

namespace Database\Seeders;

use App\Enums\AccountStatus;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Seeds predictable demo accounts.
 *
 * All demo accounts use the password "password".
 */
class UsersSeeder extends Seeder
{
    private const string PASSWORD = 'password';

    public function run(): void
    {
        $adminRole = Role::query()->where('name', 'administration')->first();
        $managementRole = Role::query()->where('name', 'management')->first();

        $admin = $this->createDemoUser([
            'name' => 'Demo Admin',
            'email' => 'admin@example.test',
            'phone' => '5550000001',
            'role_id' => $adminRole?->id,
        ]);
        $admin->permissions()->sync(Permission::query()->pluck('id')->all());
        $admin->forgetPermissionCache();

        $manager = $this->createDemoUser([
            'name' => 'Demo Manager',
            'email' => 'manager@example.test',
            'phone' => '5550000002',
            'role_id' => $managementRole?->id,
        ]);
        $manager->permissions()->sync(
            Permission::query()->where('name', 'like', '% users')->pluck('id')->all()
        );
        $manager->forgetPermissionCache();

        $this->createDemoUser([
            'name' => 'Demo User',
            'email' => 'user@example.test',
            'phone' => '5550000003',
        ]);

        $this->createDemoUser([
            'name' => 'Demo Inactive Account',
            'email' => 'inactive@example.test',
            'phone' => '5550000004',
            'status' => AccountStatus::INACTIVE,
        ]);

        $this->command?->info('Users seeded: '.User::query()->count().' total.');
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function createDemoUser(array $attributes): User
    {
        return User::query()->updateOrCreate(
            ['email' => $attributes['email']],
            array_merge([
                'password' => self::PASSWORD,
                'role_id' => null,
                'tfa' => false,
                'status' => AccountStatus::ACTIVE,
            ], $attributes)
        );
    }
}
