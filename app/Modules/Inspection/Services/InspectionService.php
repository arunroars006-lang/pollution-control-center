<?php

namespace App\Modules\Inspection\Services;

use App\Models\Inspection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class InspectionService
{
    public function list(array $filters = [])
    {
        return Inspection::with('industry', 'inspector')
            ->when($filters['industry_id'] ?? null, fn ($q, $v) => $q->where('industry_id', $v))
            ->when($filters['status'] ?? null, fn ($q, $v) => $q->where('status', $v))
            ->when($filters['compliance'] ?? null, fn ($q, $v) => $q->where('compliance_status', $v))
            ->when($filters['type'] ?? null, fn ($q, $v) => $q->where('inspection_type', $v))
            ->orderByDesc('inspection_date')
            ->paginate(20)
            ->withQueryString();
    }

    public function store(array $data): Inspection
    {
        $data['inspector_id']  = Auth::id();
        $data['report_number'] = $data['report_number'] ?? ('INS-'.strtoupper(Str::random(8)));
        return Inspection::create($data);
    }

    public function update(Inspection $inspection, array $data): Inspection
    {
        $inspection->update($data);
        return $inspection->fresh();
    }

    public function destroy(Inspection $inspection): void
    {
        $inspection->delete();
    }

    public function stats(): array
    {
        return [
            'total'              => Inspection::count(),
            'completed'          => Inspection::where('status', 'completed')->count(),
            'scheduled'          => Inspection::where('status', 'scheduled')->count(),
            'non_compliant'      => Inspection::where('compliance_status', 'non_compliant')->count(),
            'follow_up_pending'  => Inspection::where('follow_up_required', true)
                                              ->whereNull('follow_up_date')
                                              ->orWhere(fn ($q) => $q->where('follow_up_required', true)
                                                  ->whereDate('follow_up_date', '<=', today()))
                                              ->count(),
        ];
    }
}
