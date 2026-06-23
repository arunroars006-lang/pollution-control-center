<?php

namespace App\Modules\Industry\Services;

use App\Models\Industry;

class IndustryService
{
    public function list(array $filters = [])
    {
        return Industry::with('center', 'latestInspection')
            ->when($filters['search'] ?? null, fn ($q, $s) =>
                $q->where('name', 'like', "%$s%")
                  ->orWhere('registration_number', 'like', "%$s%")
            )
            ->when($filters['type'] ?? null, fn ($q, $v) => $q->where('industry_type', $v))
            ->when($filters['compliance'] ?? null, fn ($q, $v) => $q->where('compliance_status', $v))
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();
    }

    public function store(array $data): Industry
    {
        return Industry::create($data);
    }

    public function update(Industry $industry, array $data): Industry
    {
        $industry->update($data);
        return $industry->fresh();
    }

    public function destroy(Industry $industry): void
    {
        $industry->delete();
    }

    public function stats(): array
    {
        return [
            'total'         => Industry::count(),
            'compliant'     => Industry::where('compliance_status', 'compliant')->count(),
            'non_compliant' => Industry::where('compliance_status', 'non_compliant')->count(),
            'under_review'  => Industry::where('compliance_status', 'under_review')->count(),
            'consent_expiring' => Industry::whereDate('consent_valid_until', '<=', now()->addDays(30))
                                          ->whereDate('consent_valid_until', '>=', today())->count(),
        ];
    }
}
