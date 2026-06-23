<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Industry extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name', 'industry_type', 'registration_number', 'gst_number',
        'address', 'latitude', 'longitude', 'center_id',
        'consent_number', 'consent_issued_at', 'consent_valid_until',
        'contact_person', 'contact_phone', 'contact_email',
        'compliance_status', 'is_active', 'notes',
    ];

    protected $casts = [
        'consent_issued_at'   => 'date',
        'consent_valid_until' => 'date',
        'is_active'           => 'boolean',
        'latitude'            => 'float',
        'longitude'           => 'float',
    ];

    // ── Relationships ────────────────────────────────────────────────────────

    public function center()
    {
        return $this->belongsTo(Center::class);
    }

    public function inspections()
    {
        return $this->hasMany(Inspection::class);
    }

    public function latestInspection()
    {
        return $this->hasOne(Inspection::class)->latestOfMany('inspection_date');
    }

    public function alerts()
    {
        return $this->hasMany(Alert::class, 'industry_id');
    }

    // ── Accessors ────────────────────────────────────────────────────────────

    public function getConsentStatusAttribute(): string
    {
        if (!$this->consent_valid_until) return 'unknown';
        if ($this->consent_valid_until->isPast()) return 'expired';
        if ($this->consent_valid_until->diffInDays(now()) <= 30) return 'expiring';
        return 'valid';
    }

    public function getComplianceBadgeClassAttribute(): string
    {
        return match($this->compliance_status) {
            'compliant'     => 'badge-green',
            'non_compliant' => 'badge-red',
            'under_review'  => 'badge-yellow',
            'exempted'      => 'badge-blue',
            default         => 'badge-gray',
        };
    }

    // ── Static helpers ───────────────────────────────────────────────────────

    public static function industryTypes(): array
    {
        return [
            'factory'        => 'Factory / Manufacturing',
            'power_plant'    => 'Power Plant',
            'chemical'       => 'Chemical Industry',
            'textile'        => 'Textile Industry',
            'cement'         => 'Cement Plant',
            'paper'          => 'Paper / Pulp Mill',
            'steel'          => 'Steel / Iron Works',
            'pharma'         => 'Pharmaceutical',
            'food_processing'=> 'Food Processing',
            'mining'         => 'Mining / Quarry',
            'auto'           => 'Automobile / Auto Parts',
            'other'          => 'Other',
        ];
    }

    public static function complianceStatuses(): array
    {
        return [
            'compliant'     => 'Compliant',
            'non_compliant' => 'Non-Compliant',
            'under_review'  => 'Under Review',
            'exempted'      => 'Exempted',
        ];
    }
}
