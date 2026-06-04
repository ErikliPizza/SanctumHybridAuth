<?php

namespace Database\Factories;

use App\Enums\AccountStatus;
use App\Models\Role;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'role_id' => Role::query()->inRandomOrder()->value('id'),
            'name' => fake()->name(),
            'phone' => fake()->unique()->numerify('##########'),
            'email' => fake()->unique()->safeEmail(),
            'password' => 'password',
            'remember_token' => Str::random(10),
            'tfa' => false,
            'last_login_at' => null,
            'status' => AccountStatus::ACTIVE,
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn (): array => [
            'status' => AccountStatus::INACTIVE,
        ]);
    }

    public function withTwoFactor(): static
    {
        return $this->state(fn (): array => [
            'tfa' => true,
        ]);
    }
}
