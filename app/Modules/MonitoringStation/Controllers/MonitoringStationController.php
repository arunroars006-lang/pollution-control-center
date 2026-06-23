<?php

namespace App\Modules\MonitoringStation\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Center;
use App\Models\MonitoringStation;
use App\Modules\MonitoringStation\Services\MonitoringStationService;
use Illuminate\Http\Request;

class MonitoringStationController extends Controller
{
    public function __construct(private MonitoringStationService $service) {}

    public function index(Request $request)
    {
        $stations = $this->service->list($request->only('search', 'active'));
        $stats    = $this->service->stats();
        return view('modules.monitoring-stations.index', compact('stations', 'stats'));
    }

    public function create()
    {
        $centers = Center::orderBy('name')->get();
        return view('modules.monitoring-stations.create', compact('centers'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'                  => 'required|string|max:255',
            'code'                  => 'required|string|max:30|unique:monitoring_stations,code',
            'station_type'          => 'required|in:manual,automatic,semi-automatic',
            'address'               => 'nullable|string|max:500',
            'latitude'              => 'nullable|numeric|between:-90,90',
            'longitude'             => 'nullable|numeric|between:-180,180',
            'center_id'             => 'nullable|exists:centers,id',
            'installed_at'          => 'nullable|date',
            'contact_person'        => 'nullable|string|max:100',
            'contact_phone'         => 'nullable|string|max:20',
            'monitored_pollutants'  => 'nullable|array',
            'monitored_pollutants.*'=> 'in:pm25,pm10,no2,so2,co,o3,nh3,pb',
            'is_active'             => 'boolean',
            'notes'                 => 'nullable|string|max:2000',
        ]);
        $data['is_active'] = $request->boolean('is_active', true);

        $this->service->store($data);
        return redirect()->route('monitoring-stations.index')
                         ->with('success', 'Monitoring station created successfully.');
    }

    public function show(MonitoringStation $monitoringStation)
    {
        $monitoringStation->load('center', 'latestRecord');
        $records = $monitoringStation->pollutionRecords()
            ->orderByDesc('recorded_at')->take(30)->get();
        return view('modules.monitoring-stations.show', compact('monitoringStation', 'records'));
    }

    public function edit(MonitoringStation $monitoringStation)
    {
        $centers = Center::orderBy('name')->get();
        return view('modules.monitoring-stations.edit', compact('monitoringStation', 'centers'));
    }

    public function update(Request $request, MonitoringStation $monitoringStation)
    {
        $data = $request->validate([
            'name'                  => 'required|string|max:255',
            'code'                  => 'required|string|max:30|unique:monitoring_stations,code,'.$monitoringStation->id,
            'station_type'          => 'required|in:manual,automatic,semi-automatic',
            'address'               => 'nullable|string|max:500',
            'latitude'              => 'nullable|numeric|between:-90,90',
            'longitude'             => 'nullable|numeric|between:-180,180',
            'center_id'             => 'nullable|exists:centers,id',
            'installed_at'          => 'nullable|date',
            'contact_person'        => 'nullable|string|max:100',
            'contact_phone'         => 'nullable|string|max:20',
            'monitored_pollutants'  => 'nullable|array',
            'monitored_pollutants.*'=> 'in:pm25,pm10,no2,so2,co,o3,nh3,pb',
            'is_active'             => 'boolean',
            'notes'                 => 'nullable|string|max:2000',
        ]);
        $data['is_active'] = $request->boolean('is_active', true);

        $this->service->update($monitoringStation, $data);
        return redirect()->route('monitoring-stations.index')
                         ->with('success', 'Station updated successfully.');
    }

    public function destroy(MonitoringStation $monitoringStation)
    {
        $this->service->destroy($monitoringStation);
        return redirect()->route('monitoring-stations.index')
                         ->with('success', 'Station removed.');
    }
}
