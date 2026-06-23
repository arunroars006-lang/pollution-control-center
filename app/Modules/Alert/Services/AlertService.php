<?php

namespace App\Modules\Alert\Services;

use App\Models\Alert;
use Illuminate\Support\Facades\Auth;

class AlertService
{
    public function list(array $filters = [])
    {
        return Alert::with('station', 'industry', 'acknowledgedBy', 'resolvedBy')
            ->when($filters['status'] ?? null, fn ($q, $v) => $q->where('status', $v))
            ->when($filters['severity'] ?? null, fn ($q, $v) => $q->where('severity', $v))
            ->when($filters['type'] ?? null, fn ($q, $v) => $q->where('alert_type', $v))
            ->orderByDesc('created_at')
            ->paginate(25)
            ->withQueryString();
    }

    public function acknowledge(Alert $alert): void
    {
        $alert->update([
            'status'           => 'acknowledged',
            'acknowledged_by'  => Auth::id(),
            'acknowledged_at'  => now(),
        ]);
    }

    public function resolve(Alert $alert, ?string $notes = null): void
    {
        $alert->update([
            'status'           => 'resolved',
            'resolved_by'      => Auth::id(),
            'resolved_at'      => now(),
            'resolution_notes' => $notes,
        ]);
    }

    public function createManual(array $data): Alert
    {
        return Alert::create(array_merge($data, ['status' => 'open']));
    }

    public function stats(): array
    {
        return [
            'total_open'     => Alert::open()->count(),
            'critical'       => Alert::open()->critical()->count(),
            'high'           => Alert::open()->where('severity', 'high')->count(),
            'acknowledged'   => Alert::where('status', 'acknowledged')->count(),
            'resolved_today' => Alert::where('status', 'resolved')->whereDate('resolved_at', today())->count(),
        ];
    }
}
