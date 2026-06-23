<?php

namespace Database\Seeders;

use App\Models\Center;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Run ONCE when deploying to a new client / fresh installation.
 *
 * Creates:
 *   • A default "Head Office" center
 *   • A super-admin user  →  username: admin  /  password: Admin@1234
 *
 * After first login the admin should immediately change the password.
 *
 * Usage:
 *   php artisan db:seed --class=InitialAdminSeeder
 */
class InitialAdminSeeder extends Seeder
{
    public function run(): void
    {
        // ── 1. Create head-office center (if none exist) ───────────────────
        $center = Center::firstOrCreate(
            ['name' => 'Head Office'],
            [
                'code'      => 'HO-001',
                'address'   => 'Main Office',
                'is_active' => true,
            ]
        );

        // ── 2. Create super-admin user ─────────────────────────────────────
        $admin = User::firstOrCreate(
            ['email' => 'admin@pcc.local'],
            [
                'name'      => 'System Administrator',
                'password'  => Hash::make('Admin@1234'),
                'is_active' => true,
            ]
        );

        // ── 3. Assign super-admin role (created by RolesAndPermissionsSeeder)
        if (! $admin->hasRole('super-admin')) {
            $admin->assignRole('super-admin');
        }

        // ── 4. Link admin to the head-office center ────────────────────────
        $admin->centers()->syncWithoutDetaching([$center->id]);

        $this->command->info('');
        $this->command->info('  ✅  Initial admin created successfully!');
        $this->command->info('');
        $this->command->table(
            ['Field', 'Value'],
            [
                ['Login URL',    url('/login')],
                ['Email (login)', 'admin@pcc.local'],
                ['Password',     'Admin@1234'],
                ['Center',       $center->name],
                ['Role',         'super-admin'],
            ]
        );
        $this->command->warn('  ⚠️  Please change the password immediately after first login!');
        $this->command->info('');
    }
}
