<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PollutionTest extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'vehicle_id', 'center_id', 'analyser_id', 'tested_by',
        'test_date', 'test_time', 'odometer_reading',
        'co_percentage', 'hc_ppm', 'co2_percentage', 'o2_percentage',
        'lambda', 'co_high_idle', 'hc_high_idle',
        'smoke_opacity', 'smoke_unit',
        'co_limit', 'hc_limit', 'smoke_limit',
        'result', 'failure_reason', 'certificate_number', 'valid_until', 'remarks',
        'payment_type', 'payment_amount',
    ];

    protected $casts = [
        'test_date'     => 'date',
        'valid_until'   => 'date',
        'co_percentage' => 'float',
        'hc_ppm'        => 'float',
        'co2_percentage'=> 'float',
        'o2_percentage' => 'float',
        'lambda'        => 'float',
        'co_high_idle'  => 'float',
        'hc_high_idle'  => 'float',
        'smoke_opacity' => 'float',
        'co_limit'      => 'float',
        'hc_limit'      => 'float',
        'smoke_limit'      => 'float',
        'payment_amount'   => 'float',
    ];

    public static function paymentTypes(): array
    {
        return [
            'cash'   => 'Cash',
            'card'   => 'Card / Debit / Credit',
            'upi'    => 'UPI / GPay / PhonePe',
            'online' => 'Online / Net Banking',
            'free'   => 'Free / Exempt',
        ];
    }

    // ── Relationships ────────────────────────────────────────────────────

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function center(): BelongsTo
    {
        return $this->belongsTo(Center::class);
    }

    public function analyser(): BelongsTo
    {
        return $this->belongsTo(Analyser::class);
    }

    public function testedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'tested_by');
    }

    public function notificationLogs(): HasMany
    {
        return $this->hasMany(NotificationLog::class);
    }

    // ── Accessors ────────────────────────────────────────────────────────

    public function getResultBadgeClassAttribute(): string
    {
        return $this->result === 'pass' ? 'badge-green' : 'badge-red';
    }

    public function getIsExpiredAttribute(): bool
    {
        return $this->valid_until && $this->valid_until->isPast();
    }

    public function getIsExpiringAttribute(): bool
    {
        if (! $this->valid_until || $this->result !== 'pass') return false;
        return $this->valid_until->diffInDays(now(), false) >= -30 && ! $this->is_expired;
    }

    // ── Emission limits (India PUC norms) ────────────────────────────────

    /**
     * Returns emission limits based on fuel type and emission standard.
     * Returns ['co' => float, 'hc' => float, 'smoke' => float]
     */
    public static function limitsFor(string $fuelType, string $emissionStd = 'BS-VI'): array
    {
        $fuelType    = strtolower($fuelType);
        $emissionStd = strtoupper($emissionStd);

        // Diesel
        if ($fuelType === 'diesel') {
            return match($emissionStd) {
                'BS-VI' => ['co' => null, 'hc' => null, 'smoke' => 50.0,  'smoke_unit' => 'HSU'],
                'BS-IV' => ['co' => null, 'hc' => null, 'smoke' => 65.0,  'smoke_unit' => 'HSU'],
                default => ['co' => null, 'hc' => null, 'smoke' => 75.0,  'smoke_unit' => 'HSU'],
            };
        }

        // CNG / LPG
        if (in_array($fuelType, ['cng', 'lpg'])) {
            return match($emissionStd) {
                'BS-VI' => ['co' => 0.5,  'hc' => 200.0, 'smoke' => null, 'smoke_unit' => null],
                'BS-IV' => ['co' => 0.5,  'hc' => 300.0, 'smoke' => null, 'smoke_unit' => null],
                default => ['co' => 1.5,  'hc' => 1500.0,'smoke' => null, 'smoke_unit' => null],
            };
        }

        // Petrol / Hybrid
        return match($emissionStd) {
            'BS-VI' => ['co' => 0.5,  'hc' => 200.0, 'smoke' => null, 'smoke_unit' => null],
            'BS-IV' => ['co' => 0.5,  'hc' => 750.0, 'smoke' => null, 'smoke_unit' => null],
            'BS-III'=> ['co' => 3.5,  'hc' => 1500.0,'smoke' => null, 'smoke_unit' => null],
            default => ['co' => 4.5,  'hc' => 3000.0,'smoke' => null, 'smoke_unit' => null],
        };
    }
}
