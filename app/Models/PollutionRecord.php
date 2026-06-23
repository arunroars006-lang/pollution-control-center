<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PollutionRecord extends Model
{
    use HasFactory;

    protected $fillable = [
        'station_id', 'recorded_at',
        'pm25', 'pm10', 'no2', 'so2', 'co', 'o3', 'nh3', 'pb',
        'aqi', 'aqi_category',
        'temperature', 'humidity', 'wind_speed', 'wind_direction',
        'recorded_by', 'source', 'notes',
    ];

    protected $casts = [
        'recorded_at' => 'datetime',
        'pm25'        => 'float',
        'pm10'        => 'float',
        'no2'         => 'float',
        'so2'         => 'float',
        'co'          => 'float',
        'o3'          => 'float',
        'nh3'         => 'float',
        'pb'          => 'float',
        'aqi'         => 'integer',
        'temperature' => 'float',
        'humidity'    => 'float',
        'wind_speed'  => 'float',
    ];

    // ── Relationships ────────────────────────────────────────────────────────

    public function station()
    {
        return $this->belongsTo(MonitoringStation::class, 'station_id');
    }

    public function recordedBy()
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    public function alerts()
    {
        return $this->hasMany(Alert::class, 'pollution_record_id');
    }

    // ── Accessors ────────────────────────────────────────────────────────────

    public function getAqiColorAttribute(): string
    {
        return match($this->aqi_category) {
            'good'         => 'green',
            'satisfactory' => 'lime',
            'moderate'     => 'yellow',
            'poor'         => 'orange',
            'very_poor'    => 'red',
            'severe'       => 'purple',
            default        => 'gray',
        };
    }

    // ── Indian AQI Calculation ───────────────────────────────────────────────

    public static function calculateAqi(array $readings): ?array
    {
        // Breakpoints: [Cp_low, Cp_high, AQI_low, AQI_high]
        $breakpoints = [
            'pm25' => [
                [0, 30, 0, 50], [30, 60, 51, 100], [60, 90, 101, 200],
                [90, 120, 201, 300], [120, 250, 301, 400], [250, 500, 401, 500],
            ],
            'pm10' => [
                [0, 50, 0, 50], [50, 100, 51, 100], [100, 250, 101, 200],
                [250, 350, 201, 300], [350, 430, 301, 400], [430, 600, 401, 500],
            ],
            'no2' => [
                [0, 40, 0, 50], [40, 80, 51, 100], [80, 180, 101, 200],
                [180, 280, 201, 300], [280, 400, 301, 400], [400, 800, 401, 500],
            ],
            'so2' => [
                [0, 40, 0, 50], [40, 80, 51, 100], [80, 380, 101, 200],
                [380, 800, 201, 300], [800, 1600, 301, 400], [1600, 2100, 401, 500],
            ],
        ];

        $subIndexes = [];

        foreach ($breakpoints as $pollutant => $bps) {
            $val = $readings[$pollutant] ?? null;
            if ($val === null) continue;

            foreach ($bps as [$cpLow, $cpHigh, $aqiLow, $aqiHigh]) {
                if ($val >= $cpLow && $val <= $cpHigh) {
                    $subIndexes[] = round((($aqiHigh - $aqiLow) / ($cpHigh - $cpLow)) * ($val - $cpLow) + $aqiLow);
                    break;
                }
            }
        }

        if (empty($subIndexes)) return null;

        $aqi = max($subIndexes);

        $category = match(true) {
            $aqi <= 50  => 'good',
            $aqi <= 100 => 'satisfactory',
            $aqi <= 200 => 'moderate',
            $aqi <= 300 => 'poor',
            $aqi <= 400 => 'very_poor',
            default     => 'severe',
        };

        return ['aqi' => $aqi, 'category' => $category];
    }

    public static function aqiCategories(): array
    {
        return [
            'good'         => ['label' => 'Good',         'color' => 'green',  'range' => '0–50'],
            'satisfactory' => ['label' => 'Satisfactory', 'color' => 'lime',   'range' => '51–100'],
            'moderate'     => ['label' => 'Moderate',     'color' => 'yellow', 'range' => '101–200'],
            'poor'         => ['label' => 'Poor',         'color' => 'orange', 'range' => '201–300'],
            'very_poor'    => ['label' => 'Very Poor',    'color' => 'red',    'range' => '301–400'],
            'severe'       => ['label' => 'Severe',       'color' => 'purple', 'range' => '401–500'],
        ];
    }
}
