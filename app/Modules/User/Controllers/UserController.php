<?php

namespace App\Modules\User\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Modules\User\Repositories\UserRepositoryInterface;
use App\Modules\User\Requests\StoreUserRequest;
use App\Modules\User\Requests\UpdateUserRequest;
use App\Modules\User\Services\UserService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    public function __construct(
        private readonly UserService $service,
        private readonly UserRepositoryInterface $repository,
    ) {}

    public function index(Request $request): View
    {
        $filters = $request->only(['search', 'role', 'status', 'per_page']);
        $users   = $this->service->list($filters);
        $roles   = $this->availableRoles();

        return view('modules.users.index', compact('users', 'filters', 'roles'));
    }

    public function create(): View
    {
        $roles = $this->availableRoles();

        return view('modules.users.create', compact('roles'));
    }

    public function store(StoreUserRequest $request): RedirectResponse
    {
        $this->service->store($request->validated());

        return redirect()->route('users.index')
            ->with('success', 'User created successfully.');
    }

    public function edit(User $user): View
    {
        $user->load('roles');
        $roles = $this->availableRoles();

        return view('modules.users.edit', compact('user', 'roles'));
    }

    public function update(UpdateUserRequest $request, User $user): RedirectResponse
    {
        $this->service->update($user, $request->validated());

        return redirect()->route('users.index')
            ->with('success', 'User updated successfully.');
    }

    public function destroy(User $user): RedirectResponse
    {
        if (auth()->id() === $user->id) {
            return back()->with('error', 'You cannot delete your own account.');
        }

        $this->service->delete($user);

        return redirect()->route('users.index')
            ->with('success', 'User deleted successfully.');
    }

    public function toggleActive(User $user): RedirectResponse
    {
        if (auth()->id() === $user->id) {
            return back()->with('error', 'You cannot change your own status.');
        }

        $updated = $this->service->toggleActive($user);
        $status  = $updated->is_active ? 'activated' : 'deactivated';

        return back()->with('success', "User {$status} successfully.");
    }

    private function availableRoles(): array
    {
        return [
            'super-admin'   => 'Super Admin',
            'admin'         => 'Admin',
            'inspector'     => 'Inspector',
            'analyst'       => 'Analyst',
            'industry-user' => 'Industry User',
            'user'          => 'User',
        ];
    }
}
