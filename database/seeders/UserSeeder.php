<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get roles
        $adminRole = Role::where('name', 'admin')->first();
        $pharmacistRole = Role::where('name', 'pharmacist')->first();
        $staffRole = Role::where('name', 'staff')->first();

        $users = [
            [
                'name' => 'Dr. Adebayo Ogunleye',
                'email' => 'adebayo.ogunleye@drugsystem.com',
                'password' => bcrypt('password'),
                'role' => 'admin',
                'status' => 'active',
                'role_name' => 'admin',
            ],
            [
                'name' => 'Pharmacist Chidinma Okoro',
                'email' => 'chidinma.okoro@drugsystem.com',
                'password' => bcrypt('password'),
                'role' => 'pharmacist',
                'status' => 'active',
                'role_name' => 'pharmacist',
            ],
            [
                'name' => 'Pharmacist Emeka Nwankwo',
                'email' => 'emeka.nwankwo@drugsystem.com',
                'password' => bcrypt('password'),
                'role' => 'pharmacist',
                'status' => 'active',
                'role_name' => 'pharmacist',
            ],
            [
                'name' => 'Amina Ibrahim',
                'email' => 'amina.ibrahim@drugsystem.com',
                'password' => bcrypt('password'),
                'role' => 'staff',
                'status' => 'active',
                'role_name' => 'staff',
            ],
            [
                'name' => 'Tunde Adeyemi',
                'email' => 'tunde.adeyemi@drugsystem.com',
                'password' => bcrypt('password'),
                'role' => 'staff',
                'status' => 'active',
                'role_name' => 'staff',
            ],
            [
                'name' => 'Blessing Okafor',
                'email' => 'blessing.okafor@drugsystem.com',
                'password' => bcrypt('password'),
                'role' => 'staff',
                'status' => 'active',
                'role_name' => 'staff',
            ],
        ];

        foreach ($users as $userData) {
            $roleName = $userData['role_name'];
            unset($userData['role_name']);

            $user = User::firstOrCreate(
                ['email' => $userData['email']],
                $userData
            );

            // Assign role
            if ($roleName === 'admin' && $adminRole) {
                $user->assignRole($adminRole);
            } elseif ($roleName === 'pharmacist' && $pharmacistRole) {
                $user->assignRole($pharmacistRole);
            } elseif ($roleName === 'staff' && $staffRole) {
                $user->assignRole($staffRole);
            }
        }

        $this->command->info('Users seeded successfully!');
        $this->command->info('Total users created: ' . count($users));
    }
}

