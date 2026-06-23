<?php

namespace App\Modules\Calibration\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Analyser;
use App\Models\CalibrationRecord;
use App\Modules\Calibration\Requests\StoreCalibrationRequest;
use App\Modules\Calibration\Services\CalibrationService;
use Illuminate\Http\Request;

class CalibrationController extends Controller
{
    public function __construct(private CalibrationService $service) {}

    public function index(Request $request)
    {
        $filters   = $request->only(['analyser_id', 'center_id', 'result', 'type', 'date_from', 'date_to']);
        $records   = $this->service->list($filters);
        $stats     = $this->service->stats();
        $analysers = $this->service->analysersForDropdown();
        $centers   = $this->service->centersForDropdown();

        return view('modules.calibrations.index', compact('records', 'filters', 'stats', 'analysers', 'centers'));
    }

    public function create(Request $request)
    {
        $analysers = $this->service->analysersForDropdown();
        $types     = CalibrationRecord::types();
        $selected  = $request->query('analyser_id');

        return view('modules.calibrations.create', compact('analysers', 'types', 'selected'));
    }

    public function store(StoreCalibrationRequest $request)
    {
        $record = $this->service->store($request->validated());

        return redirect()->route('calibrations.show', $record)
            ->with('success', 'Calibration record logged successfully.');
    }

    public function show(CalibrationRecord $calibration)
    {
        $calibration->load('analyser.center', 'calibratedBy');

        return view('modules.calibrations.show', compact('calibration'));
    }

    public function destroy(CalibrationRecord $calibration)
    {
        $this->service->delete($calibration);

        return redirect()->route('calibrations.index')
            ->with('success', 'Calibration record deleted.');
    }

    public function report(Request $request)
    {
        $filters   = $request->only(['center_id', 'analyser_id', 'date_from', 'date_to', 'result']);
        $data      = $this->service->reportData($filters);
        $analysers = $this->service->analysersForDropdown();
        $centers   = $this->service->centersForDropdown();

        return view('modules.calibrations.report', array_merge($data, compact('filters', 'analysers', 'centers')));
    }
}
