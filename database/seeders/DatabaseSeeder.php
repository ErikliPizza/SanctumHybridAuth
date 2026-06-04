<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

/**
 * Seeds the core dataset for manual testing.
 *
 * Run with `php artisan migrate:fresh --seed`.
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            // Identity scaffolding — must run before any user is seeded.
            PermissionsSeeder::class,

            // Reference data with no FK dependencies.
            CitiesSeeder::class,
            DistrictsSeeder::class,

            // Demo users.
            UsersSeeder::class,
        ]);
    }
}
