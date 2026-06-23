<?php

namespace App\Modules\Center\Repositories;

use App\Models\Center;
use Illuminate\Pagination\LengthAwarePaginator;

interface CenterRepositoryInterface
{
    public function paginate(array $filters = []): LengthAwarePaginator;

    public function find(int $id): Center;

    public function create(array $data): Center;

    public function update(Center $center, array $data): Center;

    public function delete(Center $center): void;

    public function toggleActive(Center $center): Center;
}
