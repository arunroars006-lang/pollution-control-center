<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MonitoringStation extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name', 'code', 'station_type', 'address', 'latitude', 'longitude',
        'center_id', 'installed_at', 'contact_person', 'contact_phone',
        'monitored_pollutants', 'is_active', 'notes',
    ];

    protected $casts = [
        'monitored_pollutants' => 'array',
        'installed_at'         => 'date',
        'is_active'            => 'boolean',
        'latitude'             => 'float',
        'longitude'            => 'float',
    ];

    // ── Relationships ────────────────────────────────────────────────────────

    public function center()
    {
        return $this->belongsTo(Center::class);
    }

    public function pollutionRecords()
    {
        return $this->hasMany(PollutionRecord::class, 'station_id');
    }

    public function latestRecord()
    {
        return $this->hasOne(PollutionRecord::class, 'station_id')->latestOfMany('recorded_at');
    }

    public function alerts()
    {
        return $this->hasMany(Alert::class, 'station_id');
    }

    // ── Scopes ───────────────────────────────────────────────────────────────

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // ── Static helpers ───────────────────────────────────────────────────────

    public static function stationTypes(): array
    {
        return [
            'manual'         => 'Manual',
            'automatic'      => 'Automatic (CAAQMS)',
            'semi-automatic' => 'Semi-Automatic',
        ];
    }

    public static function pollutantOptions(): array
    {
        return [
            'pm25' => 'PM2.5 (µg/m³)',
            'pm10' => 'PM10 (µg/m³)',
            'no2'  => 'NO₂ (µg/m³)',
            'so2'  => 'SO₂ (µg/m³)',
            'co'   => 'CO (mg/m³)',
            'o3'   => 'O₃ (µg/m³)',
            'nh3'  => 'NH₃ (µg/m³)',
            'pb'   => 'Lead/Pb (µg/m³)',
        ];
    }
}
