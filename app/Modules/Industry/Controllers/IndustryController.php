<?php

namespace App\Modules\Industry\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Center;
use App\Models\Industry;
use App\Modules\Industry\Services\IndustryService;
use Illuminate\Http\Request;

class IndustryController extends Controller
{
    public function __construct(private IndustryService $service) {}

    public function index(Request $request)
    {
        $industries = $this->service->list($request->only('search', 'type', 'compliance'));
        $stats      = $this->service->stats();
        $types      = Industry::industryTypes();
        $statuses   = Industry::complianceStatuses();
        return view('modules.industries.index', compact('industries', 'stats', 'types', 'statuses'));
    }

    public function create()
    {
        $centers  = Center::orderBy('name')->get();
        $types    = Industry::industryTypes();
        $statuses = Industry::complianceStatuses();
        return view('modules.industries.create', compact('centers', 'types', 'statuses'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'                => 'required|string|max:255',
            'industry_type'       => 'required|in:'.implode(',', array_keys(Industry::industryTypes())),
            'registration_number' => 'nullable|string|max:100|unique:industries,registration_number',
            'gst_number'          => 'nullable|string|max:20',
            'address'             => 'required|string|max:1000',
            'latitude'            => 'nullable|numeric|between:-90,90',
            'longitude'           => 'nullable|numeric|between:-180,180',
            'center_id'           => 'nullable|exists:centers,id',
            'consent_number'      => 'nullable|string|max:100',
            'consent_issued_at'   => 'nullable|date',
            'consent_valid_until' => 'nullable|date',
            'contact_person'      => 'nullable|string|max:100',
            'contact_phone'       => 'nullable|string|max:20',
            'contact_email'       => 'nullable|email|max:255',
            'compliance_status'   => 'required|in:compliant,non_compliant,under_review,exempted',
            'is_active'           => 'boolean',
            'notes'               => 'nullable|string|max:2000',
        ]);
        $data['is_active'] = $request->boolean('is_active', true);

        $this->service->store($data);
        return redirect()->route('industries.index')
                         ->with('success', 'Industry registered successfully.');
    }

    public function show(Industry $industry)
    {
        $industry->load('center', 'inspections.inspector', 'alerts');
        return view('modules.industries.show', compact('industry'));
    }

    public function edit(Industry $industry)
    {
        $centers  = Center::orderBy('name')->get();
        $types    = Industry::industryTypes();
        $statuses = Industry::complianceStatuses();
        return view('modules.industries.edit', compact('industry', 'centers', 'types', 'statuses'));
    }

    public function update(Request $request, Industry $industry)
    {
        $data = $request->validate([
            'name'                => 'required|string|max:255',
            'industry_type'       => 'required|in:'.implode(',', array_keys(Industry::industryTypes())),
            'registration_number' => 'nullable|string|max:100|unique:industries,registration_number,'.$industry->id,
            'gst_number'          => 'nullable|string|max:20',
            'address'             => 'required|string|max:1000',
            'latitude'            => 'nullable|numeric|between:-90,90',
            'longitude'           => 'nullable|numeric|between:-180,180',
            'center_id'           => 'nullable|exists:centers,id',
            'consent_number'      => 'nullable|string|max:100',
            'consent_issued_at'   => 'nullable|date',
            'consent_valid_until' => 'nullable|date',
            'contact_person'      => 'nullable|string|max:100',
            'contact_phone'       => 'nullable|string|max:20',
            'contact_email'       => 'nullable|email|max:255',
            'compliance_status'   => 'required|in:compliant,non_compliant,under_review,exempted',
            'is_active'           => 'boolean',
            'notes'               => 'nullable|string|max:2000',
        ]);
        $data['is_active'] = $request->boolean('is_active', true);

        $this->service->update($industry, $data);
        return redirect()->route('industries.index')
                         ->with('success', 'Industry updated successfully.');
    }

    public function destroy(Industry $industry)
    {
        $this->service->destroy($industry);
        return redirect()->route('industries.index')
                         ->with('success', 'Industry removed.');
    }
}
