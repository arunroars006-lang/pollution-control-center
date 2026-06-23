<?php

namespace App\Modules\Analyser\Services;

use App\Models\Analyser;
use App\Models\Center;
use Illuminate\Pagination\LengthAwarePaginator;

class AnalyserService
{
    public function list(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = Analyser::with('center')
            ->withCount('calibrationRecords');

        if (! empty($filters['search'])) {
            $s = '%' . $filters['search'] . '%';
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', $s)
                  ->orWhere('serial_number', 'like', $s)
                  ->orWhere('model', 'like', $s);
            });
        }

        if (! empty($filters['center_id'])) {
            $query->where('center_id', $filters['center_id']);
        }

        if (! empty($filters['type'])) {
            $query->where('type', $filters['type']);
        }

        if (isset($filters['status'])) {
            if ($filters['status'] === 'active')   $query->where('is_active', true);
            if ($filters['status'] === 'inactive') $query->where('is_active', false);
            if ($filters['status'] === 'overdue')  $query->overdue();
            if ($filters['status'] === 'due-soon') $query->dueSoon();
        }

        return $query->orderBy('calibration_due_at')->paginate($perPage)->withQueryString();
    }

    public function store(array $data): Analyser
    {
        $data['serial_number'] = strtoupper($data['serial_number']);
        $this->computeDueDate($data);

        return Analyser::create($data);
    }

    public function update(Analyser $analyser, array $data): Analyser
    {
        $data['serial_number'] = strtoupper($data['serial_number']);
        $this->computeDueDate($data, $analyser);

        $analyser->update($data);
        return $analyser->fresh();
    }

    public function delete(Analyser $analyser): void
    {
        $analyser->delete();
    }

    public function toggleActive(Analyser $analyser): Analyser
    {
        $analyser->update(['is_active' => ! $analyser->is_active]);
        return $analyser->fresh();
    }

    public function stats(): array
    {
        return [
            'total'    => Analyser::count(),
            'active'   => Analyser::where('is_active', true)->count(),
            'overdue'  => Analyser::overdue()->count(),
            'due_soon' => Analyser::dueSoon()->count(),
        ];
    }

    public function centersForDropdown(): \Illuminate\Database\Eloquent\Collection
    {
        return Center::where('is_active', true)->orderBy('name')->get();
    }

    private function computeDueDate(array &$data, ?Analyser $existing = null): void
    {
        // If last_calibrated_at changes, recompute due date
        if (! empty($data['last_calibrated_at'])) {
            $interval = $data['calibration_interval_days']
                     ?? $existing?->calibration_interval_days
                     ?? 90;
            $data['calibration_due_at'] = date('Y-m-d', strtotime($data['last_calibrated_at'] . " +{$interval} days"));
        }
    }
}
