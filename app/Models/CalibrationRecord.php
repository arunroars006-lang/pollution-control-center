<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CalibrationRecord extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'analyser_id', 'calibrated_by', 'calibration_date',
        'calibration_type', 'technician_name', 'reference_gas',
        'reading_before', 'reading_after', 'expected_value',
        'tolerance_limit', 'drift_percentage', 'result',
        'next_due_date', 'certificate_number', 'remarks',
    ];

    protected $casts = [
        'calibration_date' => 'date',
        'next_due_date'    => 'date',
        'reading_before'   => 'float',
        'reading_after'    => 'float',
        'expected_value'   => 'float',
        'tolerance_limit'  => 'float',
        'drift_percentage' => 'float',
    ];

    // ── Relationships ────────────────────────────────────────────────────

    public function analyser(): BelongsTo
    {
        return $this->belongsTo(Analyser::class);
    }

    public function calibratedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'calibrated_by');
    }

    // ── Static helpers ───────────────────────────────────────────────────

    public static function types(): array
    {
        return [
            'zero'              => 'Zero Calibration',
            'span'              => 'Span Calibration',
            'zero-span'         => 'Zero & Span Calibration',
            'multi-point'       => 'Multi-point Calibration',
            'full'              => 'Full Calibration',
            'performance-check' => 'Performance Check',
            'validation'        => 'Validation / Audit',
        ];
    }

    public static function results(): array
    {
        return [
            'pass'        => 'Pass',
            'fail'        => 'Fail',
            'conditional' => 'Conditional Pass',
        ];
    }

    // ── Computed ─────────────────────────────────────────────────────────

    public function getComputedDriftAttribute(): ?float
    {
        if ($this->expected_value && $this->reading_after !== null) {
            return round(abs($this->reading_after - $this->expected_value) / $this->expected_value * 100, 2);
        }
        return $this->drift_percentage;
    }

    public function getResultBadgeClassAttribute(): string
    {
        return match ($this->result) {
            'pass'        => 'badge-green',
            'fail'        => 'badge-red',
            'conditional' => 'badge-amber',
            default       => 'badge-gray',
        };
    }
}
