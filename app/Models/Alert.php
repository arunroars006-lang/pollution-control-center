<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Alert extends Model
{
    use HasFactory;

    protected $fillable = [
        'station_id', 'pollution_record_id', 'industry_id',
        'alert_type', 'pollutant', 'measured_value', 'threshold_value',
        'severity', 'status', 'message',
        'acknowledged_by', 'acknowledged_at',
        'resolved_by', 'resolved_at', 'resolution_notes',
    ];

    protected $casts = [
        'measured_value'  => 'float',
        'threshold_value' => 'float',
        'acknowledged_at' => 'datetime',
        'resolved_at'     => 'datetime',
    ];

    // ── Relationships ────────────────────────────────────────────────────────

    public function station()
    {
        return $this->belongsTo(MonitoringStation::class, 'station_id');
    }

    public function pollutionRecord()
    {
        return $this->belongsTo(PollutionRecord::class, 'pollution_record_id');
    }

    public function industry()
    {
        return $this->belongsTo(Industry::class, 'industry_id');
    }

    public function acknowledgedBy()
    {
        return $this->belongsTo(User::class, 'acknowledged_by');
    }

    public function resolvedBy()
    {
        return $this->belongsTo(User::class, 'resolved_by');
    }

    // ── Scopes ───────────────────────────────────────────────────────────────

    public function scopeOpen($query)         { return $query->where('status', 'open'); }
    public function scopeUnresolved($query)   { return $query->whereIn('status', ['open', 'acknowledged']); }
    public function scopeCritical($query)     { return $query->where('severity', 'critical'); }

    // ── Accessors ────────────────────────────────────────────────────────────

    public function getSeverityColorAttribute(): string
    {
        return match($this->severity) {
            'low'      => 'blue',
            'medium'   => 'yellow',
            'high'     => 'orange',
            'critical' => 'red',
            default    => 'gray',
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'open'         => 'red',
            'acknowledged' => 'yellow',
            'resolved'     => 'green',
            default        => 'gray',
        };
    }

    // ── Static helpers ───────────────────────────────────────────────────────

    public static function alertTypes(): array
    {
        return [
            'threshold_breach'     => 'Threshold Breach',
            'equipment_fault'      => 'Equipment Fault',
            'maintenance_due'      => 'Maintenance Due',
            'compliance_violation' => 'Compliance Violation',
        ];
    }
}
