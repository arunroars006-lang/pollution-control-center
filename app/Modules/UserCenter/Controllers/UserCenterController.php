<?php

namespace App\Modules\UserCenter\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Modules\UserCenter\Requests\SyncCentersRequest;
use App\Modules\UserCenter\Services\UserCenterService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserCenterController extends Controller
{
    public function __construct(
        private readonly UserCenterService $service,
    ) {}

    public function index(Request $request): View
    {
        $filters = $request->only(['search', 'center_id', 'mapped', 'per_page']);
        $users   = $this->service->listUsers($filters);
        $centers = $this->service->allCenters();

        return view('modules.user-centers.index', compact('users', 'filters', 'centers'));
    }

    public function edit(User $user): View
    {
        $user    = $this->service->getUser($user);
        $centers = $this->service->allActiveCenters();
        $assigned = $user->centers->pluck('id')->toArray();

        return view('modules.user-centers.edit', compact('user', 'centers', 'assigned'));
    }

    public function update(SyncCentersRequest $request, User $user): RedirectResponse
    {
        $this->service->syncCenters($user, $request->input('centers', []));

        return redirect()->route('user-centers.index')
            ->with('success', "Centers updated for {$user->name}.");
    }
}
