<?php

namespace App\Modules\Vehicle\Services;

use App\Models\Vehicle;
use Illuminate\Pagination\LengthAwarePaginator;

class VehicleService
{
    public function list(array $filters = [], int $perPage = 20): LengthAwarePaginator
    {
        $query = Vehicle::with('latestTest');

        if (! empty($filters['search'])) {
            $s = '%' . $filters['search'] . '%';
            $query->where(function ($q) use ($s) {
                $q->where('registration_number', 'like', $s)
                  ->orWhere('owner_name', 'like', $s)
                  ->orWhere('make', 'like', $s)
                  ->orWhere('model', 'like', $s);
            });
        }

        if (! empty($filters['fuel_type'])) {
            $query->where('fuel_type', $filters['fuel_type']);
        }

        if (! empty($filters['vehicle_type'])) {
            $query->where('vehicle_type', $filters['vehicle_type']);
        }

        return $query->orderByDesc('updated_at')->paginate($perPage)->withQueryString();
    }

    public function findByRegistration(string $regNumber): ?Vehicle
    {
        return Vehicle::where('registration_number', strtoupper(trim($regNumber)))->first();
    }

    public function store(array $data): Vehicle
    {
        $data['registration_number'] = strtoupper(trim($data['registration_number']));
        return Vehicle::create($data);
    }

    public function update(Vehicle $vehicle, array $data): Vehicle
    {
        $data['registration_number'] = strtoupper(trim($data['registration_number']));
        $vehicle->update($data);
        return $vehicle->fresh();
    }

    public function stats(): array
    {
        return [
            'total'   => Vehicle::count(),
            'tested'  => Vehicle::whereHas('pollutionTests')->count(),
            'passed'  => Vehicle::whereHas('pollutionTests', fn($q) => $q->where('result', 'pass')
                            ->whereDate('valid_until', '>=', now()))->count(),
            'expired' => Vehicle::whereHas('latestTest', fn($q) => $q->where('result', 'pass')
                            ->whereDate('valid_until', '<', now()))->count(),
        ];
    }
}
