<?php

namespace App\Modules\Alert\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Alert;
use App\Models\Industry;
use App\Models\MonitoringStation;
use App\Modules\Alert\Services\AlertService;
use Illuminate\Http\Request;

class AlertController extends Controller
{
    public function __construct(private AlertService $service) {}

    public function index(Request $request)
    {
        $alerts = $this->service->list($request->only('status', 'severity', 'type'));
        $stats  = $this->service->stats();
        return view('modules.alerts.index', compact('alerts', 'stats'));
    }

    public function show(Alert $alert)
    {
        $alert->load('station', 'industry', 'pollutionRecord', 'acknowledgedBy', 'resolvedBy');
        return view('modules.alerts.show', compact('alert'));
    }

    public function acknowledge(Alert $alert)
    {
        $this->service->acknowledge($alert);
        return back()->with('success', 'Alert acknowledged.');
    }

    public function resolve(Request $request, Alert $alert)
    {
        $request->validate(['resolution_notes' => 'nullable|string|max:1000']);
        $this->service->resolve($alert, $request->resolution_notes);
        return back()->with('success', 'Alert resolved.');
    }

    public function create()
    {
        $stations   = MonitoringStation::active()->orderBy('name')->get();
        $industries = Industry::where('is_active', true)->orderBy('name')->get();
        $types      = Alert::alertTypes();
        return view('modules.alerts.create', compact('stations', 'industries', 'types'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'station_id'      => 'nullable|exists:monitoring_stations,id',
            'industry_id'     => 'nullable|exists:industries,id',
            'alert_type'      => 'required|in:threshold_breach,equipment_fault,maintenance_due,compliance_violation',
            'pollutant'       => 'nullable|string|max:20',
            'measured_value'  => 'nullable|numeric',
            'threshold_value' => 'nullable|numeric',
            'severity'        => 'required|in:low,medium,high,critical',
            'message'         => 'required|string|max:1000',
        ]);

        $this->service->createManual($data);
        return redirect()->route('alerts.index')->with('success', 'Alert created.');
    }
}
