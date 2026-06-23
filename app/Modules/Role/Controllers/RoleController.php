<?php

namespace App\Modules\Role\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Role\Requests\StoreRoleRequest;
use App\Modules\Role\Requests\UpdateRoleRequest;
use App\Modules\Role\Services\RoleService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;

class RoleController extends Controller
{
    public function __construct(
        private readonly RoleService $service,
    ) {}

    public function index(): View
    {
        $roles = $this->service->list();

        return view('modules.roles.index', compact('roles'));
    }

    public function create(): View
    {
        $groupedPermissions = $this->service->groupedPermissions();

        return view('modules.roles.create', compact('groupedPermissions'));
    }

    public function store(StoreRoleRequest $request): RedirectResponse
    {
        $this->service->store($request->validated());

        return redirect()->route('roles.index')
            ->with('success', 'Role created successfully.');
    }

    public function edit(Role $role): View
    {
        $groupedPermissions  = $this->service->groupedPermissions();
        $rolePermissions     = $role->permissions->pluck('name')->toArray();

        return view('modules.roles.edit', compact('role', 'groupedPermissions', 'rolePermissions'));
    }

    public function update(UpdateRoleRequest $request, Role $role): RedirectResponse
    {
        $this->service->update($role, $request->validated());

        return redirect()->route('roles.index')
            ->with('success', 'Role updated successfully.');
    }

    public function destroy(Role $role): RedirectResponse
    {
        if ($role->users()->count() > 0) {
            return back()->with('error', "Cannot delete role \"{$role->name}\" — it is assigned to {$role->users()->count()} user(s).");
        }

        $this->service->delete($role);

        return redirect()->route('roles.index')
            ->with('success', 'Role deleted successfully.');
    }
}
