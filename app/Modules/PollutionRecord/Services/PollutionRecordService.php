<?php

namespace App\Modules\PollutionRecord\Services;

use App\Models\Alert;
use App\Models\MonitoringStation;
use App\Models\PollutionRecord;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PollutionRecordService
{
    // AQI thresholds that trigger alerts
    const THRESHOLDS = [
        'pm25' => ['medium' => 60, 'high' => 90,  'critical' => 120],
        'pm10' => ['medium' => 100,'high' => 250,  'critical' => 350],
        'no2'  => ['medium' => 80, 'high' => 180,  'critical' => 280],
        'so2'  => ['medium' => 80, 'high' => 380,  'critical' => 800],
        'aqi'  => ['medium' => 100,'high' => 200,  'critical' => 300],
    ];

    public function list(array $filters = [])
    {
        return PollutionRecord::with('station', 'recordedBy')
            ->when($filters['station_id'] ?? null, fn ($q, $v) => $q->where('station_id', $v))
            ->when($filters['from'] ?? null, fn ($q, $v) => $q->whereDate('recorded_at', '>=', $v))
            ->when($filters['to'] ?? null, fn ($q, $v) => $q->whereDate('recorded_at', '<=', $v))
            ->when($filters['category'] ?? null, fn ($q, $v) => $q->where('aqi_category', $v))
            ->orderByDesc('recorded_at')
            ->paginate(25)
            ->withQueryString();
    }

    public function store(array $data): PollutionRecord
    {
        return DB::transaction(function () use ($data) {
            // Calculate AQI
            $aqiResult = PollutionRecord::calculateAqi([
                'pm25' => $data['pm25'] ?? null,
                'pm10' => $data['pm10'] ?? null,
                'no2'  => $data['no2']  ?? null,
                'so2'  => $data['so2']  ?? null,
            ]);
            if ($aqiResult) {
                $data['aqi']          = $aqiResult['aqi'];
                $data['aqi_category'] = $aqiResult['category'];
            }

            $data['recorded_by'] = Auth::id();
            $record = PollutionRecord::create($data);

            // Auto-generate alerts for breaches
            $this->generateAlerts($record);

            return $record;
        });
    }

    public function destroy(PollutionRecord $record): void
    {
        $record->delete();
    }

    private function generateAlerts(PollutionRecord $record): void
    {
        $pollutants = ['pm25', 'pm10', 'no2', 'so2'];
        foreach ($pollutants as $p) {
            $val = $record->$p;
            if ($val === null) continue;

            foreach (array_reverse(self::THRESHOLDS[$p], true) as $severity => $threshold) {
                if ($val > $threshold) {
                    Alert::create([
                        'station_id'         => $record->station_id,
                        'pollution_record_id' => $record->id,
                        'alert_type'         => 'threshold_breach',
                        'pollutant'          => $p,
                        'measured_value'     => $val,
                        'threshold_value'    => $threshold,
                        'severity'           => $severity,
                        'status'             => 'open',
                        'message'            => strtoupper($p)." reading of {$val} exceeds {$severity} threshold ({$threshold}).",
                    ]);
                    break;
                }
            }
        }

        // AQI-level alert
        if ($record->aqi && isset(self::THRESHOLDS['aqi'])) {
            foreach (array_reverse(self::THRESHOLDS['aqi'], true) as $severity => $threshold) {
                if ($record->aqi > $threshold) {
                    Alert::create([
                        'station_id'         => $record->station_id,
                        'pollution_record_id' => $record->id,
                        'alert_type'         => 'threshold_breach',
                        'pollutant'          => 'aqi',
                        'measured_value'     => $record->aqi,
                        'threshold_value'    => $threshold,
                        'severity'           => $severity,
                        'status'             => 'open',
                        'message'            => "AQI of {$record->aqi} ({$record->aqi_category}) exceeds {$severity} threshold.",
                    ]);
                    break;
                }
            }
        }
    }

    public function stats(): array
    {
        return [
            'total'        => PollutionRecord::count(),
            'today'        => PollutionRecord::whereDate('recorded_at', today())->count(),
            'avg_aqi_today'=> round(PollutionRecord::whereDate('recorded_at', today())->avg('aqi') ?? 0),
            'by_category'  => PollutionRecord::whereDate('recorded_at', today())
                                ->select('aqi_category', DB::raw('count(*) as cnt'))
                                ->groupBy('aqi_category')->pluck('cnt', 'aqi_category'),
        ];
    }
}
