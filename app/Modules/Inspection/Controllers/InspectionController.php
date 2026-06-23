<?php

namespace App\Modules\Inspection\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Industry;
use App\Models\Inspection;
use App\Modules\Inspection\Services\InspectionService;
use Illuminate\Http\Request;

class InspectionController extends Controller
{
    public function __construct(private InspectionService $service) {}

    public function index(Request $request)
    {
        $inspections  = $this->service->list($request->only('industry_id', 'status', 'compliance', 'type'));
        $stats        = $this->service->stats();
        $industries   = Industry::where('is_active', true)->orderBy('name')->get();
        $types        = Inspection::inspectionTypes();
        $compStatuses = Inspection::complianceStatuses();
        return view('modules.inspections.index', compact('inspections', 'stats', 'industries', 'types', 'compStatuses'));
    }

    public function create(Request $request)
    {
        $industries = Industry::where('is_active', true)->orderBy('name')->get();
        $types      = Inspection::inspectionTypes();
        $selected   = $request->industry_id;
        return view('modules.inspections.create', compact('industries', 'types', 'selected'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'industry_id'      => 'required|exists:industries,id',
            'inspection_date'  => 'required|date',
            'inspection_type'  => 'required|in:routine,surprise,complaint,follow_up',
            'status'           => 'required|in:scheduled,in_progress,completed,cancelled',
            'compliance_status'=> 'required|in:compliant,non_compliant,partially_compliant,pending',
            'findings'         => 'nullable|string|max:5000',
            'violations'       => 'nullable|string|max:5000',
            'action_required'  => 'nullable|string|max:2000',
            'action_deadline'  => 'nullable|date',
            'report_number'    => 'nullable|string|max:50|unique:inspections,report_number',
            'follow_up_required'=> 'boolean',
            'follow_up_date'   => 'nullable|date',
            'notes'            => 'nullable|string|max:2000',
        ]);
        $data['follow_up_required'] = $request->boolean('follow_up_required');

        $inspection = $this->service->store($data);
        return redirect()->route('inspections.show', $inspection)
                         ->with('success', 'Inspection report saved.');
    }

    public function show(Inspection $inspection)
    {
        $inspection->load('industry.center', 'inspector');
        return view('modules.inspections.show', compact('inspection'));
    }

    public function edit(Inspection $inspection)
    {
        $industries = Industry::where('is_active', true)->orderBy('name')->get();
        $types      = Inspection::inspectionTypes();
        return view('modules.inspections.edit', compact('inspection', 'industries', 'types'));
    }

    public function update(Request $request, Inspection $inspection)
    {
        $data = $request->validate([
            'industry_id'      => 'required|exists:industries,id',
            'inspection_date'  => 'required|date',
            'inspection_type'  => 'required|in:routine,surprise,complaint,follow_up',
            'status'           => 'required|in:scheduled,in_progress,completed,cancelled',
            'compliance_status'=> 'required|in:compliant,non_compliant,partially_compliant,pending',
            'findings'         => 'nullable|string|max:5000',
            'violations'       => 'nullable|string|max:5000',
            'action_required'  => 'nullable|string|max:2000',
            'action_deadline'  => 'nullable|date',
            'report_number'    => 'nullable|string|max:50|unique:inspections,report_number,'.$inspection->id,
            'follow_up_required'=> 'boolean',
            'follow_up_date'   => 'nullable|date',
            'notes'            => 'nullable|string|max:2000',
        ]);
        $data['follow_up_required'] = $request->boolean('follow_up_required');

        $this->service->update($inspection, $data);
        return redirect()->route('inspections.show', $inspection)
                         ->with('success', 'Inspection updated.');
    }

    public function destroy(Inspection $inspection)
    {
        $this->service->destroy($inspection);
        return redirect()->route('inspections.index')
                         ->with('success', 'Inspection removed.');
    }
}
