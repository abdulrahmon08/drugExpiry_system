<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create permissions
        $permissions = [
            // Drug permissions
            'view drugs',
            'create drugs',
            'edit drugs',
            'delete drugs',
            
            // Alert permissions
            'view alerts',
            'resolve alerts',
            'dismiss alerts',
            
            // Report permissions
            'view reports',
            'generate reports',
            'export reports',
            
            // User management permissions (admin only)
            'view users',
            'create users',
            'edit users',
            'delete users',
            'manage roles',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Create roles and assign permissions
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        if (!$adminRole->hasAllPermissions(Permission::all())) {
            $adminRole->givePermissionTo(Permission::all());
        }

        $pharmacistRole = Role::firstOrCreate(['name' => 'pharmacist']);
        $pharmacistPermissions = [
            'view drugs',
            'create drugs',
            'edit drugs',
            'delete drugs',
            'view alerts',
            'resolve alerts',
            'dismiss alerts',
            'view reports',
            'generate reports',
            'export reports',
        ];
        $pharmacistRole->syncPermissions($pharmacistPermissions);

        $staffRole = Role::firstOrCreate(['name' => 'staff']);
        $staffPermissions = [
            'view drugs',
            'create drugs',
            'edit drugs',
            'view alerts',
            'resolve alerts',
            'view reports',
        ];
        $staffRole->syncPermissions($staffPermissions);

        // Create default admin user if doesn't exist
        $admin = User::firstOrCreate(
            ['email' => 'admin@drugsystem.com'],
            [
                'name' => 'System Administrator',
                'password' => bcrypt('password'),
                'role' => 'admin',
                'status' => 'active',
            ]
        );
        $admin->assignRole('admin');

        $this->command->info('Roles and permissions created successfully!');
        $this->command->info('Default admin user created: admin@drugsystem.com / password');
    }
}
