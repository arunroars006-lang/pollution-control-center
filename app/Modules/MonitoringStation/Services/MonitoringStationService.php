<?php

namespace App\Modules\MonitoringStation\Services;

use App\Models\MonitoringStation;

class MonitoringStationService
{
    public function list(array $filters = [])
    {
        return MonitoringStation::with('center', 'latestRecord')
            ->when($filters['search'] ?? null, fn ($q, $s) =>
                $q->where('name', 'like', "%$s%")->orWhere('code', 'like', "%$s%")
            )
            ->when(isset($filters['active']), fn ($q) => $q->where('is_active', $filters['active']))
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();
    }

    public function store(array $data): MonitoringStation
    {
        return MonitoringStation::create($data);
    }

    public function update(MonitoringStation $station, array $data): MonitoringStation
    {
        $station->update($data);
        return $station->fresh();
    }

    public function destroy(MonitoringStation $station): void
    {
        $station->delete();
    }

    public function stats(): array
    {
        return [
            'total'    => MonitoringStation::count(),
            'active'   => MonitoringStation::where('is_active', true)->count(),
            'inactive' => MonitoringStation::where('is_active', false)->count(),
        ];
    }
}
