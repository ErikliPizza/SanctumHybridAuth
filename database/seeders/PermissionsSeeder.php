<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Artisan;

class PermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // Single source of truth lives in app/Console/Commands/SyncPermissionsCommand.php.
        // Running the command here keeps seeded permissions and the runtime list in lockstep.
        Artisan::call('permissions:sync');

        $this->command?->info('Permissions and roles synced from SyncPermissionsCommand.');
    }
}
