<?php

namespace App\Modules\UserCenter\Services;

use App\Models\Center;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class UserCenterService
{
    public function listUsers(array $filters = []): LengthAwarePaginator
    {
        return User::query()
            ->with(['roles', 'centers'])
            ->when($filters['search'] ?? null, function ($q, $search) {
                $q->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when(isset($filters['center_id']) && $filters['center_id'] !== '', function ($q) use ($filters) {
                $q->whereHas('centers', fn ($q) => $q->where('centers.id', $filters['center_id']));
            })
            ->when(isset($filters['mapped']) && $filters['mapped'] !== '', function ($q) use ($filters) {
                if ($filters['mapped'] === 'yes') {
                    $q->whereHas('centers');
                } else {
                    $q->whereDoesntHave('centers');
                }
            })
            ->latest()
            ->paginate($filters['per_page'] ?? 15)
            ->withQueryString();
    }

    public function allActiveCenters(): Collection
    {
        return Center::where('is_active', true)->orderBy('name')->get();
    }

    public function allCenters(): Collection
    {
        return Center::orderBy('name')->get();
    }

    public function syncCenters(User $user, array $centerIds): void
    {
        $user->centers()->sync($centerIds);
    }

    public function getUser(User $user): User
    {
        return $user->load(['roles', 'centers']);
    }
}
