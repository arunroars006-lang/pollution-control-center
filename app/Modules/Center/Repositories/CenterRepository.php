<?php

namespace App\Modules\Center\Repositories;

use App\Models\Center;
use Illuminate\Pagination\LengthAwarePaginator;

class CenterRepository implements CenterRepositoryInterface
{
    public function paginate(array $filters = []): LengthAwarePaginator
    {
        return Center::query()
            ->when($filters['search'] ?? null, function ($q, $search) {
                $q->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('code', 'like', "%{$search}%")
                      ->orWhere('city', 'like', "%{$search}%");
                });
            })
            ->when(isset($filters['status']) && $filters['status'] !== '', function ($q) use ($filters) {
                $q->where('is_active', $filters['status'] === 'active');
            })
            ->latest()
            ->paginate($filters['per_page'] ?? 15)
            ->withQueryString();
    }

    public function find(int $id): Center
    {
        return Center::findOrFail($id);
    }

    public function create(array $data): Center
    {
        return Center::create($data);
    }

    public function update(Center $center, array $data): Center
    {
        $center->update($data);

        return $center->fresh();
    }

    public function delete(Center $center): void
    {
        $center->delete();
    }

    public function toggleActive(Center $center): Center
    {
        $center->update(['is_active' => ! $center->is_active]);

        return $center->fresh();
    }
}
