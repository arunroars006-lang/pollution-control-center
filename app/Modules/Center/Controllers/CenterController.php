<?php

namespace App\Modules\Center\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Center;
use App\Modules\Center\Requests\StoreCenterRequest;
use App\Modules\Center\Requests\UpdateCenterRequest;
use App\Modules\Center\Services\CenterService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CenterController extends Controller
{
    public function __construct(
        private readonly CenterService $service,
    ) {}

    public function index(Request $request): View
    {
        $filters = $request->only(['search', 'status', 'per_page']);
        $centers = $this->service->list($filters);

        return view('modules.centers.index', compact('centers', 'filters'));
    }

    public function create(): View
    {
        return view('modules.centers.create');
    }

    public function store(StoreCenterRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active', true);

        $this->service->store($data);

        return redirect()->route('centers.index')
            ->with('success', 'Center created successfully.');
    }

    public function edit(Center $center): View
    {
        return view('modules.centers.edit', compact('center'));
    }

    public function update(UpdateCenterRequest $request, Center $center): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active', true);

        $this->service->update($center, $data);

        return redirect()->route('centers.index')
            ->with('success', 'Center updated successfully.');
    }

    public function destroy(Center $center): RedirectResponse
    {
        $this->service->delete($center);

        return redirect()->route('centers.index')
            ->with('success', 'Center deleted successfully.');
    }

    public function toggleActive(Center $center): RedirectResponse
    {
        $updated = $this->service->toggleActive($center);
        $status  = $updated->is_active ? 'activated' : 'deactivated';

        return back()->with('success', "Center {$status} successfully.");
    }
}
