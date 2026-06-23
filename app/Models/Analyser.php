<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Carbon\Carbon;

class Analyser extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name', 'type', 'model', 'manufacturer', 'serial_number',
        'center_id', 'location', 'installation_date',
        'last_calibrated_at', 'calibration_due_at',
        'calibration_interval_days', 'is_active', 'notes',
    ];

    protected $casts = [
        'is_active'              => 'boolean',
        'installation_date'      => 'date',
        'last_calibrated_at'     => 'date',
        'calibration_due_at'     => 'date',
        'calibration_interval_days' => 'integer',
    ];

    // ── Relationships ────────────────────────────────────────────────────

    public function center(): BelongsTo
    {
        return $this->belongsTo(Center::class);
    }

    public function calibrationRecords(): HasMany
    {
        return $this->hasMany(CalibrationRecord::class);
    }

    public function latestCalibration()
    {
        return $this->hasOne(CalibrationRecord::class)->latestOfMany('calibration_date');
    }

    // ── Accessors ────────────────────────────────────────────────────────

    public function getCalibrationStatusAttribute(): string
    {
        if (! $this->calibration_due_at) {
            return 'unknown';
        }

        $daysUntilDue = now()->startOfDay()->diffInDays($this->calibration_due_at->startOfDay(), false);

        if ($daysUntilDue < 0)   return 'overdue';
        if ($daysUntilDue <= 14) return 'due-soon';
        return 'ok';
    }

    public function getDaysUntilDueAttribute(): int
    {
        if (! $this->calibration_due_at) return 0;
        return (int) now()->startOfDay()->diffInDays($this->calibration_due_at->startOfDay(), false);
    }

    // ── Scopes ───────────────────────────────────────────────────────────

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOverdue($query)
    {
        return $query->where('calibration_due_at', '<', now()->toDateString());
    }

    public function scopeDueSoon($query, int $days = 14)
    {
        return $query->where('calibration_due_at', '>=', now()->toDateString())
                     ->where('calibration_due_at', '<=', now()->addDays($days)->toDateString());
    }

    // ── Static helpers ───────────────────────────────────────────────────

    public static function types(): array
    {
        return [
            'CO'      => 'CO — Carbon Monoxide',
            'NOx'     => 'NOx — Nitrogen Oxides',
            'SO2'     => 'SO₂ — Sulphur Dioxide',
            'PM2.5'   => 'PM2.5 — Fine Particulate Matter',
            'PM10'    => 'PM10 — Coarse Particulate Matter',
            'O3'      => 'O₃ — Ozone',
            'H2S'     => 'H₂S — Hydrogen Sulphide',
            'CH4'     => 'CH₄ — Methane',
            'CO2'     => 'CO₂ — Carbon Dioxide',
            'NH3'     => 'NH₃ — Ammonia',
            'CEMS'    => 'CEMS — Continuous Emission Monitor',
            'OTHER'   => 'Other / Multi-parameter',
        ];
    }

    public static function calibrationIntervals(): array
    {
        return [
            30  => 'Monthly (30 days)',
            60  => 'Bi-monthly (60 days)',
            90  => 'Quarterly (90 days)',
            180 => 'Half-yearly (180 days)',
            365 => 'Annually (365 days)',
        ];
    }
}
