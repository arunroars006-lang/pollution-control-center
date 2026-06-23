<?php

namespace App\Modules\Calibration\Services;

use App\Models\Analyser;
use App\Models\CalibrationRecord;
use App\Models\Center;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;

class CalibrationService
{
    public function list(array $filters = [], int $perPage = 20): LengthAwarePaginator
    {
        $query = CalibrationRecord::with(['analyser.center', 'calibratedBy'])
            ->orderByDesc('calibration_date')
            ->orderByDesc('id');

        if (! empty($filters['analyser_id'])) {
            $query->where('analyser_id', $filters['analyser_id']);
        }

        if (! empty($filters['center_id'])) {
            $query->whereHas('analyser', fn ($q) => $q->where('center_id', $filters['center_id']));
        }

        if (! empty($filters['result'])) {
            $query->where('result', $filters['result']);
        }

        if (! empty($filters['type'])) {
            $query->where('calibration_type', $filters['type']);
        }

        if (! empty($filters['date_from'])) {
            $query->where('calibration_date', '>=', $filters['date_from']);
        }

        if (! empty($filters['date_to'])) {
            $query->where('calibration_date', '<=', $filters['date_to']);
        }

        return $query->paginate($perPage)->withQueryString();
    }

    public function store(array $data): CalibrationRecord
    {
        $data['calibrated_by'] = Auth::id();

        // Auto-calculate drift percentage
        if (! empty($data['expected_value']) && isset($data['reading_after']) && $data['expected_value'] != 0) {
            $data['drift_percentage'] = round(
                abs($data['reading_after'] - $data['expected_value']) / $data['expected_value'] * 100, 2
            );
        }

        $record = CalibrationRecord::create($data);

        // Update analyser's last calibrated and next due dates
        $analyser = $record->analyser;
        $analyser->update([
            'last_calibrated_at'  => $record->calibration_date,
            'calibration_due_at'  => $record->next_due_date ?? now()->addDays($analyser->calibration_interval_days)->toDateString(),
        ]);

        return $record;
    }

    public function update(CalibrationRecord $record, array $data): CalibrationRecord
    {
        if (! empty($data['expected_value']) && isset($data['reading_after']) && $data['expected_value'] != 0) {
            $data['drift_percentage'] = round(
                abs($data['reading_after'] - $data['expected_value']) / $data['expected_value'] * 100, 2
            );
        }

        $record->update($data);
        return $record->fresh(['analyser', 'calibratedBy']);
    }

    public function delete(CalibrationRecord $record): void
    {
        $record->delete();
    }

    public function stats(): array
    {
        $total  = CalibrationRecord::count();
        $passed = CalibrationRecord::where('result', 'pass')->count();
        $failed = CalibrationRecord::where('result', 'fail')->count();

        return [
            'total'      => $total,
            'passed'     => $passed,
            'failed'     => $failed,
            'conditional'=> CalibrationRecord::where('result', 'conditional')->count(),
            'pass_rate'  => $total > 0 ? round($passed / $total * 100, 1) : 0,
            'this_month' => CalibrationRecord::whereMonth('calibration_date', now()->month)
                                             ->whereYear('calibration_date', now()->year)
                                             ->count(),
        ];
    }

    public function reportData(array $filters = []): array
    {
        $query = CalibrationRecord::with(['analyser.center', 'calibratedBy'])
            ->orderByDesc('calibration_date');

        if (! empty($filters['center_id'])) {
            $query->whereHas('analyser', fn ($q) => $q->where('center_id', $filters['center_id']));
        }
        if (! empty($filters['analyser_id'])) {
            $query->where('analyser_id', $filters['analyser_id']);
        }
        if (! empty($filters['date_from'])) {
            $query->where('calibration_date', '>=', $filters['date_from']);
        }
        if (! empty($filters['date_to'])) {
            $query->where('calibration_date', '<=', $filters['date_to']);
        }
        if (! empty($filters['result'])) {
            $query->where('result', $filters['result']);
        }

        $records = $query->get();

        return [
            'records'   => $records,
            'total'     => $records->count(),
            'passed'    => $records->where('result', 'pass')->count(),
            'failed'    => $records->where('result', 'fail')->count(),
            'pass_rate' => $records->count() > 0
                          ? round($records->where('result', 'pass')->count() / $records->count() * 100, 1)
                          : 0,
            'by_type'   => $records->groupBy('calibration_type')
                                   ->map(fn ($g) => $g->count()),
            'by_analyser' => $records->groupBy('analyser_id')
                                     ->map(fn ($g) => [
                                         'name'    => $g->first()->analyser?->name ?? 'Unknown',
                                         'count'   => $g->count(),
                                         'passed'  => $g->where('result', 'pass')->count(),
                                         'failed'  => $g->where('result', 'fail')->count(),
                                     ]),
        ];
    }

    public function analysersForDropdown()
    {
        return Analyser::with('center')->where('is_active', true)->orderBy('name')->get();
    }

    public function centersForDropdown()
    {
        return Center::where('is_active', true)->orderBy('name')->get();
    }
}
