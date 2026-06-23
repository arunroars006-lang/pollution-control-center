<?php

namespace App\Modules\PagePermission\Services;

use Database\Seeders\PagePermissionsSeeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PagePermissionService
{
    /**
     * Returns grouped permissions: ['Module' => ['perm.action', ...]]
     */
    public function groupedPermissions(): array
    {
        return PagePermissionsSeeder::permissions();
    }

    /**
     * All roles with their current permissions loaded.
     */
    public function rolesWithPermissions()
    {
        return Role::with('permissions')->orderBy('name')->get();
    }

    /**
     * Build a lookup matrix: [ roleId => [ 'perm.name' => true, ... ] ]
     */
    public function buildMatrix($roles): array
    {
        $matrix = [];
        foreach ($roles as $role) {
            $matrix[$role->id] = $role->permissions->pluck('name')->flip()->map(fn () => true)->toArray();
        }

        return $matrix;
    }

    /**
     * Sync permissions for each role from submitted form data.
     * $data format: [ roleId => ['perm.a', 'perm.b', ...], ... ]
     */
    public function syncAll(array $data, $roles): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        foreach ($roles as $role) {
            $permissionNames = $data[$role->id] ?? [];
            $role->syncPermissions($permissionNames);
        }

        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();
    }

    public function stats($roles): array
    {
        $allPermCount = Permission::count();

        return [
            'total_permissions' => $allPermCount,
            'total_roles'       => $roles->count(),
            'full_access'       => $roles->filter(fn ($r) => $r->permissions->count() === $allPermCount)->count(),
            'no_access'         => $roles->filter(fn ($r) => $r->permissions->count() === 0)->count(),
        ];
    }
}
