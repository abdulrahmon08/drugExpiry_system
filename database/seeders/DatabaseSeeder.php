<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seed in order: roles/permissions -> categories -> users -> drugs
        $this->call([
            RolesAndPermissionsSeeder::class,
            DrugCategorySeeder::class,
            UserSeeder::class,
            DrugSeeder::class,
        ]);
    }
}
