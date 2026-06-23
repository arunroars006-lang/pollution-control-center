<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $roles = [
            'super-admin',
            'admin',
            'inspector',
            'analyst',
            'industry-user',
            'user',
        ];

        foreach ($roles as $role) {
            Role::firstOrCreate(['name' => $role]);
        }

        // Default super admin
        $admin = User::firstOrCreate(
            ['email' => 'admin@pcc.gov'],
            [
                'name'     => 'Super Admin',
                'password' => bcrypt('password'),
                'phone'    => '+91-9999999999',
                'is_active' => true,
            ]
        );
        $admin->assignRole('super-admin');

        // Sample admin
        $manager = User::firstOrCreate(
            ['email' => 'manager@pcc.gov'],
            [
                'name'     => 'Arun Kumar',
                'password' => bcrypt('password'),
                'phone'    => '+91-8888888888',
                'is_active' => true,
            ]
        );
        $manager->assignRole('admin');

        // Sample inspector
        $inspector = User::firstOrCreate(
            ['email' => 'inspector@pcc.gov'],
            [
                'name'     => 'Priya Singh',
                'password' => bcrypt('password'),
                'phone'    => '+91-7777777777',
                'is_active' => true,
            ]
        );
        $inspector->assignRole('inspector');
    }
}
