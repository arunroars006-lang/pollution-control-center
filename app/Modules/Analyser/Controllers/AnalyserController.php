<?php

namespace App\Modules\Analyser\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Analyser;
use App\Modules\Analyser\Requests\StoreAnalyserRequest;
use App\Modules\Analyser\Requests\UpdateAnalyserRequest;
use App\Modules\Analyser\Services\AnalyserService;
use Illuminate\Http\Request;

class AnalyserController extends Controller
{
    public function __construct(private AnalyserService $service) {}

    public function index(Request $request)
    {
        $filters  = $request->only(['search', 'center_id', 'type', 'status']);
        $analysers = $this->service->list($filters);
        $stats    = $this->service->stats();
        $centers  = $this->service->centersForDropdown();

        return view('modules.analysers.index', compact('analysers', 'filters', 'stats', 'centers'));
    }

    public function create()
    {
        $centers   = $this->service->centersForDropdown();
        $types     = Analyser::types();
        $intervals = Analyser::calibrationIntervals();

        return view('modules.analysers.create', compact('centers', 'types', 'intervals'));
    }

    public function store(StoreAnalyserRequest $request)
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active', true);

        $this->service->store($data);

        return redirect()->route('analysers.index')
            ->with('success', 'Analyser registered successfully.');
    }

    public function edit(Analyser $analyser)
    {
        $analyser->load('center', 'latestCalibration');
        $centers   = $this->service->centersForDropdown();
        $types     = Analyser::types();
        $intervals = Analyser::calibrationIntervals();

        return view('modules.analysers.edit', compact('analyser', 'centers', 'types', 'intervals'));
    }

    public function update(UpdateAnalyserRequest $request, Analyser $analyser)
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active', true);

        $this->service->update($analyser, $data);

        return redirect()->route('analysers.index')
            ->with('success', 'Analyser updated successfully.');
    }

    public function destroy(Analyser $analyser)
    {
        $this->service->delete($analyser);

        return redirect()->route('analysers.index')
            ->with('success', 'Analyser deleted.');
    }

    public function toggleActive(Analyser $analyser)
    {
        $this->service->toggleActive($analyser);

        return back()->with('success', 'Analyser status updated.');
    }
}
