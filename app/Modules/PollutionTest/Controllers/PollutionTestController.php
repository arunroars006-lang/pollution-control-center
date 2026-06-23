<?php

namespace App\Modules\PollutionTest\Controllers;

use App\Http\Controllers\Controller;
use App\Models\PollutionTest;
use App\Models\Vehicle;
use App\Modules\PollutionTest\Requests\StorePollutionTestRequest;
use App\Modules\PollutionTest\Services\PollutionTestService;
use Illuminate\Http\Request;

class PollutionTestController extends Controller
{
    public function __construct(private PollutionTestService $service) {}

    public function index(Request $request)
    {
        $filters  = $request->only(['search', 'center_id', 'result', 'date_from', 'date_to']);
        $records  = $this->service->list($filters);
        $stats    = $this->service->stats();
        $centers  = $this->service->centersForDropdown();

        return view('modules.pollution-tests.index', compact('records', 'filters', 'stats', 'centers'));
    }

    public function create(Request $request)
    {
        $centers   = $this->service->centersForDropdown();
        $analysers = $this->service->analysersForDropdown();
        $preReg    = $request->query('reg');

        // Pre-fill from session center
        $defaultCenter = session('current_center_id');

        return view('modules.pollution-tests.create', compact('centers', 'analysers', 'preReg', 'defaultCenter'));
    }

    public function store(StorePollutionTestRequest $request)
    {
        $test = $this->service->storeTest($request->validated());

        return redirect()->route('pollution-tests.show', $test)
            ->with('success', $test->result === 'pass'
                ? 'Test PASSED. Certificate No: ' . $test->certificate_number
                : 'Test recorded. Vehicle FAILED the pollution check.');
    }

    public function show(PollutionTest $pollutionTest)
    {
        $pollutionTest->load('vehicle', 'center', 'analyser', 'testedBy');

        return view('modules.pollution-tests.show', compact('pollutionTest'));
    }

    public function destroy(PollutionTest $pollutionTest)
    {
        $pollutionTest->delete();

        return redirect()->route('pollution-tests.index')
            ->with('success', 'Test record deleted.');
    }

    public function report(Request $request)
    {
        $filters  = $request->only(['center_id', 'date_from', 'date_to', 'result', 'fuel_type']);
        $data     = $this->service->reportData($filters);
        $centers  = $this->service->centersForDropdown();

        return view('modules.pollution-tests.report', array_merge($data, compact('filters', 'centers')));
    }
}
