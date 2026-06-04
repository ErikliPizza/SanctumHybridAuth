<?php

namespace App\Console\Commands;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;

class SyncPermissionsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'permissions:sync';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sync permissions to the database (upsert) and clear caches';

    /**
     * List of permissions to sync
     * Can be a string (permission name) or an array with 'name', optional 'action', optional 'role' (Role.name), optional 'description'
     *
     * @var array<string|array{name: string, action?: string, role?: string, description?: string}>
     */
    protected array $permissions = [
        ['name' => 'manage permissions', 'action' => 'manage', 'role' => 'administration', 'description' => 'İzin yetkilerini düzenleme'],
        ['name' => 'manage roles', 'action' => 'manage', 'role' => 'administration', 'description' => 'Rol kayıtlarını düzenleme'],

        // User Management permissions
        ['name' => 'view users', 'action' => 'view', 'role' => 'management', 'description' => 'Kullanıcıları listeleme ve görüntüleme'],
        ['name' => 'create users', 'action' => 'create', 'role' => 'management', 'description' => 'Yeni kullanıcı ekleme'],
        ['name' => 'edit users', 'action' => 'edit', 'role' => 'management', 'description' => 'Kullanıcı bilgilerini düzenleme'],
        ['name' => 'delete users', 'action' => 'delete', 'role' => 'management', 'description' => 'Kullanıcı kaydı silme'],
    ];

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $this->info('Syncing permissions...');

        $permissionCreated = 0;
        $permissionExisting = 0;

        foreach ($this->permissions as $permissionData) {
            // Handle both string (backward compatible) and array formats
            if (is_string($permissionData)) {
                $permissionName = $permissionData;
                $permissionAttributes = ['name' => $permissionName];
            } else {
                $permissionName = $permissionData['name'];
                $permissionAttributes = ['name' => $permissionName];

                if (isset($permissionData['action'])) {
                    $permissionAttributes['action'] = $permissionData['action'];
                }
                if (isset($permissionData['description'])) {
                    $permissionAttributes['description'] = $permissionData['description'];
                }
                if (isset($permissionData['role'])) {
                    $role = Role::query()->firstOrCreate(
                        ['name' => $permissionData['role']],
                        ['description' => $permissionData['role']]
                    );
                    $permissionAttributes['role_id'] = $role->id;
                }
            }

            $permission = Permission::updateOrCreate(
                ['name' => $permissionName],
                $permissionAttributes
            );

            if ($permission->wasRecentlyCreated) {
                $permissionCreated++;
                $this->line("✓ Created permission: {$permissionName}");
            } else {
                $permissionExisting++;
                $this->line("✓ Permission already exists: {$permissionName}");
            }
        }

        $this->info("Permissions synced successfully! Created: {$permissionCreated}, Already exists: {$permissionExisting}");

        User::query()->select('id')->each(function (User $user) {
            $user->forgetPermissionCache();
        });

        // Clear optimization cache
        $this->info('Clearing optimization cache...');
        Artisan::call('optimize:clear');
        $this->info('Optimization cache cleared!');

        return Command::SUCCESS;
    }
}
