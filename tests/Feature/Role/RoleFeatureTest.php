<?php

namespace Tests\Feature\Role;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_manage_roles_permission_is_required(): void
    {
        $this->actingAsUserWithPermissions([]);

        $this->getJson('/api/v1/roles')
            ->assertForbidden();
    }

    public function test_authorized_user_can_create_update_and_delete_role(): void
    {
        $this->actingAsUserWithPermissions(['manage roles']);

        $response = $this->postJson('/api/v1/roles', [
            'name' => 'Operations Manager',
            'description' => 'Manages operational users',
        ])
            ->assertCreated()
            ->assertJsonPath('success', true)
            ->assertJsonPath('name', 'Operations Manager')
            ->assertJsonPath('description', 'Manages operational users');

        $roleId = $response->json('id');

        $this->putJson("/api/v1/roles/{$roleId}", [
            'name' => 'Operations Lead',
            'description' => 'Leads operational users',
        ])
            ->assertOk()
            ->assertJsonPath('name', 'Operations Lead')
            ->assertJsonPath('description', 'Leads operational users');

        $this->assertDatabaseHas('roles', [
            'id' => $roleId,
            'name' => 'Operations Lead',
        ]);

        $this->deleteJson("/api/v1/roles/{$roleId}")
            ->assertOk();

        $this->assertDatabaseMissing('roles', ['id' => $roleId]);
    }

    public function test_role_name_must_be_unique(): void
    {
        $this->actingAsUserWithPermissions(['manage roles']);
        $this->createRole(['name' => 'Support']);

        $this->postJson('/api/v1/roles', [
            'name' => 'Support',
            'description' => 'Duplicate role',
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['name']);
    }
}
