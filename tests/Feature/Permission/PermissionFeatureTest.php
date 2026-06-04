<?php

namespace Tests\Feature\Permission;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class PermissionFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_manage_permissions_permission_is_required(): void
    {
        $this->actingAsUserWithPermissions([]);

        $this->getJson('/api/v1/permissions')
            ->assertForbidden();
    }

    public function test_authorized_user_can_create_update_and_delete_permission(): void
    {
        $this->actingAsUserWithPermissions(['manage permissions']);
        $role = $this->createRole(['name' => 'Finance']);

        $response = $this->postJson('/api/v1/permissions', [
            'name' => 'approve invoices',
            'description' => 'Approve invoices',
            'action' => 'approve',
            'role_id' => $role->id,
        ])
            ->assertCreated()
            ->assertJsonPath('success', true)
            ->assertJsonPath('name', 'approve invoices')
            ->assertJsonPath('role.id', $role->id);

        $permissionId = $response->json('id');

        $this->putJson("/api/v1/permissions/{$permissionId}", [
            'name' => 'review invoices',
            'description' => 'Review invoices',
            'action' => 'review',
            'role_id' => null,
        ])
            ->assertOk()
            ->assertJsonPath('name', 'review invoices')
            ->assertJsonPath('action', 'review')
            ->assertJsonPath('role', null);

        $this->assertDatabaseHas('permissions', [
            'id' => $permissionId,
            'name' => 'review invoices',
            'role_id' => null,
        ]);

        $this->deleteJson("/api/v1/permissions/{$permissionId}")
            ->assertOk();

        $this->assertDatabaseMissing('permissions', ['id' => $permissionId]);
    }

    public function test_deleting_permission_removes_user_permission_pivot(): void
    {
        $this->actingAsUserWithPermissions(['manage permissions']);
        $user = $this->createUser();
        $permission = $this->createPermission('temporary permission');
        $user->permissions()->attach($permission);

        $this->deleteJson("/api/v1/permissions/{$permission->id}")
            ->assertOk();

        $this->assertDatabaseMissing('user_permissions', [
            'user_id' => $user->id,
            'permission_id' => $permission->id,
        ]);
    }

    public function test_permission_cache_stores_plain_permission_names(): void
    {
        $user = $this->createUser(permissions: ['view users', 'manage roles']);

        $this->assertEqualsCanonicalizing(
            ['view users', 'manage roles'],
            $user->getPermissionNames()->all()
        );

        $cached = Cache::get($user->permissionCacheKey());

        $this->assertIsArray($cached);
        $this->assertEqualsCanonicalizing(['view users', 'manage roles'], $cached);
    }
}
