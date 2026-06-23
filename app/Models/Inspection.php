<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Inspection extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'industry_id', 'inspector_id', 'inspection_date', 'inspection_type',
        'status', 'compliance_status', 'findings', 'violations',
        'action_required', 'action_deadline', 'report_number',
        'follow_up_required', 'follow_up_date', 'notes',
    ];

    protected $casts = [
        'inspection_date'   => 'date',
        'action_deadline'   => 'date',
        'follow_up_date'    => 'date',
        'follow_up_required'=> 'boolean',
    ];

    // ── Relationships ────────────────────────────────────────────────────────

    public function industry()
    {
        return $this->belongsTo(Industry::class);
    }

    public function inspector()
    {
        return $this->belongsTo(User::class, 'inspector_id');
    }

    // ── Accessors ────────────────────────────────────────────────────────────

    public function getComplianceBadgeClassAttribute(): string
    {
        return match($this->compliance_status) {
            'compliant'           => 'badge-green',
            'non_compliant'       => 'badge-red',
            'partially_compliant' => 'badge-yellow',
            'pending'             => 'badge-gray',
            default               => 'badge-gray',
        };
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match($this->status) {
            'scheduled'   => 'badge-blue',
            'in_progress' => 'badge-yellow',
            'completed'   => 'badge-green',
            'cancelled'   => 'badge-gray',
            default       => 'badge-gray',
        };
    }

    // ── Static helpers ───────────────────────────────────────────────────────

    public static function inspectionTypes(): array
    {
        return [
            'routine'    => 'Routine',
            'surprise'   => 'Surprise',
            'complaint'  => 'Complaint-Based',
            'follow_up'  => 'Follow-Up',
        ];
    }

    public static function complianceStatuses(): array
    {
        return [
            'compliant'           => 'Compliant',
            'non_compliant'       => 'Non-Compliant',
            'partially_compliant' => 'Partially Compliant',
            'pending'             => 'Pending',
        ];
    }
}
