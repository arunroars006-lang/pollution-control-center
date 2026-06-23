<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PagePermissionsSeeder extends Seeder
{
    /**
     * All system page-level permissions, grouped by module.
     * Format: 'module.action'
     */
    public static function permissions(): array
    {
        return [
            'Dashboard' => [
                'dashboard.view',
            ],

            'Users' => [
                'users.view',
                'users.create',
                'users.edit',
                'users.delete',
                'users.toggle-status',
            ],

            'Roles' => [
                'roles.view',
                'roles.create',
                'roles.edit',
                'roles.delete',
            ],

            'Centers' => [
                'centers.view',
                'centers.create',
                'centers.edit',
                'centers.delete',
                'centers.toggle-status',
            ],

            'User–Center Mapping' => [
                'user-centers.view',
                'user-centers.manage',
            ],

            'Page Permissions' => [
                'page-permissions.view',
                'page-permissions.manage',
            ],

            'Pollution Records' => [
                'pollution-records.view',
                'pollution-records.create',
                'pollution-records.edit',
                'pollution-records.delete',
            ],

            'Monitoring Stations' => [
                'monitoring-stations.view',
                'monitoring-stations.create',
                'monitoring-stations.edit',
                'monitoring-stations.delete',
            ],

            'Industries' => [
                'industries.view',
                'industries.create',
                'industries.edit',
                'industries.delete',
            ],

            'Inspections' => [
                'inspections.view',
                'inspections.create',
                'inspections.edit',
                'inspections.delete',
                'inspections.assign',
            ],

            'Alerts' => [
                'alerts.view',
                'alerts.manage',
                'alerts.dismiss',
            ],

            'Reports' => [
                'reports.view',
                'reports.generate',
                'reports.export',
            ],
        ];
    }

    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create all permissions
        $all = collect(self::permissions())->flatten();
        foreach ($all as $name) {
            Permission::firstOrCreate(['name' => $name, 'guard_name' => 'web']);
        }

        // Give super-admin ALL permissions
        $superAdmin = Role::firstOrCreate(['name' => 'super-admin', 'guard_name' => 'web']);
        $superAdmin->syncPermissions($all->toArray());

        // Admin — everything except page-permissions management
        $admin = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $admin->syncPermissions(
            $all->filter(fn ($p) => ! in_array($p, ['page-permissions.manage']))->values()->toArray()
        );

        // Inspector
        $inspector = Role::firstOrCreate(['name' => 'inspector', 'guard_name' => 'web']);
        $inspector->syncPermissions([
            'dashboard.view',
            'pollution-records.view', 'pollution-records.create', 'pollution-records.edit',
            'monitoring-stations.view',
            'inspections.view', 'inspections.create', 'inspections.edit',
            'alerts.view',
            'industries.view',
        ]);

        // Analyst — read-only + reports
        $analyst = Role::firstOrCreate(['name' => 'analyst', 'guard_name' => 'web']);
        $analyst->syncPermissions([
            'dashboard.view',
            'pollution-records.view',
            'monitoring-stations.view',
            'industries.view',
            'inspections.view',
            'alerts.view',
            'reports.view', 'reports.generate', 'reports.export',
        ]);

        // Industry User — own data only
        $industryUser = Role::firstOrCreate(['name' => 'industry-user', 'guard_name' => 'web']);
        $industryUser->syncPermissions([
            'dashboard.view',
            'pollution-records.view',
            'inspections.view',
            'reports.view',
        ]);

        // Basic user
        $user = Role::firstOrCreate(['name' => 'user', 'guard_name' => 'web']);
        $user->syncPermissions([
            'dashboard.view',
            'pollution-records.view',
            'alerts.view',
        ]);

        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();
    }
}
