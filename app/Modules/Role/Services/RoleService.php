<?php

namespace App\Modules\Role\Services;

use App\Modules\Role\Repositories\RoleRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleService
{
    public function __construct(
        private readonly RoleRepositoryInterface $repository,
    ) {}

    public function list(): Collection
    {
        return $this->repository->all();
    }

    public function store(array $data): Role
    {
        return $this->repository->create($data);
    }

    public function update(Role $role, array $data): Role
    {
        return $this->repository->update($role, $data);
    }

    public function delete(Role $role): void
    {
        $this->repository->delete($role);
    }

    public function allPermissions(): Collection
    {
        return Permission::orderBy('name')->get();
    }

    public function groupedPermissions(): array
    {
        $permissions = Permission::orderBy('name')->get();
        $grouped = [];

        foreach ($permissions as $permission) {
            $parts = explode(' ', $permission->name, 2);
            $group = ucfirst($parts[1] ?? 'general');
            $grouped[$group][] = $permission;
        }

        ksort($grouped);

        return $grouped;
    }
}
