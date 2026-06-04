<?php

namespace Tests\Feature\Profile;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ProfileFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_view_profile(): void
    {
        $user = $this->createUser([
            'name' => 'Profile User',
            'email' => 'profile@example.test',
            'phone' => '5551112233',
        ], ['view users']);
        Sanctum::actingAs($user);

        $this->getJson('/api/v1/profile')
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('id', $user->id)
            ->assertJsonPath('name', 'Profile User')
            ->assertJsonPath('email', 'profile@example.test')
            ->assertJsonPath('phone', '5551112233');
    }

    public function test_authenticated_user_can_update_basic_profile_fields(): void
    {
        $user = $this->createUser([
            'name' => 'Old Profile',
            'email' => 'old-profile@example.test',
            'phone' => '5551112233',
        ]);
        Sanctum::actingAs($user);

        $this->putJson('/api/v1/profile', [
            'name' => 'New Profile',
            'email' => 'new-profile@example.test',
            'phone' => '5554445566',
        ])
            ->assertOk()
            ->assertJsonPath('name', 'New Profile')
            ->assertJsonPath('email', 'new-profile@example.test')
            ->assertJsonPath('phone', '5554445566');

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'New Profile',
            'email' => 'new-profile@example.test',
            'phone' => '5554445566',
        ]);
    }

    public function test_profile_update_rejects_another_users_unique_values(): void
    {
        $user = $this->createUser([
            'name' => 'Self User',
            'email' => 'self@example.test',
            'phone' => '5551112233',
        ]);
        $this->createUser([
            'name' => 'Other User',
            'email' => 'other@example.test',
            'phone' => '5559998877',
        ]);
        Sanctum::actingAs($user);

        $this->putJson('/api/v1/profile', [
            'name' => 'Self User',
            'email' => 'other@example.test',
            'phone' => '5559998877',
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['email', 'phone']);
    }

    public function test_profile_update_can_change_password(): void
    {
        $user = $this->createUser([
            'name' => 'Password User',
            'email' => 'password-profile@example.test',
            'phone' => '5552223344',
            'password' => 'old-password',
        ]);
        Sanctum::actingAs($user);

        $this->putJson('/api/v1/profile', [
            'name' => 'Password User',
            'email' => 'password-profile@example.test',
            'phone' => '5552223344',
            'password' => 'new-password',
        ])
            ->assertOk();

        $this->assertTrue(Hash::check('new-password', $user->refresh()->password));
    }

    public function test_authenticated_user_can_toggle_two_factor_authentication(): void
    {
        $user = $this->createUser(['tfa' => false]);
        Sanctum::actingAs($user);

        $this->patchJson('/api/v1/profile/tfa')
            ->assertOk()
            ->assertJsonPath('tfa', true);

        $this->patchJson('/api/v1/profile/tfa')
            ->assertOk()
            ->assertJsonPath('tfa', false);
    }
}
