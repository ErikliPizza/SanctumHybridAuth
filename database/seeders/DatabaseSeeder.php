<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        User::factory()->create([
            'name' => 'Personal',
            'email' => 'personal@example.com',
        ]);

        User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
        ]);

        $this->call([
            RolesAndPermissionsSeeder::class,
            TreatsTableSeeder::class,
            DepartmentSeeder::class,
        ]);

        // Assign admin role to admin user
        User::where('email', 'admin@example.com')->first()->assignRole('admin');
    }
}
