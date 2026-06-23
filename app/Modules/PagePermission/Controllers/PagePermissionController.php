<?php

namespace App\Modules\PagePermission\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\PagePermission\Services\PagePermissionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PagePermissionController extends Controller
{
    public function __construct(
        private readonly PagePermissionService $service,
    ) {}

    public function index(): View
    {
        $roles      = $this->service->rolesWithPermissions();
        $grouped    = $this->service->groupedPermissions();
        $matrix     = $this->service->buildMatrix($roles);
        $stats      = $this->service->stats($roles);

        return view('modules.page-permissions.index', compact('roles', 'grouped', 'matrix', 'stats'));
    }

    public function update(Request $request): RedirectResponse
    {
        $roles = $this->service->rolesWithPermissions();
        $this->service->syncAll($request->input('matrix', []), $roles);

        return redirect()->route('page-permissions.index')
            ->with('success', 'Page permissions updated successfully.');
    }
}
