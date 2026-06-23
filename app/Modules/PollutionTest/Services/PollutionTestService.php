<?php

namespace App\Modules\PollutionTest\Services;

use App\Models\Analyser;
use App\Models\Center;
use App\Models\PollutionTest;
use App\Models\Vehicle;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PollutionTestService
{
    public function list(array $filters = [], int $perPage = 25): LengthAwarePaginator
    {
        $query = PollutionTest::with(['vehicle', 'center', 'testedBy'])
            ->orderByDesc('test_date')
            ->orderByDesc('id');

        if (! empty($filters['search'])) {
            $s = '%' . $filters['search'] . '%';
            $query->whereHas('vehicle', fn ($q) => $q->where('registration_number', 'like', $s));
        }

        if (! empty($filters['center_id'])) {
            $query->where('center_id', $filters['center_id']);
        }

        if (! empty($filters['result'])) {
            $query->where('result', $filters['result']);
        }

        if (! empty($filters['date_from'])) {
            $query->where('test_date', '>=', $filters['date_from']);
        }

        if (! empty($filters['date_to'])) {
            $query->where('test_date', '<=', $filters['date_to']);
        }

        return $query->paginate($perPage)->withQueryString();
    }

    /**
     * Create or update vehicle then store the test record.
     */
    public function storeTest(array $data): PollutionTest
    {
        return DB::transaction(function () use ($data) {

            // 1. Resolve or create vehicle
            $regNumber = strtoupper(trim($data['registration_number']));

            $vehicle = Vehicle::firstOrNew(['registration_number' => $regNumber]);
            $vehicle->fill([
                'vehicle_type'        => $data['vehicle_type'],
                'fuel_type'           => $data['fuel_type'],
                'make'                => $data['make'] ?? null,
                'model'               => $data['vehicle_model'] ?? null,
                'year_of_manufacture' => $data['year_of_manufacture'] ?? null,
                'engine_capacity_cc'  => $data['engine_capacity_cc'] ?? null,
                'emission_standard'   => $data['emission_standard'] ?? 'BS-VI',
                'owner_name'          => $data['owner_name'] ?? null,
                'owner_phone'         => $data['owner_phone'] ?? null,
                'owner_address'       => $data['owner_address'] ?? null,
            ])->save();

            // 2. Get emission limits
            $limits = PollutionTest::limitsFor($data['fuel_type'], $data['emission_standard'] ?? 'BS-VI');

            // 3. Auto-evaluate result
            $result = $this->evaluate($data, $limits);

            // 4. Generate certificate number on pass
            $certNo = null;
            $validUntil = null;
            if ($result === 'pass') {
                $certNo = $this->generateCertNumber($data['center_id']);

                // Use operator-specified duration (default: 6 months)
                $duration = max(1, (int) ($data['cert_duration'] ?? 6));
                $unit     = ($data['cert_unit'] ?? 'months') === 'years' ? 'years' : 'months';
                $validUntil = date('Y-m-d', strtotime("{$data['test_date']} +{$duration} {$unit}"));
            }

            // 5. Save test record
            $test = PollutionTest::create([
                'vehicle_id'         => $vehicle->id,
                'center_id'          => $data['center_id'],
                'analyser_id'        => $data['analyser_id'] ?? null,
                'tested_by'          => Auth::id(),
                'test_date'          => $data['test_date'],
                'test_time'          => $data['test_time'] ?? now()->format('H:i:s'),
                'odometer_reading'   => $data['odometer_reading'] ?? null,
                // Petrol/CNG readings
                'co_percentage'      => $data['co_percentage'] ?? null,
                'hc_ppm'             => $data['hc_ppm'] ?? null,
                'co2_percentage'     => $data['co2_percentage'] ?? null,
                'o2_percentage'      => $data['o2_percentage'] ?? null,
                'lambda'             => $data['lambda'] ?? null,
                'co_high_idle'       => $data['co_high_idle'] ?? null,
                'hc_high_idle'       => $data['hc_high_idle'] ?? null,
                // Diesel readings
                'smoke_opacity'      => $data['smoke_opacity'] ?? null,
                'smoke_unit'         => $data['smoke_unit'] ?? null,
                // Limits snapshot
                'co_limit'           => $limits['co'],
                'hc_limit'           => $limits['hc'],
                'smoke_limit'        => $limits['smoke'],
                // Result
                'result'             => $result,
                'failure_reason'     => $result === 'fail' ? $this->buildFailureReason($data, $limits) : null,
                'certificate_number' => $certNo,
                'valid_until'        => $validUntil,
                'remarks'            => trim(implode("\n", array_filter([
                                            $data['expiry_notes'] ?? null,
                                            $data['remarks']       ?? null,
                                        ]))),
                'payment_type'       => $data['payment_type'] ?? null,
                'payment_amount'     => $data['payment_type'] === 'free' ? 0 : ($data['payment_amount'] ?? null),
            ]);

            return $test;
        });
    }

    public function stats(): array
    {
        $total  = PollutionTest::whereDate('test_date', today())->count();
        $passed = PollutionTest::whereDate('test_date', today())->where('result', 'pass')->count();

        return [
            'today_total'  => $total,
            'today_passed' => $passed,
            'today_failed' => $total - $passed,
            'total_all'    => PollutionTest::count(),
            'pass_rate'    => $total > 0 ? round($passed / $total * 100, 1) : 0,
        ];
    }

    public function reportData(array $filters = []): array
    {
        $query = PollutionTest::with(['vehicle', 'center', 'testedBy'])
            ->orderByDesc('test_date');

        if (! empty($filters['center_id']))  $query->where('center_id', $filters['center_id']);
        if (! empty($filters['result']))     $query->where('result', $filters['result']);
        if (! empty($filters['date_from']))  $query->where('test_date', '>=', $filters['date_from']);
        if (! empty($filters['date_to']))    $query->where('test_date', '<=', $filters['date_to']);

        if (! empty($filters['fuel_type'])) {
            $query->whereHas('vehicle', fn ($q) => $q->where('fuel_type', $filters['fuel_type']));
        }

        $records = $query->get();

        return [
            'records'    => $records,
            'total'      => $records->count(),
            'passed'     => $records->where('result', 'pass')->count(),
            'failed'     => $records->where('result', 'fail')->count(),
            'pass_rate'  => $records->count() > 0
                          ? round($records->where('result', 'pass')->count() / $records->count() * 100, 1)
                          : 0,
            'by_fuel'    => $records->groupBy(fn ($r) => $r->vehicle?->fuel_type ?? 'unknown')
                                    ->map(fn ($g) => ['count' => $g->count(), 'passed' => $g->where('result','pass')->count()]),
            'by_type'    => $records->groupBy(fn ($r) => $r->vehicle?->vehicle_type ?? 'unknown')
                                    ->map(fn ($g) => $g->count()),
        ];
    }

    public function analysersForDropdown()
    {
        return Analyser::where('is_active', true)->orderBy('name')->get();
    }

    public function centersForDropdown()
    {
        return Center::where('is_active', true)->orderBy('name')->get();
    }

    // ── Private helpers ──────────────────────────────────────────────────

    private function evaluate(array $data, array $limits): string
    {
        $fuel = strtolower($data['fuel_type'] ?? '');

        if ($fuel === 'diesel') {
            $smoke = (float) ($data['smoke_opacity'] ?? 0);
            if ($limits['smoke'] && $smoke > $limits['smoke']) return 'fail';
        } else {
            $co = (float) ($data['co_percentage'] ?? 0);
            $hc = (float) ($data['hc_ppm'] ?? 0);
            if ($limits['co'] && $co > $limits['co']) return 'fail';
            if ($limits['hc'] && $hc > $limits['hc']) return 'fail';
        }

        // If override selected
        if (isset($data['result_override']) && $data['result_override'] === 'fail') {
            return 'fail';
        }

        return 'pass';
    }

    private function buildFailureReason(array $data, array $limits): string
    {
        $reasons = [];
        $fuel    = strtolower($data['fuel_type'] ?? '');

        if ($fuel === 'diesel') {
            $smoke = (float) ($data['smoke_opacity'] ?? 0);
            if ($limits['smoke'] && $smoke > $limits['smoke']) {
                $reasons[] = "Smoke opacity {$smoke} exceeds limit {$limits['smoke']} HSU";
            }
        } else {
            $co = (float) ($data['co_percentage'] ?? 0);
            $hc = (float) ($data['hc_ppm'] ?? 0);
            if ($limits['co'] && $co > $limits['co']) $reasons[] = "CO {$co}% exceeds limit {$limits['co']}%";
            if ($limits['hc'] && $hc > $limits['hc']) $reasons[] = "HC {$hc} ppm exceeds limit {$limits['hc']} ppm";
        }

        return implode('; ', $reasons) ?: 'Failed based on technician inspection';
    }

    private function generateCertNumber(int $centerId): string
    {
        $center = Center::find($centerId);
        $code   = $center ? strtoupper(substr(preg_replace('/[^A-Z0-9]/i', '', $center->code ?? 'PCC'), 0, 4)) : 'PCC';
        $year   = date('Y');
        $seq    = PollutionTest::whereYear('created_at', $year)->count() + 1;

        return sprintf('PUC-%s-%s-%05d', $code, $year, $seq);
    }
}
