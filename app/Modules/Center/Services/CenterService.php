<?php

namespace App\Modules\Center\Services;

use App\Models\Center;
use App\Modules\Center\Repositories\CenterRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class CenterService
{
    public function __construct(
        private readonly CenterRepositoryInterface $repository,
    ) {}

    public function list(array $filters = []): LengthAwarePaginator
    {
        return $this->repository->paginate($filters);
    }

    public function store(array $data): Center
    {
        $data['code'] = strtoupper($data['code']);

        return $this->repository->create($data);
    }

    public function update(Center $center, array $data): Center
    {
        $data['code'] = strtoupper($data['code']);

        return $this->repository->update($center, $data);
    }

    public function delete(Center $center): void
    {
        $this->repository->delete($center);
    }

    public function toggleActive(Center $center): Center
    {
        return $this->repository->toggleActive($center);
    }
}
