<?php

namespace App\Modules\User\Repositories;

use App\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;

interface UserRepositoryInterface
{
    public function paginate(array $filters = []): LengthAwarePaginator;

    public function findByPublicId(string $publicId): ?User;

    public function create(array $data): User;

    public function update(User $user, array $data): User;

    public function softDelete(User $user): void;

    public function toggleActive(User $user): User;
}
