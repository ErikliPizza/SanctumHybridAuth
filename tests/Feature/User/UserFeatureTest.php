<?php

namespace Tests\Feature\User;

use App\Enums\AccountStatus;
use App\Enums\TFA;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_view_users_permission_is_required(): void
    {
        $this->actingAsUserWithPermissions([]);

        $this->getJson('/api/v1/users')
            ->assertForbidden();
    }

    public function test_authorized_user_can_create_thin_user_with_role_and_permissions(): void
    {
        $this->actingAsUserWithPermissions(['create users']);
        $role = $this->createRole(['name' => 'Management']);
        $viewReports = $this->createPermission('view reports');
        $editReports = $this->createPermission('edit reports');

        $response = $this->postJson('/api/v1/users', $this->userPayload([
            'role_id' => $role->id,
            'permission_ids' => [$viewReports->id, $editReports->id],
        ]))
            ->assertCreated()
            ->assertJsonPath('success', true)
            ->assertJsonPath('name', 'Test Person')
            ->assertJsonPath('email', 'person@example.test');

        $userId = $response->json('id');

        $this->assertDatabaseHas('users', [
            'id' => $userId,
            'role_id' => $role->id,
            'name' => 'Test Person',
            'email' => 'person@example.test',
            'phone' => '5551234567',
            'status' => AccountStatus::ACTIVE->value,
        ]);
        $this->assertDatabaseHas('user_permissions', [
            'user_id' => $userId,
            'permission_id' => $viewReports->id,
        ]);
        $this->assertDatabaseHas('user_permissions', [
            'user_id' => $userId,
            'permission_id' => $editReports->id,
        ]);
    }

    public function test_authorized_user_can_update_user_and_replace_permissions(): void
    {
        $this->actingAsUserWithPermissions(['edit users']);
        $role = $this->createRole(['name' => 'Support']);
        $oldPermission = $this->createPermission('old permission');
        $newPermission = $this->createPermission('new permission');
        $user = $this->createUser([
            'email' => 'old@example.test',
            'phone' => '5550000001',
            'password' => 'secret-password',
        ]);
        $user->permissions()->sync([$oldPermission->id]);
        $originalHash = $user->password;

        $this->putJson("/api/v1/users/{$user->id}", $this->userPayload([
            'name' => 'Updated Person',
            'email' => 'updated@example.test',
            'phone' => '5550000002',
            'role_id' => $role->id,
            'permission_ids' => [$newPermission->id],
            'password' => null,
        ]))
            ->assertOk()
            ->assertJsonPath('name', 'Updated Person')
            ->assertJsonPath('email', 'updated@example.test');

        $user->refresh();

        $this->assertSame($originalHash, $user->password);
        $this->assertTrue(Hash::check('secret-password', $user->password));
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'role_id' => $role->id,
            'email' => 'updated@example.test',
            'phone' => '5550000002',
        ]);
        $this->assertDatabaseMissing('user_permissions', [
            'user_id' => $user->id,
            'permission_id' => $oldPermission->id,
        ]);
        $this->assertDatabaseHas('user_permissions', [
            'user_id' => $user->id,
            'permission_id' => $newPermission->id,
        ]);
    }

    public function test_delete_users_permission_can_delete_user(): void
    {
        $this->actingAsUserWithPermissions(['delete users']);
        $user = $this->createUser();

        $this->deleteJson("/api/v1/users/{$user->id}")
            ->assertOk();

        $this->assertDatabaseMissing('users', ['id' => $user->id]);
    }

    private function userPayload(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Test Person',
            'phone' => '5551234567',
            'email' => 'person@example.test',
            'role_id' => null,
            'permission_ids' => [],
            'tfa' => TFA::DISABLED->value,
            'status' => AccountStatus::ACTIVE->value,
            'password' => 'password123',
        ], $overrides);
    }
}
