<?php

namespace App\Modules\PollutionRecord\Controllers;

use App\Http\Controllers\Controller;
use App\Models\MonitoringStation;
use App\Models\PollutionRecord;
use App\Modules\PollutionRecord\Services\PollutionRecordService;
use Illuminate\Http\Request;

class PollutionRecordController extends Controller
{
    public function __construct(private PollutionRecordService $service) {}

    public function index(Request $request)
    {
        $records  = $this->service->list($request->only('station_id', 'from', 'to', 'category'));
        $stats    = $this->service->stats();
        $stations = MonitoringStation::active()->orderBy('name')->get();
        $categories = PollutionRecord::aqiCategories();
        return view('modules.pollution-records.index', compact('records', 'stats', 'stations', 'categories'));
    }

    public function create()
    {
        $stations = MonitoringStation::active()->with('center')->orderBy('name')->get();
        return view('modules.pollution-records.create', compact('stations'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'station_id'     => 'required|exists:monitoring_stations,id',
            'recorded_at'    => 'required|date',
            'pm25'           => 'nullable|numeric|min:0|max:9999',
            'pm10'           => 'nullable|numeric|min:0|max:9999',
            'no2'            => 'nullable|numeric|min:0|max:9999',
            'so2'            => 'nullable|numeric|min:0|max:9999',
            'co'             => 'nullable|numeric|min:0|max:999',
            'o3'             => 'nullable|numeric|min:0|max:9999',
            'nh3'            => 'nullable|numeric|min:0|max:9999',
            'pb'             => 'nullable|numeric|min:0|max:99',
            'temperature'    => 'nullable|numeric|between:-50,60',
            'humidity'       => 'nullable|numeric|between:0,100',
            'wind_speed'     => 'nullable|numeric|min:0|max:300',
            'wind_direction' => 'nullable|string|max:10',
            'source'         => 'required|in:manual,automatic',
            'notes'          => 'nullable|string|max:1000',
        ]);

        $record = $this->service->store($data);
        return redirect()->route('pollution-records.show', $record)
                         ->with('success', 'Reading recorded. AQI: '.($record->aqi ?? 'N/A'));
    }

    public function show(PollutionRecord $pollutionRecord)
    {
        $pollutionRecord->load('station.center', 'recordedBy', 'alerts');
        $categories = PollutionRecord::aqiCategories();
        return view('modules.pollution-records.show', compact('pollutionRecord', 'categories'));
    }

    public function destroy(PollutionRecord $pollutionRecord)
    {
        $this->service->destroy($pollutionRecord);
        return redirect()->route('pollution-records.index')
                         ->with('success', 'Record deleted.');
    }
}
