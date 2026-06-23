<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vehicle extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'registration_number', 'vehicle_type', 'fuel_type',
        'make', 'model', 'year_of_manufacture', 'engine_capacity_cc',
        'chassis_number', 'engine_number', 'emission_standard',
        'owner_name', 'owner_phone', 'owner_address', 'is_active',
    ];

    protected $casts = [
        'is_active'            => 'boolean',
        'year_of_manufacture'  => 'integer',
        'engine_capacity_cc'   => 'integer',
    ];

    // ── Relationships ────────────────────────────────────────────────────

    public function pollutionTests(): HasMany
    {
        return $this->hasMany(PollutionTest::class);
    }

    public function latestTest()
    {
        return $this->hasOne(PollutionTest::class)->latestOfMany('test_date');
    }

    // ── Accessors ────────────────────────────────────────────────────────

    public function getFormattedRegNumberAttribute(): string
    {
        return strtoupper(str_replace(' ', '-', $this->registration_number));
    }

    public function getPucStatusAttribute(): string
    {
        $latest = $this->latestTest;
        if (! $latest) return 'no-test';
        if ($latest->result === 'fail') return 'failed';
        if ($latest->valid_until && $latest->valid_until->isPast()) return 'expired';
        if ($latest->valid_until && $latest->valid_until->diffInDays(now()) <= 30) return 'expiring-soon';
        return 'valid';
    }

    // ── Static helpers ───────────────────────────────────────────────────

    public static function vehicleTypes(): array
    {
        return [
            '2W'   => '2-Wheeler (Motorcycle/Scooter)',
            '3W'   => '3-Wheeler (Auto-rickshaw)',
            '4W'   => '4-Wheeler (Car/Jeep)',
            'LCV'  => 'Light Commercial Vehicle',
            'HCV'  => 'Heavy Commercial Vehicle',
            'BUS'  => 'Bus / Minibus',
            'TRACTOR' => 'Tractor',
            'OTHER'   => 'Other',
        ];
    }

    public static function fuelTypes(): array
    {
        return [
            'petrol'   => 'Petrol',
            'diesel'   => 'Diesel',
            'cng'      => 'CNG',
            'lpg'      => 'LPG',
            'electric' => 'Electric',
            'hybrid'   => 'Petrol-Hybrid',
        ];
    }

    public static function emissionStandards(): array
    {
        return [
            'BS-VI'  => 'BS-VI (Bharat Stage 6)',
            'BS-IV'  => 'BS-IV (Bharat Stage 4)',
            'BS-III' => 'BS-III (Bharat Stage 3)',
            'BS-II'  => 'BS-II (Bharat Stage 2)',
            'OTHER'  => 'Other / Unknown',
        ];
    }

    // ── Scopes ───────────────────────────────────────────────────────────

    public function scopeByRegistration($query, string $reg)
    {
        return $query->where('registration_number', 'like', '%' . strtoupper($reg) . '%');
    }
}
