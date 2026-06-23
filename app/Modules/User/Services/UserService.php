<?php

namespace App\Modules\User\Services;

use App\Models\User;
use App\Modules\User\Repositories\UserRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Hash;

class UserService
{
    public function __construct(
        private readonly UserRepositoryInterface $repository,
    ) {}

    public function list(array $filters = []): LengthAwarePaginator
    {
        return $this->repository->paginate($filters);
    }

    public function store(array $data): User
    {
        $role = $data['role'] ?? 'user';
        unset($data['role']);

        $data['password'] = Hash::make($data['password']);

        $user = $this->repository->create($data);
        $user->assignRole($role);

        return $user->load('roles');
    }

    public function update(User $user, array $data): User
    {
        $role = $data['role'] ?? null;
        unset($data['role']);

        if (isset($data['password']) && $data['password'] !== '') {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $user = $this->repository->update($user, $data);

        if ($role) {
            $user->syncRoles([$role]);
        }

        return $user;
    }

    public function delete(User $user): void
    {
        $this->repository->softDelete($user);
    }

    public function toggleActive(User $user): User
    {
        return $this->repository->toggleActive($user);
    }
}
